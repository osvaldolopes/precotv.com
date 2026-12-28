<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Dashboard - </title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('./assets/css/styles.css') }}" rel="stylesheet" />
    <link href="{{ asset('./assets/css/sidebar.css') }}" rel="stylesheet" />
     <link href="{{ asset('assets/css/tables.css') }}" rel="stylesheet">

    <!-- ICONES DA CLASS FA FA -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="{{ route('login') }}">Preço TV</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
                class="fas fa-bars"></i></button>
        <!-- Login -->
        <ul class="navbar-nav ms-auto me-lg-4 d-md-inline-block me-0 me-md-3 my-2">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="users">Configuração</a></li>
                    <li><button type="submit" form="logout-form" class="dropdown-item">Trocar Usuario</button></li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><button type="submit" form="logout-form" class="dropdown-item">Logout</button></li>
                </ul>
            </li>
        </ul>
        <!-- Login -->
        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
            @csrf
        </form>
    </nav>
    @php
        // Menu ativo pelo NOME da rota (não depende da URL nem da pasta do projeto)
        $dash = request()->routeIs('dashboard', 'dashboard.*');
        $tab = request()->routeIs('tables', 'tables.*');
        $pubCreate = request()->routeIs('publicity');
        $pubList = request()->routeIs('publicity.list');
        $pub = $pubCreate || $pubList;
        $dep = request()->routeIs('departament', 'departament.*');
        $usr = request()->routeIs('users.*');
        $cad = $tab || $pub || $dep || $usr;
        $about = request()->is('about*');
    @endphp
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Core</div>
                        <a class="nav-link {{ $dash ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>

                        <div class="sb-sidenav-menu-heading">Interface</div>
                        <a class="nav-link {{ $cad ? '' : 'collapsed' }}" href="#" data-bs-toggle="collapse"
                            data-bs-target="#collapseLayouts" aria-expanded="{{ $cad ? 'true' : 'false' }}"
                            aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                            Cadastros
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse {{ $cad ? 'show' : '' }}" id="collapseLayouts"
                            data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionCadastros">
                                <a class="nav-link {{ $tab ? 'active' : '' }}"
                                    href="{{ route('tables') }}">Produtos</a>

                                <!-- Propaganda: submenu com Cadastro e Lista -->
                                <a class="nav-link {{ $pub ? '' : 'collapsed' }}" href="#"
                                    data-bs-toggle="collapse" data-bs-target="#collapsePropaganda"
                                    aria-expanded="{{ $pub ? 'true' : 'false' }}" aria-controls="collapsePropaganda">
                                    Propaganda
                                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                </a>
                                <div class="collapse {{ $pub ? 'show' : '' }}" id="collapsePropaganda"
                                    data-bs-parent="#sidenavAccordionCadastros">
                                    <nav class="sb-sidenav-menu-nested nav">
                                        <a class="nav-link {{ $pubCreate ? 'active' : '' }}"
                                            href="{{ route('publicity') }}">Cadastro</a>
                                        <a class="nav-link {{ $pubList ? 'active' : '' }}"
                                            href="{{ route('publicity.list') }}">Lista</a>
                                    </nav>
                                </div>

                                <a class="nav-link {{ $dep ? 'active' : '' }}"
                                    href="{{ route('departament') }}">Departamentos</a>
                                <a class="nav-link {{ $usr ? 'active' : '' }}"
                                    href="{{ route('users.index') }}">Usuarios</a>
                            </nav>
                        </div>

                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                            data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                            <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                            Paginas
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapsePages" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                                    data-bs-target="#pagesCollapseAuth" aria-expanded="false"
                                    aria-controls="pagesCollapseAuth">
                                    Autentificação
                                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                </a>
                                <div class="collapse" id="pagesCollapseAuth" data-bs-parent="#sidenavAccordionPages">
                                    <nav class="sb-sidenav-menu-nested nav">
                                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                                        <a class="nav-link" href="{{ route('password') }}">Esqueceu Senha</a>
                                    </nav>
                                </div>
                            </nav>
                        </div>

                        <div class="sb-sidenav-menu-heading">Addons</div>
                        <a class="nav-link {{ $about ? 'active' : '' }}" href="{{ url('about') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                            Sobre
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer d-flex align-items-center gap-2">
                    <div class="sb-avatar">
                        {{ mb_strtoupper(mb_substr(auth()->user()?->name ?? '', 0, 1) . mb_substr(auth()->user()?->last_name ?? '', 0, 1)) }}
                    </div>
                    <div class="sb-user">
                        <div class="small">Logado como</div>
                        <strong>{{ auth()->user()?->name }} {{ auth()->user()?->last_name }}</strong>
                    </div>
                    <button type="submit" form="logout-form" class="btn btn-sm btn-outline-light ms-auto"
                        title="Sair" aria-label="Sair">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <!-- #################### INICIO CONTEUDO #################### -->
            @yield('content')
            <!-- #################### FIM CONTEUDO #################### -->
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Your Website 2026</div>
                        <div>
                            <a href="{{ url('about') }}">Privacy Policy</a>
                            &middot;
                            <a href="{{ url('about') }}">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="{{ asset('./assets/js/scripts.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('./assets/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('./assets/demo/chart-bar-demo.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
    <script src="{{ asset('./assets/js/datatables-simple-demo.js') }}"></script>
</body>

</html>
