(() => {
    "use strict";
    // Extend full-card links into the wrapper's border and padding only.
    document.addEventListener("click", event => {
        if (event.defaultPrevented || event.button !== 0 || !(event.target instanceof Element)) return;
        const container = event.target.closest(".linkcard");
        const wrap = event.target.closest(".lkc-external-wrap, .lkc-internal-wrap") || container?.querySelector(".lkc-external-wrap, .lkc-internal-wrap");
        if (!wrap || wrap.closest(".pz-settings-preview-window")) return;
        const rect = wrap.getBoundingClientRect();
        if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) return;
        if (event.target.closest('a, button, input, select, textarea, label, [role="button"], [contenteditable="true"]')) return;
        if (window.getSelection()?.toString()) return;
        const link = wrap.querySelector('a[data-pz-full-card-link="1"]');
        if (!link || link.closest(".lkc-external-wrap, .lkc-internal-wrap") !== wrap) return;
        event.preventDefault();
        link.dispatchEvent(new MouseEvent("click", {
            bubbles: true, cancelable: true, view: window,
            ctrlKey: event.ctrlKey, metaKey: event.metaKey,
            shiftKey: event.shiftKey, altKey: event.altKey,
            button: 0
        }));
    });
})();
