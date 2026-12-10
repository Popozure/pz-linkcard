(function () {
	"use strict";
	const selector = ".lkc-external-wrap, .lkc-internal-wrap";
	const kinds = ["border-light", "ink", "ink2", "cat", "radar", "mist", "snow-crystals", "trail", "fireflies", "neon-circuit", "spotlight", "confetti", "rainy-window", "rainy-window2", "trianglify", "star-road"];
	const palette = ["#67dce6", "#e7a0ef", "#ffd578", "#91e0ae", "#ff9fa8"];
	const states = new Map();
	const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
	const random = (min, max) => min + Math.random() * (max - min);
	let scanFrame = 0, rainFrame = 0, lastRain = 0;
	const span = className => {
		const node = document.createElement("span");
		node.className = className;
		return node;
	};
	const props = (node, values) => Object.entries(values).forEach(([key, value]) => node.style.setProperty(`--pz-lkc-${key}`, String(value)));
	const after = (state, callback, delay) => {
		const id = window.setTimeout(() => { state.timers.delete(id); if (states.get(state.card) === state) callback(); }, delay);
		state.timers.add(id);
		return id;
	};
	const destroy = state => {
		state.timers.forEach(id => window.clearTimeout(id));
		state.timers.clear();
		state.layer.remove();
	};
	const svgNode = (tag, attributes) => {
		const node = document.createElementNS("http://www.w3.org/2000/svg", tag);
		Object.entries(attributes).forEach(([key, value]) => node.setAttribute(key, String(value)));
		return node;
	};
	const makeState = (card, kind, width, height) => {
		const layer = span(`pz-lkc-decorative-layer pz-lkc-effect-${kind}`);
		layer.setAttribute("aria-hidden", "true");
		const state = { card, kind, width, height, layer, timers: new Set(), pieces: new Map(), lastConfetti: -Infinity, lastTrail: -Infinity, point: null };
		if (kind === "cat") {
			const walker=span("pz-lkc-cat-walker"),facing=span("pz-lkc-cat-facing"),sprite=span("pz-lkc-cat-sprite");
			facing.appendChild(sprite);walker.appendChild(facing);layer.appendChild(walker);
			const distance=Math.max(0,width-104),duration=Math.max(8,distance/24*2);
			props(walker,{"cat-distance":distance+"px","cat-duration":duration+"s","cat-delay":-random(0,duration)+"s"});
		} else if (kind === "star-road") {
			state.canvas=document.createElement("canvas");state.context=state.canvas.getContext("2d");layer.appendChild(state.canvas);
			const warpColors=["240,248,255","135,210,255","210,165,255","255,215,135","145,235,180"];
			state.stars=Array.from({length:88},()=>({angle:random(0,Math.PI*2),phase:Math.random(),duration:random(1.3,4.5),size:random(.5,1.3),acceleration:random(2.8,3.4),color:Math.random()<.2?warpColors[1+Math.floor(Math.random()*(warpColors.length-1))]:warpColors[0]}));
		} else if (kind === "trianglify") {
			// Original jittered triangular mesh; no external library or animation.
			const cell=48,columns=Math.max(2,Math.ceil(width/cell)),rows=Math.max(2,Math.ceil(height/cell));
			const svg=svgNode("svg",{viewBox:"0 0 "+width+" "+height,preserveAspectRatio:"none",focusable:"false"});
			const points=Array.from({length:rows+1},(_,y)=>Array.from({length:columns+1},(_,x)=>({
				x:x*width/columns+(x>0&&x<columns?random(-.28,.28)*width/columns:0),
				y:y*height/rows+(y>0&&y<rows?random(-.28,.28)*height/rows:0)
			})));
			const pointIds=new Map(points.flat().map((point,index)=>[point,index]));
			const edgeTones=new Map();
			const triangle=(a,b,c)=>{
				const progress=((a.x+b.x+c.x)/(3*width)+(a.y+b.y+c.y)/(3*height))/2;
				// Each face has one tone, progressing from white to the configured background.
				const desired=Math.max(0,Math.min(1,(progress-.08)/.84+random(-.065,.065)));
				const edges=[[a,b],[b,c],[c,a]].map(([p,q])=>[pointIds.get(p),pointIds.get(q)].sort((x,y)=>x-y).join(":"));
				const neighbors=edges.filter(edge=>edgeTones.has(edge)).map(edge=>edgeTones.get(edge));
				let chosen=0,best=Infinity;
				for(let shade=0;shade<=255;shade++){
					if(neighbors.some(other=>Math.abs(shade-other)<12))continue;
					const difference=Math.abs(shade/255-desired);
					if(difference<best){chosen=shade;best=difference;}
				}
				const tone=chosen/255;
				edges.forEach(edge=>edgeTones.set(edge,chosen));
				const fill="rgba(255,255,255,"+(1-tone)+")";
				svg.appendChild(svgNode("polygon",{points:[a,b,c].map(p=>p.x+","+p.y).join(" "),fill,stroke:"none"}));
			};
			for(let y=0;y<rows;y++)for(let x=0;x<columns;x++){
				const a=points[y][x],b=points[y][x+1],c=points[y+1][x],d=points[y+1][x+1];
				if(Math.random()<.5){triangle(a,b,c);triangle(b,d,c);}else{triangle(a,b,d);triangle(a,d,c);}
			}
			layer.appendChild(svg);
		} else if (kind === "border-light") {
			layer.appendChild(span("pz-lkc-border-glow"));
		} else if (kind === "snow-crystals") {
			let arms = "";
			for (let i=0;i<6;i++) arms += `<path d="M16 16V2M16 6L12 9M16 6L20 9M16 11L12 14M16 11L20 14" transform="rotate(${i*60} 16 16)"/>`;
			const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><g fill="none" stroke="#b2e5fa" stroke-width="1.2" stroke-linecap="round">${arms}</g><circle cx="16" cy="16" r="1.3" fill="white"/></svg>`;
			const count = Math.max(6,Math.min(20,Math.round(width*height*.00014)));
			for (let i=0;i<count;i++) {
				const node = span("pz-lkc-snow-crystal");
				const size = random(12,25),duration=random(13,27);
				node.style.backgroundImage = `url("data:image/svg+xml,${encodeURIComponent(svg)}")`;
				node.style.left=`${random(-size/2,width-size/2)}px`;node.style.top=`${-size*2}px`;
				props(node,{size:`${size}px`,duration:`${duration}s`,delay:`${-random(0,duration)}s`,"end-x":`${random(-width*.15,width*.15)}px`,"end-y":`${height+size*4}px`,rotation:`${random(180,540)}deg`,sway:`${random(8,28)}px`,"sway-duration":`${random(2,5)}s`});
				layer.appendChild(node);
			}
		} else if (kind === "ink2") {
			const colorPairs=[["#3539c6","#ed681d"],["#1716bd","#e89a17"],["#3b0bc7","#d1cb08"],["#6226d5","#ccdf38"],["#7504c0","#e65c08"],["#941bc2","#cebb1a"],["#b62baf","#99c832"],["#ce277c","#2dbb1b"],["#c83b70","#20b9ad"],["#df4b2d","#20b9ad"]];
			const colors=colorPairs[Math.floor(random(0,colorPairs.length))];
			const count=Math.max(6,Math.min(14,Math.round(width*height*.0001)));
			for(let i=0;i<count;i++){
				const node=span("pz-lkc-ink-splat"),color=colors[i%2];
				const point=(angle,radius)=>({x:50+Math.cos(angle)*radius,y:50+Math.sin(angle)*radius});
				const xy=p=>p.x.toFixed(2)+","+p.y.toFixed(2);
				let splashes="";
				const arms=Math.floor(random(17,23));
				for(let j=0;j<arms;j++){
					const angle=(j+random(-.18,.18))/arms*Math.PI*2,length=random(33,43),halfWidth=random(1.5,2.8);
					const tip=point(angle,length),tx=-Math.sin(angle)*halfWidth,ty=Math.cos(angle)*halfWidth;
					const left={x:tip.x+tx,y:tip.y+ty},right={x:tip.x-tx,y:tip.y-ty};
					const outline="M"+xy(point(angle+.19,25))+" Q"+xy(point(angle+.07,28))+" "+xy(left)+" Q"+xy(point(angle,length+halfWidth*2))+" "+xy(right)+" Q"+xy(point(angle-.07,28))+" "+xy(point(angle-.19,25))+"Z";
					splashes+='<path d="'+outline+'"/>';
				}
				let drops="";
				for(let j=0;j<18;j++){
					const angle=random(0,Math.PI*2),r=random(38,48),radius=random(.6,1.9);
					drops+='<circle cx="'+(50+Math.cos(angle)*r).toFixed(2)+'" cy="'+(50+Math.sin(angle)*r).toFixed(2)+'" r="'+radius.toFixed(2)+'"/>';
				}
				const svg='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><g fill="'+color+'"><ellipse cx="50" cy="50" rx="28" ry="27"/>'+splashes+drops+'</g></svg>';
				node.style.backgroundImage='url("data:image/svg+xml,'+encodeURIComponent(svg)+'")';
				node.style.left=random(0,100)+"%";node.style.top=random(0,100)+"%";
				const duration=random(5,11);
				props(node,{size:random(105,215)+"px",duration:duration+"s",delay:-random(0,duration)+"s",rotation:random(-180,180)+"deg"});
				layer.appendChild(node);
			}
		} else if (kind === "ink") {
			for (let i=0;i<4;i++) {
				const node=span("pz-lkc-ink-cloud");node.style.left=`${random(10,90)}%`;node.style.top=`${random(20,80)}%`;
				props(node,{size:`${Math.max(width,height)*random(.65,1.15)}px`,color:palette[i],duration:`${random(12,20)}s`,delay:`${-random(0,18)}s`,"end-x":`${random(-width*.2,width*.2)}px`,"end-y":`${random(-height*.25,height*.25)}px`});layer.appendChild(node);
			}
		} else if (kind === "radar") {
			const sweep=span("pz-lkc-radar-sweep");props(sweep,{size:`${Math.hypot(width,height)*2}px`});layer.appendChild(sweep);
			for(let i=0;i<9;i++){
				const x=random(10,width-10),y=random(10,height-10),angle=(Math.atan2(x-width/2,-(y-height/2))+Math.PI*2)%(Math.PI*2);
				const node=span("pz-lkc-radar-dot");node.style.left=`${x}px`;node.style.top=`${y}px`;props(node,{delay:`${angle/(Math.PI*2)*8-8}s`});layer.appendChild(node);
			}
		} else if (kind === "mist") {
			for(let i=0;i<3;i++){const node=span("pz-lkc-mist-bank");props(node,{duration:`${random(24,42)}s`,delay:`${-random(0,40)}s`});layer.appendChild(node);}
		} else if (kind === "fireflies") {
			const count = Math.max(6, Math.min(18, Math.round(width * height * .00012)));
			for (let i = 0; i < count; i++) {
				const node = span("pz-lkc-firefly");
				node.style.left = `${random(5,95)}%`;
				node.style.top = `${random(10,90)}%`;
				props(node, { size: `${random(2,4)}px`, color: i % 2 ? "#c3f36e" : "#ffe58a", duration: `${random(7,14)}s`, "glow-duration": `${random(3,6)}s`, delay: `${-random(0,12)}s`, "mid-x": `${random(-30,30)}px`, "mid-y": `${random(-20,20)}px`, "end-x": `${random(-40,40)}px`, "end-y": `${random(-30,30)}px` });
				layer.appendChild(node);
			}
		} else if (kind === "neon-circuit") {
			const svg = svgNode("svg", { viewBox: `0 0 ${width} ${height}`, preserveAspectRatio: "none", class: "pz-lkc-circuit-svg", focusable: "false" });
			for (let i = 0; i < 7; i++) {
				const y = (i + .5) * height / 7, bend = width * random(.2,.7), end = y + (i % 2 ? -1 : 1) * height * .13;
				const branchY = y + (i % 2 ? -1 : 1) * height * .22;
                const d = `M0 ${y} H${bend} L${bend + height*.13} ${end} H${width} M${bend} ${y} V${branchY} H${Math.max(0,bend-width*.12)}`;
				svg.appendChild(svgNode("path", { d, class: "pz-lkc-circuit-base" }));
				const pulse = svgNode("path", { d, class: "pz-lkc-circuit-pulse" });
				props(pulse, { color: palette[i % palette.length], duration: `${random(5,10)}s`, delay: `${-random(0,10)}s` });
				svg.appendChild(pulse);
				const dot = svgNode("circle", { cx: bend, cy: y, r: 2, class: "pz-lkc-circuit-terminal" });
				props(dot, { color: palette[i % palette.length] }); svg.appendChild(dot);
			}
			layer.appendChild(svg);
		} else if (["rainy-window", "rainy-window2"].includes(kind)) {
			const canvas = document.createElement("canvas"); canvas.className = "pz-lkc-rain-canvas"; layer.appendChild(canvas);
			state.canvas = canvas; state.context = canvas.getContext("2d"); state.spawn = random(.7,2); state.condense = random(2,6);
			state.drops = Array.from({ length: Math.max(8, Math.min(24, Math.round(width*height*.0002))) }, () => ({ x: random(4,Math.max(5,width-4)), y: random(0,height), r: random(3,7), v: Math.random()<.65 ? 0 : random(8,22) }));
		}
		card.appendChild(layer);
		return state;
	};
	const updateDropPhysics = (state, dt) => {
		state.spawn -= dt;
		if (state.spawn <= 0) {
			if (state.drops.length < 28) state.drops.push({ x: random(5,Math.max(6,state.width-5)), y: -6, r: random(4,7), v: random(12,26) });
			state.spawn = random(.7,2.3);
		}
		state.condense = (state.condense ?? random(2,6)) - dt;
		if (state.condense <= 0) {
			if (state.drops.length < 40) {
				const falling = Math.random() < .35;
				state.drops.push({ x: random(5,Math.max(6,state.width-5)), y: random(5,Math.max(6,state.height-5)), r: random(4,7), v: falling ? random(10,25) : 0, falling });
			}
			state.condense = random(2,6);
		}
		state.drops.forEach(drop => {
			if (drop === state.heldDrop && state.rainPointer) {
				const dx=state.rainPointer.x-drop.x,dy=state.rainPointer.y-drop.y;
				const follow=1-Math.exp(-22*dt);
				drop.x+=dx*follow;drop.y+=dy*follow;
				drop.touchStretch=Math.min(.7,Math.hypot(dx,dy)/35);
				drop.touchAngle=Math.atan2(dy,dx)-Math.PI/2;
				return;
			}
			drop.touchStretch=(drop.touchStretch||0)*Math.exp(-12*dt);
			if(drop.v>0){
				const sizeFactor=Math.max(0,Math.min(1,(drop.r-2)/15));
				drop.speedCheck=(drop.speedCheck||0)-dt;
				if(drop.speedCheck<=0){
					// Larger beads more often break free of surface resistance.
					drop.fastTarget=Math.random()<.05+sizeFactor*.8?random(140,285):95;
					drop.speedCheck=random(.8,2.2);
				}
				const target=drop.fastTarget||95;
				if(drop.v>target)drop.v=Math.max(target,drop.v-100*dt);
				else if(drop.falling||target>95)drop.v=Math.min(target,drop.v+(target>95?75+sizeFactor*75:22)*dt);
				drop.v=Math.min(285,drop.v);
			}
			drop.x += (drop.vx || 0) * dt;
			drop.y += (drop.v + (drop.vy || 0)) * dt;
			drop.vx = (drop.vx || 0) * Math.exp(-8 * dt);
			drop.vy = (drop.vy || 0) * Math.exp(-8 * dt);
		});
		for (let i = 0; i < state.drops.length; i++) {
			const a = state.drops[i];
			for (let j = i + 1; j < state.drops.length; j++) {
				const b = state.drops[j];
				if (Math.hypot(a.x-b.x,a.y-b.y) >= (a.r+b.r)*.8 || (a.separateUntil || 0) > performance.now() || (b.separateUntil || 0) > performance.now()) continue;
				const mass = a.r*a.r+b.r*b.r;
				a.x = (a.x*a.r*a.r+b.x*b.r*b.r)/mass;
				a.y = (a.y*a.r*a.r+b.y*b.r*b.r)/mass;
				a.r = Math.sqrt(mass);
				if (state.heldDrop === b) { a.splitRadius = b.splitRadius; state.heldDrop = a; }
				if (state.heldDrop === a) { a.v = 0; a.falling = false; }
				else if (a.r >= 10) { a.falling = true; a.v = Math.min(70, 12+a.r*4); }
				else { a.v = Math.min(60, 8+a.r*3); }
				state.drops.splice(j--,1);
			}
		}
		const held=state.heldDrop;
		if(held){
			held.splitRadius ??= random(14,17);
			if(held.r>=held.splitRadius&&state.drops.length<40){
				const area=held.r*held.r,fallingRadius=Math.sqrt(area*.4),now=performance.now();
				held.r=Math.sqrt(area*.6);held.v=0;held.falling=false;held.separateUntil=now+650;
				held.splitRadius=random(14,17);
				state.drops.push({x:held.x,y:held.y+(held.r+fallingRadius)*.8,r:fallingRadius,v:18+fallingRadius*3,falling:true,separateUntil:now+650,releaseUntil:now+650});
			}
		}
		state.drops = state.drops.filter(drop => drop.y-drop.r*1.3 < state.height);
	};
	const syncRainLenses = state => {
		if(state.kind!=="rainy-window2")return;
		state.lenses ||= new Map();
		const live=new Set(state.drops);
		state.lenses.forEach((lens,drop)=>{if(!live.has(drop)){lens.remove();state.lenses.delete(drop);}});
		state.drops.forEach(drop=>{
			let lens=state.lenses.get(drop);
			if(!lens){
				lens=span("pz-lkc-rain-lens");lens.setAttribute("aria-hidden","true");lens.inert=true;
				const scene=span("pz-lkc-rain-lens-scene");
				const background=window.getComputedStyle(state.card);
				scene.style.backgroundColor=background.backgroundColor;
				scene.style.backgroundImage=background.backgroundImage;
				scene.style.backgroundSize=background.backgroundSize;
				for(const child of state.card.children){
					if(child.classList.contains("pz-lkc-decorative-layer"))continue;
					const copy=child.cloneNode(true);
					copy.querySelectorAll("script, iframe, object[data], object[type], embed, canvas, .pz-lkc-decorative-layer").forEach(node=>node.remove());
					for(const node of [copy,...copy.querySelectorAll("*")]){
						node.removeAttribute("id");node.removeAttribute("name");
						for(const attr of Array.from(node.attributes))if(attr.name.startsWith("on"))node.removeAttribute(attr.name);
						node.classList.remove("lkc-external-wrap","lkc-internal-wrap");
					}
					scene.appendChild(copy);
				}
				lens.appendChild(scene);state.layer.appendChild(lens);state.lenses.set(drop,lens);
			}
			const zoom=1.35,rx=drop.r,ry=drop.r*(1+Math.min(.55,(drop.v||0)/110));
			lens.style.width=rx*2+"px";lens.style.height=ry*2+"px";
			lens.style.transform="translate("+(drop.x-rx)+"px,"+(drop.y-ry)+"px)";
			const scene=lens.firstElementChild;
			scene.style.width=state.width+"px";scene.style.height=state.height+"px";
			scene.style.transform="translate("+(rx-drop.x*zoom)+"px,"+(ry-drop.y*zoom)+"px) scale("+zoom+")";
		});
	};
	const paintRain = state => {
		syncRainLenses(state);
		const {canvas,context:ctx,width,height,drops} = state;
		if (!ctx) return;
		const ratio = Math.min(window.devicePixelRatio || 1,2);
		if (canvas.width !== Math.round(width*ratio)) canvas.width = Math.round(width*ratio);
		if (canvas.height !== Math.round(height*ratio)) canvas.height = Math.round(height*ratio);
		ctx.setTransform(ratio,0,0,ratio,0,0); ctx.clearRect(0,0,width,height);
		drops.forEach(drop => {
			const stretch=1+Math.min(.55,(drop.v||0)/110)+(drop.touchStretch||0);
			ctx.save();ctx.translate(drop.x,drop.y);
			if((drop.touchStretch||0)>.02)ctx.rotate(drop.touchAngle||0);
			ctx.scale(drop.r/Math.sqrt(1+(drop.touchStretch||0)),drop.r*stretch);
			// A soft contact shadow and a bright caustic underneath the bead.
			const shadow=ctx.createRadialGradient(.12,.75,.1,.12,.75,1.3);
			shadow.addColorStop(0,"rgba(15,25,30,.32)");shadow.addColorStop(.55,"rgba(20,30,35,.12)");shadow.addColorStop(1,"rgba(20,30,35,0)");
			ctx.fillStyle=shadow;ctx.beginPath();ctx.ellipse(.12,.75,1.3,.7,0,0,Math.PI*2);ctx.fill();
			ctx.strokeStyle="rgba(255,255,255,.55)";ctx.lineWidth=.16;ctx.beginPath();ctx.ellipse(.05,.64,.68,.4,0,.1,Math.PI-.1);ctx.stroke();
			// A subtly tapered top, with the heavier rounded end below.
			ctx.beginPath();ctx.moveTo(0,-1.05);
			ctx.bezierCurveTo(.65,-1.05,1,-.45,1,.08);
			ctx.bezierCurveTo(1,.72,.55,1.02,0,1.02);
			ctx.bezierCurveTo(-.62,1.02,-1,.65,-1,.08);
			ctx.bezierCurveTo(-1,-.5,-.62,-1.05,0,-1.05);ctx.closePath();
			const body=ctx.createLinearGradient(-.4,-1,.4,1);
			body.addColorStop(0,"rgba(15,30,40,.28)");body.addColorStop(.27,"rgba(220,235,240,.06)");body.addColorStop(.65,"rgba(255,255,255,.04)");body.addColorStop(1,"rgba(250,252,255,.42)");
			ctx.fillStyle=body;ctx.fill();ctx.strokeStyle="rgba(25,45,55,.36)";ctx.lineWidth=.09;ctx.stroke();
			ctx.clip();
			const rim=ctx.createRadialGradient(-.18,-.25,.35,0,0,1.12);
			rim.addColorStop(0,"rgba(0,0,0,0)");rim.addColorStop(.65,"rgba(0,0,0,0)");rim.addColorStop(1,"rgba(10,25,35,.32)");
			ctx.fillStyle=rim;ctx.fillRect(-1.2,-1.2,2.4,2.4);
			const reflection=ctx.createRadialGradient(-.36,-.52,0,-.36,-.52,.55);
			reflection.addColorStop(0,"rgba(255,255,255,.98)");reflection.addColorStop(.25,"rgba(255,255,255,.75)");reflection.addColorStop(.65,"rgba(255,255,255,.17)");reflection.addColorStop(1,"rgba(255,255,255,0)");
			ctx.fillStyle=reflection;ctx.beginPath();ctx.ellipse(-.36,-.52,.55,.34,-.55,0,Math.PI*2);ctx.fill();
			ctx.strokeStyle="rgba(255,255,255,.8)";ctx.lineWidth=.11;ctx.beginPath();ctx.ellipse(-.03,-.03,.79,.85,0,Math.PI*1.06,Math.PI*1.48);ctx.stroke();
			ctx.strokeStyle="rgba(255,255,255,.5)";ctx.lineWidth=.13;ctx.beginPath();ctx.ellipse(.06,.04,.78,.8,0,.26,1.26);ctx.stroke();
			ctx.restore();
		});
	};
	const paintStarRoad=(state,time)=>{
		const {canvas,context:ctx,width,height}=state;if(!ctx)return;
		const ratio=Math.min(window.devicePixelRatio||1,2);
		if(canvas.width!==Math.round(width*ratio))canvas.width=Math.round(width*ratio);
		if(canvas.height!==Math.round(height*ratio))canvas.height=Math.round(height*ratio);
		ctx.setTransform(ratio,0,0,ratio,0,0);ctx.clearRect(0,0,width,height);
		const dt=state.warpLastTime==null?0:Math.min(.1,Math.max(0,(time-state.warpLastTime)/1000));state.warpLastTime=time;
		state.warpView ||= {x:0,y:0,speed:1};
		const pointer=state.warpPointer,active=pointer&&!reducedMotion.matches;
		const boost=active?pointer.speed*Math.exp(-Math.max(0,time-pointer.time)/450):0;
		const blend=1-Math.exp(-5*dt);
		state.warpView.x+=((active?pointer.x:0)-state.warpView.x)*blend;
		state.warpView.y+=((active?pointer.y:0)-state.warpView.y)*blend;
		state.warpView.speed+=((1+Math.min(2.5,boost/500))-state.warpView.speed)*blend;
		state.warpTime=(state.warpTime||0)+(reducedMotion.matches?0:dt*state.warpView.speed);
		const steerX=reducedMotion.matches?0:state.warpView.x,steerY=reducedMotion.matches?0:state.warpView.y;

		if(reducedMotion.matches){state.warpAngularVelocity=0;}
		else{
			const velocity=state.warpAngularVelocity||0,decay=Math.exp(-2.8*dt);
			state.warpRotation=(state.warpRotation||0)+velocity*(1-decay)/2.8;
			state.warpAngularVelocity=Math.abs(velocity*decay)<.002?0:velocity*decay;
		}
		const rotation=reducedMotion.matches?0:(state.warpRotation||0);
		const cx=width*(.5-steerX*.18),cy=height*(.5-steerY*.18),reach=Math.hypot(width,height)*.6,t=reducedMotion.matches?0:state.warpTime;
		ctx.lineCap="round";
		state.stars.forEach(star=>{
			const travel=t/star.duration+star.phase,phase=travel%1;
			const angle=star.angle+Math.floor(travel)*2.399963+rotation,dx=Math.cos(angle),dy=Math.sin(angle);
			const distance=reach*Math.pow(phase,star.acceleration||3);
			const brightness=1;
			const color=star.color||"240,248,255";
			const x=cx+(dx+steerX*.65)*distance,y=cy+(dy+steerY*.65)*distance;
			const centerDistance=Math.hypot(x-cx,y-cy);
			const opacity=Math.min(1,Math.max(0,centerDistance/32));
			const radius=star.size*(.12+phase*1.38);
			const halo=2+brightness*2.5;
			ctx.fillStyle="rgba("+color+","+opacity*(.04+brightness*.17)+")";ctx.beginPath();ctx.arc(x,y,radius*halo,0,Math.PI*2);ctx.fill();
			ctx.fillStyle="rgba("+color+","+opacity*(.12+brightness*.38)+")";ctx.beginPath();ctx.arc(x,y,radius*1.7,0,Math.PI*2);ctx.fill();
			ctx.fillStyle="rgba("+color+","+opacity+")";ctx.beginPath();ctx.arc(x,y,radius,0,Math.PI*2);ctx.fill();
		});
	};
	const requestRain = () => { if (!rainFrame && !document.hidden) rainFrame=window.requestAnimationFrame(renderRain); };
	function renderRain(time) {
		rainFrame=0;if(document.hidden)return;
		if (!reducedMotion.matches && lastRain && time-lastRain<1000/30) { requestRain(); return; }
		const dt=lastRain?Math.min((time-lastRain)/1000,.1):0;lastRain=time;let visible=false;
		states.forEach(state=>{
			if(!["rainy-window", "rainy-window2", "star-road"].includes(state.kind)||!state.card.isConnected||!state.context)return;
			const rect=state.card.getBoundingClientRect();
			if(rect.bottom<=0||rect.top>=window.innerHeight||rect.right<=0||rect.left>=window.innerWidth)return;
			visible=true;if(state.kind==="star-road"){paintStarRoad(state,time);return;}if(!reducedMotion.matches)updateDropPhysics(state,dt);paintRain(state);
		});
		if(visible&&!reducedMotion.matches)requestRain();
	}
	const resizeObserver=typeof ResizeObserver==="function"?new ResizeObserver(()=>scheduleScan()):null;
	const scan=()=>{
		scanFrame=0;const active=new Set();
		document.querySelectorAll(selector).forEach(card=>{
			const kind=window.getComputedStyle(card).getPropertyValue("--pz-lkc-decorative-effect").trim();
			if(!kinds.includes(kind)||!card.clientWidth||!card.clientHeight)return;
			active.add(card);const previous=states.get(card);
			if(previous&&previous.kind===kind&&previous.width===card.clientWidth&&previous.height===card.clientHeight)return;
			if(previous)destroy(previous);
			states.set(card,makeState(card,kind,card.clientWidth,card.clientHeight));
		});
		states.forEach((state,card)=>{if(!active.has(card)){destroy(state);states.delete(card);}});
		if(Array.from(states.values()).some(state=>["rainy-window", "rainy-window2", "star-road"].includes(state.kind)))requestRain();
	};
	const scheduleScan=()=>{if(!scanFrame)scanFrame=window.requestAnimationFrame(scan);};
	const observe=()=>{resizeObserver?.disconnect();document.querySelectorAll(selector).forEach(card=>resizeObserver?.observe(card));scheduleScan();};
	const stateAt=event=>{
		const card=event.target.closest?.(selector),state=states.get(card);
		return state&&window.getComputedStyle(card).getPropertyValue("--pz-lkc-decorative-effect").trim()===state.kind?state:null;
	};
	const localPoint=(state,event)=>{
		const rect=state.card.getBoundingClientRect();
		if(!rect.width||!rect.height)return null;
		return {x:Math.max(0,Math.min(state.width,(event.clientX-rect.left)*state.card.offsetWidth/rect.width-state.card.clientLeft)),y:Math.max(0,Math.min(state.height,(event.clientY-rect.top)*state.card.offsetHeight/rect.height-state.card.clientTop))};
	};
	const releaseRain=state=>{
		const drop=state.heldDrop;
		if(drop){drop.touchStretch=0;if(drop.r>=6){drop.falling=true;drop.v=12+drop.r*3;}else{drop.v=0;}}
		state.rainPointer=null;state.heldDrop=null;
	};
	const steerStarRoad=(state,event)=>{
		const point=localPoint(state,event);if(!point)return;
		const now=performance.now(),previous=state.warpPointer;
		const elapsed=previous?Math.max(.008,(now-previous.time)/1000):0;
		const speed=previous&&elapsed?Math.min(2000,Math.hypot(point.x-previous.localX,point.y-previous.localY)/elapsed):0;
		if(previous&&!reducedMotion.matches){
			const ax=previous.localX-state.width/2,ay=previous.localY-state.height/2;
			const bx=point.x-state.width/2,by=point.y-state.height/2;
			const deadZone=Math.max(8,Math.min(state.width,state.height)*.06);
			if(Math.hypot(ax,ay)>deadZone&&Math.hypot(bx,by)>deadZone){
				const angle=Math.atan2(ax*by-ay*bx,ax*bx+ay*by);
				const distance=(Math.hypot(ax,ay)+Math.hypot(bx,by))/2;
				const influence=Math.min(1,Math.max(0,(distance-deadZone)/Math.max(1,Math.min(state.width,state.height)/2-deadZone)));
				const velocity=-Math.max(-.4,Math.min(.4,angle))*1.4*influence*influence/Math.max(.008,elapsed);
				state.warpAngularVelocity=(state.warpAngularVelocity||0)*.45+Math.max(-6,Math.min(6,velocity))*.55;
			}
		}
		state.warpPointer={x:point.x/state.width*2-1,y:point.y/state.height*2-1,localX:point.x,localY:point.y,speed,time:now};
		requestRain();
	};
	const touchRain=(state,event)=>{
		const point=localPoint(state,event);if(!point)return;
		const now=performance.now(),previous=state.rainPointer;
		const dt=previous?Math.max(.008,(now-previous.time)/1000):.016;
		const dx=previous?point.x-previous.x:0,dy=previous?point.y-previous.y:0;
		const speed=Math.hypot(dx,dy)/dt;
		state.rainPointer={...point,time:now};
		if(!state.heldDrop){
			state.heldDrop=state.drops.find(drop=>{
				if((drop.separateUntil||0)>now||(drop.releaseUntil||0)>now)return false;
				const length=dx*dx+dy*dy;
				const t=previous&&length?Math.max(0,Math.min(1,((drop.x-previous.x)*dx+(drop.y-previous.y)*dy)/length)):1;
				const x=previous?previous.x+t*dx:point.x,y=previous?previous.y+t*dy:point.y;
				return Math.hypot(drop.x-x,drop.y-y)<drop.r+5;
			})||null;
		}
		const drop=state.heldDrop;
		if(drop){
			const follow=1-Math.exp(-22*Math.min(dt,.05));
			drop.x+=(point.x-drop.x)*follow;drop.y+=(point.y-drop.y)*follow;drop.v=0;
			drop.falling=false;drop.vx=0;drop.vy=0;
			drop.touchStretch=Math.min(.7,speed/1100);
			drop.touchAngle=Math.atan2(dy,dx)-Math.PI/2;
			if(speed>350){
				drop.falling=true;drop.v=12+drop.r*3;
				drop.vx=Math.max(-45,Math.min(45,dx/dt*.06));
				drop.vy=Math.max(-15,Math.min(30,dy/dt*.04));
				drop.touchStretch=0;drop.releaseUntil=now+180;state.heldDrop=null;
			}
			updateDropPhysics(state,0);
		}
		paintRain(state);requestRain();
	};
	const spotlight=(state,event)=>{
		const point=localPoint(state,event);if(!point)return;
		props(state.layer,{"pointer-x":`${point.x}px`,"pointer-y":`${point.y}px`});state.layer.classList.add("pz-lkc-light-active");
	};
	const confetti=(state,event,count=24)=>{
		if(reducedMotion.matches)return;const point=localPoint(state,event);if(!point)return;
		state.lastConfetti = performance.now();
		while(state.layer.children.length + count > 96) {
			const oldest = state.layer.firstElementChild, expiry = state.pieces.get(oldest);
			window.clearTimeout(expiry); state.timers.delete(expiry); state.pieces.delete(oldest); oldest.remove();
		}
		for(let i=0;i<count;i++){
			const node=span("pz-lkc-confetti-piece"),dx=random(-150,150),duration=random(1.5,2.4);
			node.style.left=`${point.x}px`;node.style.top=`${point.y}px`;
			props(node,{size:`${random(4,7)}px`,color:palette[i%palette.length],duration:`${duration}s`,"mid-x":`${dx*.5}px`,"mid-y":`${random(-95,-30)}px`,"end-x":`${dx}px`,"end-y":`${state.height+40-point.y}px`,rotation:`${random(-720,720)}deg`});
			state.layer.appendChild(node);
			const expiry = after(state,()=>{ node.remove(); state.pieces.delete(node); },duration*1000+100);
			state.pieces.set(node,expiry);
		}
	};
	const trail=(state,event)=>{
		if(reducedMotion.matches)return;
		const now=performance.now();if(now-state.lastTrail<16)return;
		const point=localPoint(state,event);if(!point)return;
		const previous=state.point||point,dx=point.x-previous.x,dy=point.y-previous.y;
		if(state.point&&Math.hypot(dx,dy)<1)return;
		state.point=point;state.lastTrail=now;
		while(state.layer.children.length>=60){const node=state.layer.firstElementChild,id=state.pieces.get(node);window.clearTimeout(id);state.timers.delete(id);state.pieces.delete(node);node.remove();}
		const node=span("pz-lkc-trail-segment");node.style.left=`${previous.x}px`;node.style.top=`${previous.y}px`;node.style.width=`${Math.max(2,Math.hypot(dx,dy))}px`;node.style.transform=`rotate(${Math.atan2(dy,dx)}rad)`;
		state.layer.appendChild(node);const expiry=after(state,()=>{node.remove();state.pieces.delete(node);},700);state.pieces.set(node,expiry);
	};
	const clearLights=()=>states.forEach(state=>{state.layer.classList.remove("pz-lkc-light-active");if(state.kind==="trail")state.point=null;if(state.kind==="star-road"){state.warpPointer=null;state.warpLastTime=null;}if(["rainy-window", "rainy-window2"].includes(state.kind)){releaseRain(state);}});
	const init=()=>{
		new MutationObserver(observe).observe(document.documentElement,{childList:true,subtree:true});
		document.addEventListener("pointerover",event=>{if(event.pointerType==="touch")return;const state=stateAt(event);if(!state)return;if(state.kind==="spotlight")spotlight(state,event);if(state.kind==="trail")trail(state,event);if(state.kind==="confetti"&&!state.card.contains(event.relatedTarget))confetti(state,event);},{passive:true});
		document.addEventListener("pointermove",event=>{if(event.pointerType==="touch")return;const state=stateAt(event);if(["rainy-window", "rainy-window2"].includes(state?.kind))touchRain(state,event);if(state?.kind==="star-road")steerStarRoad(state,event);if(state?.kind==="spotlight")spotlight(state,event);if(state?.kind==="trail")trail(state,event);if(state?.kind==="confetti"&&performance.now()-state.lastConfetti>=60)confetti(state,event,4);},{passive:true});
		document.addEventListener("pointerout",event=>{const state=stateAt(event);if(state&&!state.card.contains(event.relatedTarget)){state.layer.classList.remove("pz-lkc-light-active");if(state.kind==="trail")state.point=null;if(state.kind==="star-road"){state.warpPointer=null;state.warpLastTime=null;}if(["rainy-window", "rainy-window2"].includes(state.kind))releaseRain(state);}});
		document.addEventListener("pointerdown",event=>{const state=stateAt(event);if(!state)return;if(state.kind==="trail")trail(state,event);if(state.kind==="confetti")confetti(state,event);if(state.kind==="spotlight"){spotlight(state,event);if(event.pointerType==="touch")after(state,()=>state.layer.classList.remove("pz-lkc-light-active"),1500);}},{passive:true});
		const refreshLenses=()=>{states.forEach(state=>{state.lenses?.forEach(lens=>lens.remove());state.lenses?.clear();});scheduleScan();requestRain();};
		document.addEventListener("input",refreshLenses,true);document.addEventListener("change",refreshLenses,true);
		document.addEventListener("scroll",()=>{clearLights();requestRain();},true);
		window.addEventListener("resize",scheduleScan);window.addEventListener("load",observe);window.addEventListener("blur",clearLights);
		reducedMotion.addEventListener("change",()=>{clearLights();states.forEach(state=>{if(state.kind==="confetti"||state.kind==="trail"){state.timers.forEach(id=>window.clearTimeout(id));state.timers.clear();state.pieces.clear();while(state.layer.firstElementChild)state.layer.firstElementChild.remove();}});lastRain=0;requestRain();});
		document.addEventListener("visibilitychange",()=>{if(document.hidden){clearLights();window.cancelAnimationFrame(rainFrame);rainFrame=0;lastRain=0;}else requestRain();});
		observe();
	};
	if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",init,{once:true});else init();
})();
