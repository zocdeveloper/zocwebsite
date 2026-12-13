/**
 * Footer link groups: collapsed accordions on phones, plain headings with open lists from 768px up.
 * "Doctorate Programs by Country" is a dropdown on every screen: it starts closed and its heading toggles it.
 *
 * The markup is core Details blocks, open by default, so without JavaScript every group simply shows its links.
 */
const GROUPS = '.zoctech-footer-acc';
const DROPDOWN = 'zoctech-footer-acc-countries';
const PHONE = window.matchMedia('(max-width: 767px)');

const groups = document.querySelectorAll(GROUPS);

// Phones start collapsed; wider screens keep every group open.
const sync = () => {
	groups.forEach((group) => {
		group.open = group.classList.contains(DROPDOWN)
			? false
			: !PHONE.matches;
	});
};

// On wider screens the heading is not a toggle: put back whatever the keyboard closed.
groups.forEach((group) => {
	group.addEventListener('toggle', () => {
		if (
			!PHONE.matches &&
			!group.open &&
			!group.classList.contains(DROPDOWN)
		) {
			group.open = true;
		}
	});
});

sync();
PHONE.addEventListener('change', sync);
