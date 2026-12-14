import { Controller } from '@hotwired/stimulus';

/*
 * Bascule entre les onglets "Connexion" et "Inscription".
 *
 * Usage :
 *   <div data-controller="auth-tabs">
 *     <button data-auth-tabs-target="tab" data-panel="login" data-action="auth-tabs#select">…</button>
 *     <section data-auth-tabs-target="panel" data-panel="login">…</section>
 *   </div>
 */
export default class extends Controller {
    static targets = ['tab', 'panel'];
    static values = { active: { type: String, default: 'login' } };

    select(event) {
        this.activeValue = event.currentTarget.dataset.panel;
    }

    activeValueChanged(active) {
        this.tabTargets.forEach((tab) => {
            tab.setAttribute('aria-selected', String(tab.dataset.panel === active));
        });
        this.panelTargets.forEach((panel) => {
            panel.hidden = panel.dataset.panel !== active;
        });
    }
}
