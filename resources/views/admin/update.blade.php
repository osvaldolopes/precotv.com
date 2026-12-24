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
                    href="{{ asset('/1') }}">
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

                            <form method="POST" action="{{ route('produtos.update', $produto->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="prod_cod" class="form-label fw-medium">Código do produto</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                            <input type="text" id="prod_cod" class="form-control" value="{{ $produto->prod_cod }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="departament_id" class="form-label fw-medium">Departamento</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-store"></i></span>
                                            <select id="departament_id" name="departament_id"
                                                class="form-select @error('departament_id') is-invalid @enderror">
                                                @foreach ($departamentos as $id => $nome)
                                                    <option value="{{ $id }}" @selected(old('departament_id', $produto->departament_id) == $id)>
                                                        {{ $nome }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('departament_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="prod_description" class="form-label fw-medium">Descrição</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                            <input type="text" id="prod_description" name="prod_description"
                                                class="form-control @error('prod_description') is-invalid @enderror"
                                                value="{{ old('prod_description', $produto->prod_description) }}">
                                            @error('prod_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="valor" class="form-label fw-medium">Preço</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text">R$</span>
                                            <input type="text" id="valor" name="valor" inputmode="decimal" placeholder="0,00"
                                                class="form-control @error('valor') is-invalid @enderror"
                                                value="{{ old('valor', str_replace('.', ',', $produto->valor ?? '')) }}" readonly>
                                            @error('valor')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="PrecoOferta" class="form-label fw-medium">Oferta</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text">R$</span>
                                            <input type="text" id="PrecoOferta" name="PrecoOferta" inputmode="decimal" placeholder="0,00"
                                                class="form-control @error('PrecoOferta') is-invalid @enderror"
                                                value="{{ old('PrecoOferta', str_replace('.', ',', $produto->PrecoOferta ?? '')) }}" readonly>
                                            @error('PrecoOferta')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                                    <a href="{{ route('tables') }}" class="btn btn-light">Cancelar</a>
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