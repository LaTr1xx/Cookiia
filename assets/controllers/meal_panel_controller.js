import { Controller } from '@hotwired/stimulus';

/*
 * Ouvre le panneau de détail d'un repas du planning.
 *
 *   <div data-controller="meal-panel" data-action="keydown.esc@window->meal-panel#close">
 *     <button data-action="meal-panel#open" data-meal-panel-id-param="carbonara">…</button>
 *     <aside data-meal-panel-target="panel" data-meal-id="carbonara" hidden>…</aside>
 *   </div>
 */
export default class extends Controller {
    static targets = ['panel'];

    open({ params: { id } }) {
        this.panelTargets.forEach((panel) => {
            panel.hidden = panel.dataset.mealId !== id;
        });
    }

    close() {
        this.panelTargets.forEach((panel) => {
            panel.hidden = true;
        });
    }
}
