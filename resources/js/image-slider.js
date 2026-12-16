export function initComparisons() {
    document.querySelectorAll('.img-comp-overlay').forEach((overlay) => {
        if (overlay.dataset.comparisonReady === 'true') {
            return;
        }

        const container = overlay.parentElement;
        const slider = document.createElement('div');
        slider.className = 'img-comp-slider';
        slider.setAttribute('role', 'slider');
        slider.setAttribute('tabindex', '0');
        slider.setAttribute('aria-label', 'Vergelijk de twee strandfoto’s');
        slider.setAttribute('aria-valuemin', '0');
        slider.setAttribute('aria-valuemax', '100');
        slider.setAttribute('aria-valuenow', '50');
        container.insertBefore(slider, overlay);

        let percentage = 50;

        function setPosition(value) {
            percentage = Math.min(100, Math.max(0, value));
            overlay.style.clipPath = `inset(0 ${100 - percentage}% 0 0)`;
            slider.style.left = `${percentage}%`;
            slider.style.top = '50%';
            slider.setAttribute('aria-valuenow', String(Math.round(percentage)));
        }

        function moveToPointer(event) {
            const {left, width} = container.getBoundingClientRect();
            if (width > 0) {
                setPosition((event.clientX - left) / width * 100);
            }
        }

        slider.addEventListener('pointerdown', (event) => {
            event.preventDefault();
            slider.setPointerCapture(event.pointerId);
            slider.focus({preventScroll: true});
            moveToPointer(event);
        });

        slider.addEventListener('pointermove', (event) => {
            if (slider.hasPointerCapture(event.pointerId)) {
                moveToPointer(event);
            }
        });

        slider.addEventListener('keydown', (event) => {
            const step = event.shiftKey ? 10 : 2;
            const positions = {
                ArrowLeft: percentage - step,
                ArrowRight: percentage + step,
                Home: 0,
                End: 100,
            };
            if (Object.hasOwn(positions, event.key)) {
                event.preventDefault();
                setPosition(positions[event.key]);
            }
        });

        setPosition(percentage);
        overlay.dataset.comparisonReady = 'true';
    });
}
