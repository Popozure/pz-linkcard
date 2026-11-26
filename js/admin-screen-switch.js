(() => {
	function initAdminScreenSwitchAnimation() {
		const dashboard = document.querySelector(".pz-dashboard, .pz-card-list");
        if (!dashboard) return;
        const isSettings = dashboard.classList.contains("pz-settings");
		const isCacheman = (dashboard.classList.contains("pz-cacheman") || dashboard.classList.contains("pz-card-list"));
		if (!isSettings && !isCacheman) return;
		const switchLink = document.querySelector('#pz-infobar .pz-infobar-switch[href]');
		if (!switchLink) return;

		let navigating = false;
		const navigate = targetUrl => {
			if (navigating) {
				return;
			}
			if (!targetUrl) return;
			navigating = true;

			if (window.matchMedia?.("(prefers-reduced-motion: reduce)").matches) {
				window.location.assign(targetUrl);
				window.setTimeout(() => { navigating = false; }, 1000);
				return;
			}

			const startRect = switchLink.getBoundingClientRect();
			const bodyStyle = window.getComputedStyle(document.body);
			const overlayTop = document.getElementById("pz-infobar")?.getBoundingClientRect().bottom || parseFloat(bodyStyle.getPropertyValue("--pz-overlay-top")) || 0;
			const adminMenu = document.getElementById("adminmenuwrap");
            const overlayLeft = adminMenu && window.getComputedStyle(adminMenu).display !== "none" ? Math.max(0, adminMenu.getBoundingClientRect().right) : 0;
			const endRect = {
				top: Math.max(0, overlayTop),
				left: Math.max(0, overlayLeft),
				right: window.innerWidth,
				bottom: window.innerHeight,
			};
			endRect.width = Math.max(0, endRect.right - endRect.left);
			endRect.height = Math.max(0, endRect.bottom - endRect.top);
			const frame = document.createElement("div");
			frame.className = "pz-manager-switch-frame";
			frame.setAttribute("aria-hidden", "true");
			Object.assign(frame.style, {
				top: `${startRect.top}px`,
				left: `${startRect.left}px`,
				width: `${startRect.width}px`,
				height: `${startRect.height}px`,
			});
			document.body.appendChild(frame);

			frame.animate([
				{
					top: `${startRect.top}px`,
					left: `${startRect.left}px`,
					width: `${startRect.width}px`,
					height: `${startRect.height}px`,
					borderRadius: "6px",
				},
				{
					top: `${endRect.top}px`,
					left: `${endRect.left}px`,
					width: `${endRect.width}px`,
					height: `${endRect.height}px`,
					borderRadius: "0",
				},
			], {
				duration: 300,
				easing: "cubic-bezier(0.22, 1, 0.36, 1)",
				fill: "forwards",
			});

			window.setTimeout(() => {
				frame.remove();
				window.location.assign(targetUrl);
				window.setTimeout(() => { navigating = false; }, 1000);
			}, 340);
		};

		switchLink.addEventListener("click", event => {
			if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.altKey || event.metaKey || event.shiftKey) return;
			event.preventDefault();
			navigate(switchLink.href);
		});

		document.addEventListener("keydown", event => {
			if (event.ctrlKey || event.altKey || event.metaKey || event.shiftKey || event.isComposing || event.key !== "F4") return;
			const targetUrl = switchLink.href;
			if (!targetUrl) return;

			event.preventDefault();
			navigate(targetUrl);
		});
	}

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAdminScreenSwitchAnimation, { once: true });
    else initAdminScreenSwitchAnimation();
})();
