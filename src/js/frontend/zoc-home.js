/**
 * ZOC Home page (patterns/zoc-home-page.php) and its shared sections on any page: course tabs with arrows, the moving logo and review rows, and the office
 * tabs with their map.
 *
 * Everything is read from the page's own blocks, so editors only change text: a tab is named by its row's heading, an
 * office by its country. Without JavaScript both course rows, every office and still rows show. Nothing moves by itself
 * with reduced motion, and each moving part has a pause button.
 */

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const OFFICE_MS = 4500;

// Where each office sits on assets/images/zoc/pages/world-map.svg (985 x 520), and its time zone.
const PLACES = {
	uae: { zone: 'Asia/Dubai', x: 630.8, y: 205.7 },
	usa: { zone: 'America/New_York', x: 267.1, y: 146.9 },
	india: { zone: 'Asia/Kolkata', x: 680.4, y: 229.8 },
	uk: { zone: 'Europe/London', x: 475.6, y: 103.3 },
	de: { zone: 'Europe/Berlin', x: 494.8, y: 104.4 },
};

// From west to east and back, as the line on the map runs.
const TOUR = ['uae', 'india', 'usa', 'uk', 'de'];

const button = (className, label) => {
	const element = document.createElement('button');
	element.type = 'button';
	element.className = className;
	if (label) {
		element.setAttribute('aria-label', label);
	}
	return element;
};

/**
 * Make a tab list work: a click or the arrow keys choose a tab.
 *
 * @param {HTMLElement[]} tabs   Tabs.
 * @param {Function}      choose Called with the chosen tab's index.
 */
const bindTabs = (tabs, choose) => {
	tabs.forEach((tab, index) => {
		tab.setAttribute('role', 'tab');
		tab.addEventListener('click', () => choose(index));
		tab.addEventListener('keydown', (event) => {
			const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
			if (step) {
				event.preventDefault();
				const next = (index + step + tabs.length) % tabs.length;
				choose(next);
				tabs[next].focus();
			}
		});
	});
};

const markTabs = (tabs, active) =>
	tabs.forEach((tab, index) => {
		tab.setAttribute('aria-selected', index === active ? 'true' : 'false');
		tab.tabIndex = index === active ? 0 : -1;
	});

const setUpCourses = (wrap) => {
	const fields = [...wrap.querySelectorAll('.zoc-home__field')];
	const tracks = fields.map((field) =>
		field.querySelector('.zoc-home__track')
	);
	if (!fields.length || tracks.some((track) => !track)) {
		return;
	}

	const list = document.createElement('div');
	list.className = 'zoc-home__tabs';
	list.setAttribute('role', 'tablist');
	const tabs = fields.map((field, index) => {
		const tab = button('');
		tab.textContent =
			field.querySelector('.zoc-home__field-name')?.textContent ?? '';
		tab.id = `zoc-home-tab-${index}`;
		field.id = field.id || `zoc-home-field-${index}`;
		field.setAttribute('role', 'tabpanel');
		field.setAttribute('aria-labelledby', tab.id);
		tab.setAttribute('aria-controls', field.id);
		list.append(tab);
		return tab;
	});
	const prev = button('zoc-home__arrow is-prev', 'Previous courses');
	const next = button('zoc-home__arrow is-next', 'More courses');
	let active = 0;

	const updateArrows = () => {
		const track = tracks[active];
		prev.disabled = track.scrollLeft < 8;
		next.disabled =
			track.scrollLeft + track.clientWidth > track.scrollWidth - 12;
	};
	const choose = (index) => {
		active = index;
		markTabs(tabs, index);
		fields.forEach((field, i) => {
			field.hidden = i !== index;
		});
		updateArrows();
	};
	const move = (direction) => {
		const track = tracks[active];
		track.scrollBy({
			left:
				direction * ((track.firstElementChild?.offsetWidth ?? 0) + 20),
			behavior: reduceMotion.matches ? 'auto' : 'smooth',
		});
	};

	prev.addEventListener('click', () => move(-1));
	next.addEventListener('click', () => move(1));
	tracks.forEach((track) => {
		track.tabIndex = 0;
		track.addEventListener('scroll', updateArrows, { passive: true });
	});
	window.addEventListener('resize', updateArrows);
	bindTabs(tabs, choose);

	wrap.prepend(list);
	wrap.append(prev, next);
	wrap.classList.add('is-enhanced');
	choose(0);
};

