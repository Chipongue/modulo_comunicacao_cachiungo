<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cachiungo - Comunicação Institucional</title>
    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- Phosphor Icons (para ícones modernos e limpos) -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>
    <div class="dashboard-wrapper">
        
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="ph-fill ph-buildings" style="margin-right: 12px;"></i>
                Cachiungo IN
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('comunicados.index') }}" class="nav-item {{ request()->routeIs('comunicados.*') ? 'active' : '' }}">
                    <i class="ph ph-newspaper nav-icon"></i>
                    Comunicados
                </a>
                @if(Auth::user()?->podeGerirComunicacao())
                <a href="{{ route('categorias.index') }}" class="nav-item {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                    <i class="ph ph-tag nav-icon"></i>
                    Categorias
                </a>
                <a href="{{ route('departamentos.index') }}" class="nav-item {{ request()->routeIs('departamentos.*') ? 'active' : '' }}">
                    <i class="ph ph-briefcase nav-icon"></i>
                    Departamentos
                </a>
                @endif
                <a href="{{ route('mensagens.index') }}" class="nav-item {{ request()->routeIs('mensagens.*') ? 'active' : '' }}">
                    <i class="ph ph-chat-circle-dots nav-icon"></i>
                    Linha Directa
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-title">
                    @yield('header_title', 'Painel Geral')
                </div>
                
                <div class="header-user" style="display: flex; align-items: center; gap: 15px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span>{{ Auth::user()->name ?? 'Utilizador' }}</span>
                        <div class="avatar">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                    </div>
                    
                    @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; gap: 5px; font-family: 'Inter', sans-serif;">
                            <i class="ph ph-sign-out"></i> Sair
                        </button>
                    </form>
                    @endauth
                </div>
            </header>

            <!-- Page Content (Dynamic) -->
            <div class="page-content">
                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="ph-fill ph-check-circle" style="font-size: 1.2rem;"></i>
                        {{ session('success') }}
                    </div>
                @endif
                
                @if (session('error'))
                    <div class="alert alert-error">
                        <i class="ph-fill ph-warning-circle" style="font-size: 1.2rem;"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" style="align-items: flex-start;">
                        <i class="ph-fill ph-warning-circle" style="font-size: 1.2rem; margin-top: 2px;"></i>
                        <div>
                            <div>Existem erros no formulário. Verifique abaixo:</div>
                            <ul style="margin: 6px 0 0 18px; font-weight: 400; font-size: 0.9rem;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>

        </main>
    </div>
</body>
</html>
