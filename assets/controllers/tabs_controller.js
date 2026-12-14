import { Controller } from '@hotwired/stimulus';

/*
 * Onglets génériques.
 *
 * Usage :
 *   <div data-controller="tabs" data-tabs-active-value="login">
 *     <button data-tabs-target="tab" data-panel="login" data-action="tabs#select">…</button>
 *     <section data-tabs-target="panel" data-panel="login">…</section>
 *   </div>
 *
 * Tout élément avec data-panel="…" et data-action="tabs#select" peut changer d'onglet
 * (pas seulement les onglets eux-mêmes).
 * Le panneau qui apparaît glisse depuis la droite ou la gauche selon le sens du changement.
 * L'attribut data-tabs-active-value est tenu à jour : utilisable en CSS.
 */
export default class extends Controller {
    static targets = ['tab', 'panel'];
    static values = { active: String };

    connect() {
        if (!this.activeValue && this.tabTargets.length > 0) {
            this.activeValue = this.tabTargets[0].dataset.panel;
        }
    }

    select(event) {
        this.activeValue = event.currentTarget.dataset.panel;
    }

    activeValueChanged(active, previous) {
        if (!active) {
            return;
        }
        this.tabTargets.forEach((tab) => {
            tab.setAttribute('aria-selected', String(tab.dataset.panel === active));
        });
        this.panelTargets.forEach((panel) => {
            panel.hidden = panel.dataset.panel !== active;
        });

        if (previous && previous !== active) {
            this.animateIn(active, previous);
        }
    }

    animateIn(active, previous) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        const order = this.panelTargets.map((panel) => panel.dataset.panel);
        const direction = order.indexOf(active) > order.indexOf(previous) ? 1 : -1;
        const panel = this.panelTargets.find((p) => p.dataset.panel === active);

        panel?.animate(
            [
                { opacity: 0, transform: `translateX(${direction * 24}px)` },
                { opacity: 1, transform: 'translateX(0)' },
            ],
            { duration: 350, easing: 'cubic-bezier(.2, .7, .3, 1)' },
        );
    }
}