const setUpRow = (view) => {
	const row = view.querySelector('.zoc-home__row');
	const head = view.parentElement?.querySelector('.zoc-home__head');
	if (!row || !head || reduceMotion.matches) {
		return;
	}

	// The row twice, so it loops.
	const belt = document.createElement('div');
	const isReviews = row.classList.contains('is-reviews');
	belt.className = `zoc-home__belt${isReviews ? ' is-slow' : ''}`;
	row.before(belt);
	const copy = row.cloneNode(true);
	copy.setAttribute('aria-hidden', 'true');
	copy.querySelectorAll('a, button').forEach((element) => {
		element.tabIndex = -1;
	});
	copy.querySelectorAll('img').forEach((image) => {
		image.alt = '';
	});
	belt.append(row, copy);
	belt.querySelectorAll('img').forEach((image) => {
		image.loading = 'eager'; // the copies come into view sideways
	});

	const what = isReviews ? 'reviews' : 'logos';
	const pause = button('zoc-home__pause');
	const setPaused = (paused) => {
		belt.classList.toggle('is-paused', paused);
		pause.setAttribute('aria-pressed', paused ? 'true' : 'false');
		pause.textContent = `${paused ? 'Play' : 'Pause'} ${what}`;
	};
	pause.addEventListener('click', () =>
		setPaused(!belt.classList.contains('is-paused'))
	);
	setPaused(false);

	// The heading's blocks go into one column, the button beside it.
	const heading = document.createElement('div');
	heading.className = 'zoc-home__heading';
	heading.append(...head.children);
	head.append(heading, pause);
	view.classList.add('is-enhanced');
};

const setUpOffices = (globe) => {
	const list = globe.querySelector('.zoc-home__offices');
	const map = globe.querySelector('.zoc-home__map');
	const offices = [...globe.querySelectorAll('.zoc-home__office')].map(
		(element) => ({
			element,
			key: element.className.match(/is-office-([\w-]+)/)?.[1] ?? '',
			label: element.querySelector('.zoc-home__country'),
			city: element.querySelector('h3')?.textContent.trim() ?? '',
		})
	);
	if (!list || !map || offices.length < 2) {
		return;
	}

	const tabList = document.createElement('div');
	tabList.className = 'zoc-home__office-tabs';
	tabList.setAttribute('role', 'tablist');
	offices.forEach((office, index) => {
		const country = office.label?.textContent.trim() || office.city;
		const flag = office.element.querySelector('.zoc-home__flag img');
		office.tab = button('');
		if (flag) {
			const icon = flag.cloneNode();
			icon.alt = '';
			office.tab.append(icon);
		}
		office.tab.append(country);
		office.tab.id = `zoc-home-office-tab-${index}`;
		office.element.id = office.element.id || `zoc-home-office-${index}`;
		office.element.setAttribute('role', 'tabpanel');
		office.element.setAttribute('aria-labelledby', office.tab.id);
		office.tab.setAttribute('aria-controls', office.element.id);
		tabList.append(office.tab);

		const place = PLACES[office.key];
		if (place) {
			office.pin = button('zoc-home__pin', `${office.city}, ${country}`);
			office.pin.tabIndex = -1; // the tabs do the same for the keyboard
			office.pin.style.setProperty('--zoc-x', `${place.x / 9.85}%`);
			office.pin.style.setProperty('--zoc-y', `${place.y / 5.2}%`);
			const name = document.createElement('span');
			name.textContent = office.city;
			office.pin.append(name);
			map.append(office.pin);
			office.label?.classList.add('is-clock');
		}
	});

	const tabs = offices.map((office) => office.tab);
	let active = 0;
	let running = !reduceMotion.matches;

	const showTime = () => {
		const { key, label } = offices[active];
		if (PLACES[key] && label) {
			const time = new Intl.DateTimeFormat('en-GB', {
				hour: '2-digit',
				minute: '2-digit',
				timeZone: PLACES[key].zone,
			}).format();
			label.textContent = `${time} local time`;
		}
	};
	const show = (index) => {
		active = index;
		markTabs(tabs, index);
		offices.forEach((office, i) => {
			office.element.hidden = i !== index;
			office.pin?.classList.toggle('is-on', i === index);
		});
		showTime();
	};

	const play = button('zoc-home__office-play', 'Pause the map');
	const setRunning = (on) => {
		running = on;
		play.setAttribute('aria-pressed', on ? 'false' : 'true');
	};
	const choose = (index) => {
		setRunning(false);
		show(index);
	};
	play.addEventListener('click', () => setRunning(!running));
	bindTabs(tabs, choose);
	offices.forEach((office, index) =>
		office.pin?.addEventListener('click', () => choose(index))
	);

	const row = document.createElement('div');
	row.className = 'zoc-home__office-tabs';
	tabList.style.display = 'contents';
	row.append(tabList, play);
	list.before(row);
	list.classList.add('is-enhanced');

	const order = [
		...TOUR.map((key) => offices.findIndex((o) => o.key === key)),
		...offices.map((o, i) => (TOUR.includes(o.key) ? -1 : i)),
	].filter((index) => index >= 0);
	setRunning(running);
	show(0);
	setInterval(() => {
		if (running) {
			show(order[(order.indexOf(active) + 1) % order.length]);
		} else {
			showTime();
		}
	}, OFFICE_MS);
};

document.querySelectorAll('.zoc-home .zoc-home__fields').forEach(setUpCourses);
document.querySelectorAll('.zoc-home .zoc-home__view').forEach(setUpRow);
document.querySelectorAll('.zoc-home .zoc-home__globe').forEach(setUpOffices);

// The "Enquire with us" bar points to a form only course pages have: here it goes to Contact Us.
if (!document.getElementById('enquire')) {
	document.querySelectorAll('a[href="#enquire"]').forEach((link) => {
		link.href = '/contact-us/';
	});
}
