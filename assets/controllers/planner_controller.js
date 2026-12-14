import { Controller } from '@hotwired/stimulus';

/*
 * Planification automatique simulée (POC, rien n'est enregistré).
 *
 * Chaque créneau vide contient, caché, le repas suggéré par le serveur :
 *   <div data-planner-target="slot">
 *     <button data-empty data-action="planner#fillOne">Ajouter un repas</button>
 *     <div data-suggestion hidden>…carte du repas…</div>
 *   </div>
 *
 * "Planifier" révèle les suggestions une par une (effet de cartes distribuées),
 * puis affiche une notification avec "Annuler".
 */
const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const wait = (ms) => new Promise((resolve) => { setTimeout(resolve, ms); });

export default class extends Controller {
    static targets = ['slot', 'trigger', 'idle', 'busy', 'toast', 'toastText', 'undo'];

    disconnect() {
        clearTimeout(this.toastTimer);
    }

    async plan() {
        if (this.running) {
            return;
        }
        const slots = this.emptySlots();
        if (slots.length === 0) {
            this.showToast('Votre semaine est déjà complète !', false);
            return;
        }

        this.running = true;
        this.setBusy(true);
        const reduced = reducedMotion();

        if (!reduced) {
            await wait(600); // petit temps de "réflexion"
        }
        for (const slot of slots) {
            this.fill(slot, reduced);
            if (!reduced) {
                await wait(170);
            }
        }

        this.lastFilled = slots;
        this.setBusy(false);
        this.running = false;
        this.showToast(`${slots.length} repas ajoutés à votre planning.`, true);
    }

    // Clic sur "Ajouter un repas" : remplit uniquement ce créneau
    fillOne(event) {
        const slot = event.currentTarget.closest('[data-planner-target~="slot"]');
        if (!slot || slot.dataset.filled === 'true') {
            return;
        }
        this.fill(slot, reducedMotion());
        this.lastFilled = [slot];
        const name = slot.querySelector('[data-suggestion]').dataset.mealName;
        this.showToast(`${name} ajouté à votre planning.`, true);
    }

    undo() {
        const slots = this.lastFilled ?? [];
        this.lastFilled = null;
        this.hideToast();
        slots.forEach((slot) => {
            slot.dataset.filled = 'false';
            slot.querySelector('[data-suggestion]').hidden = true;
            const empty = slot.querySelector('[data-empty]');
            empty.hidden = false;
            if (!reducedMotion()) {
                empty.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 300 });
            }
        });
    }

    fill(slot, reduced) {
        slot.dataset.filled = 'true';
        slot.querySelector('[data-empty]').hidden = true;
        const card = slot.querySelector('[data-suggestion]');
        card.hidden = false;

        if (!reduced) {
            const tilt = (Math.random() * 10 - 5).toFixed(1);
            card.animate(
                [
                    { opacity: 0, transform: `translateY(-48px) rotate(${tilt}deg) scale(0.8)` },
                    { opacity: 1, transform: 'translateY(4px) rotate(0deg) scale(1.03)', offset: 0.7 },
                    { opacity: 1, transform: 'translateY(0) rotate(0deg) scale(1)' },
                ],
                { duration: 520, easing: 'cubic-bezier(.2, .8, .3, 1)' },
            );
        }
    }

    emptySlots() {
        return this.slotTargets.filter((slot) => slot.dataset.filled !== 'true');
    }

    setBusy(busy) {
        this.triggerTarget.disabled = busy;
        this.idleTarget.hidden = busy;
        this.busyTarget.hidden = !busy;
    }

    showToast(text, undoable) {
        clearTimeout(this.toastTimer);
        this.toastTextTarget.textContent = text;
        this.undoTarget.hidden = !undoable;
        this.toastTarget.hidden = false;
        if (!reducedMotion()) {
            // Le centrage horizontal est fait par la propriété CSS `translate` (Tailwind) : on n'anime que Y
            this.toastTarget.animate(
                [{ opacity: 0, transform: 'translateY(16px)' }, { opacity: 1, transform: 'translateY(0)' }],
                { duration: 250, easing: 'ease-out' },
            );
        }
        this.toastTimer = setTimeout(() => this.hideToast(), 6000);
    }

    hideToast() {
        clearTimeout(this.toastTimer);
        this.toastTarget.hidden = true;
    }
}
