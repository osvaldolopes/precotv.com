<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Preço TV</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="{{ asset('assets/css/home.css') }}" rel="stylesheet">
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous">
    </script>
</head>

<body>
    <div class="tela">
        <aside class="painel"
            @if ($depto) style="background-image: url('{{ asset('assets/img/' . $depto->img_url) }}')" @endif>
            @if ($depto)
                <h1>{{ $depto->dep_description }}</h1>
                <p>{{ $depto->dep_texto }}</p>
            @endif
        </aside>

        <main class="lista">
            <div class="linha cabecalho">
                <span>CÓDIGO</span>
                <span>DESCRIÇÃO</span>
                <span class="preco">PREÇO</span>
            </div>

            <div class="slides" id="price-carousel" style="--por-slide: {{ $porSlide }}"
                data-segundos="{{ $segundos }}" data-proxima-pagina="{{ $proximaPagina }}">
                @forelse ($slides as $slide)
                    <div class="price-slide {{ $loop->first ? 'active' : '' }}">
                        @foreach ($slide as $item)
                            <div class="linha item {{ $item->PrecoOferta > 0 ? 'oferta' : '' }}">
                                <span class="codigo">{{ $item->prod_cod }}</span>
                                <span class="descricao">{{ $item->prod_description }}</span>
                                <span class="preco">
                                    @if ($item->PrecoOferta > 0)
                                        @if ($item->valor)
                                            <del>R$ {{ $item->valor }}</del>
                                        @endif
                                        <i class="fas fa-arrow-alt-circle-down"></i>
                                        <strong>R$ {{ $item->PrecoOferta }}</strong>
                                    @else
                                        <strong>R$ {{ $item->valor }}</strong>
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="price-slide active">
                        <div class="vazio">Tabela vazia</div>
                    </div>
                @endforelse
            </div>

            <footer class="rodape">
                <span id="relogio"></span>
                <div class="pontos">
                    @if ($slides->count() > 1)
                        @foreach ($slides as $slide)
                            <span class="ponto {{ $loop->first ? 'active' : '' }}"></span>
                        @endforeach
                    @endif
                </div>
                <div><a href="{{ asset('/') }}">Entrar</a></div>
            </footer>
        </main>
    </div>

    <div id="fs-overlay"></div>
    <div id="fs-hint">Clique para tela cheia</div>

    <script src="{{ asset('assets/js/scripts.js') }}"></script>
</body>

</html>
