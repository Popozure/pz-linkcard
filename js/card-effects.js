(function () {
	"use strict";
	const selector = ".lkc-external-wrap, .lkc-internal-wrap";
	const layers = new Map();
	const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
	let frame = 0;
	const random = (min, max) => min + Math.random() * (max - min);
	const createLayer = (kind, width, height) => {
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
		const count = kind === "bubbles" ? Math.max(5, Math.min(22, Math.round(width * height * .00014 + random(-2, 2)))) : Math.floor(random(2, 5));
		const showerCount = kind === "meteors" ? 24 : 0;
		for (let index = 0; index < count + showerCount; index++) {
			const shower = kind === "meteors" && index >= count;
			const node = document.createElement("span");
			node.className = kind === "bubbles" ? "pz-lkc-bubble" : "pz-lkc-meteor";
			const size = kind === "bubbles" ? random(14, 48) : random(70, 160);
			const duration = kind === "bubbles" ? random(12, 28) : (shower ? 10 : random(6, 15));
			let dx, dy;
			if (kind === "bubbles") {
				const swayDuration = random(2.2, 4.8);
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
			layer.appendChild(node);
		}
		return layer;
	};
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
	};
	const sync = () => {
		frame = 0;
		const active = new Set();
		document.querySelectorAll(selector).forEach(card => {
			const kind = window.getComputedStyle(card).getPropertyValue("--pz-lkc-card-effect").trim();
			if (reducedMotion.matches || !["bubbles", "meteors"].includes(kind)) return;
			active.add(card);
			const width = card.clientWidth, height = card.clientHeight;
			if (!width || !height) return;
			const previous = layers.get(card);
			if (previous && previous.kind === kind && previous.width === width && previous.height === height) return;
			removeLayer(previous);
			const layer = createLayer(kind, width, height);
			card.appendChild(layer);
			const item={layer,kind,width,height};
			layers.set(card,item);
			if(kind==="meteors")scheduleShower(card,item);
		});
		layers.forEach((item, card) => {
			if (active.has(card)) return;
			removeLayer(item);
			layers.delete(card);
		});
	};
	const schedule = () => { if (!frame) frame = window.requestAnimationFrame(sync); };
	const resizeObserver = typeof ResizeObserver === "function" ? new ResizeObserver(schedule) : null;
	const observe = () => {
		resizeObserver?.disconnect();
		document.querySelectorAll(selector).forEach(card => resizeObserver?.observe(card));
		schedule();
	};
	const init = () => {
		new MutationObserver(observe).observe(document.documentElement, { childList: true, subtree: true });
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
