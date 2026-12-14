import { Controller } from '@hotwired/stimulus';

/*
 * Bouton bascule (ex. cœur "favori") : inverse aria-pressed au clic.
 * Le style se fait en CSS via aria-pressed:… (Tailwind).
 *
 * Avec data-pressed-pop-value="true" :
 *   - activation   → le bouton "pop" et projette de petites particules ;
 *   - désactivation → le bouton se rétracte brièvement.
 *
 *   <button aria-pressed="false" data-controller="pressed" data-pressed-pop-value="true"
 *           data-action="pressed#toggle">…</button>
 */
const PARTICLE_COLORS = ['bg-forest-500', 'bg-sage-200', 'bg-amber-300', 'bg-forest-700'];

export default class extends Controller {
    static values = { pop: Boolean };

    toggle(event) {
        event.preventDefault();
        event.stopPropagation();
        const pressed = this.element.getAttribute('aria-pressed') !== 'true';
        this.element.setAttribute('aria-pressed', String(pressed));

        if (!this.popValue || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        pressed ? this.pop() : this.shrink();
    }

    pop() {
        this.element.animate(
            [
                { transform: 'scale(1)' },
                { transform: 'scale(1.35)', offset: 0.35 },
                { transform: 'scale(0.9)', offset: 0.7 },
                { transform: 'scale(1)' },
            ],
            { duration: 450, easing: 'ease-out' },
        );

        const count = 10;
        for (let i = 0; i < count; i++) {
            const angle = (i / count) * Math.PI * 2;
            const distance = 22 + Math.random() * 10;
            const dx = Math.cos(angle) * distance;
            const dy = Math.sin(angle) * distance;

            const particle = document.createElement('span');
            particle.className = `pointer-events-none absolute left-1/2 top-1/2 size-1.5 rounded-full ${PARTICLE_COLORS[i % PARTICLE_COLORS.length]}`;
            this.element.append(particle);

            particle.animate(
                [
                    { transform: 'translate(-50%, -50%) scale(1)', opacity: 1 },
                    { transform: `translate(calc(-50% + ${dx}px), calc(-50% + ${dy}px)) scale(0.2)`, opacity: 0 },
                ],
                { duration: 550 + Math.random() * 150, easing: 'cubic-bezier(.2, .6, .3, 1)' },
            ).finished.then(() => particle.remove());
        }
    }

    shrink() {
        this.element.animate(
            [{ transform: 'scale(1)' }, { transform: 'scale(0.75)' }, { transform: 'scale(1)' }],
            { duration: 300, easing: 'ease-in-out' },
        );
    }
}
