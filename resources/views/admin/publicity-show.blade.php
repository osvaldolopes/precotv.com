<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Propagandas</title>
    <link rel="stylesheet" href="{{ asset('assets/css/show.css') }}">
</head>
<body>
    <div id="stage"></div>

    <div id="vazio" @if ($itens->isNotEmpty()) style="display:none" @endif>
        Nenhuma propaganda cadastrada para este departamento.
    </div>

    <div id="fs-overlay" title="Clique para tela cheia"></div>
    <div id="fs-hint">Clique em qualquer lugar (ou pressione F) para tela cheia</div>

    {{-- Dados vindos do Laravel para o JavaScript --}}
    <script>
        window.PUBLICITY = {
            itens: @json($itens),
            urlItens: @json($urlItens)
        };
    </script>
    <script src="{{ asset('assets/js/show.js') }}"></script>
</body>
</html>