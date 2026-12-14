@extends('admin.layouts.default')
@section('content')
    <div class="col-11 col-sm-10 col-md-9 col-lg-7 col-xl-6">
        <div class="card login-card border-0 mt-5">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="login-logo d-inline-flex align-items-center justify-content-center mb-3">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="9" cy="8" r="4" />
                            <path d="M2 21a7 7 0 0 1 14 0M19 8v6M16 11h6" />
                        </svg>
                    </div>
                    <h1 class="h3 fw-bold mb-1">Criar conta</h1>
                    <p class="text-muted mb-0">Preencha seus dados para começar</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger small rounded-3" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.registered') }}">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input class="form-control @error('name') is-invalid @enderror" id="inputFirstName" type="text" name="name" value="{{ old('name') }}" placeholder="Nome" autocomplete="given-name" />
                                <label for="inputFirstName">Primeiro nome</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input class="form-control @error('last_name') is-invalid @enderror" id="inputLastName" type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Sobrenome" autocomplete="family-name" />
                                <label for="inputLastName">Sobrenome</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-floating mb-3">
                        <input class="form-control @error('email') is-invalid @enderror" id="inputEmail" type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" autocomplete="email" />
                        <label for="inputEmail">E-mail</label>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input class="form-control @error('password') is-invalid @enderror" id="inputPassword" type="password" name="password" placeholder="Senha" autocomplete="new-password" required />
                                <label for="inputPassword">Senha</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input class="form-control" id="inputPasswordConfirm" type="password" name="password_confirmation" placeholder="Confirmar senha" autocomplete="new-password" required />
                                <label for="inputPasswordConfirm">Confirmar senha</label>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-1 mb-3">
                        <button class="btn btn-sm btn-link login-link px-0" id="togglePassword" type="button" aria-controls="inputPassword inputPasswordConfirm">Mostrar</button>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-lg login-btn" type="submit">Criar conta</button>
                    </div>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Já tem uma conta? <a class="login-link" href="/">Entrar</a>
                </p>
            </div>
        </div>
    </div>
@endsection