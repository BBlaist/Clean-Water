export function initComparisons() {
    document.querySelectorAll('.img-comp-overlay').forEach((overlay) => {
        if (overlay.dataset.comparisonReady === 'true') {
            return;
        }

        const container = overlay.parentElement;
        const image = overlay.querySelector('img');

        if (!container || !image) {
            return;
        }

        const { width, height, left } = container.getBoundingClientRect();

        if (width === 0 || height === 0) {
            return;
        }

        image.style.width = `${width}px`;
        image.style.height = `${height}px`;
        image.style.maxWidth = 'none';
        overlay.style.width = `${width / 2}px`;

        const slider = document.createElement('div');
        slider.className = 'img-comp-slider';
        slider.setAttribute('role', 'slider');
        slider.setAttribute('tabindex', '0');
        slider.setAttribute('aria-label', 'Vergelijk de twee strandfoto’s');
        slider.setAttribute('aria-valuemin', '0');
        slider.setAttribute('aria-valuemax', '100');
        slider.setAttribute('aria-valuenow', '50');
        container.insertBefore(slider, overlay);

        let isDragging = false;

        function setPosition(position) {
            const clampedPosition = Math.max(0, Math.min(width, position));
            const percentage = Math.round((clampedPosition / width) * 100);

            overlay.style.width = `${clampedPosition}px`;
            slider.style.left = `${clampedPosition}px`;
            slider.style.top = `${height / 2}px`;
            slider.setAttribute('aria-valuenow', `${percentage}`);
        }

        function moveToPointer(event) {
            setPosition(event.clientX - left);
        }

        slider.addEventListener('pointerdown', (event) => {
            event.preventDefault();
            isDragging = true;
            slider.focus();
            moveToPointer(event);
        });

        window.addEventListener('pointermove', (event) => {
            if (isDragging) {
                moveToPointer(event);
            }
        });

        window.addEventListener('pointerup', () => {
            isDragging = false;
        });

        slider.addEventListener('keydown', (event) => {
            const currentPosition = parseFloat(overlay.style.width);
            const step = event.shiftKey ? 50 : 10;

            if (event.key === 'ArrowLeft') {
                setPosition(currentPosition - step);
            } else if (event.key === 'ArrowRight') {
                setPosition(currentPosition + step);
            } else if (event.key === 'Home') {
                setPosition(0);
            } else if (event.key === 'End') {
                setPosition(width);
            } else {
                return;
            }

            event.preventDefault();
        });

        setPosition(width / 2);
        overlay.dataset.comparisonReady = 'true';
    });
}
