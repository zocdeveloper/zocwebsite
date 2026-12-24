/**
 * Phone fields' country-code dropdown (Countries::select()).
 *
 * Closed, an option reads "🇨🇦 +1" so the field stays narrow; while the list is open each option shows the
 * country's name too ("🇨🇦 Canada (+1)", from data-full). The width is held while open so the field doesn't jump.
 */

const setup = (select) => {
	const options = [...select.options].map((option) => ({
		option,
		short: option.text,
		full: option.dataset.full || option.text,
	}));
	let open = false;

	const expand = () => {
		if (open) {
			return;
		}
		open = true;
		select.style.width = `${select.offsetWidth}px`;
		options.forEach(({ option, full }) => {
			option.text = full;
		});
	};

	const collapse = () => {
		open = false;
		options.forEach(({ option, short }) => {
			option.text = short;
		});
		select.style.width = '';
	};

	['mousedown', 'focus', 'keydown'].forEach((type) =>
		select.addEventListener(type, expand)
	);
	['change', 'blur'].forEach((type) =>
		select.addEventListener(type, collapse)
	);
};

const init = () =>
	document
		.querySelectorAll('select[autocomplete="tel-country-code"]')
		.forEach(setup);

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', init);
} else {
	init();
}
