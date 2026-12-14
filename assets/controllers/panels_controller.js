import { Controller } from '@hotwired/stimulus';

/*
 * Panneaux flottants / modales génériques.
 *
 *   <div data-controller="panels" data-action="keydown.esc@window->panels#close">
 *     <button data-action="panels#open" data-panels-id-param="carbonara">…</button>
 *     <button data-action="panels#toggle" data-panels-id-param="search">…</button>
 *     <aside data-panels-target="panel" data-panel-id="carbonara" hidden>
 *       <span data-panel-title></span>   ← rempli avec data-panels-title-param si fourni
 *     </aside>
 *   </div>
 */
export default class extends Controller {
    static targets = ['panel'];

    open({ params: { id, title } }) {
        this.panelTargets.forEach((panel) => {
            const match = panel.dataset.panelId === id;
            panel.hidden = !match;
            if (match && title) {
                panel.querySelectorAll('[data-panel-title]').forEach((el) => { el.textContent = title; });
            }
        });
    }

    toggle(event) {
        const panel = this.panelTargets.find((p) => p.dataset.panelId === event.params.id);
        if (panel && !panel.hidden) {
            this.close();
        } else {
            this.open(event);
        }
    }

    close() {
        this.panelTargets.forEach((panel) => { panel.hidden = true; });
    }
}
