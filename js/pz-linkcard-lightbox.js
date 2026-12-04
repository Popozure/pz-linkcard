(() => {
    'use strict';
        document.addEventListener('click', event => {
            const link = event.target.closest?.('.pz-card-list a.pz-card-list-thumbnail, .pz-card-list img.pz-card-list-site-icon, .pz-cacheman .pz-man-thumbnail, .pz-cacheman .pz-man-image-box-trigger');
            if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            const sourceImage = link.matches('img') ? link : link.querySelector('img');
            const imageUrl = link.matches('img') ? (link.currentSrc || link.src) : link.href;
            if (!imageUrl) return;
            event.preventDefault();
            document.getElementById('pz-card-thumbnail-lightbox')?.close();
            const dialog = document.createElement('dialog');
            dialog.id = 'pz-card-thumbnail-lightbox';
            dialog.setAttribute('aria-label', pzCardLightbox.imageLabel);
            const close = document.createElement('button');
            close.type = 'button';
            close.className = 'pz-card-lightbox-close';
            close.textContent = '\u00d7';
            close.setAttribute('aria-label', pzCardLightbox.close);
            close.addEventListener('click', () => dialog.close());
            const image = document.createElement('img');
            image.src = imageUrl;
            image.alt = sourceImage?.alt || '';
            const viewport = document.createElement('div');
            viewport.className = 'pz-card-lightbox-viewport';
            viewport.append(image);
            let zoom = 1;
            let baseWidth = 0;
            let baseHeight = 0;
            const setZoom = (requested, clientX, clientY) => {
                if (!baseWidth || !baseHeight) return;
                const nextZoom = Math.max(1, Math.min(5, requested));
                const rect = viewport.getBoundingClientRect();
                const x = clientX === undefined ? viewport.clientWidth / 2 : clientX - rect.left;
                const y = clientY === undefined ? viewport.clientHeight / 2 : clientY - rect.top;
                const ratio = nextZoom / zoom;
                const left = (viewport.scrollLeft + x) * ratio - x;
                const top = (viewport.scrollTop + y) * ratio - y;
                zoom = nextZoom;
                image.style.width = `${baseWidth * zoom}px`;
                image.style.height = `${baseHeight * zoom}px`;
                image.style.cursor = zoom > 1 ? 'zoom-out' : 'zoom-in';
                viewport.scrollLeft = zoom === 1 ? 0 : left;
                viewport.scrollTop = zoom === 1 ? 0 : top;
            };
            const fitImage = () => {
                if (!image.naturalWidth || !image.naturalHeight) return;
                const fit = Math.min(1, Math.max(1, window.innerWidth - 64) / image.naturalWidth,
                    Math.max(1, window.innerHeight - 84) / image.naturalHeight);
                baseWidth = image.naturalWidth * fit;
                baseHeight = image.naturalHeight * fit;
                viewport.style.width = `${baseWidth}px`;
                viewport.style.height = `${baseHeight}px`;
                setZoom(zoom);
            };
            image.addEventListener('load', fitImage);
            image.addEventListener('click', clickEvent => setZoom(zoom > 1 ? 1 : 2, clickEvent.clientX, clickEvent.clientY));
            viewport.addEventListener('wheel', wheelEvent => {
                wheelEvent.preventDefault();
                const unit = wheelEvent.deltaMode === 1 ? 16 : wheelEvent.deltaMode === 2 ? viewport.clientHeight : 1;
                setZoom(zoom * Math.exp(-wheelEvent.deltaY * unit * 0.002), wheelEvent.clientX, wheelEvent.clientY);
            }, {passive: false});
            window.addEventListener('resize', fitImage);
            dialog.append(close, viewport);
            dialog.addEventListener('click', clickEvent => {
                if (clickEvent.target === dialog || clickEvent.target === viewport) dialog.close();
            });
            dialog.addEventListener('close', () => {
                window.removeEventListener('resize', fitImage);
                dialog.remove();
                if (link.isConnected) link.focus({preventScroll: true});
            }, {once: true});
            document.body.append(dialog);
            dialog.showModal();
            if (image.complete) fitImage();
            close.focus({preventScroll: true});
        });
})();
