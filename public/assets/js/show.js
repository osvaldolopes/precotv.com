/* Carrossel de propagandas (publicity-show.blade.php)
 * Espera a variável global window.PUBLICITY = { itens: [...], urlItens: '...' | null }
 * definida no Blade antes deste arquivo.
 */
(function () {
    const config = window.PUBLICITY || { itens: [], urlItens: null };

    let itens = config.itens || [];
    const URL_ITENS = config.urlItens;   // endpoint JSON com a lista atualizada (null = sem atualização)

    const stage = document.getElementById('stage');
    const vazio = document.getElementById('vazio');

    const SEGUNDOS_IMAGEM = 10;   // tempo de exibição de cada imagem
    const CONSULTAR_SEG = 60;     // de quanto em quanto tempo busca a lista nova
    const RECARREGAR_HORAS = 6;   // recarga completa de segurança (sai da tela cheia fora do modo quiosque)

    let atual = -1;
    let timer = null;
    let ytPlayer = null;
    let aguardandoYT = false;
    let apiSolicitada = false;
    let pendente = null;          // lista nova, aplicada no fim do ciclo

    function atualizarVazio() {
        vazio.style.display = itens.length ? 'none' : 'flex';
    }

    function limpar() {
        clearTimeout(timer);
        aguardandoYT = false;
        if (ytPlayer) {
            try { ytPlayer.destroy(); } catch (e) {}
            ytPlayer = null;
        }
        stage.innerHTML = '';
    }

    function proximo() {
        let prox = atual + 1;

        if (prox >= itens.length) {
            prox = 0;
            // Fim do ciclo: aplica a lista nova, se houver
            if (pendente) {
                itens = pendente;
                pendente = null;
                atualizarVazio();
                garantirApiYouTube();
            }
        }

        if (!itens.length) {
            atual = -1;
            limpar();
            return;
        }

        mostrar(prox);
    }

    function mostrar(i) {
        atual = i;
        limpar();
        const it = itens[i];

        if (it.tipo === 'video') {
            const v = document.createElement('video');
            v.src = it.src;
            v.autoplay = true;
            v.muted = true;
            v.playsInline = true;
            v.controls = false;
            v.disablePictureInPicture = true;
            // Garante que nenhuma faixa de legenda do arquivo seja exibida
            v.addEventListener('loadedmetadata', function () {
                for (let t = 0; t < v.textTracks.length; t++) {
                    v.textTracks[t].mode = 'disabled';
                }
            });
            if (itens.length === 1) {
                v.loop = true;
            } else {
                v.addEventListener('ended', proximo);
            }
            v.addEventListener('error', function () {
                timer = setTimeout(proximo, 3000);
            });
            stage.appendChild(v);
            v.play().catch(function () {});
        } else if (it.tipo === 'youtube') {
            if (window.YT && YT.Player) {
                criarYouTube(it);
            } else {
                // API ainda carregando; se demorar, passa para o próximo
                aguardandoYT = true;
                timer = setTimeout(function () {
                    aguardandoYT = false;
                    proximo();
                }, 10000);
            }
        } else {
            const img = document.createElement('img');
            img.src = it.src;
            img.alt = it.nome || '';
            img.addEventListener('error', function () {
                timer = setTimeout(proximo, 3000);
            });
            stage.appendChild(img);
            timer = setTimeout(proximo, SEGUNDOS_IMAGEM * 1000);
        }
    }

    // Mostra o player só depois que o vídeo começou a tocar (evita ícones de play/pause no início)
    function revelarPlayer() {
        const el = document.getElementById('yt-player');
        if (el) el.classList.add('visivel');
    }

    function criarYouTube(it) {
        const alvo = document.createElement('div');
        alvo.id = 'yt-player';
        stage.appendChild(alvo);

        ytPlayer = new YT.Player('yt-player', {
            videoId: it.id,
            width: '100%',
            height: '100%',
            playerVars: {
                autoplay: 1, mute: 1, controls: 0, rel: 0,
                modestbranding: 1, playsinline: 1, disablekb: 1,
                cc_load_policy: 0, iv_load_policy: 3, fs: 0
            },
            events: {
                onReady: function (e) {
                    e.target.mute();
                    // Garantia: se o vídeo não confirmar que está tocando, revela mesmo assim
                    setTimeout(revelarPlayer, 4000);
                    // Desativa legendas do YouTube
                    try {
                        e.target.unloadModule('captions');
                        e.target.unloadModule('cc');
                    } catch (err) {}
                    e.target.playVideo();
                },
                onStateChange: function (e) {
                    if (e.data === YT.PlayerState.PLAYING) {
                        setTimeout(revelarPlayer, 300);
                    }
                    if (e.data === YT.PlayerState.ENDED) {
                        if (itens.length === 1) {
                            e.target.seekTo(0);
                            e.target.playVideo();
                        } else {
                            proximo();
                        }
                    }
                },
                onError: function () {
                    timer = setTimeout(proximo, 3000);
                }
            }
        });
    }

    // Carrega a API do YouTube só quando houver vídeo do YouTube na lista
    function garantirApiYouTube() {
        if (apiSolicitada || !itens.some(function (i) { return i.tipo === 'youtube'; })) {
            return;
        }
        apiSolicitada = true;

        window.onYouTubeIframeAPIReady = function () {
            if (aguardandoYT && itens[atual]) {
                clearTimeout(timer);
                aguardandoYT = false;
                criarYouTube(itens[atual]);
            }
        };

        const s = document.createElement('script');
        s.src = 'https://www.youtube.com/iframe_api';
        document.head.appendChild(s);
    }

    // ---- Atualização da lista sem recarregar a página ----
    function consultar() {
        if (!URL_ITENS) return;

        fetch(URL_ITENS, { cache: 'no-store' })
            .then(function (r) { return r.ok ? r.json() : Promise.reject(); })
            .then(function (novos) {
                const referencia = pendente || itens;
                if (JSON.stringify(novos) === JSON.stringify(referencia)) return;

                if (itens.length <= 1) {
                    // Lista vazia ou com um item só: não há "fim de ciclo", aplica agora
                    itens = novos;
                    pendente = null;
                    atualizarVazio();
                    garantirApiYouTube();
                    if (itens.length) {
                        mostrar(0);
                    } else {
                        atual = -1;
                        limpar();
                    }
                } else {
                    // Vários itens: espera terminar o ciclo atual
                    pendente = novos;
                }
            })
            .catch(function () { /* sem rede: mantém a lista atual */ });
    }

    garantirApiYouTube();
    if (itens.length) {
        mostrar(0);
    }
    if (URL_ITENS) {
        setInterval(consultar, CONSULTAR_SEG * 1000);
    }

    // Recarga completa de segurança, bem espaçada
    setTimeout(function () { location.reload(); }, RECARREGAR_HORAS * 3600 * 1000);

    // ---- Tela cheia ----
    const hint = document.getElementById('fs-hint');
    const raiz = document.documentElement;

    function alternarTelaCheia() {
        if (document.fullscreenElement) {
            document.exitFullscreen();
        } else if (raiz.requestFullscreen) {
            raiz.requestFullscreen().catch(function () {});
        }
    }

    document.getElementById('fs-overlay').addEventListener('click', alternarTelaCheia);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'f' || e.key === 'F') alternarTelaCheia();
    });

    document.addEventListener('fullscreenchange', function () {
        hint.style.opacity = document.fullscreenElement ? '0' : '1';
    });

    setTimeout(function () { hint.style.opacity = '0'; }, 6000);
})();