(function () {
	"use strict";
	const selector = ".lkc-external-wrap, .lkc-internal-wrap";
	const layers = new Map();
	let pointer = null;
	const isBubble = kind => kind === "bubbles" || kind === "bubbles2";
	const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
	let frame = 0;
	const random = (min, max) => min + Math.random() * (max - min);
	const createLayer = (kind, width, height, card, front) => {
		const layer = document.createElement("span");
		layer.className = "pz-lkc-card-effect-layer";
		layer.setAttribute("aria-hidden", "true");
		if (kind === "meteors") {
			const stars = Math.max(18,Math.min(64,Math.round(width*height*.0005)));
			for(let index=0;index<stars;index++){
				const star=document.createElement("span");star.className="pz-lkc-sky-star";
				star.style.left=random(0,100).toFixed(2)+"%";star.style.top=random(0,100).toFixed(2)+"%";
				star.style.setProperty("--pz-lkc-star-size",random(.8,2.2).toFixed(2)+"px");
				star.style.setProperty("--pz-lkc-star-duration",(Math.random()<.2?random(.4,.7):random(2.5,6)).toFixed(2)+"s");
				star.style.setProperty("--pz-lkc-star-delay",(-random(0,6)).toFixed(2)+"s");
				layer.appendChild(star);
			}
		}
		const count = isBubble(kind) ? Math.max(5, Math.min(22, Math.round(width * height * .00014 + random(-2, 2)))) : Math.floor(random(2, 5));
		const showerCount = kind === "meteors" ? 24 : 0;
		for (let index = 0; index < count + showerCount; index++) {
			const shower = kind === "meteors" && index >= count;
			const node = document.createElement("span");
			node.className = isBubble(kind) ? "pz-lkc-bubble" : "pz-lkc-meteor";
			const foreground = isBubble(kind) && Math.random() < .3;
			const size = isBubble(kind) ? random(14, foreground ? 64 : 48) : random(70, 160);
			// Smaller bubbles can rise slightly faster; each bubble has its own speed.
			const maxRiseSpeed = 22 + (1 - Math.min(1, Math.max(0, (size - 14) / 50))) * 6;
			const duration = isBubble(kind) ? (height + size * 2) / random(5, maxRiseSpeed) : (shower ? 10 : random(6, 15));
			let dx, dy;
			if (isBubble(kind)) {
				const swayDuration = random(1.5, 7);
				node.style.setProperty("--pz-lkc-bubble-sway", `${random(8, 26).toFixed(2)}px`);
				node.style.setProperty("--pz-lkc-bubble-sway-duration", `${swayDuration.toFixed(2)}s`);
				node.style.setProperty("--pz-lkc-bubble-sway-delay", `${(-random(0, swayDuration)).toFixed(2)}s`);
				node.style.left = `${random(-size / 2, Math.max(0, width - size / 2)).toFixed(2)}px`;
				node.style.top = `${(height + size).toFixed(2)}px`;
				dx = random(-width * .12, width * .12);
				dy = -height - size * 2;
			} else {
				const angle = random(.22, .48);
				node.style.left = `${(-size * 1.5).toFixed(2)}px`;
				node.style.top = `${random(-height * .2, height * .5).toFixed(2)}px`;
				dx = width + size * 3;
				dy = dx * Math.tan(angle);
				node.style.setProperty("--pz-lkc-effect-angle", `${angle.toFixed(4)}rad`);
			}
			node.style.setProperty("--pz-lkc-effect-size", `${size.toFixed(2)}px`);
			node.style.setProperty("--pz-lkc-effect-duration", `${duration.toFixed(2)}s`);
			node.style.setProperty("--pz-lkc-effect-delay", `${(shower ? 1.5 + Math.pow((index - count + Math.random()) / showerCount, 2.5) * 3 : -random(0, duration)).toFixed(2)}s`);
			node.style.setProperty("--pz-lkc-effect-dx", `${dx.toFixed(2)}px`);
			node.style.setProperty("--pz-lkc-effect-dy", `${dy.toFixed(2)}px`);
			if(shower){node.dataset.meteorShower="1";node.style.animation="none";node.style.opacity="0";}
			if (isBubble(kind)) {
				node.classList.add("pz-lkc-bubble-lens");
				if (kind === "bubbles2") node.addEventListener("animationiteration", event => {
					if (event.animationName !== "pz-lkc-bubble-float") return;
					node.popAnimation?.cancel(); node.popAnimation = null;
				});
				if (foreground) node.classList.add("pz-lkc-bubble-front");
				const scene = document.createElement("span");
				scene.className = "pz-lkc-bubble-lens-scene";
				const background = window.getComputedStyle(card);
				scene.style.backgroundColor = background.backgroundColor;
				scene.style.backgroundImage = background.backgroundImage;
				scene.style.backgroundSize = background.backgroundSize;
				for (const child of foreground ? card.children : []) {
					if (child.matches("script,iframe,embed,object[data],object[type],canvas,[class*=pz-lkc-card-effect-layer],[class*=pz-lkc-decorative-layer]")) continue;
					const copy = child.cloneNode(true);
					copy.querySelectorAll("script,iframe,embed,object[data],object[type],canvas,.pz-lkc-card-effect-layer,.pz-lkc-decorative-layer").forEach(el => el.remove());
					for (const el of [copy, ...copy.querySelectorAll("*")]) {
						el.removeAttribute("id"); el.removeAttribute("name");
						for (const attr of Array.from(el.attributes)) if (attr.name.startsWith("on")) el.removeAttribute(attr.name);
					}
					scene.appendChild(copy);
				}
				scene.style.width = width + "px"; scene.style.height = height + "px";
				node.appendChild(scene); (foreground ? front : layer).appendChild(node);
			} else layer.appendChild(node);
		}
		return layer;
	};
	let lensFrame = 0;
	const paintBubbleLenses = () => {
		lensFrame = 0;
		if (document.hidden) return;
		let hasLenses = false;
		layers.forEach((item, card) => {
			if (!isBubble(item.kind) || !card.isConnected) return;
			hasLenses = true;
			const rect = card.getBoundingClientRect();
			if (rect.bottom < 0 || rect.top > window.innerHeight || rect.right < 0 || rect.left > window.innerWidth) return;
			for (const bubble of [...item.layer.querySelectorAll(".pz-lkc-bubble"), ...item.front.querySelectorAll(".pz-lkc-bubble")]) {
				const bounds = bubble.getBoundingClientRect(), zoom = 1.35;
				if (item.kind === "bubbles2" && pointer && !bubble.popAnimation &&
                    pointer.x >= rect.left && pointer.x <= rect.right && pointer.y >= rect.top && pointer.y <= rect.bottom) {
                    const dx = (pointer.x - bounds.left - bounds.width / 2) / (bounds.width / 2);
                    const dy = (pointer.y - bounds.top - bounds.height / 2) / (bounds.height / 2);
                    const opacity = Number(window.getComputedStyle(bubble).opacity);
                    if (dx * dx + dy * dy <= 1 && opacity > .1) {
						// The film disappears immediately; only tiny droplets remain.
						bubble.popAnimation = bubble.animate([{ opacity: 0 }, { opacity: 0 }],
							{ duration: 1, fill: "forwards" });
						const radius = bounds.width / 2;
						for (let index = 0; index < 9; index++) {
							const angle = index / 9 * Math.PI * 2 + random(-.15, .15);
							const drop = document.createElement("span");
							const size = random(1.5, 3);
							drop.style.cssText = "position:absolute;pointer-events:none;border-radius:50%;background:rgba(185,230,250,.9);box-shadow:0 0 1px white;";
							drop.style.width = drop.style.height = size + "px";
							drop.style.left = (bounds.left - rect.left - card.clientLeft + radius + Math.cos(angle) * radius) + "px";
							drop.style.top = (bounds.top - rect.top - card.clientTop + radius + Math.sin(angle) * radius) + "px";
							bubble.parentElement.appendChild(drop);
							const distance = random(5, 13);
							const animation = drop.animate([
								{ transform: "translate(0,0)", opacity },
								{ transform: "translate(" + Math.cos(angle) * distance + "px," + (Math.sin(angle) * distance + 6) + "px) scale(.25)", opacity: 0 }
							], { duration: random(150, 240), easing: "ease-out", fill: "forwards" });
							animation.onfinish = () => { drop.remove(); animation.cancel(); };
						}
                    }
                }
                const x = bounds.left - rect.left - card.clientLeft, y = bounds.top - rect.top - card.clientTop;
				bubble.firstElementChild.style.transform = "translate(" + (-x * zoom - bounds.width * (zoom - 1) / 2) + "px," + (-y * zoom - bounds.height * (zoom - 1) / 2) + "px) scale(" + zoom + ")";
			}
		});
		if (hasLenses) lensFrame = window.requestAnimationFrame(paintBubbleLenses);
	};
	const requestBubbleLenses = () => { if (!lensFrame && !document.hidden) lensFrame = window.requestAnimationFrame(paintBubbleLenses); };
	const scheduleShower = (card,item) => {
		item.showerTimer=window.setTimeout(()=>{
			if(layers.get(card)!==item||!card.isConnected)return;
			const rect=card.getBoundingClientRect();
			if(!document.hidden&&!reducedMotion.matches&&rect.bottom>0&&rect.top<window.innerHeight&&rect.right>0&&rect.left<window.innerWidth){
				const meteors=Array.from(item.layer.querySelectorAll('[data-meteor-shower]'));
				meteors.forEach((node,index)=>{
					const angle=node.style.getPropertyValue("--pz-lkc-effect-angle"),dx=node.style.getPropertyValue("--pz-lkc-effect-dx"),dy=node.style.getPropertyValue("--pz-lkc-effect-dy");
					const animation=node.animate([
						{transform:"translate(0,0) rotate("+angle+")",opacity:0},
						{opacity:1,offset:.1},
						{transform:"translate("+dx+","+dy+") rotate("+angle+")",opacity:0}
					],{duration:random(850,1400),delay:Math.pow((index+Math.random())/meteors.length,2.5)*3000,easing:"linear",fill:"both"});
					animation.onfinish=()=>animation.cancel();
				});
			}
			scheduleShower(card,item);
		},random(180000,600000));
	};
	const removeLayer = item => {
		if(!item)return;
		window.clearTimeout(item.showerTimer);
		item.layer.querySelectorAll('[data-meteor-shower]').forEach(node=>node.getAnimations().forEach(animation=>animation.cancel()));
		item.layer.remove();
		item.front?.remove();
	};
	const sync = () => {
		frame = 0;
		const active = new Set();
		document.querySelectorAll(selector).forEach(card => {
			const kind = window.getComputedStyle(card).getPropertyValue("--pz-lkc-card-effect").trim();
			if (reducedMotion.matches || !["bubbles", "bubbles2", "meteors"].includes(kind)) return;
			active.add(card);
			const width = card.clientWidth, height = card.clientHeight;
			if (!width || !height) return;
			const previous = layers.get(card);
			if (previous && previous.kind === kind && previous.width === width && previous.height === height) return;
			removeLayer(previous);
			const front = document.createElement("span");
			front.className = "pz-lkc-card-effect-layer pz-lkc-bubble-front-layer";
			front.setAttribute("aria-hidden", "true"); front.inert = true;
			const layer = createLayer(kind, width, height, card, front);
			card.appendChild(layer);
			if (front.childElementCount) card.appendChild(front);
			const item={layer,front,kind,width,height};
			layers.set(card,item);
			if(kind==="meteors")scheduleShower(card,item);
		});
		layers.forEach((item, card) => {
			if (active.has(card)) return;
			removeLayer(item);
			layers.delete(card);
		});
		requestBubbleLenses();
	};
	const schedule = () => { if (!frame) frame = window.requestAnimationFrame(sync); };
	const resizeObserver = typeof ResizeObserver === "function" ? new ResizeObserver(schedule) : null;
	const observe = () => {
		resizeObserver?.disconnect();
		document.querySelectorAll(selector).forEach(card => resizeObserver?.observe(card));
		schedule();
	};
	const init = () => {
        document.addEventListener("pointermove", event => { pointer = event.pointerType === "touch" ? null : { x: event.clientX, y: event.clientY }; }, { passive: true });
        document.addEventListener("pointerout", event => { if (!event.relatedTarget) pointer = null; }, { passive: true });
        window.addEventListener("blur", () => { pointer = null; });
        window.addEventListener("scroll", () => { pointer = null; }, { passive: true, capture: true });
		new MutationObserver(observe).observe(document.documentElement, { childList: true, subtree: true });
		document.addEventListener("visibilitychange", requestBubbleLenses);
		document.addEventListener("input", schedule, true);
		document.addEventListener("change", schedule, true);
		window.addEventListener("resize", schedule);
		window.addEventListener("load", observe);
		reducedMotion.addEventListener("change", schedule);
		observe();
	};
	if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", init, { once: true });
	else init();
})();
