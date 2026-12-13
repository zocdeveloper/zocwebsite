import { __ } from '@wordpress/i18n';
import {
	each,
	accordion,
	reduceMotion,
} from '../../../blocks-shared/view-helpers';

each('.wp-block-zoctech-faq .faq-acc', (group) =>
	accordion(group, { openFirst: true })
);

let uid = 0;

// The questions after the first few stay hidden until the button under the list shows them. The FAQ card (every FAQ
// but the country pages' cards) shows 7 and toggles: View More shows the rest, View Less hides them again. The cards
// (.is-card) show 5, and the .is-peek one 1, and their See More shows the rest and goes away. The CSS only hides
// questions (and only shows the button) once this script has marked the block .is-enhanced, so without JavaScript
// every question is visible.
each('.wp-block-zoctech-faq', (faq) => {
	const group = faq.querySelector('.faq-acc');
	const more = faq.querySelector('.faq-more');
	if (!group || !more) {
		return;
	}
	const card = !faq.classList.contains('is-card');
	let shown = 5;
	if (faq.classList.contains('is-peek')) {
		shown = 1;
	} else if (card) {
		shown = 7;
	}
	faq.classList.add('is-enhanced');
	if (group.querySelectorAll('details').length <= shown) {
		more.classList.add('is-hidden');
		return;
	}
	const link = more.querySelector('a');
	if (!link) {
		return;
	}
	if (!group.id) {
		group.id = 'zoctech-faq-list-' + ++uid;
	}
	link.setAttribute('role', 'button');
	link.setAttribute('aria-controls', group.id);
	link.setAttribute('aria-expanded', 'false');
	if (card) {
		link.textContent = __('View More', 'zoctech');
	}
	link.addEventListener('click', (e) => {
		e.preventDefault();
		if (card && group.classList.contains('is-expanded')) {
			group.classList.remove('is-expanded');
			link.setAttribute('aria-expanded', 'false');
			link.textContent = __('View More', 'zoctech');
			// Back to the top of the section (its scroll margin clears the sticky header).
			faq.scrollIntoView({
				behavior: reduceMotion() ? 'auto' : 'smooth',
				block: 'start',
			});
			return;
		}
		group.classList.add('is-expanded');
		link.setAttribute('aria-expanded', 'true');
		if (card) {
			link.textContent = __('View Less', 'zoctech');
		} else {
			more.classList.add('is-hidden');
		}
		// Keep keyboard focus in the list, on the first question it revealed.
		group
			.querySelectorAll('details')
			[shown]?.querySelector('summary')
			?.focus();
	});
});
