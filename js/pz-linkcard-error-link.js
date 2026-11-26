(() => {
    "use strict";

    window.addEventListener("click", event => {
        if (event.button !== 0 || !(event.target instanceof Element)) return;
        if (!event.target.closest(".lkc-http-error a.lkc-link")) return;
        event.preventDefault();
        event.stopImmediatePropagation();
    }, true);
})();
