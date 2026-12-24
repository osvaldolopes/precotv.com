@extends('admin.layouts.default')
@section('content')
    <div class="col-11 col-sm-9 col-md-7 col-lg-5 col-xl-4">
        <div class="card login-card border-0 mt-5">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="login-logo d-inline-flex align-items-center justify-content-center mb-3">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="11" width="16" height="10" rx="2" />
                            <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                        </svg>
                    </div>
                    <h1 class="h3 fw-bold mb-1">Bem-vindo de volta</h1>
                    <p class="text-muted mb-0">Entre na sua conta para continuar</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger small" role="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login.authenticate') }}">
                    @csrf

                    <div class="form-floating mb-3">
                        <input class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email"
                            type="email" value="{{ old('email') }}" placeholder="name@example.com" autocomplete="email" required autofocus />
                        <label for="inputEmail">E-mail</label>
                    </div>

                    <div class="form-floating position-relative mb-3">
                        <input class="form-control login-password" id="inputPassword" name="password" type="password"
                            placeholder="Senha" autocomplete="current-password" required />
                        <label for="inputPassword">Senha</label>
                        <button class="btn btn-sm btn-link login-link login-toggle" id="togglePassword" type="button" aria-controls="inputPassword">Mostrar</button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                        <div class="form-check">
                            <input class="form-check-input" id="inputRememberPassword" name="remember" type="checkbox" value="1" />
                            <label class="form-check-label small" for="inputRememberPassword">Lembrar de mim</label>
                        </div>
                        <a class="small login-link" href="{{ route('password') }}">Esqueceu a senha?</a>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-lg login-btn">Entrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').onclick = function () {
            const campo = document.getElementById('inputPassword');
            const mostrar = campo.type === 'password';

            campo.type = mostrar ? 'text' : 'password';
            this.textContent = mostrar ? 'Ocultar' : 'Mostrar';
        };
    </script>
@endsection