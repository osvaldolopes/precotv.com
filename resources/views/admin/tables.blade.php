@extends('admin.layouts.index')
@section('content')
    <style>
        .prop-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 .5rem 1.5rem rgba(15, 23, 42, .08);
        }

        .prop-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: .85rem;
            font-size: 1.25rem;
            color: #0d6efd;
            background: rgba(13, 110, 253, .1);
        }

        .prop-card .btn {
            border-radius: .75rem;
            font-weight: 500;
        }

        .prop-card .form-select {
            border-radius: .75rem;
            padding-top: .65rem;
            padding-bottom: .65rem;
        }

        .prop-card table th {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #64748b;
            background: #f8fafc;
            white-space: nowrap;
        }

        .prop-card table td {
            padding-top: .85rem;
            padding-bottom: .85rem;
            vertical-align: middle;
        }

        .prop-card .form-check-input:checked {
            background-color: rgb(146, 2, 2);
            border-color: rgb(146, 2, 2);
        }
    </style>

    <main>
        <div class="container-fluid px-4">
            {{-- Cabeçalho --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Produtos Cadastrados</h1>
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Produtos</li>
                    </ol>
                </div>
                <a class="btn btn-outline-primary rounded-pill px-4" target="_blank" rel="noopener"
                    href="{{ asset('/1?page=1') }}">
                    <i class="fas fa-tv me-2"></i>Preço TV
                </a>
            </div>

            <div class="card prop-card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="prop-icon"><i class="fas fa-box"></i></div>
                            <div>
                                <h2 class="h5 fw-semibold mb-1">Lista de produtos</h2>
                                <p class="text-muted small mb-0">
                                    Exibidos nos monitores de cada departamento.
                                </p>
                            </div>
                        </div>

                        <form method="GET" action="{{ route('tables') }}" class="col-12 col-md-4 col-xl-3">
                            <select name="departamento" class="form-select" aria-label="Departamento"
                                onchange="this.form.submit()">
                                <option value="">Selecione o departamento</option>
                                @foreach ([65 => 'Padaria', 38 => 'Padaria/Ilha', 37 => 'Açougue', 35 => 'Frios', 32 => 'FLV'] as $id => $nome)
                                    <option value="{{ $id }}" @selected(request('departamento') == $id)>{{ $nome }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <form id="form-excluir" method="POST" action="{{ route('tables.deleteSelected') }}">
                        @csrf
                        @method('DELETE')

                        <div
                            class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top border-bottom py-3 mb-3">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" id="select-all">
                                <label class="form-check-label" for="select-all">Selecionar todos da página</label>
                            </div>
                            <button type="submit" class="btn btn-danger px-4">
                                <i class="fas fa-trash-alt me-2"></i>Deletar selecionados
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table id="datatablesSimple" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Descrição</th>
                                        <th>Preço</th>
                                        <th>Promoção</th>
                                        <th>Data Cadastro</th>
                                        <th>Atualizar</th>
                                        <th>Selecionar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mercador_views as $mercador_view)
                                        <tr>
                                            <td class="text-muted">{{ $mercador_view->prod_cod }}</td>
                                            <td class="fw-medium">{{ $mercador_view->prod_description }}</td>
                                            <td class="text-nowrap">R$ {{ $mercador_view->valor }}</td>
                                            <td class="text-nowrap fw-semibold text-success">R$
                                                {{ $mercador_view->PrecoOferta }}</td>
                                            <td class="text-nowrap text-muted small">
                                                {{ $mercador_view->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <a class="btn btn-sm btn-outline-primary text-nowrap"
                                                    href="{{ route('update') }}">
                                                    <i class="fas fa-sync-alt me-1"></i>Atualizar
                                                </a>
                                            </td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="ids[]"
                                                        value="{{ $mercador_view->id }}"
                                                        aria-label="Selecionar {{ $mercador_view->prod_description }}">
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('select-all').addEventListener('change', function() {
            document.querySelectorAll('input[name="ids[]"]')
                .forEach(cb => cb.checked = this.checked);
        });

        document.getElementById('form-excluir').addEventListener('submit', function(e) {
            const total = this.querySelectorAll('input[name="ids[]"]:checked').length;

            if (total === 0) {
                e.preventDefault();
                alert('Selecione pelo menos um produto.');
            } else if (!confirm(`Deletar ${total} produto(s)?`)) {
                e.preventDefault();
            }
        });
    </script>
@endsection
