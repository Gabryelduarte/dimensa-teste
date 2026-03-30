<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Dimensa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        .form-control {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
        }
        .btn-primary {
            border-radius: 0.5rem;
            padding: 0.75rem;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-primary:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark">Dimensa</h3>
                    <p class="text-muted small">Entre com seu e-mail para continuar</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 small py-2">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-bold">E-mail</label>
                        <input type="email" class="form-control @error('login') is-invalid @enderror" name="login" value="{{ old('login') }}" placeholder="admin@admin.com" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Senha</label>
                        <input type="password" class="form-control" name="password" placeholder="Sua senha" required>
                    </div>

                    <button class="btn btn-primary w-100">Entrar</button>
                </form>
            </div>
            <p class="text-center mt-4 text-muted small">
                &copy; {{ date('Y') }} Dimensa Operações
            </p>
        </div>
    </div>
</div>
</body>
</html>