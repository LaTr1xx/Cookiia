import { Controller } from '@hotwired/stimulus';

/*
 * Affiche / masque le contenu d'un champ mot de passe.
 */
export default class extends Controller {
    static targets = ['input', 'showIcon', 'hideIcon'];

    toggle() {
        const visible = this.inputTarget.type === 'password';
        this.inputTarget.type = visible ? 'text' : 'password';
        this.showIconTarget.classList.toggle('hidden', visible);
        this.hideIconTarget.classList.toggle('hidden', !visible);
    }
}
