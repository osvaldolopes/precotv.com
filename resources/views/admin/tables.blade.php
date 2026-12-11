@extends('admin.layouts.index')
@section('content')
    <style>
        .form-check-input:checked {
            background-color: rgb(146, 2, 2);
            /* cor de fundo quando marcado */
            border-color: rgb(146, 2, 2);
            /* cor da borda quando marcado */
        }
    </style>
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Tabelas de Produtos Cadastrados</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Produtos</li>
            </ol>
            <div class="card mb-4">
                <div class="card-body">
                    Aqui estão os produtos que aparecem nos monitores de cada departamento.
                    <a class="d-block d-sm-inline mt-2 mt-sm-0" target="_blank" href="{{ asset('/1?page=1') }}">Preço TV</a>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Produtos Cadastrados
                    <div class="card-body col-12 col-md-6 col-lg-3">
                        <form method="GET" action="{{ route('tables') }}">
                            <select name="departamento" class="form-select" onchange="this.form.submit()">
                                <option value="">Selecione o departamento</option>
                                <option value="65" {{ request('departamento') == 65 ? 'selected' : '' }}>Padaria
                                </option>
                                <option value="38" {{ request('departamento') == 38 ? 'selected' : '' }}>Padaria/Ilha
                                </option>
                                <option value="37" {{ request('departamento') == 37 ? 'selected' : '' }}>Açougue
                                </option>
                                <option value="35" {{ request('departamento') == 35 ? 'selected' : '' }}>Frios</option>
                                <option value="32" {{ request('departamento') == 32 ? 'selected' : '' }}>FLV</option>
                            </select>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="card-body col-12 col-lg-3 py-2">
                        <input type="checkbox" id="select-all"> Selecionar Todos
                    </div>
                    <form method="POST" action="{{ route('tables.deleteSelected') }}">
                        @csrf
                        @method('DELETE')
                        <div class="table-responsive">
                            <table id="datatablesSimple" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Codigo</th>
                                        <th>Descrição</th>
                                        <th>Preço</th>
                                        <th>Promoção</th>
                                        <th>Data Cadastro</th>
                                        <th>Atualizar</th>
                                        <th>
                                            <button type="submit" class="btn btn-danger mt-3">Deletar</button>
                                        </th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Codigo</th>
                                        <th>Descrição</th>
                                        <th>Preço</th>
                                        <th>Promoção</th>
                                        <th>Data Cadastro</th>
                                        <th>Atualizar</th>
                                        <th>
                                            <button type="submit" class="btn btn-danger mt-3">Deletar</button>
                                        </th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    @foreach ($mercador_views as $mercador_view)
                                        <tr>
                                            <td>{{ $mercador_view->prod_cod }}</td>
                                            <td>{{ $mercador_view->prod_description }}</td>
                                            <td>R${{ $mercador_view->valor }}</td>
                                            <td>R${{ $mercador_view->PrecoOferta }}</td>
                                            <td>{{ $mercador_view->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <a href="{{ route('update') }}">
                                                    <i class="fas fa-sync"></i> Atualizar
                                                </a>
                                            </td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="ids[]"
                                                        value="{{ $mercador_view->id }}">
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
        document.getElementById('select-all').onclick = function() {
            let checkboxes = document.querySelectorAll('input[name="ids[]"]');
            checkboxes.forEach(cb => cb.checked = this.checked);
        }
    </script>
@endsection
