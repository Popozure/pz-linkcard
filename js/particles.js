(function () {
	"use strict";

	const selector = ".lkc-external-wrap, .lkc-internal-wrap";
	const layerSelector = ":scope > .pz-lkc-particles-layer";
	const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
	const minParticleCount = 16;
	const maxParticleCount = 64;
	const fieldPadding = 120;
	const linkDistance = 125;
	const colors = ["#78d8ef", "#c6aff5", "#f5d477", "#8cdec4", "#ff9ecb", "#a9c7ff", "#ffb887", "#d4ee91"];
	let cards = [];
	let needsScan = true;
	let frame = 0;
	let lastPaint = -Infinity;
	let pointer = null;
	let seed = 7919;
	const random = () => {
		seed = (seed * 251 + 19) % 65521;
		return seed / 65521;
	};
	// Each card owns a separate particle field.
	const createParticles = (count = maxParticleCount) => Array.from({ length: count }, (_, index) => {
		const angle = random() * Math.PI * 2;
		const speed = 5 + random() * 40;
		return {
			x: random(), y: random(),
			vx: Math.cos(angle) * speed, vy: Math.sin(angle) * speed,
			radius: 1 + random() * 1.2, color: colors[Math.floor(random() * colors.length)],
		};
	});
	const wrap = (value, size) => ((value % size) + size) % size;
	const fieldPoints = (field, time, width, height, left, top, scaleX, scaleY) => {
		const fieldWidth = width + fieldPadding * 2;
		const fieldHeight = height + fieldPadding * 2;
		const elapsed = field.lastTime === null ? 0 : Math.max(0, time - field.lastTime);
		field.lastTime = time;
		const target = Math.round(minParticleCount + (maxParticleCount - minParticleCount) * (1 + Math.cos(time * Math.PI / 20 + field.phase)) / 2);
		const retained = [];
		let excess = Math.max(0, field.particles.length - target);
		field.particles.forEach(particle => {
			const x = particle.x * fieldWidth + particle.vx * elapsed;
			const y = particle.y * fieldHeight + particle.vy * elapsed;
			const exited = x < 0 || x >= fieldWidth || y < 0 || y >= fieldHeight;
			if (exited && excess > 0) { excess--; return; }
			particle.x = wrap(x, fieldWidth) / fieldWidth;
			particle.y = wrap(y, fieldHeight) / fieldHeight;
			retained.push(particle);
		});
		while (retained.length < target) {
			const particle = createParticles(1)[0];
			// New particles enter from the invisible outer edge.
			if (random() < .5) particle.x = particle.vx >= 0 ? 0 : 1 - Number.EPSILON;
			else particle.y = particle.vy >= 0 ? 0 : 1 - Number.EPSILON;
			retained.push(particle);
		}
		field.particles = retained;
		return retained.map(particle => ({
			x: left + (particle.x * fieldWidth - fieldPadding) * scaleX,
			y: top + (particle.y * fieldHeight - fieldPadding) * scaleY,
			radius: particle.radius, color: particle.color,
		}));
	};

	const fieldLinks = points => {
		const bins = new Map();
		const links = [];
		points.forEach(point => {
			const bx = Math.floor(point.x / linkDistance);
			const by = Math.floor(point.y / linkDistance);
			for (let x = bx - 1; x <= bx + 1; x++) {
				for (let y = by - 1; y <= by + 1; y++) {
					(bins.get(`${x},${y}`) || []).forEach(other => {
						const distance = Math.hypot(point.x - other.x, point.y - other.y);
						if (distance < linkDistance) links.push({ from: other, to: point, opacity: .28 * (1 - distance / linkDistance) });
					});
				}
			}
			const key = `${bx},${by}`;
			if (!bins.has(key)) bins.set(key, []);
			bins.get(key).push(point);
		});
		return links;
	};

	const requestFrame = () => {
		if (!frame && !document.hidden) frame = window.requestAnimationFrame(render);
	};
	const refresh = () => {
		needsScan = true;
		lastPaint = -Infinity;
		requestFrame();
	};
	const syncCards = () => {
		const active = Array.from(document.querySelectorAll(selector)).filter(card =>
			window.getComputedStyle(card).getPropertyValue("--pz-lkc-particles-enabled").trim() === "1"
		);
		const activeSet = new Set(active);
		cards.filter(item => !activeSet.has(item.card)).forEach(item => item.layer.remove());
		const previous = new Map(cards.map(item => [item.card, item]));
		cards = active.map(card => {
			if (previous.has(card)) return previous.get(card);
			card.querySelector(layerSelector)?.remove();
			const layer = document.createElement("span");
			layer.className = "pz-lkc-particles-layer";
			layer.setAttribute("aria-hidden", "true");
			const canvas = document.createElement("canvas");
			canvas.setAttribute("aria-hidden", "true");
			layer.appendChild(canvas);
			card.appendChild(layer);
			return { card, layer, canvas, context: canvas.getContext("2d"), field: { particles: createParticles(), phase: random() * Math.PI * 2, lastTime: null } };
		});
		needsScan = false;
	};

	function render(timestamp) {
		frame = 0;
		if (document.hidden) return;
		if (needsScan) syncCards();
		if (!cards.length) return;
		if (!reducedMotion.matches && timestamp - lastPaint < 1000 / 30) {
			requestFrame();
			return;
		}
		lastPaint = timestamp;
		const scrollX = window.scrollX;
		const scrollY = window.scrollY;
		const ratio = Math.min(window.devicePixelRatio || 1, 2);
		const views = cards.filter(item => item.card.isConnected && item.context).map(item => ({
			...item, rect: item.card.getBoundingClientRect(), width: item.card.clientWidth, height: item.card.clientHeight,
		})).filter(item => item.width > 0 && item.height > 0 && item.rect.width > 0 && item.rect.height > 0 &&
			item.rect.bottom > 0 && item.rect.top < window.innerHeight && item.rect.right > 0 && item.rect.left < window.innerWidth);
		if (!views.length) return;
		views.forEach(({ card, canvas, context, field, rect, width, height }) => {
			const pixelWidth = Math.round(width * ratio);
			const pixelHeight = Math.round(height * ratio);
			if (canvas.width !== pixelWidth) canvas.width = pixelWidth;
			if (canvas.height !== pixelHeight) canvas.height = pixelHeight;
			context.setTransform(1, 0, 0, 1, 0, 0);
			context.clearRect(0, 0, canvas.width, canvas.height);
			const scaleX = rect.width / card.offsetWidth;
			const scaleY = rect.height / card.offsetHeight;
			const left = scrollX + rect.left + card.clientLeft * scaleX;
			const top = scrollY + rect.top + card.clientTop * scaleY;
			const points = fieldPoints(field, reducedMotion.matches ? 0 : timestamp / 1000, width, height, left, top, scaleX, scaleY);
			if (pointer) {
				const x = scrollX + pointer.x, y = scrollY + pointer.y;
				if (x >= left && x <= left + width * scaleX && y >= top && y <= top + height * scaleY) {
					points.push({ x, y, radius: 2.3, color: colors[0] });
				}
			}
			const links = fieldLinks(points);
			context.setTransform(ratio / scaleX, 0, 0, ratio / scaleY, -left * ratio / scaleX, -top * ratio / scaleY);
			context.lineCap = "round";
			links.forEach(link => {
				if (Math.max(link.from.x, link.to.x) < left - 4 || Math.min(link.from.x, link.to.x) > left + width * scaleX + 4 ||
					Math.max(link.from.y, link.to.y) < top - 4 || Math.min(link.from.y, link.to.y) > top + height * scaleY + 4) return;
				context.beginPath();
				context.moveTo(link.from.x, link.from.y);
				context.lineTo(link.to.x, link.to.y);
				context.lineWidth = 4;
				context.strokeStyle = `rgba(120, 216, 239, ${link.opacity * .2})`;
				context.stroke();
				context.lineWidth = 1.8;
				context.strokeStyle = `rgba(120, 216, 239, ${link.opacity * .5})`;
				context.stroke();
				context.lineWidth = .65;
				context.strokeStyle = `rgba(204, 244, 255, ${link.opacity})`;
				context.stroke();
			});
			points.forEach(point => {
				const glowRadius = point.radius * 4;
				if (point.x < left - glowRadius || point.x > left + width * scaleX + glowRadius ||
					point.y < top - glowRadius || point.y > top + height * scaleY + glowRadius) return;
				const glow = context.createRadialGradient(point.x, point.y, 0, point.x, point.y, glowRadius);
				glow.addColorStop(0, `${point.color}cc`);
				glow.addColorStop(.25, `${point.color}80`);
				glow.addColorStop(.6, `${point.color}26`);
				glow.addColorStop(1, `${point.color}00`);
				context.fillStyle = glow;
				context.beginPath();
				context.arc(point.x, point.y, glowRadius, 0, Math.PI * 2);
				context.fill();
				context.fillStyle = point.color;
				context.beginPath();
				context.arc(point.x, point.y, point.radius, 0, Math.PI * 2);
				context.fill();
				context.fillStyle = "#ffffff";
				context.beginPath();
				context.arc(point.x, point.y, point.radius * .45, 0, Math.PI * 2);
				context.fill();
			});
			context.globalAlpha = 1;
		});
		if (!reducedMotion.matches) requestFrame();
	}

	const clearPointer = () => {
		if (!pointer) return;
		pointer = null;
		lastPaint = -Infinity;
		requestFrame();
	};

	const init = () => {
		document.addEventListener("pointermove", event => {
			if (event.pointerType === "touch") {
				clearPointer();
				return;
			}
			pointer = { x: event.clientX, y: event.clientY };
			lastPaint = -Infinity;
			requestFrame();
		}, { passive: true });
		document.addEventListener("pointerout", event => {
			if (!event.relatedTarget) clearPointer();
		});
		window.addEventListener("blur", clearPointer);
		new MutationObserver(refresh).observe(document.documentElement, { childList: true, subtree: true });
		document.addEventListener("input", refresh, true);
		document.addEventListener("change", refresh, true);
		document.addEventListener("scroll", refresh, true);
		window.addEventListener("resize", refresh);
		window.addEventListener("load", refresh);
		reducedMotion.addEventListener("change", refresh);
		document.addEventListener("visibilitychange", () => {
			if (document.hidden) {
				pointer = null;
				window.cancelAnimationFrame(frame);
				frame = 0;
			} else {
				refresh();
			}
		});
		refresh();
	};
	if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", init, { once: true });
	else init();
})();
