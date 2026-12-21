@extends('admin.layouts.index')
@section('content')
    <main>
        <div class="container-fluid px-4">
            {{-- Cabeçalho --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Cadastrar Departamento</h1>
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('tables') }}">Produtos</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Departamentos</li>
                    </ol>
                </div>
                <a class="btn btn-outline-primary rounded-pill px-4" target="_blank" rel="noopener"
                    href="{{ asset('/1') }}">
                    <i class="fas fa-tv me-2"></i>Preço TV
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="card prop-card mb-4">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="prop-icon"><i class="fas fa-box-open"></i></div>
                                <div>
                                    <h2 class="h5 fw-semibold mb-1">Dados do departamento</h2>
                                    <p class="text-muted small mb-0">
                                        Alteração e atualização de departamentos e lista de departamentos cadastrados no
                                        sistema.
                                    </p>
                                </div>
                            </div>

                            {{-- POST + multipart/form-data é obrigatório para enviar arquivos --}}
                            <form method="POST" action="{{ route('departament.create') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="row g-3 mb-4">
                                    {{-- Código do departamento --}}
                                    <div class="col-md-4">
                                        <label for="departament_id" class="form-label fw-medium">Código do
                                            departamento</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                            <input type="number" id="departament_id" name="departament_id"
                                                class="form-control @error('departament_id') is-invalid @enderror"
                                                value="{{ old('departament_id') }}" placeholder="Ex.: 38" min="1"
                                                step="1" required>
                                            @error('departament_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Quantidade de linhas (itens por página no carrossel) --}}
                                    <div class="col-md-4">
                                        <label for="paginate" class="form-label fw-medium">Quantidade de linhas</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-list-ol"></i></span>
                                            <input type="number" id="paginate" name="paginate"
                                                class="form-control @error('paginate') is-invalid @enderror"
                                                value="{{ old('paginate') }}" placeholder="Ex.: 15" min="1"
                                                max="100" step="1" required>
                                            @error('paginate')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Segundos (tempo de exibição do departamento) --}}
                                    <div class="col-md-4">
                                        <label for="segundos" class="form-label fw-medium">Segundos</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                            <input type="number" id="segundos" name="segundos"
                                                class="form-control @error('segundos') is-invalid @enderror"
                                                value="{{ old('segundos') }}" placeholder="Ex.: 10" min="1"
                                                max="600" step="1" required>
                                            @error('segundos')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Descrição --}}
                                    <div class="col-12">
                                        <label for="dep_description" class="form-label fw-medium">Descrição</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                            <input type="text" id="dep_description" name="dep_description"
                                                class="form-control @error('dep_description') is-invalid @enderror"
                                                value="{{ old('dep_description') }}" placeholder="Entre com uma descrição"
                                                maxlength="120" required>
                                            @error('dep_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Imagem (upload) --}}
                                    <div class="col-md-6">
                                        <label for="img_url" class="form-label fw-medium">Imagem</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-image"></i></span>
                                            <input type="file" id="img_url" name="img_url"
                                                class="form-control @error('img_url') is-invalid @enderror"
                                                accept="image/png,image/jpeg,image/webp,image/gif">
                                            @error('img_url')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-text">JPG, PNG, WEBP ou GIF. Máx. 25 MB.</div>
                                        <img id="img_preview" src="" alt="Pré-visualização da imagem"
                                            class="img-thumbnail mt-2 d-none" style="max-height: 140px;">
                                    </div>

                                    {{-- Texto do departamento (nome exibido na Preço TV) --}}
                                    <div class="col-md-6">
                                        <label for="dep_texto" class="form-label fw-medium">Departamento texto</label>
                                        <div class="input-group has-validation">
                                            <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                            <input type="text" id="dep_texto" name="dep_texto"
                                                class="form-control @error('dep_texto') is-invalid @enderror"
                                                value="{{ old('dep_texto') }}"
                                                placeholder="Ex.: Frase sobre o departamento" maxlength="255">
                                            @error('dep_texto')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                                    <button type="reset" class="btn btn-light" id="btn_limpar">Limpar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check me-2"></i>Cadastrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Lista de departamentos cadastrados --}}
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="card prop-card mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="prop-icon"><i class="fas fa-box-open"></i></div>
                                <div>
                                    <h2 class="h5 fw-semibold mb-1">Departamentos cadastrados</h2>
                                    <p class="text-muted small mb-0">
                                        Deleta departamentos cadastrados no sistema. Ao deletar um departamento, todas as
                                        propagandas e produtos vinculados a eles também serão deletadas.
                                    </p>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 tabela-departamentos">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Descrição</th>
                                            <th>Departamento texto</th>
                                            <th class="text-center">Linhas</th>
                                            <th class="text-center">Segundos</th>
                                            <th class="text-end">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($departaments as $departament)
                                            <tr>
                                                <td data-label="Código">{{ $departament->departament_id }}</td>
                                                <td data-label="Descrição">{{ $departament->dep_description }}</td>
                                                <td data-label="Departamento texto">{{ $departament->dep_texto }}</td>
                                                <td class="text-center" data-label="Linhas">{{ $departament->paginate }}
                                                </td>
                                                <td class="text-center" data-label="Segundos">
                                                    {{ $departament->segundos }}</td>
                                                <td class="text-end acoes" data-label="Ações">
                                                    <form method="POST"
                                                        action="{{ route('departament.destroy', $departament->departament_id) }}"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Deseja realmente excluir o departamento {{ $departament->departament_id }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            title="Excluir">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">
                                                    Nenhum departamento cadastrado.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        (function() {
            const input = document.getElementById('img_url');
            const preview = document.getElementById('img_preview');
            const reset = document.getElementById('btn_limpar');

            input.addEventListener('change', function() {
                const file = this.files && this.files[0];
                if (!file) {
                    preview.classList.add('d-none');
                    return;
                }
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
            });

            reset.addEventListener('click', function() {
                preview.classList.add('d-none');
                preview.removeAttribute('src');
            });
        })();
    </script>
@endsection
