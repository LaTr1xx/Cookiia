import { Controller } from '@hotwired/stimulus';

/*
 * Discussion de groupe simulée (POC, rien n'est envoyé au serveur) :
 * le message de l'utilisateur s'affiche, puis un membre au hasard "écrit…" et répond.
 *
 * Les gabarits <template> contiennent des éléments data-field="text|time|name|initial".
 */
const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const pick = (list) => list[Math.floor(Math.random() * list.length)];

export default class extends Controller {
    static targets = ['messages', 'input', 'mineTemplate', 'otherTemplate', 'typing', 'typingName'];
    static values = { members: Array, replies: Array };

    connect() {
        this.scrollToBottom(false);
    }

    disconnect() {
        clearTimeout(this.typingTimer);
        clearTimeout(this.replyTimer);
    }

    send(event) {
        event.preventDefault();
        const text = this.inputTarget.value.trim();
        if (text === '') {
            return;
        }
        this.append(this.mineTemplateTarget, { text });
        this.inputTarget.value = '';
        this.inputTarget.focus();
        this.scheduleReply();
    }

    scheduleReply() {
        clearTimeout(this.typingTimer);
        clearTimeout(this.replyTimer);
        if (this.membersValue.length === 0 || this.repliesValue.length === 0) {
            return;
        }
        const member = pick(this.membersValue);

        this.typingTimer = setTimeout(() => {
            this.typingNameTarget.textContent = member.name;
            this.typingTarget.hidden = false;
            this.scrollToBottom();
        }, 900);

        this.replyTimer = setTimeout(() => {
            this.typingTarget.hidden = true;
            this.append(this.otherTemplateTarget, { ...member, text: pick(this.repliesValue) });
        }, 2600);
    }

    append(template, data) {
        const node = template.content.firstElementChild.cloneNode(true);
        node.querySelectorAll('[data-field]').forEach((el) => {
            const field = el.dataset.field;
            if (field === 'time') {
                el.textContent = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
            } else if (field === 'initial') {
                el.textContent = data.initial;
                el.classList.add(data.color);
            } else {
                el.textContent = data[field] ?? '';
            }
        });

        // Le message s'insère avant l'indicateur "… écrit"
        this.messagesTarget.insertBefore(node, this.typingTarget);

        if (!reducedMotion()) {
            node.animate(
                [{ opacity: 0, transform: 'translateY(12px) scale(0.98)' }, { opacity: 1, transform: 'translateY(0) scale(1)' }],
                { duration: 300, easing: 'cubic-bezier(.2, .8, .3, 1.1)' },
            );
        }
        this.scrollToBottom();
    }

    scrollToBottom(smooth = true) {
        this.messagesTarget.scrollTo({
            top: this.messagesTarget.scrollHeight,
            behavior: smooth && !reducedMotion() ? 'smooth' : 'auto',
        });
    }
}
