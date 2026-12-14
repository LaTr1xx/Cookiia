import { Controller } from '@hotwired/stimulus';

/*
 * Demandes d'intégration d'un groupe privé (POC, simulé dans le navigateur) :
 *   Accepter → la personne rejoint la liste des membres ; Refuser → la demande disparaît.
 *
 *   <div data-controller="group-requests">
 *     <li data-group-requests-target="request">
 *       <button data-action="group-requests#accept"
 *               data-group-requests-name-param="Camille" data-group-requests-initial-param="C"
 *               data-group-requests-color-param="bg-violet-500">Accepter</button>
 *       <button data-action="group-requests#refuse">Refuser</button>
 *     </li>
 *     <p data-group-requests-target="empty" hidden>…</p>
 *     <ul data-group-requests-target="members">…</ul>
 *     <span data-group-requests-target="count">5</span>
 *     <template data-group-requests-target="memberTemplate">…[data-initial] [data-name]…</template>
 *   </div>
 */
const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export default class extends Controller {
    static targets = ['request', 'empty', 'pendingCount', 'members', 'count', 'memberTemplate'];

    async accept(event) {
        const { name, initial, color } = event.params;
        await this.dismiss(event.currentTarget, 'translateX(24px)');

        const member = this.memberTemplateTarget.content.firstElementChild.cloneNode(true);
        const avatar = member.querySelector('[data-initial]');
        avatar.textContent = initial;
        avatar.classList.add(color);
        member.querySelector('[data-name]').textContent = name;
        this.membersTarget.append(member);
        this.countTargets.forEach((el) => { el.textContent = String(Number(el.textContent) + 1); });

        if (!reducedMotion()) {
            member.animate(
                [
                    { opacity: 0, transform: 'scale(0.8)', backgroundColor: 'var(--color-sage-100)' },
                    { opacity: 1, transform: 'scale(1)', backgroundColor: 'var(--color-sage-100)', offset: 0.4 },
                    { backgroundColor: 'transparent' },
                ],
                { duration: 1200, easing: 'ease-out' },
            );
        }
    }

    async refuse(event) {
        await this.dismiss(event.currentTarget, 'translateX(-24px)');
    }

    async dismiss(button, direction) {
        const row = button.closest('[data-group-requests-target~="request"]');
        if (!row || row.dataset.leaving) {
            return;
        }
        row.dataset.leaving = 'true';
        if (!reducedMotion()) {
            await row.animate(
                [{ opacity: 1, transform: 'translateX(0)' }, { opacity: 0, transform: direction }],
                { duration: 300, easing: 'ease-in' },
            ).finished;
        }
        row.remove();

        const remaining = this.requestTargets.length;
        this.pendingCountTargets.forEach((el) => { el.textContent = String(remaining); });
        this.emptyTarget.hidden = remaining > 0;
    }
}
