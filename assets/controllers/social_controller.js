import { Controller } from '@hotwired/stimulus';

/*
 * Page Social — groupes uniquement (POC, tout est simulé dans le navigateur) :
 *   - créer un groupe (public ou privé) → un code de 6 lettres majuscules est généré ;
 *   - rejoindre un groupe avec son code :
 *       groupe public → on le rejoint directement,
 *       groupe privé  → une demande est envoyée, à valider par un administrateur.
 *
 * Valeurs :
 *   joinable : [{code, name, visibility, memberCount, url}] groupes rejoignables (démo)
 *   codes    : tous les codes existants (pour générer un code unique)
 */
const CODE_REGEX = /^[A-Z]{6}$/;
const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export default class extends Controller {
    static targets = [
        'list', 'groupTemplate',
        'createForm', 'createName', 'createError',
        'joinForm', 'joinCode', 'joinError',
        'toast', 'toastText', 'toastCopy',
    ];

    static values = { joinable: Array, codes: Array };

    connect() {
        this.memberCodes = new Set(Array.from(this.listTarget.querySelectorAll('[data-code]'), (el) => el.dataset.code));
        this.requested = new Set();
    }

    disconnect() {
        clearTimeout(this.toastTimer);
    }

    // ---------- Rejoindre ----------

    // Saisie du code : majuscules, lettres uniquement, 6 caractères max
    formatCode() {
        const input = this.joinCodeTarget;
        input.value = input.value.toUpperCase().replace(/[^A-Z]/g, '').slice(0, 6);
        this.joinErrorTarget.hidden = true;
    }

    join(event) {
        event.preventDefault();
        const code = this.joinCodeTarget.value;

        if (!CODE_REGEX.test(code)) {
            return this.joinFailed('Le code doit contenir exactement 6 lettres majuscules (ex : BRUNCH).');
        }
        if (this.memberCodes.has(code)) {
            return this.joinFailed('Vous faites déjà partie de ce groupe.');
        }
        if (this.requested.has(code)) {
            return this.joinFailed('Vous avez déjà envoyé une demande pour ce groupe.');
        }
        const group = this.joinableValue.find((g) => g.code === code);
        if (!group) {
            return this.joinFailed('Aucun groupe ne correspond à ce code.');
        }

        if (group.visibility === 'public') {
            this.memberCodes.add(code);
            this.addRow({ ...group, memberCount: group.memberCount + 1, status: 'joined' });
            this.showToast(`Vous avez rejoint « ${group.name} » !`);
        } else {
            this.requested.add(code);
            this.addRow({ ...group, status: 'pending' });
            this.showToast(`Demande envoyée à « ${group.name} ». Un administrateur doit l'accepter.`);
        }

        this.joinFormTarget.reset();
        this.closePanels();
    }

    joinFailed(message) {
        this.joinErrorTarget.textContent = message;
        this.joinErrorTarget.hidden = false;
        if (!reducedMotion()) {
            this.joinCodeTarget.closest('.field').animate(
                [{ transform: 'translateX(0)' }, { transform: 'translateX(-6px)' }, { transform: 'translateX(6px)' }, { transform: 'translateX(0)' }],
                { duration: 300 },
            );
        }
    }

    // ---------- Créer ----------

    create(event) {
        event.preventDefault();
        const name = this.createNameTarget.value.trim();
        if (name.length < 3) {
            this.createErrorTarget.hidden = false;
            this.createNameTarget.focus();
            return;
        }
        const visibility = this.createFormTarget.querySelector('input[name="visibility"]:checked').value;
        const code = this.generateCode();

        this.memberCodes.add(code);
        this.addRow({ code, name, visibility, memberCount: 1, url: null, status: 'created' });
        this.showToast(`Groupe « ${name} » créé ! Code d'invitation : ${code}`, code);

        this.createFormTarget.reset();
        this.createErrorTarget.hidden = true;
        this.closePanels();
    }

    hideCreateError() {
        this.createErrorTarget.hidden = true;
    }

    generateCode() {
        const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const taken = new Set([...this.codesValue, ...this.memberCodes, ...this.requested]);
        let code;
        do {
            code = Array.from({ length: 6 }, () => letters[Math.floor(Math.random() * letters.length)]).join('');
        } while (taken.has(code));

        return code;
    }

    // ---------- Liste ----------

    addRow({ code, name, visibility, memberCount, url, status }) {
        const row = this.groupTemplateTarget.content.firstElementChild.cloneNode(true);
        const link = row.querySelector('[data-link]');
        if (url && status === 'joined') {
            link.href = url;
        } else {
            // Pas encore de page pour un groupe créé ici ou une demande en attente
            link.removeAttribute('href');
            link.querySelector('[data-chevron]').remove();
        }
        link.dataset.code = code;
        row.querySelector('[data-name]').textContent = name;
        row.querySelector('[data-count]').textContent = `${memberCount} membre${memberCount > 1 ? 's' : ''}`;
        row.querySelector(`[data-visibility="${visibility}"]`).hidden = false;
        row.querySelector(`[data-status="${status}"]`).hidden = false;

        this.listTarget.prepend(row);
        if (!reducedMotion()) {
            row.animate(
                [
                    { opacity: 0, transform: 'translateY(-12px) scale(0.97)', backgroundColor: 'var(--color-sage-100)' },
                    { opacity: 1, transform: 'translateY(0) scale(1)', backgroundColor: 'var(--color-sage-100)', offset: 0.4 },
                    { backgroundColor: 'transparent' },
                ],
                { duration: 1300, easing: 'ease-out' },
            );
        }
    }

    // ---------- Notification ----------

    showToast(text, codeToCopy = null) {
        clearTimeout(this.toastTimer);
        this.toastTextTarget.textContent = text;
        this.toastCopyTarget.hidden = !codeToCopy;
        this.toastCopyTarget.dataset.code = codeToCopy ?? '';
        this.toastCopyTarget.textContent = 'Copier le code';
        this.toastTarget.hidden = false;
        if (!reducedMotion()) {
            // Le centrage horizontal est fait par la propriété CSS `translate` (Tailwind) : on n'anime que Y
            this.toastTarget.animate(
                [{ opacity: 0, transform: 'translateY(16px)' }, { opacity: 1, transform: 'translateY(0)' }],
                { duration: 250, easing: 'ease-out' },
            );
        }
        this.toastTimer = setTimeout(() => { this.toastTarget.hidden = true; }, codeToCopy ? 9000 : 5000);
    }

    async copyCode() {
        const code = this.toastCopyTarget.dataset.code;
        try {
            await navigator.clipboard.writeText(code);
            this.toastCopyTarget.textContent = 'Copié !';
        } catch {
            this.toastCopyTarget.textContent = code;
        }
    }

    closePanels() {
        this.application.getControllerForElementAndIdentifier(this.element, 'panels')?.close();
    }
}
