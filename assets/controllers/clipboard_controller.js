import { Controller } from '@hotwired/stimulus';

/*
 * Copie un texte dans le presse-papiers et affiche "Copié !" pendant 2 s.
 *
 *   <button data-controller="clipboard" data-clipboard-text-value="DUPONT" data-action="clipboard#copy">
 *     <span data-clipboard-target="label">Copier</span>
 *   </button>
 */
export default class extends Controller {
    static targets = ['label'];
    static values = { text: String };

    async copy() {
        const label = this.hasLabelTarget ? this.labelTarget : null;
        const initial = this.initialLabel ??= label?.textContent;
        try {
            await navigator.clipboard.writeText(this.textValue);
            if (label) {
                label.textContent = 'Copié !';
            }
        } catch {
            // Presse-papiers indisponible (ex. http non sécurisé) : on laisse le code visible
            if (label) {
                label.textContent = this.textValue;
            }
        }
        clearTimeout(this.timer);
        this.timer = setTimeout(() => {
            if (label) {
                label.textContent = initial;
            }
        }, 2000);
    }

    disconnect() {
        clearTimeout(this.timer);
    }
}
