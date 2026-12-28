@extends('admin.layouts.index')
@section('content')
    <main>
        <div class="container-fluid px-4">
            @php
                // [ícone, título, descrição, link, texto do link]
                // Ajuste os nomes das rotas conforme o seu routes/web.php (php artisan route:list)
                $rota = fn ($nome) => Route::has($nome) ? route($nome) : null;

                $recursos = [
                    ['fa-tags', 'Produtos e preços', 'Consulte os produtos com preço e oferta e atualize o cadastro. Código, preço e oferta vêm da importação.', $rota('tables'), 'Ver produtos'],
                    ['fa-layer-group', 'Departamentos', 'Cada departamento tem sua própria tela, com paginação e tempo de troca configuráveis.', $rota('departament'), 'Ver departamentos'],
                    ['fa-video', 'Propagandas', 'Vídeos por departamento, via link do YouTube ou upload, exibidos em carrossel.', $rota('publicity'), 'Gerenciar propagandas'],
                    ['fa-expand', 'Tela da TV', 'Exibição dos preços. Um clique coloca em tela cheia e esconde o ponteiro do mouse.', asset('/1'), 'Abrir Preço TV'],
                    ['fa-file-import', 'Importação de preços', 'Um script em Python lê o arquivo de texto do sistema de vendas e atualiza os preços no banco.', null, null],
                    ['fa-users', 'Usuários', 'Cadastro, listagem e exclusão dos usuários com acesso ao painel.', $rota('user'), 'Gerenciar usuários'],
                ];
            @endphp

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Sobre</h1>
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Sobre</li>
                    </ol>
                </div>
                <a class="btn btn-outline-primary rounded-pill px-4" target="_blank" rel="noopener"
                    href="{{ asset('/1') }}">
                    <i class="fas fa-tv me-2"></i>Preço TV
                </a>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title"><i class="fas fa-tv me-2"></i>Preço TV</h4>
                    <p class="card-text">
                        O Preço TV é um sistema que exibe tabelas de preços em monitores e televisões de
                        lanchonetes, padarias, supermercados e outros estabelecimentos. Ele substitui cartazes e
                        tabelas impressas por telas que o próprio estabelecimento atualiza.
                    </p>
                    <p class="card-text">
                        Os produtos são organizados por departamento, como cada setor da loja. Cada TV abre a tela
                        de um departamento e alterna entre as páginas de preços no tempo que você definir. Também é
                        possível cadastrar vídeos de propaganda para cada departamento.
                    </p>
                    <p class="card-text mb-0">
                        Tudo é administrado por este painel: produtos, propagandas, usuários e os detalhes da
                        página de exibição. Os preços são importados do arquivo gerado pelo sistema de vendas, o
                        que evita digitar os valores um a um.
                    </p>
                </div>
            </div>

            <h5 class="mb-3">Recursos</h5>
            <div class="row">
                @foreach ($recursos as [$icone, $titulo, $descricao, $link, $textoLink])
                    <div class="col-md-6 col-xl-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title"><i class="fas {{ $icone }} text-primary me-2"></i>{{ $titulo }}</h6>
                                <p class="card-text text-muted">{{ $descricao }}</p>
                                @if ($link)
                                    <a href="{{ $link }}" class="stretched-link mt-auto text-decoration-none"
                                        @if ($icone === 'fa-expand') target="_blank" rel="noopener" @endif>
                                        {{ $textoLink }} <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header"><i class="fas fa-list-ol me-1"></i>Como funciona</div>
                        <div class="card-body">
                            <ol class="mb-0">
                                <li>Os preços são importados para o banco de dados.</li>
                                <li>No painel, você organiza produtos, departamentos e propagandas.</li>
                                <li>Na TV, abra a tela do departamento desejado.</li>
                                <li>Clique na página para entrar em tela cheia.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header"><i class="fas fa-code me-1"></i>Tecnologias</div>
                        <div class="card-body">
                            @foreach (['Laravel', 'PHP', 'MySQL', 'Python', 'JavaScript', 'CSS'] as $tecnologia)
                                <span class="badge bg-secondary me-1 mb-1">{{ $tecnologia }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection