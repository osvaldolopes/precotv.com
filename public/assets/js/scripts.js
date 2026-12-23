/*!
 * Start Bootstrap - SB Admin v7.0.4 (https://startbootstrap.com/template/sb-admin)
 * Copyright 2013-2021 Start Bootstrap
 * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin/blob/master/LICENSE)
 */
//
// Scripts
//

/**
 * Função para manter a seleção de produtos mesmo após a paginação, ordenação ou busca
 */
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("form-cadastrar");
    const raiz = document.querySelector("main");

    // Só roda nas páginas que têm o formulário de cadastro
    if (!form || !raiz) return;

    const selecionados = new Set();

    // Marca/desmarca no Set
    document.addEventListener("change", function (e) {
        if (!e.target.classList.contains("item-check")) return;

        const id = e.target.dataset.id;
        e.target.checked ? selecionados.add(id) : selecionados.delete(id);
        atualizarContador();
    });

    // Cada checkbox visível reflete o Set: marcado só se o ID dele foi selecionado
    function restaurarMarcacao() {
        document.querySelectorAll(".item-check").forEach(function (cb) {
            cb.checked = selecionados.has(cb.dataset.id);
        });
    }

    // Agrupa várias mutações seguidas em uma única execução
    let agendado = false;

    function agendarRestauracao() {
        if (agendado) return;
        agendado = true;
        requestAnimationFrame(function () {
            agendado = false;
            restaurarMarcacao();
        });
    }

    // 1) Qualquer redesenho dentro do <main> (o <main> não é recriado)
    new MutationObserver(agendarRestauracao).observe(raiz, {
        childList: true,
        subtree: true,
        characterData: true,
    });

    // 2) Garantia extra: cliques na paginação/ordenação e mudanças em busca e "entries"
    raiz.addEventListener("click", function (e) {
        if (e.target.closest(".datatable-pagination, .datatable-sorter, th")) {
            setTimeout(restaurarMarcacao, 0);
            setTimeout(restaurarMarcacao, 100);
        }
    });
    raiz.addEventListener("input", function (e) {
        if (e.target.closest(".datatable-input, .datatable-selector")) {
            setTimeout(restaurarMarcacao, 0);
            setTimeout(restaurarMarcacao, 100);
        }
    });
    raiz.addEventListener("change", function (e) {
        if (e.target.closest(".datatable-selector")) {
            setTimeout(restaurarMarcacao, 0);
            setTimeout(restaurarMarcacao, 100);
        }
    });

    // Contador no botão (opcional)
    function atualizarContador() {
        document
            .querySelectorAll('#form-cadastrar button[type="submit"]')
            .forEach(function (btn) {
                btn.textContent =
                    selecionados.size > 0
                        ? "Cadastrar (" + selecionados.size + ")"
                        : "Cadastrar";
            });
    }

    // No submit, gera um hidden para cada selecionado
    form.addEventListener("submit", function (e) {
        if (selecionados.size === 0) {
            e.preventDefault();
            alert("Selecione pelo menos um produto antes de cadastrar.");
            return;
        }

        form.querySelectorAll('input[name="mercados[]"]').forEach((el) =>
            el.remove(),
        );

        selecionados.forEach(function (id) {
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "mercados[]";
            input.value = id;
            form.appendChild(input);
        });
    });
});

window.addEventListener("DOMContentLoaded", (event) => {
    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector("#sidebarToggle");
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener("click", (event) => {
            event.preventDefault();
            document.body.classList.toggle("sb-sidenav-toggled");
            localStorage.setItem(
                "sb|sidebar-toggle",
                document.body.classList.contains("sb-sidenav-toggled"),
            );
        });
    }
});

// Carrossel de preços (home)
(function () {
    if (!document.getElementById("price-carousel")) return;

    var slides, pontos, proximaPagina, tempo;
    var atual = 0;
    var inicio = Date.now();

    // lê os elementos e os atributos data-* do conteúdo que está na tela
    function carregar() {
        var carrossel = document.getElementById("price-carousel");

        slides = document.querySelectorAll(".price-slide");
        pontos = document.querySelectorAll(".ponto");
        proximaPagina = carrossel.dataset.proximaPagina || null;
        tempo = Number(carrossel.dataset.segundos || 10) * 1000;
        atual = 0;
        inicio = Date.now();
    }

    function mostrar(n) {
        slides[atual].classList.remove("active");
        if (pontos[atual]) pontos[atual].classList.remove("active");
        atual = n;
        slides[atual].classList.add("active");
        if (pontos[atual]) pontos[atual].classList.add("active");
    }

    function continuar() {
        mostrar((atual + 1) % slides.length);
        setTimeout(avancar, tempo);
    }

    // troca só o conteúdo, sem recarregar, para não sair da tela cheia
    function trocarConteudo(html, destino) {
        var nova = new DOMParser().parseFromString(html, "text/html");
        var seletores = [".painel", "#price-carousel", ".pontos"];

        var completa = seletores.every(function (s) {
            return nova.querySelector(s);
        });
        if (!completa) throw new Error("Página incompleta");

        seletores.forEach(function (s) {
            document.querySelector(s).replaceWith(nova.querySelector(s));
        });

        history.replaceState(null, "", destino);
        carregar();
        setTimeout(avancar, tempo);
    }

    function avancar() {
        var ultimo = atual === slides.length - 1;

        // busca preços novos ou o próximo departamento
        if (ultimo && (proximaPagina || Date.now() - inicio >= 30000)) {
            var destino = proximaPagina || window.location.href;

            fetch(destino, { cache: "no-store" })
                .then(function (r) {
                    if (!r.ok) throw new Error(r.status);
                    return r.text();
                })
                .then(function (html) {
                    trocarConteudo(html, destino);
                })
                .catch(continuar);
            return;
        }

        continuar();
    }

    function relogio() {
        document.getElementById("relogio").textContent =
            new Date().toLocaleString("pt-BR", {
                dateStyle: "short",
                timeStyle: "short",
            });
    }

    carregar();
    relogio();
    setInterval(relogio, 1000);
    setTimeout(avancar, tempo);
})();

// Modo TV: tela cheia igual à página de propagandas
(function () {
    const overlay = document.getElementById("fs-overlay");
    const hint = document.getElementById("fs-hint");
    if (!overlay || !hint) return;

    let timer;

    function mostrarDica() {
        clearTimeout(timer);
        hint.style.opacity = "1";
        timer = setTimeout(() => (hint.style.opacity = "0"), 5000);
    }

    function entrarTelaCheia() {
        if (document.fullscreenElement) return;

        const el = document.documentElement;
        const pedir = el.requestFullscreen || el.webkitRequestFullscreen;
        if (pedir) pedir.call(el);
    }

    overlay.addEventListener("click", entrarTelaCheia);
    document.addEventListener("keydown", entrarTelaCheia);

    document.addEventListener("fullscreenchange", () => {
        if (document.fullscreenElement) {
            clearTimeout(timer);
            hint.style.opacity = "0";
        } else {
            mostrarDica();
        }
    });

    mostrarDica();
})();