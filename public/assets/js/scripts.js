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

window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

});
