(function () {
    "use strict";

    const selector = ".lkc-external-wrap, .lkc-internal-wrap";
    const layerSelector = ":scope > .pz-lkc-sakura-layer";
    const petalPath = "M12 28C8 24 2.5 17 2.5 11 2.5 6.5 5.5 3.5 9.3 4.1c1 .2 2 1.8 2.7 4.4.7-2.6 1.7-4.2 2.7-4.4 3.8-.6 6.8 2.4 6.8 6.9 0 6-5.5 13-9.5 17Z";
    const colors = ["#f7aebe", "#ffc0cb", "#f9b8c5", "#ffd0d8"];
    let syncFrame = 0;
    const observedCards = new Set();
    const resizeObserver = typeof ResizeObserver === "function" ? new ResizeObserver(() => scheduleSync()) : null;

    const randomBetween = (min, max) => min + Math.random() * (max - min);

    const createLayer = (width, height, blizzard) => {
        const layer = document.createElement("span");
        layer.className = "pz-lkc-sakura-layer";
        layer.setAttribute("aria-hidden", "true");
        layer.dataset.width = String(width);
        layer.dataset.height = String(height);
        layer.dataset.blizzard = String(blizzard);
        const front = document.createElement("span");
        front.className = "pz-lkc-sakura-front-layer";
        front.setAttribute("aria-hidden", "true");
        layer.frontLayer = front;

        const count = blizzard ? Math.max(24, Math.min(80, Math.round(width * height * 0.0005))) : Math.max(7, Math.min(28, Math.round(width * height * 0.00016)));
        for (let index = 0; index < count + (blizzard ? 1 : 0); index++) {
            const nearest = blizzard && index === count;
            const depth = nearest ? 8 : (blizzard ? index % 8 : 0);
            const foreground = depth >= 4;
            const blurred = depth >= 6;
            const proximity = nearest ? 1.8 : blurred ? (depth === 7 ? randomBetween(.65, 1) : randomBetween(.2, .55)) : 0;
            const size = nearest ? randomBetween(85, 115) : blurred ? 22 + proximity * 30 : (foreground ? randomBetween(16, 24) : randomBetween(8, 17));
            const petalHeight = size * 4 / 3;

            // Keep the entire rotating petal outside the card at both loop boundaries.
            const clearance = Math.hypot(size, petalHeight) + 2 + proximity * 10;
            const startY = nearest ? randomBetween(-height * .15, height * .35) : blizzard ? randomBetween(-height * .6, height) : -clearance;
            const travelY = blizzard ? randomBetween(height * .35, height * .6) : height + clearance - startY;
            const driftX = blizzard ? width + clearance * 2 : randomBetween(-width * 0.22, width * 0.22);
            const speed = nearest ? 520 : blurred ? 170 + proximity * 150 : foreground ? randomBetween(110, 140) : randomBetween(60, 85);
            const duration = blizzard ? driftX / speed / (nearest ? .11 : 1) : randomBetween(8, 16);
            const sway = blizzard ? randomBetween(4, Math.min(18, width * .04)) : randomBetween(8, Math.max(14, Math.min(44, width * 0.1)));
            const direction = Math.random() < 0.5 ? -1 : 1;
            const petal = document.createElement("span");
            petal.className = "pz-lkc-sakura-petal";
            if (nearest) petal.style.animationName = "pz-lkc-sakura-nearest-drift";
            if (blizzard && !foreground) {
                petal.style.filter = "brightness(.7)";
            }
            if (blurred) {
                petal.style.filter = "blur(" + (.4 + proximity * 3).toFixed(2) + "px)";
            }
            petal.style.left = `${(blizzard ? -clearance : randomBetween(0, Math.max(0, width - size))).toFixed(2)}px`;
            petal.style.top = `${startY.toFixed(2)}px`;
            petal.style.setProperty("--pz-lkc-sakura-size", `${size.toFixed(2)}px`);
            petal.style.setProperty("--pz-lkc-sakura-height", `${petalHeight.toFixed(2)}px`);
            petal.style.setProperty("--pz-lkc-sakura-duration", `${duration.toFixed(2)}s`);
            petal.style.setProperty("--pz-lkc-sakura-delay", `${(-Math.random() * duration).toFixed(2)}s`);
            petal.style.setProperty("--pz-lkc-sakura-fall-y", `${travelY.toFixed(2)}px`);
            petal.style.setProperty("--pz-lkc-sakura-drift-x", `${driftX.toFixed(2)}px`);
            petal.style.setProperty("--pz-lkc-sakura-sway-1", `${(direction * sway + (blizzard ? driftX * .25 : 0)).toFixed(2)}px`);
            petal.style.setProperty("--pz-lkc-sakura-sway-2", `${(-direction * sway * 0.65 + (blizzard ? driftX * .5 : 0)).toFixed(2)}px`);
            petal.style.setProperty("--pz-lkc-sakura-sway-3", `${(direction * sway * 0.35 + (blizzard ? driftX * .75 : 0)).toFixed(2)}px`);
            petal.style.setProperty("--pz-lkc-sakura-y-1", `${(travelY * 0.25).toFixed(2)}px`);
            petal.style.setProperty("--pz-lkc-sakura-y-2", `${(travelY * 0.5).toFixed(2)}px`);
            petal.style.setProperty("--pz-lkc-sakura-y-3", `${(travelY * 0.75).toFixed(2)}px`);
            petal.style.setProperty("--pz-lkc-sakura-color", colors[Math.floor(Math.random() * colors.length)]);
            petal.style.setProperty("--pz-lkc-sakura-flutter-duration", `${(blizzard ? randomBetween(.45, 1.2) : randomBetween(1.2, 3.8)).toFixed(2)}s`);
            petal.style.setProperty("--pz-lkc-sakura-flutter-delay", `${(-Math.random() * 4).toFixed(2)}s`);
            const rotation = randomBetween(-150, 150);
            petal.style.setProperty("--pz-lkc-sakura-rotation-start", `${rotation.toFixed(2)}deg`);
            petal.style.setProperty("--pz-lkc-sakura-rotation-end", `${(rotation + randomBetween(35, 180) * direction).toFixed(2)}deg`);

            const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
            svg.setAttribute("viewBox", "0 0 24 32");
            svg.setAttribute("focusable", "false");
            const shape = document.createElementNS("http://www.w3.org/2000/svg", "path");
            shape.setAttribute("d", petalPath);
            shape.setAttribute("fill", "currentColor");
            shape.setAttribute("stroke", "rgba(255,255,255,.75)");
            shape.setAttribute("stroke-width", ".7");
            shape.setAttribute("stroke-linejoin", "round");
            svg.appendChild(shape);
            petal.appendChild(svg);
            (foreground ? front : layer).appendChild(petal);
        }
        return layer;
    };

    const syncLayers = () => {
        syncFrame = 0;
        const cards = Array.from(document.querySelectorAll(selector));
        const activeCards = new Set(cards);
        observedCards.forEach(card => {
            if (activeCards.has(card)) return;
            resizeObserver?.unobserve(card);
            observedCards.delete(card);
        });
        cards.forEach(card => {
            const enabled = window.getComputedStyle(card).getPropertyValue("--pz-lkc-sakura-enabled").trim() === "1";
            const blizzard = window.getComputedStyle(card).getPropertyValue("--pz-lkc-sakura-blizzard").trim() === "1";
            const existing = card.querySelector(layerSelector);
            if (!enabled) {
                existing?.frontLayer?.remove();
                existing?.remove();
                resizeObserver?.unobserve(card);
                observedCards.delete(card);
                return;
            }
            if (resizeObserver && !observedCards.has(card)) {
                resizeObserver.observe(card);
                observedCards.add(card);
            }
            const width = Math.max(1, card.clientWidth);
            const height = Math.max(1, card.clientHeight);
            if (existing && Number(existing.dataset.width) === width && Number(existing.dataset.height) === height && existing.dataset.blizzard === String(blizzard)) return;
            existing?.frontLayer?.remove();
                existing?.remove();
            const layer = createLayer(width, height, blizzard);
            card.appendChild(layer);
            if (layer.frontLayer.childElementCount) card.appendChild(layer.frontLayer);
        });
    };

    const scheduleSync = () => {
        if (!syncFrame) syncFrame = window.requestAnimationFrame(syncLayers);
    };

    const init = () => {
        new MutationObserver(scheduleSync).observe(document.body, { childList: true, subtree: true });
        document.addEventListener("input", scheduleSync, true);
        document.addEventListener("change", scheduleSync, true);
        window.addEventListener("resize", scheduleSync);
        window.addEventListener("load", scheduleSync);
        scheduleSync();
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init, { once: true });
    } else {
        init();
    }
})();
