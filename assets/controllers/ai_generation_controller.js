import { Controller } from '@hotwired/stimulus';

/*
 * Simulation de la "Génération par IA" (POC, aucun appel réel) :
 *   1. écran d'attente (marmite animée + messages qui défilent + barre de progression) ;
 *   2. révélation des recettes générées, une par une.
 *
 *   <div data-controller="ai-generation" data-ai-generation-messages-value='["…","…"]'>
 *     <button data-action="ai-generation#generate">Générer</button>
 *     <div data-ai-generation-target="loader" hidden>
 *       <p data-ai-generation-target="message"></p>
 *       <div data-ai-generation-target="progress"></div>
 *     </div>
 *     <section data-ai-generation-target="results" hidden><article>…</article></section>
 *   </div>
 */
const wait = (ms) => new Promise((resolve) => { setTimeout(resolve, ms); });

export default class extends Controller {
    static targets = ['loader', 'message', 'progress', 'results'];
    static values = {
        messages: Array,
        duration: { type: Number, default: 4500 },
    };

    connect() {
        this.reset = this.reset.bind(this);
        document.addEventListener('turbo:before-cache', this.reset);
    }

    disconnect() {
        document.removeEventListener('turbo:before-cache', this.reset);
        this.reset();
    }

    async generate() {
        if (this.running) {
            return;
        }
        this.running = true;

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const duration = reduced ? 800 : this.durationValue;

        this.resultsTarget.hidden = true;
        this.loaderTarget.hidden = false;
        this.loaderTarget.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 250 });

        this.progressTarget.animate(
            [{ width: '0%' }, { width: '100%' }],
            { duration, easing: 'cubic-bezier(.3, .1, .3, 1)', fill: 'forwards' },
        );

        const messages = this.messagesValue;
        let index = 0;
        this.showMessage(messages[0]);
        this.timer = setInterval(() => {
            index++;
            if (index < messages.length) {
                this.showMessage(messages[index]);
            }
        }, duration / messages.length);

        await wait(duration);
        clearInterval(this.timer);

        await this.loaderTarget.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 250 }).finished;
        this.loaderTarget.hidden = true;

        this.reveal(reduced);
        this.running = false;
    }

    showMessage(text) {
        if (!text) {
            return;
        }
        this.messageTarget.textContent = text;
        this.messageTarget.animate(
            [{ opacity: 0, transform: 'translateY(6px)' }, { opacity: 1, transform: 'translateY(0)' }],
            { duration: 300, easing: 'ease-out' },
        );
    }

    reveal(reduced) {
        this.resultsTarget.hidden = false;
        this.resultsTarget.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
        if (reduced) {
            return;
        }

        this.resultsTarget.querySelectorAll('article').forEach((card, i) => {
            card.animate(
                [
                    { opacity: 0, transform: 'translateY(28px) scale(0.95)' },
                    { opacity: 1, transform: 'translateY(0) scale(1)' },
                ],
                { duration: 500, delay: 200 + i * 160, easing: 'cubic-bezier(.2, .8, .3, 1.1)', fill: 'backwards' },
            );
        });
    }

    reset() {
        clearInterval(this.timer);
        this.running = false;
        if (this.hasLoaderTarget) {
            this.loaderTarget.hidden = true;
        }
    }
}
