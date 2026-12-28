@extends('admin.layouts.index')
@section('content')
    <main>
        <div class="container-fluid px-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Usuários</h1>
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>                       
                        <li class="breadcrumb-item active" aria-current="page">Usuários</li>
                    </ol>
                </div>
                <a class="btn btn-outline-primary rounded-pill px-4" target="_blank" rel="noopener"
                    href="{{ asset('/1') }}">
                    <i class="fas fa-tv me-2"></i>Preço TV
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="row justify-content-center">
                <div class="col-12 col-xl-8">
                    {{-- Cadastro --}}
                    <div class="card prop-card mb-4">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="prop-icon"><i class="fas fa-user-plus"></i></div>
                                <div>
                                    <h5 class="mb-0">Cadastrar usuário</h5>
                                    <small class="text-muted">Preencha os dados de acesso ao painel</small>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('users.store') }}">
                                @csrf

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label fw-medium">Nome</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                                class="form-control @error('name') is-invalid @enderror">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="last_name" class="form-label fw-medium">Sobrenome</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"
                                                required class="form-control @error('last_name') is-invalid @enderror">
                                            @error('last_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="email" class="form-label fw-medium">E-mail</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                                required class="form-control @error('email') is-invalid @enderror">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="password" class="form-label fw-medium">Senha</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            <input type="password" id="password" name="password" required
                                                autocomplete="new-password"
                                                class="form-control @error('password') is-invalid @enderror">
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="password_confirmation" class="form-label fw-medium">Confirmar senha</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                                autocomplete="new-password" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 pt-4 border-top">
                                    <button type="reset" class="btn btn-light px-4 py-2">Limpar</button>
                                    <button type="submit" class="btn btn-primary px-5 py-2">
                                        <i class="fas fa-check me-2"></i>Cadastrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Lista --}}
                    <div class="card prop-card mb-4">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="prop-icon"><i class="fas fa-users"></i></div>
                                <div>
                                    <h5 class="mb-0">Usuários cadastrados</h5>
                                    <small class="text-muted">Quem tem acesso ao painel</small>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Nome</th>
                                            <th>E-mail</th>
                                            <th>Cadastrado em</th>
                                            <th class="text-end">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($users as $user)
                                            <tr>
                                                <td>{{ $user->name }} {{ $user->last_name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->created_at?->format('d/m/Y H:i') }}</td>
                                                <td class="text-end">
                                                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                                                        onsubmit="return confirm('Deseja realmente excluir este usuário?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger rounded-3 px-4"
                                                                title="Excluir" aria-label="Excluir">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">Nenhum usuário cadastrado.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if ($users->hasPages())
                            <div class="card-footer bg-white border-0 px-4 px-lg-5 pb-4">
                                {{ $users->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection