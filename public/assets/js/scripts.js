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

(function () {
    var carrossel = document.getElementById("price-carousel");
    var slides = document.querySelectorAll(".price-slide");
    var pontos = document.querySelectorAll(".ponto");

    // valores enviados pela view através de atributos data-*
    var proximaPagina = carrossel.dataset.proximaPagina || null;
    var tempo = Number(carrossel.dataset.segundos || 10) * 1000;

    var atual = 0;
    var inicio = Date.now();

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

    function avancar() {
        var ultimo = atual === slides.length - 1;

        // recarrega para buscar preços novos, só se o servidor responder
        if (ultimo && (proximaPagina || Date.now() - inicio >= 30000)) {
            var destino = proximaPagina || window.location.href;

            fetch(destino, {
                cache: "no-store",
            })
                .then(function (r) {
                    if (!r.ok) throw new Error(r.status);
                    window.location.replace(destino);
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

    relogio();
    setInterval(relogio, 1000);
    setTimeout(avancar, tempo);
})();

/*--------------------------------------------------------------
# Login Page Form
--------------------------------------------------------------*/
const toggle = document.getElementById("togglePassword");

if (toggle) {
    // aria-controls lista os campos de senha afetados pelo botão
    const inputs = toggle
        .getAttribute("aria-controls")
        .split(" ")
        .map((id) => document.getElementById(id));

    toggle.addEventListener("click", function () {
        const show = inputs[0].type === "password";
        inputs.forEach((input) => (input.type = show ? "text" : "password"));
        this.textContent = show ? "Ocultar" : "Mostrar";
    });
}