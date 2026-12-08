(() => {
    "use strict";
    const alignPanels = () => {
        if (!document.body) return;
        const bar = document.getElementById("pz-infobar");
        const adminBar = document.getElementById("wpadminbar");
        const top = Math.max(0, bar?.getBoundingClientRect().bottom || 0, adminBar?.getBoundingClientRect().bottom || 0);
        const content = document.getElementById("wpcontent");
        const viewportWidth = document.documentElement.clientWidth;
        const right = window.innerWidth <= 782 ? 10 : 20;
        const availableRight = viewportWidth - right;
        document.body.style.setProperty("--pz-screen-panels-top", `${top}px`);
        if (bar) document.body.style.setProperty("--pz-infobar-height", `${bar.getBoundingClientRect().height}px`);
        if (document.body.classList.contains("tools_page_pz-linkcard-cacheman") || document.body.classList.contains("settings_page_pz-linkcard-settings")) {
            const documentTop = bar ? (parseFloat(window.getComputedStyle(bar).top) || 0) + bar.getBoundingClientRect().height : top;
            const anchors = [[document.getElementById("screen-meta-links"), 0], [document.getElementById("screen-meta"), 28], [document.querySelector(".pz-settings > .pz-settings-screen-tabs"), 0]];
            for (const [element, offset] of anchors) {
                const parent = element?.offsetParent;
                if (!element || !parent) continue;
                const parentTop = parent.getBoundingClientRect().top + window.scrollY + parent.clientTop;
                const parentRight = parent.getBoundingClientRect().left + parent.clientLeft + parent.clientWidth;
                element.style.setProperty("--pz-screen-panel-document-top", `${documentTop + offset - parentTop}px`);
                element.style.setProperty("--pz-screen-panel-document-right", `${parentRight - availableRight}px`);
            }
        }
        document.body.style.setProperty("--pz-screen-panels-width", `${Math.max(1, availableRight - (content?.getBoundingClientRect().left || 0) - right)}px`);
        const optionsButton = document.getElementById("show-settings-link");
        const panel = document.getElementById("screen-meta");
        if (optionsButton && panel) {
            const parent = panel.offsetParent;
            const rightEdge = parent ? parent.getBoundingClientRect().left + parent.clientLeft + parent.clientWidth : viewportWidth;
            panel.style.setProperty("--pz-options-panel-right", `${rightEdge - optionsButton.getBoundingClientRect().right}px`);
        }
    };
    const observeBar = () => {
        const bar = document.getElementById("pz-infobar");
        if (bar && typeof ResizeObserver !== "undefined") new ResizeObserver(alignPanels).observe(bar);
        if (bar && typeof MutationObserver !== "undefined") new MutationObserver(alignPanels).observe(bar, { attributes: true, attributeFilter: ["style"] });
    };
    const observePreview = () => {
        const preview = document.querySelector('.pz-settings-preview-window');
        if (!preview) return;
        if (typeof ResizeObserver !== "undefined") new ResizeObserver(alignPanels).observe(preview);
        if (typeof MutationObserver !== "undefined") new MutationObserver(alignPanels).observe(preview, { attributes: true, attributeFilter: ["class", "style"] });
    };
    const initPanelWindows = () => {
        if (document.body.classList.contains('settings_page_pz-linkcard-settings')) {
            const raiseWindow = event => {
                if (!(event.target instanceof Element)) return;
                const preview = document.querySelector('.pz-settings-preview-window');
                const tabs = document.querySelector('.pz-settings-screen-tabs');
                if (!preview || !tabs) return;
                if (event.target.closest('.pz-settings-preview-window')) {
                    const docked = preview.classList.contains('pz-settings-preview-docked');
                    preview.style.zIndex = docked ? '10010' : '10020';
                    tabs.style.zIndex = docked ? '10020' : '10010';
                } else if (event.target.closest('.pz-settings-screen-tabs')) {
                    tabs.style.zIndex = '10020';
                    preview.style.zIndex = '10010';
                }
            };
            window.addEventListener('pointerdown', raiseWindow, true);
            window.addEventListener('click', raiseWindow, true);
            document.addEventListener('focusin', raiseWindow);
        }
        const labels = window.pzLinkCardScreenPanels || { close: "Close", options: "Screen Options", help: "Help" };
        const toggleSelector = '#show-settings-link, #contextual-help-link, #pz-settings-screen-options-toggle, .pz-settings-screen-tabs .pz-page-help-toggle';
        const openToggle = () => Array.from(document.querySelectorAll(toggleSelector)).find(toggle => toggle.getAttribute('aria-expanded') === 'true');
        const panelFor = toggle => {
            const panel = document.getElementById(toggle.getAttribute('aria-controls'));
            return panel?.closest('#screen-meta') || panel;
        };
        const resetPosition = panel => {
            if (!panel) return;
            ['left', 'right', 'top'].forEach(property => panel.style.removeProperty(property));
        };
        window.addEventListener('keydown', event => {
            if (event.ctrlKey || event.altKey || event.metaKey || event.shiftKey || event.isComposing) return;
            if (event.key !== 'F1' && event.key !== 'F2') return;
            const selector = event.key === 'F1'
                ? '#contextual-help-link, .pz-settings-screen-tabs .pz-page-help-toggle'
                : '#show-settings-link, #pz-settings-screen-options-toggle';
            const toggle = document.querySelector(selector);
            if (!toggle || toggle.getAttribute('aria-expanded') === 'true') return;
            resetPosition(panelFor(toggle));
            alignPanels();
        }, true);
        window.addEventListener('click', event => {
            const toggle = event.target instanceof Element ? event.target.closest(toggleSelector) : null;
            if (!toggle) return;
            const active = openToggle();
            if (active && active !== toggle) active.click();
            if (!active || active !== toggle) resetPosition(panelFor(toggle));
            const title = panelFor(toggle)?.querySelector('.pz-screen-panel-caption');
            if (title) title.textContent = toggle.id === 'show-settings-link' || toggle.id === 'pz-settings-screen-options-toggle' ? labels.options : labels.help;
        }, true);
        for (const panel of document.querySelectorAll('#screen-meta, #pz-settings-screen-options-panel, #pz-settings-help-panel')) {
            const handle = document.createElement('div');
            handle.className = 'pz-screen-panel-handle';
            const caption = document.createElement('span');
            caption.className = 'pz-screen-panel-caption';
            caption.textContent = panel.id === 'pz-settings-help-panel' ? labels.help : labels.options;
            const close = document.createElement('button');
            close.type = 'button';
            close.className = 'pz-screen-panel-close';
            close.textContent = '\u00d7';
            close.setAttribute('aria-label', labels.close);
            close.title = labels.close;
            close.addEventListener('click', event => {
                event.preventDefault();
                event.stopPropagation();
                const active = openToggle();
                active?.click();
                active?.focus();
            });
            handle.append(caption, close);
            panel.prepend(handle);
            let drag = null;
            handle.addEventListener('pointerdown', event => {
                if (event.button !== 0 || event.target.closest('button')) return;
                const rect = panel.getBoundingClientRect();
                drag = { id: event.pointerId, x: event.clientX, y: event.clientY, left: panel.offsetLeft, top: panel.offsetTop, rect };
                panel.classList.add('pz-screen-panel-dragging');
                handle.setPointerCapture(event.pointerId);
                event.preventDefault();
            });
            handle.addEventListener('pointermove', event => {
                if (!drag || drag.id !== event.pointerId) return;
                const infobar = document.getElementById('pz-infobar');
                const menu = document.getElementById('adminmenuwrap');
                const menuStyle = menu ? window.getComputedStyle(menu) : null;
                const minLeft = menu && menuStyle.display !== 'none' && menuStyle.visibility !== 'hidden' ? Math.max(0, menu.getBoundingClientRect().right) : 0;
                const minTop = Math.max(0, infobar?.getBoundingClientRect().bottom || 0);
                const maxLeft = Math.max(minLeft, document.documentElement.clientWidth - drag.rect.width);
                const maxTop = Math.max(minTop, window.innerHeight - handle.offsetHeight);
                const left = Math.max(minLeft, Math.min(maxLeft, drag.rect.left + event.clientX - drag.x));
                const top = Math.max(minTop, Math.min(maxTop, drag.rect.top + event.clientY - drag.y));
                panel.style.right = 'auto';
                panel.style.left = `${drag.left + left - drag.rect.left}px`;
                panel.style.top = `${drag.top + top - drag.rect.top}px`;
            });
            for (const type of ['pointerup', 'pointercancel', 'lostpointercapture']) handle.addEventListener(type, () => {
                drag = null;
                panel.classList.remove('pz-screen-panel-dragging');
            });
        }
    };
    if (document.readyState === "loading") {
        // Resolve the absolute-positioned tabs as soon as the parser inserts them,
        // before the first paint, rather than waiting for the footer scripts.
        const parserObserver = typeof MutationObserver !== "undefined" ? new MutationObserver(alignPanels) : null;
        parserObserver?.observe(document.documentElement, { childList: true, subtree: true });
        document.addEventListener("DOMContentLoaded", () => {
            parserObserver?.disconnect();
            alignPanels();
            observeBar();
            observePreview();
            initPanelWindows();
        }, { once: true });
        alignPanels();
    } else {
        alignPanels();
        observeBar();
        observePreview();
        initPanelWindows();
    }
    window.addEventListener("pz-linkcard-preview-layout", alignPanels);
    window.addEventListener("resize", alignPanels);
    window.addEventListener("scroll", alignPanels, { passive: true });
    window.addEventListener("load", () => requestAnimationFrame(alignPanels), { once: true });
})();
