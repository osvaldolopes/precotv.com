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

                <form>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="inputEmail" type="email" placeholder="name@example.com" autocomplete="email" />
                        <label for="inputEmail">E-mail</label>
                    </div>

                    <div class="form-floating position-relative mb-3">
                        <input class="form-control login-password" id="inputPassword" type="password" placeholder="Senha" autocomplete="current-password" />
                        <label for="inputPassword">Senha</label>
                        <button class="btn btn-sm btn-link login-link login-toggle" id="togglePassword" type="button" aria-controls="inputPassword">Mostrar</button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                        <div class="form-check">
                            <input class="form-check-input" id="inputRememberPassword" type="checkbox" />
                            <label class="form-check-label small" for="inputRememberPassword">Lembrar de mim</label>
                        </div>
                        <a class="small login-link" href="password">Esqueceu a senha?</a>
                    </div>

                    <div class="d-grid">
                        <a class="btn btn-lg login-btn" href="dashboard">Entrar</a>
                    </div>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Não tem uma conta? <a class="login-link" href="register">Cadastre-se</a>
                </p>
            </div>
        </div>
    </div>  
@endsection