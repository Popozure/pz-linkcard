/* Pz-LinkCard frontend context menu for administrators. */

(() => {
    const config = window.pz_lkc_quickmenu;
    if (!config?.ajax_url || !config?.nonce) return;

    const labels = {
        copyTitle: "Copy title",
        copyExcerpt: "Copy excerpt",
        copyLink: "Copy link address",
        edit: "Edit",
        refreshContent: "Refresh post content",
        refreshThumbnail: "Refresh thumbnail image",
        properties: "Properties",
        propertiesTitle: "Link card properties",
        cardId: "Card ID",
        title: "Title",
        url: "URL",
        siteName: "Site name",
        domain: "Domain",
        registered: "Registration date",
        updated: "Update date",
        postId: "Current post ID",
        close: "Close",
        loading: "Loading...",
        propertiesFailed: "Failed to load card properties.",
        cacheManager: "Pz-LinkCard Manager",
        cardSettings: "Pz-LinkCard Settings",
        reload: "Reload page",
        refreshing: "Retrieving...",
        failed: "Failed to retrieve the post content.",
        ...(config.labels || {}),
    };

    let menu = null;
    let activeCard = null;

    function ensureStyle() {
        if (document.getElementById("pz-lkc-quickmenu-style")) return;

        const style = document.createElement("style");
        style.id = "pz-lkc-quickmenu-style";
        style.textContent = `
            #pz-lkc-properties { position: fixed; inset: auto; left: 50%; top: 50%; transform: translate(-50%, -50%); margin: 0; z-index: 99999; width: min(560px, calc(100vw - 24px)); max-width: none; max-height: calc(100vh - 24px); box-sizing: border-box; padding: 0; overflow: hidden; border: 1px solid #9ca3af; border-radius: 8px; background: #fff; color: #1d2327; box-shadow: 0 8px 24px rgba(0,0,0,.22); font: 18px/1.6 sans-serif; }
            #pz-lkc-properties[open] { display: flex; flex-direction: column; }
            #pz-lkc-properties .pz-properties-handle { display: flex; flex: 0 0 auto; align-items: center; justify-content: space-between; gap: 12px; padding: 8px 12px; background: #f0f0f1; border-bottom: 1px solid #ccd0d4; cursor: move; touch-action: none; user-select: none; }
            #pz-lkc-properties h2 { margin: 0; font-size: 18px; line-height: 1.5; }
            #pz-lkc-properties .pz-properties-content { padding: 20px; overflow: auto; min-height: 0; }
            #pz-lkc-properties dl { display: grid; grid-template-columns: 110px minmax(0,1fr); gap: 8px 16px; margin: 0; }
            #pz-lkc-properties dt { font-weight: bold; }
            #pz-lkc-properties .pz-properties-separator { grid-column: 1 / -1; height: 0; margin: 4px 0; border: 0; border-top: 1px solid #dcdcde; }
            #pz-lkc-properties dd { margin: 0; white-space: pre-wrap; overflow-wrap: anywhere; }
            #pz-lkc-properties button { padding: 6px 20px; cursor: pointer; font: inherit; }
            #pz-lkc-properties a { color: #2271b1; text-decoration: underline; }
            #pz-lkc-properties .pz-monospace, #pz-lkc-properties .pz-monospace a { font-family: Consolas, 'Yu Gothic', 'Osaka-Mono', 'Noto Sans JP', Menlo, 'Courier New', monospace; }
            #pz-lkc-properties .pz-properties-url { white-space: normal; word-break: break-all; overflow-wrap: anywhere; }
            #pz-lkc-properties .pz-properties-footer button { border-radius: 6px; }
            #pz-lkc-properties .pz-properties-x { padding: 0; width: 28px; height: 28px; border: 0; background: transparent; color: inherit; font: 24px/1 sans-serif; }
            #pz-lkc-properties .pz-properties-footer { display: flex; flex: 0 0 auto; justify-content: flex-end; padding: 0 20px 16px; }
            .pz-lkc-quickmenu {
                position: fixed;
                z-index: 100000;
                min-width: 184px;
                padding: 6px 0;
                margin: 0;
                border: 1px solid #ccd0d4;
                border-radius: 8px;
                background: #fff;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.18);
                color: #1d2327;
                font: 13px/1.4 -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                list-style: none;
                opacity: 0;
                transform: translateY(-2px);
                transition: opacity 0.16s ease, transform 0.16s ease;
            }
            .pz-lkc-quickmenu.pz-lkc-quickmenu-open {
                opacity: 1;
                transform: translateY(0);
            }
            .pz-lkc-quickmenu button,
            .pz-lkc-quickmenu a {
                display: flex;
                align-items: center;
                gap: 8px;
                width: 100%;
                box-sizing: border-box;
                min-height: 32px;
                padding: 6px 14px;
                border: 0;
                background: transparent;
                color: inherit;
                cursor: pointer;
                font: inherit;
                text-align: left;
                text-decoration: none;
                white-space: nowrap;
            }
            .pz-lkc-quickmenu button .dashicons,
            .pz-lkc-quickmenu a .dashicons {
                flex: 0 0 20px;
                width: 20px;
                height: 20px;
                font-size: 18px;
                line-height: 20px;
                color: #2271b1;
            }
            .pz-lkc-quickmenu-icon-space {
                flex: 0 0 20px;
                width: 20px;
                height: 20px;
            }
            .pz-lkc-quickmenu button:hover,
            .pz-lkc-quickmenu button:focus,
            .pz-lkc-quickmenu a:hover,
            .pz-lkc-quickmenu a:focus {
                background: #f0f0f1;
                outline: none;
                color: inherit;
            }
            .pz-lkc-quickmenu button:disabled {
                color: #8c8f94;
                cursor: default;
            }
            .pz-lkc-quickmenu-logo {
                display: flex;
                justify-content: flex-end;
                align-items: center;
                min-height: 22px;
                margin-bottom: -6px;
                padding: 2px 4px 6px;
                border-top: 1px solid #b8dce7;
                border-radius: 0 0 4px 4px;
                background: linear-gradient(45deg, #def, #fff, #46f);
                user-select: none;
                cursor: default;
            }
            .pz-lkc-quickmenu-logo img {
                display: block;
                width: auto;
                max-width: 112px;
                height: 18px;
            }
            .pz-lkc-quickmenu hr {
                height: 1px;
                margin: 5px 0;
                border: 0;
                background: #dcdcde;
            }
        `;
        document.head.appendChild(style);
    }

    function closeMenu() {
        menu?.remove();
        menu = null;
        activeCard = null;
    }

    function placeMenu(x, y) {
        if (!menu) return;

        menu.style.left = "0px";
        menu.style.top = "0px";
        const rect = menu.getBoundingClientRect();
        const left = Math.min(x, window.innerWidth - rect.width - 8);
        const top = Math.min(y, window.innerHeight - rect.height - 8);
        menu.style.left = `${Math.max(8, left)}px`;
        menu.style.top = `${Math.max(8, top)}px`;
    }

    function makeButton(text, callback, iconClass = "", iconStyle = "") {
        const item = document.createElement("li");
        const button = document.createElement("button");
        button.type = "button";
        const icon = document.createElement("span");
        icon.className = iconClass ? `dashicons ${iconClass}` : "pz-lkc-quickmenu-icon-space";
        if (iconStyle) icon.setAttribute("style", iconStyle);
        icon.setAttribute("aria-hidden", "true");
        button.appendChild(icon);
        button.appendChild(document.createTextNode(text));
        button.addEventListener("click", callback);
        item.appendChild(button);
        return item;
    }

    function makeLink(text, href, iconClass = "") {
        const item = document.createElement("li");
        const link = document.createElement("a");
        link.href = href;
        link.target = "_self";
        const icon = document.createElement("span");
        icon.className = iconClass ? `dashicons ${iconClass}` : "pz-lkc-quickmenu-icon-space";
        icon.setAttribute("aria-hidden", "true");
        link.appendChild(icon);
        link.appendChild(document.createTextNode(text));
        link.addEventListener("click", closeMenu);
        item.appendChild(link);
        return item;
    }

    function makeSeparator() {
        const item = document.createElement("li");
        item.setAttribute("role", "separator");
        item.appendChild(document.createElement("hr"));
        return item;
    }

    function makeLogo() {
        const item = document.createElement("li");
        item.className = "pz-lkc-quickmenu-logo";
        item.setAttribute("role", "presentation");
        if (config.logo_url) {
            const image = document.createElement("img");
            image.src = config.logo_url;
            image.alt = "Pz-LinkCard";
            item.appendChild(image);
        }
        return item;
    }

    function findCardLink(card) {
        return card.querySelector("a.lkc-link[href]");
    }

    function fallbackCopyText(text) {
        const input = document.createElement("input");
        input.type = "text";
        input.value = text;
        input.style.position = "fixed";
        input.style.left = "-9999px";
        document.body.appendChild(input);
        input.select();

        try {
            document.execCommand("copy");
        } finally {
            input.remove();
        }
    }

    function copyText(text) {
        if (!text) return;

        if (navigator.clipboard?.writeText) {
            navigator.clipboard.writeText(text).catch(() => fallbackCopyText(text));
            return;
        }

        fallbackCopyText(text);
    }

    function copyTitle() {
        const title = activeCard?.querySelector(".lkc-title")?.textContent?.trim();
        closeMenu();
        copyText(title);
    }

    function copyExcerpt() {
        const excerpt = activeCard?.querySelector(".lkc-excerpt")?.textContent?.trim();
        closeMenu();
        copyText(excerpt);
    }

    function copyLinkAddress() {
        const link = activeCard ? findCardLink(activeCard) : null;
        const href = link?.href;
        closeMenu();
        copyText(href);
    }

    function replaceCards(cardId, html) {
        const template = document.createElement("template");
        template.innerHTML = html.trim();
        const newCard = template.content.firstElementChild;
        if (!newCard) throw new Error(labels.failed);

        document.querySelectorAll(`.linkcard[data-lkc-id="${cardId}"]`).forEach((card) => {
            if (!card.isConnected) return;
            // Replace the timing wrapper as well, so elapsed labels never accumulate.
            let target = card;
            let timed = target.closest(".pz-linkcard-timed");
            while (timed) {
                target = timed;
                timed = target.parentElement?.closest(".pz-linkcard-timed");
            }
            target.replaceWith(newCard.cloneNode(true));
        });
    }

    function refreshCard(button, action) {
        if (!activeCard) return;

        const card = activeCard;
        const cardId = card.dataset.lkcId;
        if (!cardId) return;

        button.disabled = true;
        button.textContent = labels.refreshing;

        fetch(config.ajax_url, {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
                action,
                nonce: config.nonce,
                card_id: cardId,
            }),
        })
            .then((response) => response.json())
            .then((data) => {
                if (!data?.success || !data.data?.html) throw new Error(data?.data || labels.failed);
                replaceCards(data.data.card_id || cardId, data.data.html);
                closeMenu();
            })
            .catch((err) => {
                console.error("Pz-LinkCard refresh error:", err);
                button.disabled = false;
                button.textContent = labels.failed;
                setTimeout(() => {
                    if (button.isConnected) button.textContent = button.dataset.label || "";
                }, 1600);
            });
    }

    function submitToManager(fields) {
        if (!config.edit_url || !config.edit_nonce) return;

        const form = document.createElement("form");
        form.method = "POST";
        form.action = config.edit_url;
        form.style.display = "none";
        Object.entries({ _wpnonce: config.edit_nonce, ...fields }).forEach(([name, value]) => {
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = name;
            input.value = value;
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
        form.remove();
    }

    function getCardReturnUrl(card = activeCard) {
        const cardId = card?.dataset.lkcId;
        const returnUrl = new URL(window.location.href);
        if (card) {
            const occurrences = Array.from(document.querySelectorAll(`.linkcard[data-lkc-id="${cardId}"]`));
            const index = occurrences.indexOf(card);
            returnUrl.hash = index > 0 ? `pz-lkc-${cardId}-instance-${index + 1}` : `pz-lkc-${cardId}`;
        }
        return returnUrl.toString();
    }

    function editCard() {
        const cardId = activeCard?.dataset.lkcId;
        const returnUrl = getCardReturnUrl();
        closeMenu();
        if (!cardId) return;

		const editUrl = new URL(config.edit_url, window.location.href);
		editUrl.searchParams.set("action", "edit");
		editUrl.searchParams.set("cache_id", cardId);
		editUrl.searchParams.set("return_url", returnUrl);
		window.location.assign(editUrl.toString());
    }

    async function showProperties() {
        const card = activeCard;
        const returnUrl = getCardReturnUrl(card);
        const cardId = card?.dataset.lkcId;
        const postId = card?.dataset.postId || '0';
        const focusTarget = card?.querySelector('.pz-lkc-quickmenu-indicator') || card?.querySelector('a[href]');
        closeMenu();
        if (!cardId) return;
        document.getElementById('pz-lkc-properties')?.close();
        document.getElementById('pz-lkc-properties')?.remove();
        const dialog = document.createElement('dialog');
        dialog.id = 'pz-lkc-properties';
        dialog.setAttribute('aria-labelledby', 'pz-lkc-properties-heading');
        const heading = document.createElement('h2');
        heading.id = 'pz-lkc-properties-heading';
        heading.textContent = labels.propertiesTitle;
        const handle = document.createElement('div');
        handle.className = 'pz-properties-handle';
        const x = document.createElement('button');
        x.type = 'button';
        x.className = 'pz-properties-x';
        x.textContent = '\u00d7';
        x.setAttribute('aria-label', labels.close);
        x.addEventListener('click', () => dialog.close());
        handle.append(heading, x);
        const content = document.createElement('div');
        content.className = 'pz-properties-content';
        content.setAttribute('aria-live', 'polite');
        content.textContent = labels.loading;
        const close = document.createElement('button');
        close.type = 'button';
        close.textContent = labels.close;
        close.addEventListener('click', () => dialog.close());
        dialog.addEventListener('close', () => { dialog.remove(); focusTarget?.focus(); });
        const footer = document.createElement('div');
        footer.className = 'pz-properties-footer';
        footer.append(close);
        dialog.append(handle, content, footer);
        document.body.append(dialog);
        let drag = null;
        handle.addEventListener('pointerdown', event => {
            if (event.button !== 0 || event.target.closest('button')) return;
            const rect = dialog.getBoundingClientRect();
            drag = {id: event.pointerId, x: event.clientX - rect.left, y: event.clientY - rect.top};
            dialog.style.transform = 'none';
            dialog.style.left = rect.left + 'px';
            dialog.style.top = rect.top + 'px';
            handle.setPointerCapture(event.pointerId);
            event.preventDefault();
        });
        handle.addEventListener('pointermove', event => {
            if (!drag || drag.id !== event.pointerId) return;
            const rect = dialog.getBoundingClientRect();
            const left = Math.max(0, Math.min(event.clientX - drag.x, window.innerWidth - rect.width));
            const top = Math.max(0, Math.min(event.clientY - drag.y, window.innerHeight - handle.offsetHeight));
            dialog.style.left = left + 'px';
            dialog.style.top = top + 'px';
        });
        for (const type of ['pointerup', 'pointercancel', 'lostpointercapture']) {
            handle.addEventListener(type, () => { drag = null; });
        }
        dialog.addEventListener('keydown', event => {
            if (event.key === 'Escape') { event.stopPropagation(); dialog.close(); }
        });
        dialog.show();
        close.focus();
        try {
            const response = await fetch(config.ajax_url, {
                method: 'POST', credentials: 'same-origin',
                body: new URLSearchParams({action: 'pz_lkc_card_properties', nonce: config.nonce, card_id: cardId}),
            });
            const result = await response.json();
            if (!response.ok || !result?.success) throw new Error('Properties request failed');
            if (!dialog.isConnected) return;
            const values = {...result.data, postId};
            const list = document.createElement('dl');
            for (const key of ['cardId', 'title', 'url', 'siteName', 'domain', 'registered', 'updated', 'postId']) {
                const term = document.createElement('dt');
                const value = document.createElement('dd');
                if (key === 'url' || key === 'domain') value.classList.add('pz-monospace');
                term.textContent = labels[key] + ':';
                const text = String(values[key] ?? '');
                if (key === 'url' || ((key === 'cardId' || key === 'postId') && Number(text) > 0 && config.edit_url)) {
                    const link = document.createElement('a');
                    if (key === 'url') value.classList.add('pz-properties-url');
                    if (key === 'url') {
                        const url = new URL(text, window.location.href);
                        if (url.protocol === 'http:' || url.protocol === 'https:') link.href = url.href;
                        link.target = values.urlTarget === '_blank' ? '_blank' : '_self';
                        if (link.target === '_blank') link.rel = 'noopener';
                        link.addEventListener('click', event => {
                            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                            if (!link.hasAttribute('href') || link.target === '_blank') return;
                            window.history.replaceState(window.history.state, '', returnUrl);
                            dialog.close();
                        });
                    } else {
                        const url = new URL(config.edit_url, window.location.href);
                        url.searchParams.delete('action');
                        url.searchParams.delete('cache_id');
                        url.searchParams.delete('refine');
                        url.searchParams.delete('domain');
                        url.searchParams.delete('paged');
                        url.searchParams.set('filter', 'all');
                        url.searchParams.set('s', (key === 'cardId' ? 'id:' : 'post:') + text);
                        url.searchParams.set('return_url', returnUrl);
                        link.href = url.toString();
                    }
                    link.textContent = text;
                    value.append(link);
                } else {
                    value.textContent = text;
                }
                if (key === 'domain' && values.siteIcon) {
                    const icon = document.createElement('img');
                    icon.src = values.siteIcon;
                    icon.alt = '';
                    icon.width = 20;
                    icon.height = 20;
                    icon.style.cssText = 'display:inline-block;width:20px;height:20px;max-width:none;margin:0 6px 0 0;vertical-align:middle;object-fit:contain;';
                    icon.addEventListener('error', () => icon.remove(), {once: true});
                    value.prepend(icon);
                }
                list.append(term, value);
                if (['cardId', 'url', 'domain', 'updated'].includes(key)) {
                    const separator = document.createElement('div');
                    separator.className = 'pz-properties-separator';
                    separator.setAttribute('role', 'separator');
                    list.append(separator);
                }
            }
            const initialHeight = dialog.getBoundingClientRect().height;
            content.replaceChildren(list);
            const finalHeight = dialog.getBoundingClientRect().height;
            if (typeof dialog.animate === 'function' && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                dialog.animate(
                    [{height: initialHeight + 'px'}, {height: finalHeight + 'px'}],
                    {duration: 180, easing: 'linear'}
                );
            }
        } catch (error) {
            if (dialog.isConnected) content.textContent = labels.propertiesFailed;
        }
    }

    function openCacheManager() {
        const cardId = activeCard?.dataset.lkcId;
        const returnUrl = getCardReturnUrl();
        closeMenu();
        if (!config.edit_url) return;

        const managerUrl = new URL(config.edit_url, window.location.href);
        managerUrl.searchParams.delete('action');
        managerUrl.searchParams.delete('cache_id');
        if (cardId) managerUrl.searchParams.set('s', `id:${cardId}`);
        else managerUrl.searchParams.delete('s');
        managerUrl.searchParams.set('return_url', returnUrl);
        window.location.assign(managerUrl.toString());
    }

    function reloadPage() {
        closeMenu();
        window.location.reload();
    }

    function showMenu(card, x, y) {
        ensureStyle();
        closeMenu();
        activeCard = card;
        const isUrlError = card.hasAttribute('data-pz-lkc-url-error');

        const refreshContentItem = makeButton(labels.refreshContent, (event) => refreshCard(event.currentTarget, "pz_lkc_refresh_card"), "dashicons-update");
        const refreshThumbnailItem = makeButton(labels.refreshThumbnail, (event) => refreshCard(event.currentTarget, "pz_lkc_refresh_thumbnail"), "dashicons-format-image");
        refreshContentItem.querySelector("button").dataset.label = labels.refreshContent;
        refreshThumbnailItem.querySelector("button").dataset.label = labels.refreshThumbnail;

        menu = document.createElement("ul");
        menu.className = "pz-lkc-quickmenu";
        menu.setAttribute("role", "menu");
        if (!isUrlError) {
            menu.appendChild(makeButton(labels.edit, editCard, "dashicons-edit-page"));
            menu.appendChild(makeSeparator());
            menu.appendChild(makeButton(labels.copyTitle, copyTitle, "dashicons-admin-page", "vertical-align: text-bottom;"));
            menu.appendChild(makeButton(labels.copyExcerpt, copyExcerpt, "dashicons-admin-page", "vertical-align: text-bottom;"));
            menu.appendChild(makeButton(labels.copyLink, copyLinkAddress, "dashicons-admin-page", "vertical-align: text-bottom;"));
            menu.appendChild(makeSeparator());
            menu.appendChild(refreshContentItem);
            menu.appendChild(refreshThumbnailItem);
        }
        if (config.edit_url || config.settings_url) {
            if (!isUrlError) menu.appendChild(makeSeparator());
            if (config.edit_url) {
                menu.appendChild(makeButton(labels.cacheManager, openCacheManager, "dashicons-excerpt-view"));
            }
            if (config.settings_url) {
				const settingsUrl = new URL(config.settings_url, window.location.href);
				settingsUrl.searchParams.set("return_url", getCardReturnUrl());
				menu.appendChild(makeLink(labels.cardSettings, settingsUrl.toString(), "dashicons-admin-generic"));
            }
        }
        menu.appendChild(makeSeparator());
        menu.appendChild(makeButton(labels.reload, reloadPage, "dashicons-update"));
        if (!isUrlError) menu.appendChild(makeSeparator());
        if (!isUrlError) {
            menu.appendChild(makeButton(labels.properties, showProperties, "dashicons-info-outline"));
        }
        menu.appendChild(makeLogo());

        document.body.appendChild(menu);
        placeMenu(x, y);
        requestAnimationFrame(() => menu?.classList.add("pz-lkc-quickmenu-open"));
    }

    function openIndicatorMenu(event) {
        if (!(event.target instanceof Element)) return;

        const indicator = event.target.closest(".pz-lkc-quickmenu-indicator");
        if (!indicator) return;

        const card = indicator.closest(".linkcard[data-lkc-id], .linkcard[data-pz-lkc-url-error]");
        if (!card) return;

        event.preventDefault();
        event.stopPropagation();

        const rect = indicator.getBoundingClientRect();
        showMenu(card, rect.right + 4, rect.top);
    }

    const restoreCardPosition = () => {
        const occurrences = new Map();
        document.querySelectorAll('.linkcard[data-lkc-id]').forEach(card => {
            const cardId = card.dataset.lkcId;
            const count = (occurrences.get(cardId) || 0) + 1;
            occurrences.set(cardId, count);
            if (!card.id) card.id = count > 1 ? `pz-lkc-${cardId}-instance-${count}` : `pz-lkc-${cardId}`;
        });
        if (!/^#pz-lkc-\d+(?:-instance-\d+)?$/.test(window.location.hash)) return;
        document.getElementById(window.location.hash.slice(1))?.scrollIntoView({ block: 'start' });
    };
    if (document.readyState === 'complete') restoreCardPosition();
    else window.addEventListener('load', restoreCardPosition, { once: true });
    window.addEventListener('pageshow', event => {
        if (event.persisted) requestAnimationFrame(restoreCardPosition);
    });

    ensureStyle();
    document.addEventListener("click", openIndicatorMenu);
    document.addEventListener("contextmenu", openIndicatorMenu);
    document.addEventListener("quickmenu", openIndicatorMenu);

    document.addEventListener("click", (event) => {
        if (event.target instanceof Element && event.target.closest(".pz-lkc-quickmenu-indicator")) return;
        if (menu && event.target instanceof Node && !menu.contains(event.target)) closeMenu();
    });
    document.addEventListener("contextmenu", (event) => {
        if (event.target instanceof Element && event.target.closest(".pz-lkc-quickmenu-indicator")) return;
        if (!menu || !(event.target instanceof Node)) return;

        if (!menu.contains(event.target)) {
            closeMenu();
            return;
        }

        const item = event.target instanceof Element
            ? event.target.closest(".pz-lkc-quickmenu button, .pz-lkc-quickmenu a")
            : null;
        if (!item) return;

        event.preventDefault();
        item.click();
    });
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") closeMenu();
    });
    window.addEventListener("blur", closeMenu);
    window.addEventListener("resize", closeMenu);
    window.addEventListener("scroll", closeMenu, true);
})();
