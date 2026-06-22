/* =========================================================
   Gestion "exercice résolu" + retour accueil
   100% côté navigateur (localStorage), aucun impact serveur/PHP.
   ========================================================= */
(function () {
    "use strict";

    function key(n) { return "exo-solved-" + n; }
    function isSolved(n) { return localStorage.getItem(key(n)) === "1"; }
    function setSolved(n, value) {
        if (value) {
            localStorage.setItem(key(n), "1");
        } else {
            localStorage.removeItem(key(n));
        }
    }

    /* Barre d'actions présente sur une page d'exercice */
    function initActions() {
        var box = document.querySelector(".exo-actions[data-exo]");
        if (!box) { return; }

        var n = box.getAttribute("data-exo");
        var btn = box.querySelector(".btn-resolu");
        if (!btn) { return; }

        function render() {
            var solved = isSolved(n);
            box.classList.toggle("est-resolu", solved);
            btn.textContent = solved ? "✓ Exercice résolu" : "Marquer comme résolu";
        }

        btn.addEventListener("click", function () {
            setSolved(n, !isSolved(n));
            render();
        });

        render();
    }

    /* Page d'accueil : marque les liens des exercices résolus */
    function initHome() {
        var links = document.querySelectorAll("navbar a, .navbar a");
        Array.prototype.forEach.call(links, function (a) {
            var href = a.getAttribute("href") || "";
            var match = href.match(/exercice(\d+)/);
            if (!match) { return; }

            if (isSolved(match[1])) {
                a.classList.add("lien-resolu");
                if (!a.querySelector(".badge-resolu")) {
                    var badge = document.createElement("span");
                    badge.className = "badge-resolu";
                    badge.textContent = "✓";
                    a.appendChild(badge);
                }
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        initActions();
        initHome();
    });
})();
