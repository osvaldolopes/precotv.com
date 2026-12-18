@extends('admin.layouts.index')
@section('content')
    <main>
        <div class="container-fluid px-4">
            {{-- Cabeçalho --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Cadastro de Propaganda</h1>
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>                        
                        <li class="breadcrumb-item active" aria-current="page">Propaganda</li>
                        <li class="breadcrumb-item active" aria-current="page">Cadastro</li>
                    </ol>
                </div>
                <a class="btn btn-outline-primary rounded-pill px-4" target="_blank" rel="noopener"
                    href="{{ asset('/1') }}">
                    <i class="fas fa-tv me-2"></i>Preço TV
                </a>
            </div>

            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="card prop-card mb-4">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="prop-icon"><i class="fas fa-bullhorn"></i></div>
                                <div>
                                    <h2 class="h5 fw-semibold mb-1">Nova propaganda</h2>
                                    <p class="text-muted small mb-0">
                                        Ela será exibida nos monitores de cada departamento.
                                    </p>
                                </div>
                            </div>

                            <form method="GET" action="{{ route('update') }}">
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-medium">Descrição</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                        <input type="text" id="name" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name') }}" placeholder="Ex.: Ofertas do fim de semana">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="last_name" class="form-label fw-medium">URL</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="fas fa-link"></i></span>
                                        <input type="text" inputmode="url" id="last_name" name="last_name"
                                            class="form-control @error('last_name') is-invalid @enderror"
                                            value="{{ old('last_name') }}" placeholder="https://exemplo.com/banner.jpg">
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                                    <button type="reset" class="btn btn-light">Limpar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check me-2"></i>Cadastrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
