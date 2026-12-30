/**
 * Course pages, the advisor popup (CourseSections::popup()): a native <dialog> that opens by itself once per visit.
 *
 * It opens `data-delay` seconds after the page loads, unless it has already opened in this browser session, the
 * visitor is typing in a form, or another dialog is open (then it tries again a few seconds later). Any link or
 * button with `data-zoc-pop-open` opens it too. It closes with its × button, Escape, or a click on the dimmed page
 * around it; the browser returns focus to where it was.
 */

const SEEN_KEY = 'zocPopSeen';
const RETRY_MS = 4000;

const dialog = document.querySelector('[data-zoc-pop]');

const seen = () => {
	try {
		return window.sessionStorage.getItem(SEEN_KEY) === '1';
	} catch {
		return false;
	}
};

const remember = () => {
	try {
		window.sessionStorage.setItem(SEEN_KEY, '1');
	} catch {
		// Storage blocked: the popup may open again on the next page, which is harmless.
	}
};

// Not while the visitor is filling in a form or another dialog (the mobile menu, say) is open.
const busy = () =>
	dialog.ownerDocument.activeElement?.matches('input, textarea, select') ||
	document.querySelector('dialog[open]:not([data-zoc-pop])') !== null;

const open = () => {
	if (!dialog || dialog.open) {
		return;
	}
	dialog.showModal();
	remember();
	// With a mouse, the cursor goes to the name field (as a form invites); on touch screens the box itself takes
	// focus, so the keyboard does not jump up before the visitor has read it.
	if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
		dialog
			.querySelector('input:not([type="checkbox"], [type="hidden"])')
			?.focus();
	} else {
		dialog.focus();
	}
};

if (dialog && typeof dialog.showModal === 'function') {
	const delay = Math.max(1, Number(dialog.dataset.delay) || 9) * 1000;

	const tryOpen = () => {
		if (seen()) {
			return;
		}
		if (busy()) {
			window.setTimeout(tryOpen, RETRY_MS);
			return;
		}
		open();
	};

	window.setTimeout(tryOpen, delay);

	dialog
		.querySelectorAll('[data-zoc-pop-close]')
		.forEach((button) =>
			button.addEventListener('click', () => dialog.close())
		);

	// A click on the backdrop lands on the dialog element itself (its content fills the box).
	dialog.addEventListener('click', (event) => {
		if (event.target === dialog) {
			dialog.close();
		}
	});

	// Contact Form 7 renews only the first CAPTCHA on the page after a submission; the popup's form is the second.
	dialog.addEventListener('wpcf7submit', () => {
		const captcha = dialog.querySelector('.cf-turnstile');
		if (captcha) {
			window.turnstile?.reset(captcha);
		}
	});

	document.addEventListener('click', (event) => {
		const trigger = event.target.closest('[data-zoc-pop-open]');
		if (trigger) {
			event.preventDefault();
			open();
		}
	});
}
