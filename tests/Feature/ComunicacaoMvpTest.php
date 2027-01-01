<?php

namespace Tests\Feature;

use App\Models\Anexo;
use App\Models\Categoria;
use App\Models\Comunicado;
use App\Models\Departamento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ComunicacaoMvpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['admin', 'director', 'professor', 'aluno', 'encarregado'] as $role) {
            Role::firstOrCreate(['name' => $role]);
        }
    }

    private function criarUtilizador(string $tipoPerfil, ?string $role = null, ?int $departamentoId = null): User
    {
        $user = User::factory()->create([
            'tipo_perfil' => $tipoPerfil,
            'departamento_id' => $departamentoId,
        ]);

        if ($role) {
            $user->assignRole($role);
        }

        return $user;
    }

    public function test_rotas_protegidas_redirecionam_convidados_para_login(): void
    {
        $dep = Departamento::create(['nome' => 'Secretaria', 'sigla' => 'SEC']);
        $cat = Categoria::create(['nome' => 'Avisos']);
        $admin = $this->criarUtilizador('funcionario', 'admin');
        $comunicado = Comunicado::create([
            'titulo' => 'Teste',
            'conteudo' => 'Conteúdo',
            'tipo_visibilidade' => 'publico',
            'estado' => 'publicado',
            'data_publicacao' => now(),
            'user_id' => $admin->id,
            'categoria_id' => $cat->id,
        ]);
        $anexo = Anexo::create([
            'comunicado_id' => $comunicado->id,
            'nome_original' => 'doc.pdf',
            'caminho_ficheiro' => 'anexos/doc.pdf',
            'extensao' => 'pdf',
            'tamanho' => 100,
        ]);

        $this->get(route('categorias.index'))->assertRedirect(route('login'));
        $this->get(route('departamentos.index'))->assertRedirect(route('login'));
        $this->get(route('comunicados.index'))->assertRedirect(route('login'));
        $this->get(route('comunicados.show', $comunicado))->assertRedirect(route('login'));
        $this->get(route('comunicados.anexos.download', [$comunicado, $anexo]))->assertRedirect(route('login'));
        $this->assertNotNull($dep->id);
    }

    public function test_autorizacao_baseada_em_perfil_e_pode_gerir_comunicacao(): void
    {
        $admin = $this->criarUtilizador('funcionario', 'admin');
        $director = $this->criarUtilizador('funcionario', 'director');
        $funcionario = $this->criarUtilizador('funcionario');
        $professor = $this->criarUtilizador('funcionario', 'professor');
        $aluno = $this->criarUtilizador('aluno', 'aluno');
        $encarregado = $this->criarUtilizador('encarregado', 'encarregado');

        $this->assertTrue($admin->podeGerirComunicacao());
        $this->assertTrue($director->podeGerirComunicacao());
        $this->assertTrue($funcionario->podeGerirComunicacao());
        $this->assertFalse($professor->podeGerirComunicacao());
        $this->assertFalse($aluno->podeGerirComunicacao());
        $this->assertFalse($encarregado->podeGerirComunicacao());

        $cat = Categoria::create(['nome' => 'Geral']);
        $dep = Departamento::create(['nome' => 'TI']);
        $comunicado = Comunicado::create([
            'titulo' => 'Aviso',
            'conteudo' => 'Texto',
            'tipo_visibilidade' => 'publico',
            'estado' => 'publicado',
            'data_publicacao' => now(),
            'user_id' => $admin->id,
        ]);

        foreach ([$aluno, $encarregado, $professor] as $userComum) {
            $this->actingAs($userComum);

            $this->get(route('comunicados.create'))->assertForbidden();
            $this->post(route('comunicados.store'), [
                'titulo' => 'Inválido',
                'conteudo' => 'Texto',
                'tipo_visibilidade' => 'publico',
                'estado' => 'publicado',
            ])->assertForbidden();
            $this->get(route('comunicados.edit', $comunicado))->assertForbidden();
            $this->put(route('comunicados.update', $comunicado), [
                'titulo' => 'Editado',
                'conteudo' => 'Texto',
                'tipo_visibilidade' => 'publico',
                'estado' => 'publicado',
            ])->assertForbidden();
            $this->delete(route('comunicados.destroy', $comunicado))->assertForbidden();

            $this->get(route('categorias.create'))->assertForbidden();
            $this->post(route('categorias.store'), ['nome' => 'X'])->assertForbidden();
            $this->get(route('categorias.edit', $cat))->assertForbidden();
            $this->put(route('categorias.update', $cat), ['nome' => 'Y'])->assertForbidden();
            $this->delete(route('categorias.destroy', $cat))->assertForbidden();

            $this->get(route('departamentos.create'))->assertForbidden();
            $this->post(route('departamentos.store'), ['nome' => 'D'])->assertForbidden();
            $this->get(route('departamentos.edit', $dep))->assertForbidden();
            $this->put(route('departamentos.update', $dep), ['nome' => 'E'])->assertForbidden();
            $this->delete(route('departamentos.destroy', $dep))->assertForbidden();
        }
    }

    public function test_visibilidade_estado_download_e_leitura(): void
    {
        Storage::fake('public');

        $depA = Departamento::create(['nome' => 'Departamento A']);
        $depB = Departamento::create(['nome' => 'Departamento B']);

        $admin = $this->criarUtilizador('funcionario', 'admin', $depA->id);
        $alunoA = $this->criarUtilizador('aluno', 'aluno', $depA->id);
        $encarregado = $this->criarUtilizador('encarregado', 'encarregado');
        $encarregado->educandos()->attach($alunoA->id);

        $publico = Comunicado::create([
            'titulo' => 'Comunicado Publico',
            'conteudo' => 'Texto',
            'tipo_visibilidade' => 'publico',
            'estado' => 'publicado',
            'data_publicacao' => now(),
            'user_id' => $admin->id,
        ]);

        $rascunho = Comunicado::create([
            'titulo' => 'Rascunho Secreto',
            'conteudo' => 'Texto',
            'tipo_visibilidade' => 'publico',
            'estado' => 'rascunho',
            'user_id' => $admin->id,
        ]);

        $depACom = Comunicado::create([
            'titulo' => 'So Dep A',
            'conteudo' => 'Texto',
            'tipo_visibilidade' => 'departamentos_especificos',
            'estado' => 'publicado',
            'data_publicacao' => now(),
            'user_id' => $admin->id,
        ]);
        $depACom->departamentos()->sync([$depA->id]);

        $depBCom = Comunicado::create([
            'titulo' => 'So Dep B',
            'conteudo' => 'Texto',
            'tipo_visibilidade' => 'departamentos_especificos',
            'estado' => 'publicado',
            'data_publicacao' => now(),
            'user_id' => $admin->id,
        ]);
        $depBCom->departamentos()->sync([$depB->id]);

        $roleAluno = Comunicado::create([
            'titulo' => 'So Alunos',
            'conteudo' => 'Texto',
            'tipo_visibilidade' => 'roles_especificos',
            'estado' => 'publicado',
            'data_publicacao' => now(),
            'user_id' => $admin->id,
        ]);
        $roleAluno->roles()->sync([Role::where('name', 'aluno')->value('id')]);

        Storage::disk('public')->put('anexos/privado.pdf', 'conteudo');
        $anexoPrivado = Anexo::create([
            'comunicado_id' => $depBCom->id,
            'nome_original' => 'privado.pdf',
            'caminho_ficheiro' => 'anexos/privado.pdf',
            'extensao' => 'pdf',
            'tamanho' => 8,
        ]);

        // Admin vê tudo, mas leitura só é registada quando publicado
        $this->actingAs($admin)->get(route('comunicados.show', $rascunho))->assertOk();
        $this->assertDatabaseMissing('comunicado_leituras', [
            'comunicado_id' => $rascunho->id,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)->get(route('comunicados.show', $publico))->assertOk();
        $this->assertDatabaseHas('comunicado_leituras', [
            'comunicado_id' => $publico->id,
            'user_id' => $admin->id,
        ]);

        // Aluno A vê público, Dep A e role aluno; NÃO vê rascunho nem Dep B
        $this->actingAs($alunoA)->get(route('comunicados.index'))
            ->assertOk()
            ->assertSee('Comunicado Publico')
            ->assertSee('So Dep A')
            ->assertSee('So Alunos')
            ->assertDontSee('Rascunho Secreto')
            ->assertDontSee('So Dep B');

        $this->actingAs($alunoA)->get(route('comunicados.show', $rascunho))->assertNotFound();
        $this->actingAs($alunoA)->get(route('comunicados.show', $depBCom))->assertNotFound();
        $this->actingAs($alunoA)->get(route('comunicados.anexos.download', [$depBCom, $anexoPrivado]))->assertNotFound();

        // Encarregado do aluno A vê os mesmos do educando
        $this->actingAs($encarregado)->get(route('comunicados.index'))
            ->assertOk()
            ->assertSee('Comunicado Publico')
            ->assertSee('So Dep A')
            ->assertSee('So Alunos')
            ->assertDontSee('Rascunho Secreto')
            ->assertDontSee('So Dep B');
    }

    public function test_geracao_automatica_de_slugs_unicos(): void
    {
        $admin = $this->criarUtilizador('funcionario', 'admin');

        $c1 = Categoria::create(['nome' => 'Reuniões Escolares']);
        $c2 = Categoria::create(['nome' => 'Reuniões Escolares']);
        $c3 = Categoria::create(['nome' => 'Reuniões Escolares']);

        $this->assertSame('reunioes-escolares', $c1->slug);
        $this->assertSame('reunioes-escolares-2', $c2->slug);
        $this->assertSame('reunioes-escolares-3', $c3->slug);

        $c2->update(['descricao' => 'Apenas descrição']);
        $this->assertSame('reunioes-escolares-2', $c2->fresh()->slug);

        $com1 = Comunicado::create([
            'titulo' => 'Aviso Geral',
            'conteudo' => 'Texto',
            'tipo_visibilidade' => 'publico',
            'estado' => 'rascunho',
            'user_id' => $admin->id,
        ]);
        $com1->delete(); // soft delete

        $com2 = Comunicado::create([
            'titulo' => 'Aviso Geral',
            'conteudo' => 'Texto',
            'tipo_visibilidade' => 'publico',
            'estado' => 'rascunho',
            'user_id' => $admin->id,
        ]);

        $this->assertSame('aviso-geral', $com1->slug);
        $this->assertSame('aviso-geral-2', $com2->slug);
    }

    public function test_crud_completo_comunicado_e_integridade_referencial(): void
    {
        Storage::fake('public');

        $director = $this->criarUtilizador('funcionario', 'director');
        $depA = Departamento::create(['nome' => 'Financeiro']);
        $depB = Departamento::create(['nome' => 'Pedagógico']);
        $depVazio = Departamento::create(['nome' => 'Arquivo Morto']);
        $catUsada = Categoria::create(['nome' => 'Ofícios']);
        $catVazia = Categoria::create(['nome' => 'Diversos']);

        // Store com Auth::id() (sem fallback 1)
        $this->actingAs($director)->post(route('comunicados.store'), [
            'titulo' => 'Circular Interna',
            'resumo' => 'Resumo inicial',
            'conteudo' => 'Conteúdo inicial',
            'tipo_visibilidade' => 'departamentos_especificos',
            'estado' => 'rascunho',
            'categoria_id' => $catUsada->id,
            'departamentos' => [$depA->id],
        ])->assertRedirect(route('comunicados.index'));

        $comunicado = Comunicado::firstOrFail();
        $this->assertSame($director->id, $comunicado->user_id);
        $this->assertNull($comunicado->data_publicacao);
        $this->assertSame([$depA->id], $comunicado->departamentos()->pluck('departamentos.id')->all());

        // Edit & Update (publica, troca departamento e adiciona anexo)
        $this->actingAs($director)->get(route('comunicados.edit', $comunicado))->assertOk();

        $this->actingAs($director)->put(route('comunicados.update', $comunicado), [
            'titulo' => 'Circular Interna Atualizada',
            'resumo' => 'Resumo atualizado',
            'conteudo' => 'Conteúdo atualizado',
            'tipo_visibilidade' => 'departamentos_especificos',
            'estado' => 'publicado',
            'categoria_id' => $catUsada->id,
            'departamentos' => [$depB->id],
            'documentos' => [UploadedFile::fake()->create('anexo.pdf', 120, 'application/pdf')],
        ])->assertRedirect(route('comunicados.show', $comunicado));

        $comunicado->refresh();
        $this->assertSame('circular-interna-atualizada', $comunicado->slug);
        $this->assertNotNull($comunicado->data_publicacao);
        $this->assertSame([$depB->id], $comunicado->departamentos()->pluck('departamentos.id')->all());
        $this->assertCount(1, $comunicado->anexos);
        Storage::disk('public')->assertExists($comunicado->anexos->first()->caminho_ficheiro);

        // Integridade referencial: bloquear exclusão com vínculos
        $this->actingAs($director)->delete(route('categorias.destroy', $catUsada))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categorias', ['id' => $catUsada->id]);

        $this->actingAs($director)->delete(route('departamentos.destroy', $depB))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('departamentos', ['id' => $depB->id]);

        $alunoDepA = $this->criarUtilizador('aluno', 'aluno', $depA->id);
        $this->assertNotNull($alunoDepA->id);
        $this->actingAs($director)->delete(route('departamentos.destroy', $depA))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('departamentos', ['id' => $depA->id]);

        // Exclusão permitida quando sem vínculos
        $this->actingAs($director)->delete(route('categorias.destroy', $catVazia))
            ->assertRedirect(route('categorias.index'));
        $this->assertDatabaseMissing('categorias', ['id' => $catVazia->id]);

        $this->actingAs($director)->delete(route('departamentos.destroy', $depVazio))
            ->assertRedirect(route('departamentos.index'));
        $this->assertDatabaseMissing('departamentos', ['id' => $depVazio->id]);

        // Destroy comunicado (soft delete)
        $this->actingAs($director)->delete(route('comunicados.destroy', $comunicado))
            ->assertRedirect(route('comunicados.index'));
        $this->assertSoftDeleted('comunicados', ['id' => $comunicado->id]);
    }
}
