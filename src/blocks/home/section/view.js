/* Pages built from blank sections:
   - Alumni Page stories (.al-stories, also the Convocation page): the topic chips show the cards of one topic (a card's
     al-cat-<topic> class; "#all" shows every card; the Convocation page's "Video by city" menu does the same per city), and a podcast card plays its YouTube video in place.
   - Blog Page (.bl-main): the Doctorate / MBA chips show their own panel of articles (.bl-panel-<slug>). Without
     JavaScript every panel shows.
   - Blog article (templates/single.html): the category bar underlines the article's categories (.bp-nav), and the
     sidebar's table of contents lists the article's H2 headings (H3 and H4 too when it has fewer than two), marking
     the one being read (.bp-main). Without JavaScript the table of contents stays hidden.
   Other blank sections have none of these, so nothing runs for them. */
import { __, sprintf } from '@wordpress/i18n';
import {
	each,
	marquee,
	reduceMotion,
} from '../../../blocks-shared/view-helpers';

const youtubeId = (url) =>
	((url || '').match(
		/(?:youtu\.be\/|[?&]v=|\/embed\/|\/shorts\/|\/live\/)([\w-]{11})/
	) || [])[1];

/**
 * Chips that act as toggle buttons: the chip links ("#topic") get the button role and aria-pressed, and a click marks the
 * chip active and calls onSelect with its topic.
 * @param {Element[]}               chips    The chips (.wp-block-button), the active one has .is-active.
 * @param {(topic: string) => void} onSelect Called with the topic (the link's hash without "#").
 */
function chipToggle(chips, onSelect) {
	chips.forEach((chip) => {
		const link = chip.querySelector('a');
		const topic = (link?.getAttribute('href') || '').replace('#', '');
		if (!link || !topic) {
			return;
		}
		link.setAttribute('role', 'button');
		link.setAttribute(
			'aria-pressed',
			String(chip.classList.contains('is-active'))
		);
		link.addEventListener('click', (e) => {
			e.preventDefault();
			chips.forEach((c) => {
				c.classList.toggle('is-active', c === chip);
				c.querySelector('a')?.setAttribute(
					'aria-pressed',
					String(c === chip)
				);
			});
			onSelect(topic);
		});
	});
}

each('.zoctech-section.bl-main', (section) => {
	const chips = [...section.querySelectorAll('.bl-tabs .wp-block-button')];
	const panels = [...section.querySelectorAll('.bl-panel')];
	const show = (topic) =>
		panels.forEach((panel) => {
			panel.hidden = !panel.classList.contains('bl-panel-' + topic);
		});
	const first = chips[0]?.querySelector('a')?.getAttribute('href');
	if (first) {
		show(first.replace('#', ''));
	}
	chipToggle(chips, show);
});

each('.zoctech-section.al-stories', (section) => {
	const cards = [...section.querySelectorAll('.al-card')];
	const chips = [...section.querySelectorAll('.al-chips .wp-block-button')];
	const empty = section.querySelector('.cv-empty');
	const show = (topic) => {
		let shown = 0;
		cards.forEach((card) => {
			card.hidden =
				topic !== 'all' && !card.classList.contains('al-cat-' + topic);
			shown += card.hidden ? 0 : 1;
		});
		// Convocation page: a city with no video yet says so instead of showing nothing.
		if (empty) {
			empty.hidden = shown > 0;
		}
	};
	if (empty) {
		empty.hidden = true;
	}
	chipToggle(chips, show);

	// Convocation page: "Video by city" lists the cities; picking one shows that city's videos (cards with
	// al-cat-<city>) and marks the Video chip.
	section.querySelectorAll('.cv-cities a[href^="#"]').forEach((link) => {
		link.addEventListener('click', (e) => {
			e.preventDefault();
			chips.forEach((chip) => {
				const on = chip.classList.contains('cv-chip-video');
				chip.classList.toggle('is-active', on);
				chip.querySelector('a')?.setAttribute(
					'aria-pressed',
					String(on)
				);
			});
			show(link.getAttribute('href').slice(1));
			link.closest('details')?.removeAttribute('open');
		});
	});

	section.querySelectorAll('.al-thumb').forEach((thumb) => {
		const link = thumb.querySelector('a');
		const id = youtubeId(link?.href);
		if (!id) {
			return; // a story card: the link opens the story
		}
		thumb.classList.add('is-video');
		link.addEventListener('click', (e) => {
			e.preventDefault();
			thumb.querySelector('iframe')?.remove();
			const frame = document.createElement('iframe');
			frame.src =
				'https://www.youtube-nocookie.com/embed/' +
				id +
				'?autoplay=1&rel=0';
			frame.title =
				link.querySelector('img')?.alt || __('Video', 'zoctech');
			frame.allow =
				'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
			frame.allowFullscreen = true;
			thumb.classList.add('is-playing');
			thumb.appendChild(frame);
		});
	});
});

const path = (href) => {
	try {
		return new URL(href, window.location.href).pathname.replace(
			/\/?$/,
			'/'
		);
	} catch {
		return '';
	}
};

