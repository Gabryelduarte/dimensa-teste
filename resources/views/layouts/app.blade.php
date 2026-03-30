<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dimensa - Gestão Financeira</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 260px; }
        body { background-color: #f4f7f9; font-family: 'Inter', sans-serif; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: #1e293b; color: white; transition: all 0.3s; }
        .sidebar .nav-link { color: #94a3b8; padding: 0.8rem 1.5rem; display: flex; align-items: center; gap: 10px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #334155; color: white; border-radius: 8px; margin: 0 10px; }
        .main-content { margin-left: var(--sidebar-width); padding: 2rem; }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border-radius: 12px; }
        .badge-status { font-weight: 600; text-transform: uppercase; font-size: 0.7rem; padding: 0.4em 0.8em; }
    </style>
</head>
<body>
    <div class="sidebar d-none d-lg-block">
        <div class="p-4">
            <h4 class="fw-bold text-white mb-0">Dimensa</h4>
            <small class="text-secondary text-uppercase fw-bold" style="font-size: 0.65rem;">Operações Financeiras</small>
        </div>
        <nav class="nav flex-column mt-3">
            <a class="nav-link {{ request()->routeIs('operacoes.*') ? 'active' : '' }}" href="{{ route('operacoes.index') }}">
                <i class="bi bi-grid-1x2-fill"></i> Operações
            </a>
            <a class="nav-link {{ request()->routeIs('import.*') ? 'active' : '' }}" href="{{ route('import.form') }}">
                <i class="bi bi-cloud-upload-fill"></i> Importação
            </a>
            <a class="nav-link {{ request()->routeIs('relatorio.*') ? 'active' : '' }}" href="{{ route('relatorio.index') }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i> Relatórios
            </a>
            <hr class="mx-3 border-secondary opacity-25">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-left"></i> Sair
                </button>
            </form>
        </nav>
    </div>

    <main class="main-content">
        <header class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 fw-bold mb-0">@yield('title', 'Painel')</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none small">Home</a></li>
                        <li class="breadcrumb-item active small" aria-current="page">@yield('title')</li>
                    </ol>
                </nav>
            </div>
            <div class="dropdown">
                <button class="btn btn-white border shadow-sm dropdown-toggle rounded-3" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">Sair</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        @if(session('status'))
            <div class="alert alert-success border-0 shadow-sm rounded-3">
                {{ session('status') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-3">
                <ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>