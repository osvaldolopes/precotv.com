@extends('admin.layouts.default')
@section('content')
    <div class="col-11 col-sm-9 col-md-7 col-lg-5 col-xl-4">
        <div class="card login-card border-0 mt-5">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="login-logo d-inline-flex align-items-center justify-content-center mb-3">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                    </div>
                    <h1 class="h3 fw-bold mb-1">Recuperar senha</h1>
                    <p class="text-muted mb-0">Digite seu e-mail e enviaremos um link para redefinir sua senha.</p>
                </div>

                <form>
                    <div class="form-floating mb-4">
                        <input class="form-control" id="inputEmail" type="email" placeholder="name@example.com"
                            autocomplete="email" />
                        <label for="inputEmail">E-mail</label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-lg login-btn">Enviar link</button>
                    </div>

                    <div class="text-center mt-3">
                        <a class="small login-link" href="/">Voltar ao login</a>
                    </div>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Não tem uma conta? <a class="login-link" href="register">Cadastre-se</a>
                </p>
            </div>
        </div>
    </div>
@endsection
