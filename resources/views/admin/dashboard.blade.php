@extends('admin.layouts.index')
@section('content')
    <style>
        .dash-card,
        .prop-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 .5rem 1.5rem rgba(15, 23, 42, .08);
        }

        .dash-card {
            transition: transform .2s, box-shadow .2s;
        }

        .dash-card:hover,
        .dash-card:focus-within {
            transform: translateY(-4px);
            box-shadow: 0 .9rem 2rem rgba(15, 23, 42, .14);
        }

        .dash-icon,
        .prop-icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: .85rem;
            font-size: 1.3rem;
        }

        .dash-icon {
            color: rgb(var(--cor));
            background: rgba(var(--cor), .12);
        }

        .prop-icon {
            color: #198754;
            background: rgba(25, 135, 84, .12);
        }

        .dash-action {
            color: rgb(var(--cor));
            font-weight: 500;
            text-decoration: none;
        }

        .dash-action:hover {
            color: rgb(var(--cor));
        }

        .prop-card .btn {
            border-radius: .75rem;
            font-weight: 500;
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
    </style>

    <main>
        <div class="container-fluid px-4">
            <div class="mt-4 mb-4">
                <h1 class="h3 fw-bold mb-1">Dashboard</h1>
                <p class="text-muted mb-0">Visão geral do sistema</p>
            </div>

            @php
                $cards = [
                    [
                        'titulo' => 'Usuários cadastrados',
                        'valor' => 2,
                        'acao' => 'Ver usuários',
                        'link' => url('users'),
                        'icone' => 'fa-users',
                        'cor' => '13, 110, 253',
                    ],
                    [
                        'titulo' => 'Atualização da base',
                        'valor' => 'Sincronizar',
                        'acao' => 'Atualizar agora',
                        'link' => route('executarpython'),
                        'icone' => 'fa-sync-alt',
                        'cor' => '217, 119, 6',
                    ],
                    [
                        'titulo' => 'Itens cadastrados',
                        'valor' => $contador,
                        'acao' => 'Ver itens',
                        'link' => route('tables'),
                        'icone' => 'fa-box',
                        'cor' => '25, 135, 84',
                    ],
                    [
                        'titulo' => 'Produtos importados',
                        'valor' => $mercadors->count(),
                        'acao' => 'Ver log de importação',
                        'link' => route('log'),
                        'icone' => 'fa-file-import',
                        'cor' => '220, 53, 69',
                    ],
                ];
            @endphp

            <div class="row g-4 mb-4">
                @foreach ($cards as $card)
                    <div class="col-xl-3 col-md-6">
                        <div class="card dash-card h-100" style="--cor: {{ $card['cor'] }}">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                    <div>
                                        <p class="text-muted small mb-1">{{ $card['titulo'] }}</p>
                                        <div class="h3 fw-bold mb-0">{{ $card['valor'] }}</div>
                                    </div>
                                    <div class="dash-icon">
                                        <i class="fas {{ $card['icone'] }}"></i>
                                    </div>
                                </div>
                                <a class="dash-action small stretched-link" href="{{ $card['link'] }}">
                                    {{ $card['acao'] }} <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- GRAFICOS
            <div class="row">
                <div class="col-xl-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-chart-area me-1"></i>
                            Area Chart Example
                        </div>
                        <div class="card-body"><canvas id="myAreaChart" width="100%" height="40"></canvas></div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-chart-bar me-1"></i>
                            Bar Chart Example
                        </div>
                        <div class="card-body"><canvas id="myBarChart" width="100%" height="40"></canvas></div>
                    </div>
                </div>
            </div> --}}

            {{-- Mensagens --}}
            @if (session('success'))
                <div class="alert alert-success rounded-3">
                    {!! session('success') !!}
                </div>
            @endif
            @if (session('warning'))
                <div class="alert alert-warning rounded-3">
                    {!! session('warning') !!}
                </div>
            @endif
            @if (session('mensagem'))
                <div class="alert alert-{{ session('tipo') }} alert-dismissible fade show rounded-3" role="alert">
                    {{ session('mensagem') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            @endif

            <div class="card prop-card mb-4">
                <div class="card-body p-4">
                    <form id="form-cadastrar" method="POST" action="{{ route('dashboard.create') }}">
                        @csrf

                        <div
                            class="d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom pb-3 mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="prop-icon"><i class="fas fa-table"></i></div>
                                <div>
                                    <h2 class="h5 fw-semibold mb-1">Cadastrar na tabela</h2>
                                    <p class="text-muted small mb-0">Selecione os produtos que deseja cadastrar.</p>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="fas fa-plus me-2"></i>Cadastrar selecionados
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table id="datatablesSimple" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Departamento</th>
                                        <th>Descrição</th>
                                        <th>Preço</th>
                                        <th>Promoção</th>
                                        <th>Data Cadastro</th>
                                        <th>Selecionar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mercadors as $mercado)
                                        <tr>
                                            <td class="text-muted">{{ $mercado->codigoint }}</td>
                                            <td><span
                                                    class="badge rounded-pill bg-light text-dark border">{{ $mercado->depto }}</span>
                                            </td>
                                            <td class="fw-medium">{{ $mercado->descricao_completa }}</td>
                                            <td class="text-nowrap">R$ {{ $mercado->valor }}</td>
                                            <td class="text-nowrap fw-semibold text-success">R$ {{ $mercado->PrecoOferta }}
                                            </td>
                                            <td class="text-nowrap text-muted small">
                                                {{ $mercado->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input item-check" type="checkbox"
                                                        data-id="{{ $mercado->id_parcials }}"
                                                        aria-label="Selecionar {{ $mercado->descricao_completa }}">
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
    <script src="{{ asset('assets/js/scripts.js') }}"></script>
@endsection
