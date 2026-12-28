/**
 * Course pages, "What is the … Framework?": a card beside a ring of icons (CourseSections::framework()).
 *
 * The markup is a tab list: each icon on the ring is a tab, each card its panel, the first one showing. On phones the
 * ring is hidden and a row of pills does the same job. Pointing at an icon, focusing it or tapping it (or a pill) shows
 * its card; a click or a key also stops the automatic stepping for good. The
 * cards step every few seconds until someone interacts (not with reduced motion). Without JavaScript the first card
 * shows.
 */

const STEP_MS = 4000;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

document.querySelectorAll('[data-zoc-fw]').forEach((wrap) => {
	const tabs = [...wrap.querySelectorAll('.zoc-fw__node')];
	const pills = [...wrap.querySelectorAll('.zoc-fw__pill')];
	const cards = tabs.map((tab) =>
		document.getElementById(tab.getAttribute('aria-controls'))
	);

	if (tabs.length < 2 || cards.some((card) => !card)) {
		return;
	}

	let active = 0;
	let timer = null;
	let stopped = false;

	const show = (index) => {
		const next = (index + tabs.length) % tabs.length;
		if (next === active && cards[next].classList.contains('is-active')) {
			return;
		}
		active = next;
		tabs.forEach((tab, i) => {
			const on = i === active;
			tab.classList.toggle('is-active', on);
			tab.setAttribute('aria-selected', on ? 'true' : 'false');
			tab.tabIndex = on ? 0 : -1;
			cards[i].hidden = !on;
			cards[i].classList.toggle('is-active', on);
			if (pills[i]) {
				pills[i].classList.toggle('is-active', on);
				pills[i].setAttribute('aria-pressed', on ? 'true' : 'false');
			}
		});
		// Keep the chosen pill in view in its row (only the row scrolls, never the page).
		const pill = pills[active];
		const row = pill?.closest('.zoc-fw__pills');
		if (row && row.scrollWidth > row.clientWidth) {
			row.scrollTo({
				left:
					pill.offsetLeft - (row.clientWidth - pill.offsetWidth) / 2,
				behavior: reduceMotion.matches ? 'auto' : 'smooth',
			});
		}
	};

	const pause = () => {
		clearInterval(timer);
		timer = null;
	};

	const play = () => {
		if (stopped || timer || reduceMotion.matches) {
			return;
		}
		timer = setInterval(() => show(active + 1), STEP_MS);
	};

	const stop = () => {
		stopped = true;
		pause();
	};

	tabs.forEach((tab, i) => {
		tab.addEventListener('mouseenter', () => show(i));
		tab.addEventListener('focus', () => show(i));
		tab.addEventListener('click', () => {
			stop();
			show(i);
		});
	});

	pills.forEach((pill, i) => {
		pill.addEventListener('click', () => {
			stop();
			show(i);
		});
	});

	// Arrow keys, Home and End move between the icons (the usual tab-list keys).
	wrap.addEventListener('keydown', (event) => {
		if (!event.target.closest('.zoc-fw__node')) {
			return;
		}
		const keys = {
			ArrowRight: active + 1,
			ArrowDown: active + 1,
			ArrowLeft: active - 1,
			ArrowUp: active - 1,
			Home: 0,
			End: tabs.length - 1,
		};
		if (!(event.key in keys)) {
			return;
		}
		event.preventDefault();
		stop();
		show(keys[event.key]);
		tabs[active].focus();
	});

	wrap.addEventListener('mouseenter', pause);
	wrap.addEventListener('mouseleave', play);
	wrap.addEventListener('focusin', pause);
	wrap.addEventListener('focusout', (event) => {
		if (!wrap.contains(event.relatedTarget)) {
			play();
		}
	});
	reduceMotion.addEventListener('change', () =>
		reduceMotion.matches ? pause() : play()
	);

	wrap.classList.add('is-ready');
	play();
});
