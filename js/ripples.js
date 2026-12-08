(function () {
	"use strict";
	const selector = ".lkc-external-wrap, .lkc-internal-wrap";
	const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
	const layers = new Map();
	let active = null;
	let timer = 0;
	const enabled = card => card?.isConnected && !document.hidden && !reducedMotion.matches &&
		window.getComputedStyle(card).getPropertyValue("--pz-lkc-ripples-enabled").trim() === "1";
	const stop = () => {
		window.clearTimeout(timer);
		timer = 0;
		active = null;
	};
	const cleanup = () => {
		if (active && !enabled(active.card)) stop();
		layers.forEach((layer, card) => {
			if (enabled(card)) return;
			layer.remove();
			layers.delete(card);
		});
	};
	const emit = () => {
		if (!active || !enabled(active.card)) { stop(); return; }
		const { card, x, y } = active;
		const rect = card.getBoundingClientRect();
		if (!rect.width || !rect.height || !card.clientWidth || !card.clientHeight) return;
		const left = (x - rect.left) * card.offsetWidth / rect.width - card.clientLeft;
		const top = (y - rect.top) * card.offsetHeight / rect.height - card.clientTop;
		if (left < 0 || top < 0 || left > card.clientWidth || top > card.clientHeight) { stop(); return; }
		let layer = layers.get(card);
		if (!layer) {
			layer = document.createElement("span");
			layer.className = "pz-lkc-ripples-layer";
			layer.setAttribute("aria-hidden", "true");
			card.appendChild(layer);
			layers.set(card, layer);
		}
		const ring = document.createElement("span");
		ring.className = "pz-lkc-ripple";
		ring.style.left = `${left}px`;
		ring.style.top = `${top}px`;
		ring.style.setProperty("--pz-lkc-ripple-size", `${Math.min(700, Math.hypot(card.clientWidth, card.clientHeight) * 1.4)}px`);
		while (layer.children.length >= 6) layer.firstElementChild.remove();
		layer.appendChild(ring);
		const expiry = window.setTimeout(() => ring.remove(), 2000);
		ring.addEventListener("animationend", () => { window.clearTimeout(expiry); ring.remove(); }, { once: true });
		active.last = performance.now();
	};
	const repeat = () => {
		timer = 0;
		emit();
		if (active) timer = window.setTimeout(repeat, 1200);
	};
	const point = (event, force = false) => {
		if (!force && event.pointerType === "touch") return;
		const card = event.target.closest?.(selector);
		if (!enabled(card)) { stop(); return; }
		if (active?.card !== card) {
			stop();
			active = { card, x: event.clientX, y: event.clientY, last: -Infinity };
		}
		active.x = event.clientX;
		active.y = event.clientY;
		if (force || performance.now() - active.last >= 250) emit();
		if (active && !timer && event.pointerType !== "touch") timer = window.setTimeout(repeat, 1200);
	};
	const init = () => {
		document.addEventListener("pointerover", point, { passive: true });
		document.addEventListener("pointermove", point, { passive: true });
		document.addEventListener("pointerdown", event => point(event, true), { passive: true });
		document.addEventListener("pointerout", event => {
			if (active && !active.card.contains(event.relatedTarget)) stop();
		});
		document.addEventListener("scroll", stop, true);
		window.addEventListener("blur", stop);
		document.addEventListener("visibilitychange", cleanup);
		reducedMotion.addEventListener("change", cleanup);
		new MutationObserver(cleanup).observe(document.documentElement, { childList: true, subtree: true });
	};
	if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", init, { once: true });
	else init();
})();