each('.zoctech-section.bp-nav', (nav) => {
	const current = new Set(
		[
			...document.querySelectorAll(
				'.bp-crumbs .wp-block-post-terms a[href]'
			),
		].map((a) => path(a.href))
	);
	nav.querySelectorAll('.bp-cats a[href]').forEach((link) => {
		if (current.has(path(link.href))) {
			link.classList.add('is-current');
		}
	});
});

const slug = (text) =>
	text
		.toLowerCase()
		.normalize('NFKD')
		.replace(/[\u0300-\u036f]/g, '')
		.replace(/[^a-z0-9]+/g, '-')
		.replace(/^-+|-+$/g, '') || 'section';

// Parts the theme or the editor adds to an article; their headings aren't sections of it.
const TOC_SKIP = '.bp-tldr, .bp-cta-card, .bp-banner, .bp-reading, .bp-strip';

/**
 * The headings for the table of contents: the H2s, or down to H3, then H4, until there are at least two.
 * @param {Element} section The article's section.
 * @return {HTMLElement[]} The headings in page order; empty when there is nothing to choose between.
 */
function tocHeadings(section) {
	for (const levels of [['h2'], ['h2', 'h3'], ['h2', 'h3', 'h4']]) {
		const heads = [
			...section.querySelectorAll(
				levels.map((level) => '.bp-content ' + level).join()
			),
		].filter((h) => h.textContent.trim() && !h.closest(TOC_SKIP));
		if (heads.length > 1) {
			return heads;
		}
	}
	return [];
}

each('.zoctech-section.bp-main', (section) => {
	const toc = section.querySelector('.bp-toc');
	if (!toc) {
		return;
	}
	// Older copies of the article template (saved in the Site Editor) build a list of their own.
	toc.querySelectorAll('.bp-toc-list').forEach((old) => old.remove());
	toc.classList.remove('is-ready');
	const heads = tocHeadings(section);
	if (!heads.length) {
		return;
	}
	const topLevel = Math.min(...heads.map((h) => Number(h.tagName[1])));

	const list = document.createElement('ol');
	list.className = 'bp-toc-list';
	const links = heads.map((head) => {
		if (!head.id) {
			let id = slug(head.textContent);
			for (let n = 2; document.getElementById(id); n++) {
				id = slug(head.textContent) + '-' + n;
			}
			head.id = id;
		}
		const item = document.createElement('li');
		item.classList.toggle('is-sub', Number(head.tagName[1]) > topLevel);
		const link = document.createElement('a');
		link.href = '#' + head.id;
		link.textContent = head.textContent.trim();
		item.appendChild(link);
		list.appendChild(item);
		return link;
	});
	toc.appendChild(list);
	toc.classList.add('is-ready');

	// Fade the bottom of the list while more items are hidden below (design).
	const fade = () =>
		list.classList.toggle(
			'is-more',
			list.scrollTop + list.clientHeight < list.scrollHeight - 2
		);
	list.addEventListener('scroll', fade, { passive: true });
	window.addEventListener('resize', fade, { passive: true });
	fade();

	// The heading being read is the last one that has passed the top fifth of the screen, or the spot where a click on
	// the list puts it (its scroll margin) when that is lower, as on short screens.
	let active = null;
	const mark = () => {
		const landing = parseFloat(
			window.getComputedStyle(heads[0]).scrollMarginTop
		);
		const line = Math.max(window.innerHeight / 5, (landing || 0) + 2);
		let index = 0;
		heads.forEach((head, i) => {
			if (head.getBoundingClientRect().top <= line) {
				index = i;
			}
		});
		const link = links[index];
		if (link === active) {
			return;
		}
		active?.classList.remove('is-active');
		active?.removeAttribute('aria-current');
		link.classList.add('is-active');
		link.setAttribute('aria-current', 'location');
		active = link;
		// Keep the marked item visible inside the list without scrolling the page.
		const top = link.offsetTop - list.offsetTop;
		if (
			top < list.scrollTop ||
			top > list.scrollTop + list.clientHeight - link.offsetHeight
		) {
			list.scrollTo({
				top: top - list.clientHeight / 3,
				behavior: reduceMotion() ? 'auto' : 'smooth',
			});
		}
	};
	let queued = false;
	const onScroll = () => {
		if (!queued) {
			queued = true;
			window.requestAnimationFrame(() => {
				queued = false;
				mark();
			});
		}
	};
	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll, { passive: true });
	mark();
});

/* About Us, Main USP: the cards glide sideways and loop, like the testimonials; hover, focus or touch pauses them. */
each('.zoctech-section .ab-usp-grid', (grid) =>
	marquee(grid, [...grid.querySelectorAll(':scope > .ab-usp-card')], {
		speed: 30,
		alwaysMove: true,
	})
);

/* Testimonials page: each row of learner cards glides sideways and loops, also when its cards all fit; every second
   row glides the other way. Hover, focus or touch pauses a row. */
each('.zoctech-section.tm-page', (section) =>
	section.querySelectorAll(':scope > .tm-row').forEach((row, index) =>
		marquee(row, [...row.querySelectorAll(':scope > .tm-card')], {
			speed: 30,
			alwaysMove: true,
			reverse: index % 2 === 1,
		})
	)
);

