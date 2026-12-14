import { Controller } from '@hotwired/stimulus';

/*
 * Filtre côté client d'une liste de recettes, par texte et par catégorie.
 *
 *   <div data-controller="recipe-filter">
 *     <input data-recipe-filter-target="query" data-action="input->recipe-filter#apply">
 *     <input type="radio" value="plats" data-action="recipe-filter#selectCategory">
 *     <article data-recipe-filter-target="item" data-name="Poivrons farcis" data-category="plats">…</article>
 *     <p data-recipe-filter-target="empty" hidden>Aucune recette</p>
 *   </div>
 */
const normalize = (value) => (value || '')
    .toLowerCase()
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .trim();

export default class extends Controller {
    static targets = ['item', 'query', 'empty'];
    static values = { category: { type: String, default: 'all' } };

    selectCategory(event) {
        this.categoryValue = event.target.value;
    }

    categoryValueChanged() {
        this.apply();
    }

    apply() {
        const query = this.hasQueryTarget ? normalize(this.queryTarget.value) : '';
        let visible = 0;

        this.itemTargets.forEach((item) => {
            const categoryOk = this.categoryValue === 'all' || item.dataset.category === this.categoryValue;
            const queryOk = query === '' || normalize(item.dataset.name).includes(query);
            item.hidden = !(categoryOk && queryOk);
            if (!item.hidden) {
                visible++;
            }
        });

        if (this.hasEmptyTarget) {
            this.emptyTarget.hidden = visible > 0;
        }
    }
}
