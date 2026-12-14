import { Controller } from '@hotwired/stimulus';

/*
 * Transition animée au clic sur "Se connecter" :
 *   1. un cercle vert part du bouton et recouvre l'écran ;
 *   2. le logo Cookiia apparaît au centre ;
 *   3. le logo grossit et s'efface pendant que le fond repasse en crème ;
 *   4. navigation vers l'URL du lien (via Turbo si disponible).
 *
 *   <div data-controller="login-transition">
 *     <a href="/planning" data-action="login-transition#play">Se connecter</a>
 *     <div data-login-transition-target="overlay" hidden>
 *       <div data-login-transition-target="fade"></div>
 *       <div data-login-transition-target="logo">…</div>
 *     </div>
 *   </div>
 *
 * Si l'utilisateur a demandé à réduire les animations, le lien fonctionne normalement.
 */
export default class extends Controller {
    static targets = ['overlay', 'fade', 'logo'];

    connect() {
        // Évite que Turbo mette en cache la page avec l'overlay affiché (bouton "Retour")
        this.reset = this.reset.bind(this);
        document.addEventListener('turbo:before-cache', this.reset);
    }

    disconnect() {
        document.removeEventListener('turbo:before-cache', this.reset);
    }

    async play(event) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        event.preventDefault();
        if (this.playing) {
            return;
        }
        this.playing = true;

        const url = event.currentTarget.href;
        const { x, y } = this.origin(event);

        this.overlayTarget.hidden = false;

        // 1. Cercle qui s'étend depuis le bouton
        await this.overlayTarget.animate(
            [
                { clipPath: `circle(0px at ${x}px ${y}px)` },
                { clipPath: `circle(150vmax at ${x}px ${y}px)` },
            ],
            { duration: 650, easing: 'cubic-bezier(.7, 0, .3, 1)', fill: 'forwards' },
        ).finished;

        // 2. Le logo apparaît avec un léger rebond
        await this.logoTarget.animate(
            [
                { transform: 'scale(.4)', opacity: 0 },
                { transform: 'scale(1.08)', opacity: 1, offset: 0.7 },
                { transform: 'scale(1)', opacity: 1 },
            ],
            { duration: 550, easing: 'ease-out', fill: 'forwards' },
        ).finished;

        // 3. Le logo grossit et s'efface, le fond devient crème (couleur des pages)
        const zoom = this.logoTarget.animate(
            [
                { transform: 'scale(1)', opacity: 1 },
                { transform: 'scale(14)', opacity: 0 },
            ],
            { duration: 750, delay: 150, easing: 'cubic-bezier(.6, 0, .9, .4)', fill: 'forwards' },
        );
        this.fadeTarget.animate(
            [{ opacity: 0 }, { opacity: 1 }],
            { duration: 450, delay: 450, easing: 'ease-in', fill: 'forwards' },
        );
        await zoom.finished;

        // 4. Navigation
        if (window.Turbo) {
            window.Turbo.visit(url);
        } else {
            window.location.assign(url);
        }
    }

    reset() {
        this.playing = false;
        this.overlayTarget.hidden = true;
        [this.overlayTarget, this.fadeTarget, this.logoTarget].forEach((el) => {
            el.getAnimations().forEach((animation) => animation.cancel());
        });
    }

    // Point de départ du cercle : position du clic, ou centre du bouton (clavier)
    origin(event) {
        if (event.clientX || event.clientY) {
            return { x: event.clientX, y: event.clientY };
        }
        const rect = event.currentTarget.getBoundingClientRect();

        return { x: rect.left + rect.width / 2, y: rect.top + rect.height / 2 };
    }
}