/* About Us, mentors: hovering or tapping a mentor card shows that mentor in the big photo on the left, with their name
   and role on its tag, and marks the card. When the mouse leaves the section the lead mentor comes back.
   A card (and the lead) can also hold more details (paragraph .ab-mentor-more: a quote, experience, role, expertise)
   and a LinkedIn link (paragraph .ab-mentor-in). The cards keep them hidden; the featured card shows those of the
   mentor it shows. The links open in a new tab and are labelled with the mentor's name. */
each('.zoctech-section .ab-mentor-wrap', (wrap) => {
	const lead = wrap.querySelector('.ab-mentor-lead');
	const photo = lead?.querySelector('img');
	const tag = lead?.querySelector('.ab-mentor-tag');
	const cards = [...wrap.querySelectorAll('.ab-mentor')];
	if (!photo || !tag || !cards.length) {
		return;
	}
	const nameOf = (text) =>
		text?.querySelector('strong')?.textContent.trim() || '';
	const linkOf = (box, name) => {
		const link = box.querySelector('.ab-mentor-in a[href]');
		if (link) {
			link.target = '_blank';
			link.rel = 'noopener';
			link.setAttribute(
				'aria-label',
				/* translators: %s: mentor name */
				sprintf(__('%s on LinkedIn', 'zoctech'), name)
			);
		}
		return link?.href || '';
	};
	const leadName = nameOf(tag);
	const home = {
		src: photo.getAttribute('src'),
		alt: photo.alt,
		html: tag.innerHTML,
		name: leadName,
		more: lead.querySelector('.ab-mentor-more')?.innerHTML || '',
		href: linkOf(lead, leadName),
	};

	// The lead's details and LinkedIn link, made when the lead has none, so they can follow the mentor shown.
	const leadMore =
		lead.querySelector('.ab-mentor-more') ||
		lead.appendChild(
			Object.assign(document.createElement('p'), {
				className: 'ab-mentor-more',
			})
		);
	let leadIn = lead.querySelector('.ab-mentor-in');
	if (!leadIn?.querySelector('a')) {
		leadIn?.remove();
		leadIn = Object.assign(document.createElement('p'), {
			className: 'ab-mentor-in',
		});
		leadIn.appendChild(
			Object.assign(document.createElement('a'), {
				target: '_blank',
				rel: 'noopener',
				textContent: 'LinkedIn',
			})
		);
		lead.appendChild(leadIn);
	}
	const leadLink = leadIn.querySelector('a');
	const details = (who) => {
		leadMore.innerHTML = who.more;
		leadMore.hidden = !who.more;
		leadIn.hidden = !who.href;
		if (who.href) {
			leadLink.href = who.href;
			leadLink.setAttribute(
				'aria-label',
				/* translators: %s: mentor name */
				sprintf(__('%s on LinkedIn', 'zoctech'), who.name)
			);
		}
	};
	details(home);

	let shown = home;
	const show = (who, card = null) => {
		cards.forEach((item) =>
			item.classList.toggle('is-active', item === card)
		);
		if (who === shown) {
			return;
		}
		shown = who;
		photo.removeAttribute('srcset');
		photo.removeAttribute('sizes');
		photo.src = who.src;
		photo.alt = who.alt;
		tag.innerHTML = who.html;
		details(who);
		lead.classList.remove('is-swap');
		void lead.offsetWidth; // Restarts the fade-in.
		lead.classList.add('is-swap');
	};
	cards.forEach((card) => {
		const img = card.querySelector('img');
		const text = card.querySelector('p');
		if (!img || !text) {
			return;
		}
		const name = nameOf(text);
		const who = {
			src: img.getAttribute('src'),
			alt: img.alt || name,
			html: text.innerHTML,
			name,
			more: card.querySelector('.ab-mentor-more')?.innerHTML || '',
			href: linkOf(card, name),
		};
		card.addEventListener('pointerenter', (event) => {
			show(who, card);
			// On a touch screen the featured card sits above the list: bring it back into view.
			if (
				event.pointerType !== 'mouse' &&
				lead.getBoundingClientRect().top < 0
			) {
				lead.scrollIntoView({
					behavior: reduceMotion() ? 'auto' : 'smooth',
					block: 'start',
				});
			}
		});
	});
	wrap.addEventListener('pointerleave', (event) => {
		if (event.pointerType === 'mouse') {
			show(home);
		}
	});
});

/* About Us, Our Purpose (.ab-mission): the Mission and Vision boxes and the photo collage fade up one after another the
   first time the section scrolls into view. Without JavaScript, or with reduced motion, they simply show. */
each('.zoctech-section.ab-mission', (section) => {
	if (reduceMotion() || !('IntersectionObserver' in window)) {
		return;
	}
	section.classList.add('is-reveal');
	const observer = new window.IntersectionObserver(
		(entries) => {
			if (entries.some((entry) => entry.isIntersecting)) {
				section.classList.add('is-in');
				observer.disconnect();
			}
		},
		{ threshold: 0.2 }
	);
	observer.observe(section);
});
