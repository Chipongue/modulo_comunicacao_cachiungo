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
                <a href="{{ route('categorias.index') }}" class="nav-item {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                    <i class="ph ph-tag nav-icon"></i>
                    Categorias
                </a>
                <a href="{{ route('departamentos.index') }}" class="nav-item {{ request()->routeIs('departamentos.*') ? 'active' : '' }}">
                    <i class="ph ph-briefcase nav-icon"></i>
                    Departamentos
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
                
                <div class="header-user">
                    <span>{{ Auth::user()->name ?? 'Utilizador' }}</span>
                    <div class="avatar">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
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
                
                @if ($errors->any())
                    <div class="alert alert-error">
                        <i class="ph-fill ph-warning-circle" style="font-size: 1.2rem;"></i>
                        Existem erros no formulário. Verifique abaixo.
                    </div>
                @endif

                @yield('content')
            </div>

        </main>
    </div>
</body>
</html>
