/**
 * Announcement strip above the header (parts/promo-bar.html): the messages take turns, sliding up every few seconds.
 *
 * Rotation pauses while the pointer or focus is on the strip, and with the pause button; it does not run at all for
 * visitors who prefer reduced motion (they see the first message). The close button hides the strip for the rest of
 * the visit. Without JavaScript the first message simply stays.
 */
const STRIP = document.querySelector('.zoc-ann');
const INTERVAL = 4500; // ms each message stays
const CLOSED_KEY = 'zocAnnClosed';

const readClosed = () => {
	try {
		return window.sessionStorage.getItem(CLOSED_KEY) === '1';
	} catch {
		return false;
	}
};

if (STRIP && readClosed()) {
	STRIP.hidden = true;
} else if (STRIP) {
	const items = [...STRIP.querySelectorAll('.zoc-ann__item')];
	const pauseBtn = STRIP.querySelector('.zoc-ann__pause');
	const closeBtn = STRIP.querySelector('.zoc-ann__close');
	const reduced = window.matchMedia(
		'(prefers-reduced-motion: reduce)'
	).matches;
	let index = Math.max(
		0,
		items.findIndex((item) => item.classList.contains('is-active'))
	);
	let timer = 0;
	let userPaused = false;
	let hovering = false;

	const show = (next) => {
		items[index].classList.remove('is-active');
		items[index].classList.add('is-leaving');
		const leaving = items[index];
		window.setTimeout(() => leaving.classList.remove('is-leaving'), 500);
		index = next;
		items[index].classList.add('is-active');
	};

	const stop = () => {
		window.clearInterval(timer);
		timer = 0;
	};

	const start = () => {
		if (timer || userPaused || hovering || reduced || items.length < 2) {
			return;
		}
		timer = window.setInterval(
			() => show((index + 1) % items.length),
			INTERVAL
		);
	};

	if (closeBtn) {
		closeBtn.hidden = false;
		closeBtn.addEventListener('click', () => {
			stop();
			STRIP.hidden = true;
			try {
				window.sessionStorage.setItem(CLOSED_KEY, '1');
			} catch {
				// Storage blocked: the strip just comes back on the next page.
			}
		});
	}

	if (pauseBtn && !reduced && items.length > 1) {
		pauseBtn.hidden = false;
		pauseBtn.addEventListener('click', () => {
			userPaused = !userPaused;
			pauseBtn.setAttribute('aria-pressed', String(userPaused));
			pauseBtn.setAttribute(
				'aria-label',
				userPaused ? 'Play announcements' : 'Pause announcements'
			);
			if (userPaused) {
				stop();
			} else {
				start();
			}
		});
	}

	const hold = () => {
		hovering = true;
		stop();
	};
	// Keyboard focus holds the message; a mouse click on the buttons does not.
	const keyboardFocus = () => !!STRIP.querySelector(':focus-visible');
	const release = () => {
		hovering = STRIP.matches(':hover') || keyboardFocus();
		start();
	};
	STRIP.addEventListener('pointerenter', hold);
	STRIP.addEventListener('pointerleave', release);
	STRIP.addEventListener('focusin', () => {
		if (keyboardFocus()) {
			hold();
		}
	});
	STRIP.addEventListener('focusout', () => window.setTimeout(release, 0));

	start();
}
