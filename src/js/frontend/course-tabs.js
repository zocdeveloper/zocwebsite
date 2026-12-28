/**
 * Course pages, the tab bar under the hero (CourseSections::tabs()): marks the section being read.
 *
 * The current tab gets aria-current (the styles draw the blue line from it) and, where the bar scrolls sideways, is
 * kept in view. After a click the clicked tab stays current while the page glides to its section. The bar's edges
 * fade while there are more tabs that way. Without this script the tabs are plain links.
 */
const bar = document.querySelector('.zoc-tabs');
const list = bar?.querySelector('.zoc-tabs__list');

// Sections land 130px from the top (scroll-margin-top); one counts as current from a little below that.
const READING_LINE = 170;
const SETTLE_MS = 150;

if (list) {
	const tabs = [...list.querySelectorAll('a[href^="#"]')]
		.map((link) => ({
			link,
			section: document.getElementById(link.hash.slice(1)),
		}))
		.filter((tab) => tab.section);

	let current = null;
	let clicked = null;
	let ticking = false;
	let settle = 0;

	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	const setCurrent = (tab) => {
		if (tab === current) {
			return;
		}
		current?.link.removeAttribute('aria-current');
		tab?.link.setAttribute('aria-current', 'true');
		current = tab;

		if (tab && list.scrollWidth > list.clientWidth) {
			const box = list.getBoundingClientRect();
			const item = tab.link.getBoundingClientRect();
			list.scrollBy({
				left: item.left + item.width / 2 - (box.left + box.width / 2),
				behavior: reducedMotion.matches ? 'auto' : 'smooth',
			});
		}
	};

	const update = () => {
		ticking = false;
		if (clicked) {
			setCurrent(clicked);
			return;
		}
		// The last section whose top has passed the reading line; none while the hero is on screen.
		setCurrent(
			tabs.findLast(
				({ section }) =>
					section.getBoundingClientRect().top <= READING_LINE
			) ?? null
		);
	};

	const edges = () => {
		const max = list.scrollWidth - list.clientWidth;
		list.classList.toggle('has-before', list.scrollLeft > 1);
		list.classList.toggle('has-after', list.scrollLeft < max - 1);
	};

	window.addEventListener(
		'scroll',
		() => {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
			// Scrolling has stopped: back to following the page.
			window.clearTimeout(settle);
			settle = window.setTimeout(() => {
				clicked = null;
			}, SETTLE_MS);
		},
		{ passive: true }
	);

	list.addEventListener('click', (event) => {
		const link = event.target.closest('a');
		clicked = tabs.find((tab) => tab.link === link) ?? null;
		update();
	});

	list.addEventListener('scroll', edges, { passive: true });
	new window.ResizeObserver(edges).observe(list);

	update();
}
