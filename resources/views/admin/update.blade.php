@extends('admin.layouts.index')
@section('content')
    <main>
        <div class="container-fluid px-4">
            {{-- Cabeçalho --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Atualizar Produto</h1>
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('tables') }}">Produtos</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Atualizar</li>
                    </ol>
                </div>
                <a class="btn btn-outline-primary rounded-pill px-4" target="_blank" rel="noopener"
                    href="{{ asset('/1?page=1') }}">
                    <i class="fas fa-tv me-2"></i>Preço TV
                </a>
            </div>

            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="card prop-card mb-4">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="prop-icon"><i class="fas fa-box-open"></i></div>
                                <div>
                                    <h2 class="h5 fw-semibold mb-1">Dados do produto</h2>
                                    <p class="text-muted small mb-0">
                                        A descrição alterada aqui não é modificada na importação.
                                    </p>
                                </div>
                            </div>

                            <form method="GET" action="{{ route('update') }}">
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label fw-medium">Código do produto</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                            <input type="number" id="name" name="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                value="{{ old('name') }}" placeholder="Ex.: 1234">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="departamento" class="form-label fw-medium">Departamento</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-store"></i></span>
                                            <input type="number" id="departamento" name="departamento"
                                                class="form-control @error('departamento') is-invalid @enderror"
                                                value="{{ old('departamento') }}" placeholder="Ex.: 1">
                                            @error('departamento')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label for="email" class="form-label fw-medium">Descrição</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                            <input type="text" id="email" name="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                value="{{ old('email') }}" placeholder="Entre com uma descrição">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="last_name" class="form-label fw-medium">Preço</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text">R$</span>
                                            <input type="text" inputmode="decimal" id="last_name" name="last_name"
                                                class="form-control @error('last_name') is-invalid @enderror"
                                                value="{{ old('last_name') }}" placeholder="0,00">
                                            @error('last_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="oferta" class="form-label fw-medium">Oferta</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                            <input type="text" id="oferta" name="oferta"
                                                class="form-control @error('oferta') is-invalid @enderror"
                                                value="{{ old('oferta') }}" placeholder="Informe a oferta">
                                            @error('oferta')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                                    <button type="reset" class="btn btn-light">Limpar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check me-2"></i>Atualizar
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
