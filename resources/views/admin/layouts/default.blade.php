<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Preço TV - painel de controle das tabelas de preços" />
    <meta name="author" content="Osvaldo Filho" />
    <title>Login - Preço TV</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/login.css') }}" rel="stylesheet" />
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous">
    </script>
</head>

<body class="auth-body">
    <div class="auth-wrapper">
        <aside class="auth-brand">
            <div class="auth-logo">
                <img src="{{ asset('assets/img/favicon.svg') }}" alt="">
                <span>Preço TV</span>
            </div>

            <div>
                <h1>Seus preços na tela,<br><em>sempre atualizados.</em></h1>
                <p>Gerencie pelo painel e exiba nas TVs da sua lanchonete, padaria ou supermercado.</p>

                <ul>
                    <li><i class="fas fa-tags"></i> Atualização de preços pelo painel</li>
                    <li><i class="fas fa-tv"></i> Exibição em TVs e monitores</li>
                    <li><i class="fas fa-palette"></i> Página de exibição personalizável</li>
                </ul>
            </div>

            <small>&copy; {{ date('Y') }} Preço TV</small>
        </aside>

        <main class="auth-form">
            <div class="container">
                <div class="row justify-content-center">
                    <!-- #################### INICIO CONTEUDO #################### -->
                    @yield('content')
                    <!-- #################### FIM CONTEUDO #################### -->
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
</body>

</html>
