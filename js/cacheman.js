(function ($) {
    "use strict";
    $(function () {
        document.addEventListener('dblclick', event => {
            const example = event.target.closest?.('.pz-man-search-command-list dt code');
            const search = document.getElementById('pz-linkcard-search-search-input');
            if (!example || !search) return;
            event.preventDefault();
            search.value = example.textContent.trim();
            search.dispatchEvent(new Event('input', {bubbles: true}));
            search.dispatchEvent(new Event('change', {bubbles: true}));
            window.getSelection()?.removeAllRanges();
            search.focus();
            search.setSelectionRange(search.value.length, search.value.length);
        });
        const root = document.querySelector(".pz-card-list");
        if (!root) return;
        root.addEventListener("click", event => {
            const link = event.target.closest?.(".pz-card-list-result-filter");
            const search = document.getElementById("pz-linkcard-search-search-input");
            if (!link || !search?.form || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            search.value = link.dataset.resultQuery;
            search.dispatchEvent(new Event("input", { bubbles: true }));
            search.dispatchEvent(new Event("change", { bubbles: true }));
            search.form.requestSubmit();
        });
        const restoreCardRow = () => {
            if (!/^#pz-card-row-\d+$/.test(window.location.hash)) return;
            const row = document.getElementById(window.location.hash.slice(1));
            if (row && root.contains(row)) row.scrollIntoView({ block: "center" });
        };
        if (document.readyState === "complete") requestAnimationFrame(restoreCardRow);
        else window.addEventListener("load", () => requestAnimationFrame(restoreCardRow), { once: true });
        window.addEventListener("pageshow", event => {
            if (event.persisted) requestAnimationFrame(restoreCardRow);
        });
        const updateUrlTooltip = link => {
            if (link.scrollWidth > link.clientWidth) link.title = link.textContent;
            else link.removeAttribute("title");
        };
        const imageQueue = [];
        const queuedImages = new WeakSet();
        let activeImages = 0;
        const loadImages = () => {
            root.querySelectorAll('tr[data-pz-async-images="1"]').forEach(row => {
                if (!queuedImages.has(row)) {
                    queuedImages.add(row);
                    imageQueue.push(row);
                }
            });
            while (activeImages < 2 && imageQueue.length) {
                const row = imageQueue.shift();
                if (!row.isConnected) continue;
                activeImages++;
                (async () => {
                    try {
                        const response = await fetch(pzCardList.ajaxUrl, {
                            method: "POST", credentials: "same-origin",
                            body: new URLSearchParams({ action: "pz_lkc_cacheman_pending", nonce: pzCardList.pendingNonce, image_card_id: row.dataset.pzCardId })
                        });
                        const result = await response.json();
                        if (!response.ok || !result?.success || !row.isConnected) return;
                        if (result.data.thumbnail && !row.querySelector('.pz-card-list-thumbnail')) {
                            const cell = row.querySelector('td.column-id');
                            if (cell) {
                                const link = document.createElement('a');
                                link.className = 'pz-card-list-thumbnail';
                                link.href = result.data.thumbnail;
                                link.target = '_blank';
                                link.rel = 'noopener noreferrer';
                                const image = document.createElement('img');
                                image.src = result.data.thumbnail;
                                image.alt = '';
                                image.loading = 'lazy';
                                link.append(image);
                                cell.append(link);
                            }
                        }
                        const domain = row.querySelector('.pz-card-list-domain-line');
                        if (domain && result.data.favicon && !domain.querySelector('img')) {
                            const icon = document.createElement('img');
                            icon.className = 'pz-card-list-site-icon';
                            icon.src = result.data.favicon;
                            icon.alt = '';
                            icon.width = icon.height = 14;
                            icon.loading = 'lazy';
                            domain.prepend(icon);
                        }
                        row.removeAttribute('data-pz-async-images');
                    } catch (_) { /* Keep the list usable when image retrieval fails. */ }
                    finally { activeImages--; loadImages(); }
                })();
            }
        };
        const updateUrlTooltips = () => {
            root.querySelectorAll(".pz-card-list-url").forEach(updateUrlTooltip);
            loadImages();
        };
        ["pointerover", "focusin"].forEach(type => root.addEventListener(type, event => {
            const link = event.target instanceof Element ? event.target.closest(".pz-card-list-url") : null;
            if (link) updateUrlTooltip(link);
        }));
        window.addEventListener("resize", updateUrlTooltips);
        updateUrlTooltips();
        document.fonts?.ready.then(updateUrlTooltips);
        const pendingRows = new Map([...root.querySelectorAll("tr[data-pz-pending-id]")].map(row => [Number(row.dataset.pzPendingId), row]));
        const setRowActionsPending = (row, pending) => {
            row.querySelectorAll(".row-actions button").forEach(button => { button.disabled = pending; });
            row.querySelectorAll(".row-actions a").forEach(link => {
                if (pending) {
                    if (link.hasAttribute("href")) link.dataset.pzDisabledHref = link.getAttribute("href");
                    link.removeAttribute("href");
                    link.setAttribute("aria-disabled", "true");
                    link.setAttribute("tabindex", "-1");
                } else {
                    if (link.dataset.pzDisabledHref) link.setAttribute("href", link.dataset.pzDisabledHref);
                    delete link.dataset.pzDisabledHref;
                    link.removeAttribute("aria-disabled");
                    link.removeAttribute("tabindex");
                }
            });
        };
        pendingRows.forEach(row => setRowActionsPending(row, true));
        let pendingTimer = null;
        const pendingRequest = async params => {
            const response = await fetch(pzCardList.ajaxUrl, {
                method: "POST", credentials: "same-origin",
                headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
                body: new URLSearchParams({ action: "pz_lkc_cacheman_pending", nonce: pzCardList.pendingNonce, ...params })
            });
            const result = await response.json();
            if (!response.ok || !result?.success) throw new Error(pzCardList.queueFailed);
            return result.data;
        };
        const schedulePending = (delay = 2000) => {
            if (!pendingRows.size || pendingTimer !== null) return;
            pendingTimer = setTimeout(async () => {
                try {
                    const body = new URLSearchParams({ action: "pz_lkc_cacheman_pending", nonce: pzCardList.pendingNonce });
                    pendingRows.forEach((row, id) => body.append("card_ids[]", String(id)));
                    const response = await fetch(pzCardList.ajaxUrl, { method: "POST", credentials: "same-origin", body });
                    const result = await response.json();
                    if (response.ok && result?.success) {
                        const ready = result.data.ready_cards || [];
                        let documentCopy = null;
                        if (ready.length) {
                            const url = new URL(window.location.href);
                            url.searchParams.set("pz_refresh_ids", ready.map(card => Number(card.id)).join(","));
                            const page = await fetch(url, { credentials: "same-origin", cache: "no-store" });
                            if (!page.ok) throw new Error("Unable to refresh rows");
                            documentCopy = new DOMParser().parseFromString(await page.text(), "text/html");
                        }
                        ready.forEach(card => {
                            const row = pendingRows.get(Number(card.id));
                            if (!row) return;
                            const replacement = documentCopy.querySelector(`tr[data-pz-card-id="${Number(card.id)}"]`);
                            if (!replacement || replacement.hasAttribute("data-pz-pending-id")) return;
                            const checked = row.querySelector('input[type="checkbox"]')?.checked;
                            const focused = row.contains(document.activeElement);
                            const next = document.importNode(replacement, true);
                            const checkbox = next.querySelector('input[type="checkbox"]');
                            if (checkbox) checkbox.checked = !!checked;
                            row.replaceWith(next);
                            if (focused) checkbox?.focus({ preventScroll: true });
                            pendingRows.delete(Number(card.id));
                        });
                        updateUrlTooltips();
                        updateSelectedCount();
                    }
                } catch (error) { /* Keep the reservation and retry status checks. */ }
                pendingTimer = null;
                schedulePending();
            }, delay);
        };
        const queueRefresh = async button => {
            const id = Number(button.value);
            const row = button.closest("tr[data-pz-card-id]");
            if (!row || !Number.isInteger(id) || id <= 0 || pendingRows.has(id)) return;
            const title = row.querySelector(".pz-card-list-title-text");
            const previousTitle = title?.textContent;
            setRowActionsPending(row, true);
            row.dataset.pzPendingId = String(id);
            if (title) {
                title.textContent = pzCardList.retrieving;
                const spinner = document.createElement("span");
                spinner.className = "pz-man-pending-loader";
                spinner.setAttribute("aria-hidden", "true");
                window.setTimeout(() => {
                    if (title.isConnected && row.hasAttribute('data-pz-pending-id')) title.appendChild(spinner);
                }, 500);
            }
            try {
                const result = await pendingRequest({ queue_card_id: String(id) });
                if (Number(result.queued_id) !== id) throw new Error(pzCardList.queueFailed);
                pendingRows.set(id, row);
                schedulePending(0);
            } catch (error) {
                setRowActionsPending(row, false);
                delete row.dataset.pzPendingId;
                if (title) title.textContent = previousTitle;
                window.alert(pzCardList.queueFailed);
            }
        };
        schedulePending();
        const actionForm = document.getElementById("pz-linkcard-actions");
        const rowChecks = () => [...root.querySelectorAll('tbody input[name="card_ids[]"]')];
        const counters = [...root.querySelectorAll(".pz-card-list-selected-count")];
        const updateSelectedCount = () => {
            const count = rowChecks().filter(input => input.checked).length;
            const label = count === 1 ? pzCardList.selectedItem : pzCardList.selectedItems;
            counters.forEach(counter => { counter.textContent = count ? label.replace("%s", count.toLocaleString()) : ""; });
        };
        root.addEventListener("change", () => requestAnimationFrame(updateSelectedCount));
        root.addEventListener("click", () => requestAnimationFrame(updateSelectedCount));
        window.addEventListener("pageshow", updateSelectedCount);
        updateSelectedCount();
        // Share the saved position across pagination, sorting and filtering URLs.
        const scrollKey = "pz-card-list-scroll:" + location.pathname + ":pz-linkcard-cacheman";
        const listScroll = root.querySelector(".pz-card-list-scroll");
        const saveScroll = () => {
            try {
                sessionStorage.setItem(scrollKey, JSON.stringify({
                    x: scrollX, y: scrollY,
                    listX: listScroll?.scrollLeft || 0,
                    listY: listScroll?.scrollTop || 0
                }));
            } catch (error) { /* Storage may be unavailable. */ }
        };
        root.addEventListener("click", event => {
            const control = event.target instanceof Element ? event.target.closest("a[href], button, input[type=submit], input[type=button]") : null;
            if (control && event.button === 0 && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) saveScroll();
        }, true);
        window.addEventListener("pagehide", saveScroll);
        actionForm?.addEventListener("submit", event => {
            const name = event.submitter?.name;
            if (name === "single_renew") {
                event.preventDefault();
                queueRefresh(event.submitter);
                return;
            }
            if (name !== "single_delete") {
                const action = actionForm.elements.namedItem("bulk_action");
                const count = rowChecks().filter(input => input.checked).length;
                if (!action?.value || !count) {
                    event.preventDefault();
                    window.alert(pzCardList.emptyMessage);
                    if (!action?.value) action?.focus();
                    else rowChecks()[0]?.focus();
                    return;
                }
                if (count >= 11) {
                    if (!window.confirm(pzCardList.manyMessage)) event.preventDefault();
                    return;
                }
            }
            const deleting = name === "single_delete" || (name !== "single_renew" && actionForm.elements.namedItem("bulk_action")?.value === "delete");
            if (deleting && !window.confirm(actionForm.dataset.deleteConfirm)) event.preventDefault();
        });
        document.addEventListener("submit", event => { if (!event.defaultPrevented) saveScroll(); });
        const loader = document.getElementById("pz-overlay-proc");
        const showLoader = (delay = 500) => {
            root.setAttribute("aria-busy", "true");
            if (!loader) return;
            const menu = document.getElementById("adminmenuwrap");
            const bar = document.getElementById("pz-infobar") || document.getElementById("wpadminbar");
            loader.style.setProperty("--pz-overlay-top", Math.max(0, bar?.getBoundingClientRect().bottom || 0) + "px");
            loader.style.setProperty("--pz-overlay-left", (menu && getComputedStyle(menu).display !== "none" ? Math.max(0, menu.getBoundingClientRect().right) : 0) + "px");
            loader.style.setProperty("--pz-overlay-delay", delay + "ms");
            loader.classList.remove("hidden", "pz-overlay-proc-active");
            loader.style.display = "flex";
            // Install the animation before navigation can suspend JavaScript timers.
            void loader.offsetWidth;
            loader.classList.add("pz-overlay-proc-active");
        };
        document.addEventListener("submit", event => {
            if (event.defaultPrevented || !event.target.matches("#pz-linkcard-actions, .pz-card-list-form, #adv-settings")) return;
            showLoader();
        });
        root.addEventListener("click", event => {
            if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            const link = event.target instanceof Element ? event.target.closest("a[href]") : null;
            if (!link || link.dataset.noOverlay === "1" || link.hasAttribute("download") || (link.target && link.target !== "_self")) return;
            const href = link.getAttribute("href");
            if (!href || href.startsWith("#")) return;
            const destination = new URL(link.href, location.href);
            if (!["http:", "https:"].includes(destination.protocol)) return;
            if (destination.pathname === location.pathname && destination.search === location.search && destination.hash) return;
            showLoader();
        });
        // Count initial loading time from the start of navigation.
        if (document.readyState !== "complete") {
            showLoader(Math.max(0, 500 - performance.now()));
        }
        window.addEventListener("pageshow", () => {
            if (loader) {
                loader.classList.remove("pz-overlay-proc-active");
                loader.style.display = "none";
            }
            root.removeAttribute("aria-busy");
        });
        const alignOptionsPanel = () => {
            const panel = document.getElementById("screen-meta");
            const button = document.getElementById("show-settings-link");
            if (!panel || !button) return;
            const parent = panel.offsetParent || panel.parentElement;
            const right = parent.getBoundingClientRect().left + parent.clientLeft + parent.clientWidth - button.getBoundingClientRect().right;
            panel.style.setProperty("--pz-options-panel-right", `${right}px`);
        };
        $(document).on("screen:options:open", alignOptionsPanel);
        window.addEventListener("resize", alignOptionsPanel);
        // Core assumes the other tab is hidden. Close its content before switching.
        document.addEventListener("click", event => {
            const button = event.target instanceof Element ? event.target.closest("#screen-meta-links .show-settings") : null;
            if (!button) return;
            const selectedId = button.getAttribute("aria-controls");
            document.querySelectorAll("#screen-meta-links .show-settings").forEach(other => {
                if (other === button) return;
                const panel = document.getElementById(other.getAttribute("aria-controls"));
                if (!panel || panel.id === selectedId) return;
                $(panel).stop(true, true).hide().addClass("hidden");
                other.classList.remove("screen-meta-active");
                other.setAttribute("aria-expanded", "false");
            });
            const container = document.getElementById("screen-meta");
            if (container) {
                // Fix geometry before core measures the content for slideDown().
                container.dataset.pzPanel = selectedId === "screen-options-wrap" ? "options" : "help";
                if (selectedId === "screen-options-wrap") alignOptionsPanel();
            }
        }, true);
        // Header IDs are prefixed to avoid WordPress editor CSS such as #excerpt.
        if (window.columns?.useCheckboxesForHidden) window.columns.useCheckboxesForHidden();
        const pageInput = document.getElementById("pz_linkcard_cards_per_page");
        if (pageInput) {
            const select = document.createElement("select");
            select.id = pageInput.id;
            select.name = pageInput.name;
            (pzCardList.pageChoices || [10, 20, 50, 100]).forEach(value => {
                const option = new Option(String(value), String(value));
                option.selected = String(value) === pageInput.value;
                select.add(option);
            });
            pageInput.replaceWith(select);
            const apply = select.form?.querySelector(".submit");
            if (apply) select.after(apply);
        }
        const options = document.getElementById("adv-settings");
        if (options) {
            const labels = [...options.querySelectorAll("label")].filter(label => label.querySelector(".hide-column-tog"));
            const grid = document.createElement("div");
            grid.className = "pz-card-option-grid";
            const defaults = new Set(["id", "excerpt", "domain", "sns", "regist_time", "update_time", "use_post_id1", "click_count", "update_result"]);
            labels.forEach(label => {
                const column = label.querySelector("input").value;
                label.classList.add(defaults.has(column) ? "pz-card-option-default" : "pz-card-option-optional");
                if (["sns_nexttime", "alive_nexttime"].includes(column)) label.classList.add("pz-card-option-next");
            });
            if (labels.length) {
                labels[0].before(grid);
                labels.forEach(label => grid.appendChild(label));
            }
        }
        const closePanel = () => {
            document.querySelectorAll("#screen-meta-links .show-settings[aria-expanded='true']").forEach(button => button.click());
        };
        const search = document.getElementById("pz-linkcard-search-search-input");
        const focusSearch = () => { search?.focus(); search?.select(); };
        const pageFocusKey = "pz-card-list-page-focus:" + location.pathname;
        window.addEventListener("pageshow", () => {
            let pending;
            try {
                pending = JSON.parse(sessionStorage.getItem(pageFocusKey));
                sessionStorage.removeItem(pageFocusKey);
            } catch (error) { return; }
            if (!pending || pending.url !== location.href || !Number.isInteger(pending.index) || pending.index < 0) return;
            requestAnimationFrame(() => {
                const checks = [...root.querySelectorAll('.wp-list-table thead input[type="checkbox"], .wp-list-table tbody input[type="checkbox"]')]
                    .filter(input => !input.disabled && input.getClientRects().length);
                checks[Math.min(pending.index, checks.length - 1)]?.focus();
            });
        });
        const filterFocusKey = "pz-card-list-filter-focus:" + location.pathname;
        try {
            const pendingUrl = sessionStorage.getItem(filterFocusKey);
            sessionStorage.removeItem(filterFocusKey);
            if (pendingUrl === location.href) {
                root.querySelector('.subsubsub a[aria-current="page"], .subsubsub a.current')?.focus();
            }
        } catch (error) { /* Filtering remains available without session storage. */ }
        root.addEventListener("keydown", event => {
            if (event.defaultPrevented || event.isComposing || event.key !== "Enter" || event.ctrlKey || event.metaKey || event.altKey || event.shiftKey) return;
            const link = event.target;
            if (!(link instanceof Element) || !link.matches(".subsubsub a[href]")) return;
            try {
                sessionStorage.setItem(filterFocusKey, link.href);
            } catch (error) { /* Keep the native link navigation. */ }
        });
        let filterTabEntry = false;
        document.addEventListener("keydown", event => {
            filterTabEntry = event.key === "Tab";
        }, true);
        document.addEventListener("pointerdown", () => { filterTabEntry = false; }, true);
        root.addEventListener("focusin", event => {
            if (!filterTabEntry || !event.target.matches(".subsubsub a[href]")) return;
            if (event.relatedTarget instanceof Element && event.relatedTarget.matches(".subsubsub a[href]") && root.contains(event.relatedTarget)) return;
            const selected = root.querySelector('.subsubsub a[aria-current="page"], .subsubsub a.current');
            if (selected && selected !== event.target) selected.focus();
        });
        root.addEventListener("keydown", event => {
            if (event.defaultPrevented || event.isComposing || event.ctrlKey || event.metaKey || event.altKey) return;
            const links = [...root.querySelectorAll(".subsubsub a[href]")]
                .filter(link => link.getClientRects().length > 0);
            const index = links.indexOf(event.target);
            if (index < 0) return;
            if (!event.shiftKey && ["ArrowLeft", "ArrowRight"].includes(event.key)) {
                event.preventDefault();
                links[(index + (event.key === "ArrowRight" ? 1 : -1) + links.length) % links.length].focus();
            } else if (event.key === "Tab") {
                if (!event.shiftKey) {
                    if (search) { event.preventDefault(); search.focus(); }
                    return;
                }
                const focusable = [...document.querySelectorAll('a[href], button, input, select, textarea, [tabindex]')]
                    .filter(element => element.tabIndex >= 0 && !element.matches(':disabled, [inert], [inert] *') && element.getClientRects().length > 0);
                const previous = focusable[focusable.indexOf(links[0]) - 1];
                if (previous) { event.preventDefault(); previous.focus(); }
            }
        });
        document.addEventListener("keydown", event => {
            const target = event.target;
            const editing = target instanceof Element && (target.matches("input, textarea, select") || target.isContentEditable);
            const modifier = event.ctrlKey || event.metaKey;
            if (!event.isComposing && event.ctrlKey && !event.altKey && !event.metaKey && !event.shiftKey && event.key.toLowerCase() === "g") {
                const pageInput = [...root.querySelectorAll('.tablenav .current-page')]
                    .find(input => !input.disabled && input.getClientRects().length);
                if (!pageInput) return;
                event.preventDefault();
                pageInput.scrollIntoView({ block: 'center', inline: 'nearest' });
                pageInput.focus({ preventScroll: true });
                pageInput.select();
            } else if (event.key === "Escape") {
                closePanel();
            } else if (event.key === "F1" || event.key === "F2") {
                event.preventDefault();
                const button = document.getElementById(event.key === "F1" ? "contextual-help-link" : "show-settings-link");
                if (button) {
                    const rect = button.getBoundingClientRect();
                    const bar = document.getElementById("pz-infobar") || document.getElementById("wpadminbar");
                    const visibleTop = Math.max(0, bar?.getBoundingClientRect().bottom || 0);
                    if (rect.top < visibleTop || rect.bottom > window.innerHeight) {
                        window.scrollBy({ top: rect.top - visibleTop - 8, behavior: "instant" });
                    }
                    button.click();
                }
            } else if (event.key === "F3" || (modifier && event.key.toLowerCase() === "f") || (event.altKey && event.key.toLowerCase() === "q")) {
                event.preventDefault();
                if (event.key === "F3" && search?.value.trim()) search.form.requestSubmit();
                else focusSearch();
            } else if (event.key === "F4") {
                // Navigation and the expanding frame are shared with Settings.
            } else if (modifier && event.key === ";" && target === search) {
                event.preventDefault();
                search.setRangeText(pzCardList.today, search.selectionStart, search.selectionEnd, "end");
                search.dispatchEvent(new Event("input", { bubbles: true }));
            } else if (modifier && event.key.toLowerCase() === "a" && !editing) {
                event.preventDefault();
                const checkbox = root.querySelector("thead .check-column input");
                if (checkbox && !checkbox.checked) checkbox.click();
            } else if (modifier && (!editing || target.matches('.wp-list-table input[type="checkbox"]')) && ["ArrowLeft", "ArrowRight"].includes(event.key)) {
                const link = root.querySelector(`.tablenav.top a.${event.key === "ArrowLeft" ? "prev-page" : "next-page"}`);
                if (link) {
                    event.preventDefault();
                    if (target.matches('.wp-list-table input[type="checkbox"]')) {
                        const checks = [...root.querySelectorAll('.wp-list-table thead input[type="checkbox"], .wp-list-table tbody input[type="checkbox"]')]
                            .filter(input => !input.disabled && input.getClientRects().length);
                        try {
                            sessionStorage.setItem(pageFocusKey, JSON.stringify({ url: link.href, index: checks.indexOf(target) }));
                        } catch (error) { /* Keep pagination available without session storage. */ }
                    }
                    window.location.href = link.href;
                }
            }
        });
        document.addEventListener("keydown", event => {
            if (event.defaultPrevented || event.isComposing || event.ctrlKey || event.metaKey || event.altKey || event.shiftKey) return;
            const active = document.activeElement;
            const onCheckbox = active?.matches('.pz-card-list input[type="checkbox"]');
            if (onCheckbox && event.key === "ContextMenu") {
                const bulk = document.getElementById("pz-linkcard-bulk");
                if (bulk) { event.preventDefault(); bulk.focus(); try { bulk.showPicker?.(); } catch (error) { /* Focus remains on the selector. */ } }
                return;
            }
            const keys = onCheckbox ? ["ArrowUp", "ArrowDown", "Home", "End", "PageUp", "PageDown"] : ["Home", "End", "PageUp", "PageDown"];
            if (!keys.includes(event.key) || (!onCheckbox && active !== document.body && active !== document.documentElement)) return;
            const checks = [...root.querySelectorAll('.wp-list-table thead input[type="checkbox"], .wp-list-table tbody input[type="checkbox"]')].filter(input => !input.disabled && input.getClientRects().length);
            const index = Math.max(0, checks.indexOf(active));
            const next = event.key === "Home" ? checks[0] : event.key === "End" ? checks.at(-1)
                : checks[Math.max(0, Math.min(checks.length - 1, index + ({ ArrowUp: -1, ArrowDown: 1, PageUp: -10, PageDown: onCheckbox ? 10 : 11 })[event.key]))];
            if (next) {
                event.preventDefault();
                next.focus({ preventScroll: true });
                const rect = (next.closest("tr") || next).getBoundingClientRect();
                const visibleTop = Math.max(0, ...["wpadminbar", "pz-infobar"].map(id => {
                    const bar = document.getElementById(id);
                    return bar && bar.getClientRects().length ? bar.getBoundingClientRect().bottom : 0;
                })) + 8;
                if (rect.top < visibleTop) {
                    window.scrollBy({ top: rect.top - visibleTop, behavior: "instant" });
                } else if (rect.bottom > window.innerHeight - 8) {
                    window.scrollBy({ top: Math.min(rect.bottom - window.innerHeight + 8, rect.top - visibleTop), behavior: "instant" });
                }
            }
        });
    });
})(jQuery);
