<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->podeGerirComunicacao()) {
            abort(403, 'Acesso não autorizado. Apenas administradores e gestores.');
        }

        return $next($request);
    }
}
