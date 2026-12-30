# Changelog

All notable changes to this project are documented in this file. The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 1.1.132 - 2026-12-24

### Added

- Course pages: an advisor popup like the reference, in ZOC colours. A ZOC-blue panel with the grid pattern (badge, headline, yellow ticks, a tilted "On your advisor call" card with a floating grant sticker, three figures) beside a short form (name, email, +1 phone, course, consent, Speak to Advisor, a call link); phones show the form alone. Opens after 9 seconds, once per browser session, not while the visitor is typing in a form; closes with ×, Escape or a click outside (course-popup.js, a native dialog). New "Advisor popup" fields in zoctech-core 1.2.2; empty fields use wording built from the course's short name.

### Changed

- Course pages, advisor popup: the fixed "🇨🇦 +1" chip is now the same 245-country picker as the Overview form (flag and dial code; country names while open), styled as a pill. Focused dropdowns in the popup keep their arrow.
- Course enquiry form: the phone number is a `[phone_number* …]` tag (text field with the phone keypad, 6 to 15 digits checked on the server), not Contact Form 7's `[tel]`. Scripts that add their own country picker to every tel field (staging's intl-tel-input snippet) leave it alone, so only the theme's picker shows.
- Course pages, hero: the intro is capped at 672px wide, so long text stays left of the photo.
- Course pages, Overview enquiry form now runs on Contact Form 7. The course uses the form chosen in its new "Contact Form 7 form" field, else the form titled "Course Enquiry"; the static form shows only while the plugin is off. New `EnquiryForm` module (`inc/Modules/Course/EnquiryForm.php`):
  - a `[country_code* name default:CA]` form tag that draws the 245-country picker and checks the submitted code;
  - the `your-course` dropdown lists the published courses, with the page's course selected;
  - theme-laid-out forms (markup starting with `<div class="zoc-cf7">`) skip Contact Form 7's automatic paragraphs.
  Errors, the sending state and the sent/failed messages are styled in ZOC colours.
- Course pages, Overview enquiry form: the fixed Canada flag is now a country-code dropdown of 245 countries (flag and dial code, Canada first selected). It shares one bordered box with the phone number. While open, it lists each country by name ("🇨🇦 Canada (+1)"); closed, it stays short ("🇨🇦 +1"). New `Countries` class (`inc/Modules/Course/Countries.php`) and `country-code.js`, loaded only where such a field is on the page. The phone number now accepts 6 to 15 digits.
- Colours, course pages and every page's top strip and footer: no more yellow or orange. Buttons on blue or navy panels are white with ZOC-blue text (Benefits, Training fee). Figures, eyebrows and ticks on blue panels are white or ice, and links on the dark hero are ZOC sky. Accent bars, icon tiles and dots use a ZOC blue-to-sky gradient. The fifth donut colour is ZOC aqua, and the popup's grant badge is white with blue text.
- Course pages, hero: after the Speak to Advisor button, a text line "Training a team? Request a corporate training quote", with the second part as a yellow underlined link (not a button), as in the reference. It sits beside the button on desktop and under it on phones. Three new editor fields set the text, the link text and the link (empty: the enquiry form).
- Course pages, hero photo: replaced with a sharp, unfiltered photo (`assets/images/zoc/v2/hero-photo-clean.webp`). The old `hero-bg.webp` had a frosted panel and a blurred band baked into the image where the logo box used to sit. On desktop the photo sits on the right, its left edge fading into the dark background behind the text, and the dark shade no longer covers it.
- Course pages, hero: the PMP page and the sample data no longer show the "Enrolled" pill, the Google rating, the Download Brochure button or the "Training Aligned with Global Certification Bodies" logo box. The editor fields stay, empty, so any course can still use them.
- Course pages, Related programs rebuilt after the reference as "Explore other … Courses": the heading with a small "Related Courses" label on the right, then a row of white course cards (name, one line, "View course" with an arrow). Five per row, three on tablets, two on phones. The editor now asks only for the heading, label, link text and each course's name, line and link; the photos, badges and Apply/Know More buttons are gone.
- Every page: the earlier call-to-action band is back as its own section, half over the page and half over the top of the footer ("Not sure which certification fits your career?", Book Free Session and the phone number on a navy-to-blue strip), in place of the "Next batch enrolling" card.
- Course pages, Training fee and grant rebuilt after the reference (was a background image): the fee on ZOC blue (a small currency before the large amount, a note pill), a white ribbon with the grant percentage notched at the bottom, and the grant panel on navy with the grid pattern, an orange button and three yellow-ticked lines; stacked on phones. Editor: new currency, button link and ticked-lines fields; the background image field is gone. An amount saved as "USD $ 350" is split into currency and amount by itself.
- Course pages, Course benefits rebuilt after the reference (was two scrolling rows of cards): a ZOC-blue panel with the grid pattern (yellow eyebrow, heading, text, three figure chips, an orange "Speak to Advisor" button) beside a grid of numbered benefits (01-08), two per row, each with a line icon on an ice tile and an orange bar on hover. Editor: icons are picked from a list (no image to upload; cards saved with an image get the reference's icon for their place); new panel figures (empty: the snapshot's stat tiles) and button link fields. Five icons added to the shared set (wrench, handshake, dollar badge, repeat, clipboard).
- Course editor matches the page (needs zoctech-core 1.2.2). Snapshot: the chart image fields and the stat icon and colour fields are gone (the charts and icons are drawn in code); the industry names and shares are one table (Industry | Share), and saved content moves to it by itself; new "text under the %" field; fields in page order with "Industry chart / Salary chart / Stat tiles / Career chart / Job roles" labels. New label fields: tab bar (each tab), related programs (Apply Now, Know More), testimonials (View More), blog cards (Read More), FAQ (Other FAQs), popup (Prefer to talk?). Every one of the 175 fields was checked to change the page.
- Course pages, Latest blogs: the editor's "Blog tag" is now a dropdown of the site's tags and categories (with post counts). The cards show only the newest posts with that tag, so each course shows its own posts (needs zoctech-core 1.2.2); with none yet, posts mentioning the tag's name, then the latest posts, fill in. Each card's thumbnail is the post's featured image, else the first image in the post, else the blue panel with the course name.
- Course pages, career impact snapshot ("Market insights") rebuilt after the reference in ZOC colours: one white card; the industry donut drawn in code (the first share in the middle) with its legend and shares; average-salary bars (the certified bar in ZOC blue); three ZOC-blue stat tiles with drawn icons; the career-progression line drawn from the steps, with the 25% figure and tags; the top job roles fading to yellow. New fields: salary heading, trend subheading, career steps, figure, figure text, tags. The eyebrow now reads "Market Insights" (it said "Related Programs").
- Fonts (whole site) follow the reference: Sora for headings and figures, Manrope for body text, both self-hosted (assets/fonts). They replace Montserrat, Inter and Figtree everywhere; the old families stay registered so nothing saved in the editor breaks.
- Footer (every page) redesigned after the reference, light: a pale ZOC-blue to white ground, navy text, blue accents; about (logo on a white tile, text, three figures with orange dots), Company links with a LinkedIn tile, Courses by Category and Top Category; a "Best-selling courses" strip of pills; the five offices (navy names, blue pins); a white copyright band; a "Courses by location" dropdown in a bordered panel; the disclaimer shown in full; the copyright bar. The pinned contact strip is unchanged.
- Course pages, Latest blogs: three white cards with a rounded photo (or a ZOC-blue panel with the course's tag), the title, a short excerpt and "Read More »"; the heading's last word in blue. Automatic posts bring their featured image and excerpt; typed-in posts get Photo and Excerpt fields (their old card colour is no longer used). A centred "Read More Blogs ↗" pill under the cards links to the blog page (label and link editable).

## 1.1.131 - 2026-12-23

### Changed

- Course pages, Course framework: matched to the reference design in ZOC colours. A white card (gradient icon, heading, a pill badge such as "42% of Exam", text, a blue-ticked list and a "Download Full Syllabus" button) beside a 336px ring: a pale circle, a slowly turning dashed one, a white centre ("18+ / Years of Excellence" and a blue pill with the course's tag: the new Centre tag field, or the first word of the course name, e.g. PMP; it replaces the Centre logo field) and six labelled icons; the chosen icon fills blue with a halo. Phones get a scrolling row of pills instead of the ring. New card fields (needs zoctech-core 1.2.1): ring label, badge, button label and link; new ring icons: layers, cog, globe, rocket.
- Course pages on phones: the enrolled pill and Google rating share one line; hero ticks sit beside the first line of a wrapped point; the on-page tab bar is white with a blue underline under the active tab; the career snapshot loses its card-in-a-card; bigger tap targets for the footer's location and disclaimer toggles and the strip's close button.

## 1.1.130 - 2026-12-23

### Changed

- Course pages, Course insights (the Learn more tabs): matched to the reference design measure for measure, in ZOC colours. An ice-to-white band; an uppercase eyebrow with a short orange line; the title 672px wide; a 1120px bar of equal pill tabs (the active one navy to blue with a glow); one white card per tab (26px corners, 32px padding) with a two-column checklist of outlined green ticks and an orange "Outcome:" footer; rows lift on hover. A Skills line starting with "Outcome:" now becomes the card's footer too.

## 1.1.129 - 2026-12-23

### Changed

- Layout: one page grid like the reference design. Content is 1248px wide and 16px from the screen edge at every size (header, hero, sections, fee banner and footer line up); Course insights and the framework 1120px; the About card and the card above the footer 1280px. Sections have 64px of space above and below (48px on phones).
- Announcement strip: a slim ZOC navy-to-blue strip whose messages take turns (pause and close buttons; the first message stays without JavaScript or with reduced motion). New `js/frontend/announcement-strip.js`.
- Header: a 64px frosted white bar with a hairline border, the menu centred with pill items, dropdown cards with a blue gradient bar (descriptions hidden), Contact Us as a blue gradient button.
- Course pages, FAQ: white cards in two columns with a chevron; one answer open at a time (the first to start with); compact pills.
- Course pages, Learn more: equal tabs in one bar (the active one a navy-to-blue pill, a 2 × 2 grid on phones); every tab the same card with a two-column checklist; a line starting with "Outcome:" becomes the card's footer.
- Course pages, About: a ZOC-blue card with a faint grid; the text on the left, the two lists on white panels on the right.
- Footer: the call-to-action band is replaced by a "Next batch enrolling" card above the footer (ZOC blue with a faint grid, a white box with the buttons, phone and email), on every page.

## 1.1.128 - 2026-12-20

### Added

- Course pages, Related programs: scrolling program cards (photo, badge, title, Apply Now and Know More), with free fallback photos in `assets/images/zoc/programs/`. Testimonials scroll too.
- Course pages, Career snapshot: the industry pie chart and the salary chart are drawn in code from the course fields (zoctech-core 1.2.0 adds `shares` and `salary_bars`); the uploaded images stay as the fallback.
- Footer: rebuilt as a light footer: advisor call-to-action band, about with stats, link columns, offices, "Certification Courses by Location" and Disclaimer dropdowns, navy bottom bar. The contact strip (Call, Email, Chat, Enquire) is pinned to the bottom of the screen, one compact row below 1200px.
- Offer bar: "Unlock Exclusive Learning Offers" with a cap icon and an Enroll Now button, in the brand colours.

### Changed

- Header menu: redesigned; dropdowns open on hover on desktop as cards with a line of description per course, a pill Contact Us; below 1200px a panel (a drawer from 640px) with the logo, accordion groups and a full-width Contact Us.
- Course pages: one layout grid. Every section uses the same 1180px width (FAQ 980px), 80px section padding (60px below 1200px, 48px on phones), alternating white and frost bands instead of rule lines, one button size.
- Course hero: on screens wider than 1440px (or zoomed out) the photo keeps its size in the centred frame with faded edges, instead of being stretched (which cut off the head). The "Enrolled" avatars are three round photos and the Google icon a transparent "G".

## 1.1.127 - 2026-12-19

### Fixed

- Course sample: the About section has its eyebrow, "About Us" (it was empty, so new courses had none).

### Added

- Course Page block: a `course` attribute (a course ID), so a page such as the home page can show a course from its fields, `<!-- wp:zoctech/course-page {"course":12702} /-->`, and follows every edit to it instead of holding a pasted copy.

## 1.1.126 - 2026-12-17

### Fixed

- Course pages: Blogs on "auto" fell back to nothing on a site with no published posts, so the section disappeared; it now shows the posts typed in the box.
- Course pages: the enquiry form's course list skips untitled courses (they showed as blank options).

## 1.1.125 - 2026-12-17

### Added

- Course pages: two new sections before the blogs, from the IMET design. **About us**: heading and text, then a blue box with a ticked list beside "Our key highlights are:" (on a blue line) and a button. **Course framework** ("What is the PMP Framework ?"): a card beside a slowly turning dashed ring with an icon per card around "18+ Years" and the ZOC Learnings logo; pointing at, focusing or tapping an icon shows its card (fade in), the cards step every 4 seconds until someone interacts (not with reduced motion), and the icons are a keyboard tab list (`src/js/frontend/course-framework.js`, loaded only on pages with the section). New zoctech-core fields for both, sample content for new courses, eight ring icons to pick from.
- Course pages, Latest blogs: posts are picked automatically by default ("Posts shown: Related posts"): the newest posts tagged or filed under the topic field (empty: the first word of the course name, so "PMP" on the PMP course), then posts that mention it, then the latest posts. "The posts listed below" keeps the hand-picked rows.
- Course pages: rich text in the course fields. The larger text boxes (intro, subheadings, feature, benefit and term texts, quotes, FAQ answers, Learn-more tab headings…) have a small editor in the Course page box (zoctech-core): Bold, Italic, Link, Remove link, Line break (Enter also adds one) and an HTML view; pasted text loses its formatting, and rows added later get the editor too. The plugin saves only `<strong>`, `<em>`, `<a href>` and `<br>` (new field type `rich`, `Fields::clean_rich()`; links that open a new tab get `rel="noopener"`), and `CourseSections` prints those fields through the same list instead of escaping them, turning plain line breaks in older values and the sample into `<br>`. Image descriptions (alt text) stay plain.
- Course pages, Learn-more tabs: Who should do, Exam Info and Student Take Away are cards in the "Who Should Join" design: heading centred on top, items in two columns (one on tablets and phones) with green round checks. A line written "Title – text" or "Title: text" prints the title in bold.

### Changed

- Course pages: one spacing rhythm for every section (the "Spacing" block at the end of `_zoc-page.scss`). Each section has 60px above and below (40px on phones; it was anything from 13 to 53px above and 0 to 70px below, with two extra 70px margins), the eyebrow sits 8px over the heading, the subheading 10px under it, and the content starts 30px below the heading block (24px on phones; it was 0–38px). The hero, the tab bar and the fee banner keep their own layout (the banner has 30px above and below). The Testimonials' bottom rule is gone, so no double line before About us.
- Course pages: type matched to zoctech.com. Every section heading is Montserrat 33px/700 (26px on phones; it was anything from 22 to 48px at weights 500–700, some in Figtree), every section description Figtree 18px/500 with 30px lines, body text Figtree 16px/500 with 24px lines, card headings (eligibility items, benefit cards, snapshot panels, trends and job roles) Figtree 20px/700, FAQ answers Figtree 20px/500 (were 22px), eyebrows 18px (were 22px), and the hero title Figtree 40px/700 with a Figtree 18px/500 lead. The scale is four mixins at the top of `_zoc-page.scss` (`zoc-type-h2`, `zoc-type-sub`, `zoc-type-body`, `zoc-type-card-head`), so a section added later picks it up with one line. The fee banner keeps its larger display type.

### Fixed

- Course pages, responsive audit (320 to 1920px): no sideways scroll at any width. At 1280–1365px the Eligibility row's 31px nudge pushed its photo off screen (now from 1366px up only); on small phones the framework ring scales with its column (container units instead of a fixed 288px), the "5000+ Leaders Supported" pill wraps onto two lines instead of being cut, the fee banner's "Check Your Eligibility" button takes the full width and grows instead of clipping, and skill pills wrap. FAQ questions no longer run 10px past their box (the plus icon's negative margin). Site footer: the email address may break on phones (it pushed every page 16px sideways at 320px).
- Course pages, touch and loading: the enquiry consent box is 20px (was 14px), the testimonials' LinkedIn link and "View More" have a 44px tap area (were 12px and 22px), and the eligibility, statistic, skill and LinkedIn images load lazily (they are below the fold).

## 1.1.124 - 2026-12-12

### Added

- Course pages from fields: the Courses post type (`zoc_course`, `/courses/<slug>/`) from the new companion plugin `zoctech-core` holds each course's content in fields, and the theme renders every course in the PMP layout. New `templates/single-zoc_course.html` with the server-rendered `zoctech/course-page` block (prints nothing without the plugin). A new course in wp-admin opens filled with the PMP content (`zoctech_core/course_defaults`), and the plugin's Duplicate action copies a course. Sections with no content are left out, the tab bar lists only the sections on the page, and the enquiry form lists the published courses.
- `inc/Modules/Course/`: `CourseSections` (course data → the ZOC page markup, as plain HTML for the block or as Group blocks for the pattern), `CourseSample` (the PMP content as course data) and `CoursePage` (the block and the defaults filter).

### Changed

- The "PMP Course Page (ZOC Learnings)" pattern is built by `CourseSections` from `CourseSample`, so the pattern and course pages share one markup. Same output as before, except the section tabs, which now read Programs and Testimonials (both said "Who can Join"), and the order of the cards in the second benefits row (the first row reversed).

## 1.1.123 - 2026-12-09

### Added

- PMP course page in the ZOC Learnings design (pattern "PMP Course Page (ZOC Learnings)", `zoctech/pmp-course-page`, under Zoctech: Full Pages): hero with the enrolled/rating badges, the certification-bodies card and the corporate pill; section tabs; Key Features and Skills with the Enquire Now form and the High-in-Demand Programs card; the stats band; Why Choose; Exam Info; Related Courses; the three pricing plans; Curriculum; the PMP framework diagram; Students Take Away; Training Modalities; Corporate Training with the Get Corporate Proposal form; About PMP and Prerequisites; FAQs. Core blocks only, styled in `src/css/shared/_zoc-page.scss` (scoped under `.zoc-page`). Images cropped from the design are in `assets/images/zoc/`.
- ZOC colour palette (`zoc-*`), gradients (`zocRefer`, `zocHero`, `zocPrograms`, `zocRelated`) and sizes (`custom.zoc`) in `theme.json`.

### Changed

- PMP course page, header, announcement bar and footer rebuilt to the updated ZOC design (11/2/26). The page now has: the hero with the certification-bodies card; section tabs; Key Features with Enquire Now; the training fee card with the 15% grant ribbon; eligibility accordions; curriculum terms; scrolling benefit cards; related programs; the career snapshot with charts, stats and top job roles; Learn More tabs with skills; testimonials; blogs; and FAQs. Fonts are Figtree and Source Sans 3 (added to `assets/fonts`). Images are in `assets/images/zoc/v2/`, and design values are under `custom.zp` and `custom.size` in `theme.json`. The placeholder copy from the design is kept as is (Heat Pump bar, IMET and doctorate text).
- Header, promo bar and footer replaced with the ZOC Learnings design (every page): logo, All Courses menu, What we do / Who we are / Contact Us / Blog, search; the Refer & Earn bar; a light grey footer with Company, Business and Best-Selling Courses columns, the mentorship form, LinkedIn, the four offices, top categories and courses, the disclaimer with Read More and the blue copyright bar. The header now sits in the page flow instead of floating, so the header clearance tokens are 0.
- `src/css/shared/_header-footer.scss` rewritten for the new header and footer (the IMET pill, promo and navy footer rules are gone).

### Fixed

- ZOC page matched to the design at 1440px: section titles 33px (large ones 35px) and the hero title 36px. Their tokens were named `h1`/`h2`, which WordPress outputs as `--…--h-1`, so they did nothing. The hero is the design's 626px band with the blurred office background, and its photo is never rescaled, so the logos card sits exactly over its copy in the photo. Header menu and search sit where the design has them. The section tabs are spaced 174px apart. Key Features fills the left column first (15px). Skills pills are 18px and never wrap. Stats, Exam Info (19px), Related Courses (1180px row), plan names (26px), curriculum buttons (62px), the corporate form's consent text (was white on white), the About card (1250px), FAQ (22px, plus sign) and the footer columns and mentorship form (212px) are fixed too. The theme's glass-flash shine is off on ZOC buttons.
- ZOC page, header and footer on phones and tablets:
  - The menu is a hamburger below 1024px, and its overlay is a plain list with dividers and indented sub-menus (they were floating dropdown cards). The Blog dropdown opens leftwards, so the page no longer scrolls sideways on tablets.
  - The refer bar fits on one line.
  - In the hero, the Enrolled and Rating badges share a row, ticks line up with the first line, the main button is full width and the corporate pill wraps neatly. The chips have no shine.
  - Skills pills wrap to their own width, with space before the Enquire form.
  - Smaller fixes: the programs button gap, Exam Info bullets, Related Courses (title and arrow on one line), full-width plan and curriculum buttons, a framework diagram you can swipe sideways, and smaller footer link lists and copyright on phones.
- ZOC page between 1024px and 1366px:
  - The header, refer bar and page switch to their desktop layouts at 1200px (new `$bp-zoc-desktop`) instead of 1024px. Below 1200px the menu labels wrapped, and a skills pill was clipped by the programs card.
  - The hero shows its photo only from 1366px (`$bp-zoc-hero`). Below that, the logos card collided with the corporate pill. The hero text also stays clear of the face.
  - The refer bar drops its left illustration below 1366px, so the title stays on one line.
- High-in-Demand Programs card: the design's blurred tech-icons photo is behind its gradient (new `assets/images/zoc/programs-bg.webp`, cleaned of the design's text and cards).
- Header search shows "What you want to learn". The site-wide search field rule in `_components.scss` was overriding its 12px text, padding and border.
- The consent checkboxes are back to the design's size.
- On phones the footer links are 37px tap targets, and in-page jumps land below the sticky header.
- `bin/audit-tokens.js` names custom tokens the way WordPress does (a dash between letters and digits), so a token like `h1` is reported as undefined instead of silently failing.

## 1.1.122 - 2026-12-08

### Removed

- Home page pattern: the FAQ section. The live Home and Contact pages had theirs removed from their content too.

## 1.1.121 - 2026-12-07

### Changed

- FAQ sections redesigned (every Zoctech FAQ block except the country pages' FAQ cards, `.is-card`): a light grey band with the heading centred, an "Other FAQs" row of gold pill links under it (About Zoctech, DBA General Q&A, MBA General Q&A, leaving out the page the visitor is on; `Modules\Blocks\FaqLinks`, added at render), the questions as rounded cards 12px apart with a round chevron that turns navy and flips when open (the open card gets a navy border and a shadow), the first 7 questions shown instead of 5, and the button under them a navy pill that toggles View More / View Less (View Less returns to the top of the section). Every page keeps its own questions and answers: no content changed.

## 1.1.120 - 2026-12-06

### Added

- An icon on every button. Every Button block, in pages, patterns, the header, the promo bar and the footer, gets an icon after its text, chosen from what the button does when the page is rendered (`Modules\Blocks\ButtonIcons`): a download for a brochure or a PDF, a chat bubble for an advisor or the Contact page, a phone for a tel: link, an envelope for a mailto: link, an arrow out of the box for another site, a gift for Refer & Earn, and an arrow for everything else. The icon is a class on the button (`btn-icon-<name>`, drawn in `src/css/shared/_button-icons.scss` as a mask in the text colour, so it follows each button's colour and hover); a button that already has its own icon class keeps it, and the class `btn-no-icon` turns the icon off. The arrows nudge on hover. Form buttons get an arrow too: the advisor form, the brochure popup (Download Now gets the download icon) and Contact Form 7's Submit. No page content changed.

### Changed

- Promo bar: "Refer Now →" is "Refer Now"; the gift icon replaces the typed arrow.

## 1.1.119 - 2026-12-06

### Added

- DBA course pages, Curriculum section: a "Download Brochure" button under the terms (pattern `zoctech/dba-course-page`; the live DBA pages got the same button in their saved content). The button links to the DBA brochure PDF and carries the class `zoctech-brochure`, so Zoctech Core opens its brochure popup instead: the visitor gives their name, email and phone and gets the brochure by email (and a download link straight away). Without JavaScript the link opens the PDF. The accordion's last-item rule is now `details:last-of-type`, so the button after the terms doesn't change their borders.

## 1.1.118 - 2026-12-03

### Fixed

- Home, "Why Zoctech?" cards: less space between the text and the photo. The cards no longer have a fixed 426px minimum height: they are all as tall as the tallest card's text and photo, and the text keeps 16px under it instead of 48px, so the gap above the photos is about 40px smaller. The 48px room under the text for the row's pause button stays on phones only, where the button can sit over a card.

## 1.1.117 - 2026-12-03

### Changed

- About Us mentors, like the old site's mentor section: the lead mentor is now a featured navy card with the photo on the left and, beside it, the name, role, details and a LinkedIn link. The other mentors are a column of cards on the right; hovering or tapping one makes the featured card show that mentor (photo, name, role, details, LinkedIn), and the mouse leaving the section brings the lead mentor back. The details and the link come from two paragraphs in each mentor card, after the name: `ab-mentor-more` (a quote in italics, then "Experience: … / Current role: … / Expertise: …") and `ab-mentor-in` (a link to the LinkedIn profile); the cards keep them hidden. The links open in a new tab and are labelled "<name> on LinkedIn". The featured card keeps a fixed minimum height and the list stays put, so the card under the pointer doesn't change when the details appear. On phones the featured card sits above the list and comes back into view after a tap.

## 1.1.116 - 2026-12-03

### Removed

- wp-admin: the "Thanks for using JP Students Result Management System Premium! First activate your copy to avail all the features. Activate now" notice no longer shows on every screen (`Modules\Admin\PluginNotices` removes the plugin's `jsrmsp_license_activation_notice` on `admin_init`). The plugin, its results and its License page work as before, and its files are untouched.

## 1.1.115 - 2026-12-03

### Added

- Offices map: each office's address links to Google Maps. When an address paragraph in the office list is a link, the map's address card shows the address as that link and an "Open in Google Maps" link under it (both open in a new tab); hovering the card stops the auto-tour so the link doesn't change under the pointer. The source pattern `zoctech/offices-map` links all five addresses; the live "Offices Map" synced pattern got the same links.

## 1.1.114 - 2026-12-02

### Changed

- The offices map ("A global presence across 5 countries", `zoctech/offices-map`) is now a shared section: one synced pattern, "Offices Map" (Patterns > My patterns, under "Zoctech: Shared Sections (reusable)"), that the Home, About Us and Contact pages all show. Editing it on any of those pages, or in Patterns, changes it on all three. The theme creates it once from the hidden source pattern `zoctech/offices-map` (`SyncedSections`, setup version 5), and the Home, About Us and Contact page patterns place it with `SyncedSections::block( 'offices-map' )`. Its anchor is `#offices` on every page (no links used `#centers`). Existing pages keep their saved copies, so the live pages were switched to the synced pattern separately.

## 1.1.113 - 2026-12-02

### Added

- About Us, mentors (`.ab-mentor-wrap`): hovering or tapping a mentor card shows that mentor in the big photo on the left, with their name and role on its tag, and highlights the card (gold). When the mouse leaves the section the lead mentor comes back. The photo and text are taken from the cards on the page, so editors keep managing the mentors in the editor. The big photo keeps one shape (`object-fit: cover`) so it doesn't jump between portraits. The photos zoom in on hover: the active card's photo, and the big photo (with a soft shadow) when the mouse is over it.
- About Us, Our Purpose (`.ab-mission`): the Mission and Vision boxes, the two photos and the quote card fade up one after another the first time the section scrolls into view (skipped with reduced motion; without JavaScript they simply show). On hover each one lifts with a soft shadow, the photos zoom in slightly, and the gold line under Our Mission / Our Vision stretches across the box.

### Changed

- About Us pattern: the "Study from anywhere" partner map (`ab-map`, a static map with Canada, Singapore and Australia pins) is replaced by the offices map from the Contact and Home pages (`zoctech/offices-map`, "A global presence across 5 countries", with the Dubai, USA, India, UK and Germany tabs). It keeps the `#centers` anchor. The live About page (post 329) keeps its saved copy, so it needs the same swap in its content.

## 1.1.112 - 2026-12-01

### Changed

- Mobile page speed: the Zoctech blocks' front-end scripts (`zoctech-*-view-script`) print at the end of the page instead of in the head (`Assets::view_scripts_in_footer`). They were already deferred, but every one depends on `wp-i18n` (and so `wp-hooks`), and WordPress printed those two in the head ahead of them as render-blocking requests (mobile Lighthouse: ~1 s each on the critical path). The view scripts still run after the page is parsed, as before.
- Gliding rows (`marquee()`, `src/blocks-shared/view-helpers.js`): the animation frame no longer reads layout. The loop width, the copies and whether the row overflows are measured on setup and when the row or an item changes size (ResizeObserver), not every frame; reading `offsetLeft`/`scrollWidth` right after another row wrote its `scrollLeft` forced a layout per row per frame (Lighthouse "Forced reflow", ~1.3 s of style and layout on the Home page). A row asks for no frames while it is off screen, paused, stopped or static, and the rows start gliding once the page has loaded instead of during the first paint. What visitors see is unchanged.

## 1.1.111 - 2026-12-01

### Fixed

- Footer on phones: the India and Germany offices show their own flags (classes `zoctech-footer-office-in` and `zoctech-footer-office-de`, new `flag-de.svg`); they showed Singapore's and the UK's.

## 1.1.110 - 2026-12-01

### Changed

- Testimonials page: two gliding rows of learner cards, half the learners in each; the second row glides the other way (`reverse` in `marquee()`, every second `.tm-row` of the section). The second row tucks under the first. Pattern "Testimonials Page" now builds the two rows.

## 1.1.109 - 2026-12-01

### Changed

- Videos play as soon as they are clicked: the YouTube consent notice ("This video is hosted on YouTube…", Play video / Cancel / Remember my choice) is removed from the video gallery ("A Day of Achievement" on Home), the Home video tiles and the Alumni / Convocation podcast cards. Players still load from youtube-nocookie.com, and only after a click.

### Removed

- `videoConsent()` (`src/blocks-shared/view-helpers.js`), its styles `_video-consent.scss` and its tests.

## 1.1.108 - 2026-12-01

### Changed

- Footer top row: the page tabs on the left, and on the right a white "Call Us: +971 523085167" card (a `tel:` link) beside Follow Us + LinkedIn, which moved up from under the Doctorate list. Phones keep their layout (Follow Us under the about text, no Call Us card).
- Footer link columns: Main Menu with Courses by Category under it · Doctorate (DBA) Programs · Master's (MBA) Programs, each as wide as its links; the MBA list is bulleted and underlined like the DBA list. The "Popular" badge on Doctorate (DBA) Programs is removed.
- Footer Refer & Earn: one strip under the link columns, its text beside the button.

## 1.1.107 - 2026-11-29

### Fixed

- Program card rows ("Our Master's (MBA) Specializations", "Related Programs", every `zoctech/specializations` row) now always glide. With few programs (three on the MBA page), one set of copies only filled the row, so it sat still showing each card twice; `marquee()` (`src/blocks-shared/view-helpers.js`) now adds copies until the row can scroll a full loop, and rechecks when the width changes.

### Changed

- MBA course pages (Cybersecurity, Data Analytics, Project Management) look like the DBA course pages: the MBA-only stylesheet `_mba-course.scss` (black eyebrows on Admission and Alumni, larger type, a narrow benefits column, grey accordion toggles, a larger fee banner) is removed. The hero keeps its light background.
- Patterns "MBA Category Page" and "MBA Course Page" are rebuilt from the live MBA pages: MBA text throughout (they were copies of the DBA patterns, with DBA headings, programs, FAQs and fee), the MBA programs with their MBA links in the program row, the MBA fee banner, and the category page's program row in the default four-card layout like the DBA page (no "six per row").

## 1.1.106 - 2026-11-29

### Removed

- Footer: the "Get tech news" newsletter (heading, line and Contact Form 7 "Newsletter" form) and its styles.

### Changed

- Footer: "Follow Us" (LinkedIn) and "Refer & Earn" move from the about column to where the newsletter was, under the Doctorate (DBA) list (`.zoctech-footer-connect`). On phones they come after the link groups.
- Footer: the five offices (Dubai, USA, India, UK, Germany) are one row across the full footer width, under both columns, with the dividing rule above them; tablets keep two per row, phones the boxed list.
- Footer: "Doctorate Programs by Country" is a dropdown on every screen. It starts closed; from 768px up its heading is an uppercase toggle with a caret that opens a rounded box of six columns, one per country (USA, UK, Canada, UAE, Nigeria, Kenya; three per row on tablets), each a heading over its links, one per line. Each country is now its own group (`.zoctech-footer-country`) inside `.zoctech-footer-country-grid`; `footer-accordion.js` no longer keeps this group open.

### Fixed

- Footer on phones: the "|" dividers no longer show after the country links.

## 1.1.105 - 2026-11-28

### Added

- New block "Zoctech Offices Map" (`zoctech/offices-map`): a world map of the offices with one tab per office (Dubai, USA, India, UK, Germany) and each office's full street address. The chosen office's country turns navy, its pin shows a label and a dashed arc runs to it from Dubai; a card in the lower-left corner shows "0N · Office" and the address. Tabs, pins and countries are clickable, arrow keys move between tabs, and the map tours the offices by itself until someone uses it (not with "reduce motion"). On phones the tabs scroll sideways and the card sits under the map.
- The office names and addresses are an ordinary editable list in the block (`.om-office.om-<key>`: heading = tab, paragraph = address); the tabs and card are built from it. Without JavaScript, and in the editor, the list shows as cards.
- The map (`map.svg`, 27 KB gzipped) is a separate file loaded only when the section comes near the screen, so it adds nothing to the page's first load; its space is reserved to avoid a layout shift. `Blocks::add_map_url` puts its URL on the section. `bin/build-world-map.mjs` rebuilds it (needed only for a new office location).

### Changed

- Home pattern: "Affiliated Information Centers" (a static map image) is replaced by the Offices Map, keeping the `#centers` anchor. Existing Home pages keep their saved content: on the live Home page the "Global Map / Study from anywhere" section is to be swapped for the block.

### Changed

- Home page, "Our Alumni Network": the second row of logos now glides the opposite way to the first (first left, second right), so the two rails cross instead of moving together. `marquee()` (`src/blocks-shared/view-helpers.js`) has a new `reverse` option, off by default, so every other gliding row on the site is unchanged; the section's one pause button, hover/touch pause and "reduce motion" work as before.
- Home page, "Case Studies of Doctorate Alumni" cards: the dark shade behind the name and quote no longer covers the faces. It now starts right at the name and is much lighter (35% black at the top, 80% only at the bottom, behind "Read More"); it was 85% black from 54px above the text, which covered chins and mouths on cards with a three-line quote. A text shadow keeps the white text readable.

## 1.1.103 - 2026-11-27

### Fixed

- Blog posts: the TL;DR box at the top of the article now comes from the writer's own TL;DR when the post has one, a "TL;DR"/"TLDR" heading with a list under it, or the "Blog: TL;DR box" pattern, wherever it is in the post (`SinglePost::take_tldr`); that section moves into the box instead of showing twice. Posts without one keep the box made from the excerpt, as before. Twelve live posts showed two TL;DRs: the excerpt's box at the top and the writer's TLDR section further down.

### Added

- Blog post editor: a "Blog layout" panel in the Post sidebar (opens by itself the first time). It says the top image is the Featured image, where the TL;DR box comes from (the writer's TL;DR or the excerpt, with an "Add TL;DR at the top" button), before which headings the program card, the "Build job-ready skills" banner and "Recommended Blog/Reading" appear on the site, and what the excerpt is used for. In the text, the TL;DR looks like the box and those headings carry a dashed label. Editor only: nothing is saved into the posts (`src/blocks-shared/blog-layout.js`, `src/css/editor/_blog-layout.scss`).

## 1.1.102 - 2026-11-25

### Fixed

- Footer newsletter form ("Get tech news") on the blog category archives, search results and the 404 page: it showed the browser's plain field and button, and at tablet width (1024px) the email field ran out of its column so the page scrolled sideways. The form's styles are part of the shared section styles, which only loaded on pages built with Zoctech blocks; they now load on every page (`PageStyles::enqueue_base`). Everything else in them is scoped to Zoctech sections, so those pages are otherwise unchanged; pages that already loaded them are unchanged.

## 1.1.101 - 2026-11-25

### Fixed

- Broken links found by a site-wide link check. Blog article bar: Cybersecurity, AI & Data, Career Growth and Leadership pointed to blog categories that don't exist (404); they now open a search for the topic (AI & Data: the AI/ML tag). Footer "Online MBA in Supply Chain Management" pointed to a cut-off address (404); it now opens the article (/blogs/online-mba-supply-chain-management-2025/). Fixed in the template's fallback list, the footer part and the default menus; the live menus were updated separately.

## 1.1.100 - 2026-11-25

### Added

- Footer: "Doctorate Programs In Kenya" row (DBA in Kenya, AI Kenya, Project Management Kenya) under West Africa, with its own menu location, "Footer: Doctorate Programs In Kenya", so the links are managed in Appearance > Menus like the other countries. The default menus are at version 4: the first time an administrator opens wp-admin after the update, the Kenya menu is created and assigned; the menus editors already manage are not touched.

## 1.1.97 - 2026-11-24

### Fixed

- Blog page on phones and tablets: the articles were squeezed into a strip a few pixels wide beside the full-size sidebar (advisor form, tags), so the tabs and buttons stuck out of the screen and the page ran about 17,000px long on a phone. The Blog page's two-column rule (1.1.90) was more specific than the one-column layout below 1100px; it now applies on desktop only. Phones and tablets show the articles full width, then the advisor form and tags.

## 1.1.96 - 2026-11-24

### Changed

- Case Studies hero: the dashed circles now follow the design (Figma "Group 1000004326"): two concentric white dashed ellipses whose lower halves form a bowl under the text (an SVG in the design's 1440 x 400 frame, 3px lines with 20px dashes), replacing the single upward arc. The lines run up to the top edge of the hero, under the offer bar: the hero now clips sideways only (overflow-x: clip), because overflow: hidden cut everything in its transparent top border (the room for the floating header). On tablets the lines stretch to the screen width so both reach the top inside the screen. The six alumni avatars sit on those two lines at the design's points (the green one a little smaller and further up its line, because the live heading is longer than the design's), with 24px more room under the header. No avatar touches the breadcrumb, heading, lead or button from 1241 to 1920px wide; tablets keep two avatars in the corners, and phones show neither avatars nor lines.
- Case Studies hero: the circle images gently pulse together (90% to full size and back every 2 seconds), the effect the design takes from the Brandfluencer template. Still for visitors who ask for reduced motion.

## 1.1.95 - 2026-11-24

### Changed

- Case Studies page: lists the new Case Study post type (from the zoctech-core plugin) instead of blog posts in the "Case Studies" category, which was empty, so the page showed the latest blog posts. Each card shows the photo, the name, the summary and Read More, which opens the case study PDF in a new tab (a Button bound to the PDF field with the core/post-meta block binding); a case study without a PDF shows no Read More. The hero's "Read Latest Case Study" opens the newest case study's PDF. Below the Related Programs band the page lists every other case study (the View More button went: there is no archive page to send it to).

## 1.1.94 - 2026-11-23

### Changed

- Mobile page speed: the shared section stylesheet (`base.css`, ~180 KB, on every page) no longer carries the styles of single pages. About, Alumni, Blog, the blog article, Contact, Accreditation, the text pages, Testimonials, Success Stories, Case Studies, Convocation and the photo chips are each their own file (`page-<name>.css`), loaded only on pages whose Zoctech blocks use that page's class prefix (`ab-`, `bp-`, ...; `Modules\Blocks\PageStyles`). The shared styles are four small parts (~55 KB together).
- The cascade is unchanged: the shared parts are split at the places where the page styles used to be included, and the `zoctech-base` handle gets its dependencies in that original order, so each page's styles print exactly where they used to. Checked with before/after screenshots of every page that uses them (desktop and phone): identical apart from animation timing and anti-aliasing.
- The block editor loads every page stylesheet.
- The inline stylesheet budget is raised from 160 KB to 260 KB (`Assets::INLINE_STYLES_LIMIT`), so the heaviest pages (Home, the program pages) inline the shared parts too instead of linking 2–3 of them.

## 1.1.93 - 2026-11-23

### Changed

- Mobile page speed (Largest Contentful Paint): the block stylesheets are now printed inside the page instead of loading as separate files that hold back the first paint. WordPress does this for stylesheets up to a total size, raised from 20 KB to 160 KB (`Assets::INLINE_STYLES_LIMIT`). Every page now links 3 stylesheets (the shared `base.css`, `styles.css` and Contact Form 7's) instead of up to 16. The empty `core-navigation.css` is no longer a request.
- Images: the section that opens a page loads its images straight away, like the hero. Blog, About, Contact and the other pages that open with a plain Zoctech Section had their top image set to load lazily; on the Blog that image is the Largest Contentful Paint element.

## 1.1.92 - 2026-11-22

### Removed

- Footer: the CSS rule that hid the Singapore logo. The logo is now deleted from the saved footer on the live and local sites, so nothing is left to hide.

## 1.1.91 - 2026-11-22

### Removed

- Footer: the Singapore logo from the row of recognition logos (Ministry of Education, WES, Ministry of Corporate Affairs and the UAE Ministry of Foreign Affairs stay). Removed from `parts/footer.html`, and hidden by CSS where a saved copy of the footer (Site Editor) still has it, so it is gone on the live site too.

## 1.1.90 - 2026-11-22

### Changed

- Blog page, to the design: the breadcrumbs, the article cards and the sidebar run 1102px wide like the blog article (cards beside a 313px sidebar, 26px apart; before 1200px and 334px). The card titles are 17px, so a title takes about three lines instead of four or five and the cards are shorter. Only the Blog page: Success Stories, Case Studies and the text pages built on the same layout keep their width.
- Blog article, "Doctorate in Business Administration for IT Leaders" card: the full width of the article column, like the banner below it (was 620px), with compact spacing (less padding, 44px button). The graduate photo is anchored at the top, so the IEEE and Scopus badges at its edges always show; the 620px size token is gone again.

## 1.1.89 - 2026-11-21

### Changed

- Blog article, to the "DBA file 16/10" design at 1440px: the columns are 1102px wide, lined up with the header's logo and Contact button (article 769px, 20px gap, 313px sidebar; before 1200px). "Zoctech BLOG" is in the serif font on the darker footer navy, the category links in Montserrat 15px with a thin gold underline. The title starts level with the top of the photo, and its column reaches a little past the sidebar so "Detection & Prevention" keeps one line. The tag chips are smaller and sit on one row. The share icon sits on a light pink square. The article text is 16px on 24px lines with 24px between paragraphs (headings stay 25px). The advisor form card in the sidebar is tighter (rounder corners, fields 9px apart).
- Blog article, "Our Related Blogs": under the article and the sidebar, 916px wide as in the design, so each title takes about three lines instead of five or six.
- Blog article: every post now shows the design's article parts without anyone editing it. The TL;DR box at the top is built from the post's excerpt (each line of the excerpt is a numbered point; one sentence fills the width). The "Doctorate in Business Administration for IT Leaders" card goes before the 2nd heading, the "Build job-ready skills with Zoctech" banner before the 4th, and "Recommended Blog/Reading" (the newest other post, with its title and image) before the 6th; at the end of a shorter post. A post that already has one of these parts keeps its own and doesn't get a second.
- Blog article: a post without tags shows its categories as the coloured chips under the title, so the chips are never missing.
- Blog article parts to the design: "TL;DR" and "Build job-ready skills with Zoctech" in the serif font, the banner blue to lighter blue, the program card 620px wide on light blue with a 198px photo.
- New size tokens `313` and `620`.

## 1.1.88 - 2026-11-21

### Changed

- About Us, "What you gain with Zoctech": the six cards follow the design. Each photo sits on the right at its own shape and fades into the card (grey or navy) from its left edge, with the text running over the faded part; headings fit on one line; 12px corners. Research publication: the logo collage sits low on the right, crisp, with the design's "ResearchGate" and "Web of Science" badges added (hidden on phones, where they would cover the text). A short gold line under "Gain with Zoctech", and a narrower intro.

## 1.1.87 - 2026-11-21

### Removed

- About Us, "Study from anywhere" map: the row of region tabs (North America, Europe, Middle East, Asia Pacific) above the map and the label box in its corner. The map, its pins and the partner-centre cards beside it still select the regions.

## 1.1.86 - 2026-11-21

### Changed

- About Us, "Study from anywhere" map: the Singapore disc only shows (navy) while Asia Pacific is selected. Before, it showed as a light-blue blob in the sea the rest of the time.

### Removed

- About Us, "Study from anywhere": the five partner-centre cards beside the map (Dubai, Singapore, Australia, Canada, Netherlands). They repeated what the map already shows. The map works without them.
- About Us pattern: the "Global Map" label above "Study from anywhere". The live About Us page was edited directly too (backup on the server in `~/zoctech-backups/`).

## 1.1.85 - 2026-11-21

### Fixed

- About Us, "Study from anywhere" map: Singapore now shows on the Asia Pacific tab. The country is too small to draw on the world map, so a disc stands in for it; it turns navy with its region, as Australia does. Before, only Australia lit up and Singapore was a small dot.

## 1.1.84 - 2026-11-21

### Changed

- Blog article, author box: restyled to the design. Light-blue background, the author's name in a blue serif font (new "Serif" font family in `theme.json`: Georgia, nothing to download), a larger photo, more padding, and a slightly larger sideways LinkedIn logo.
- Blog article, author box: the LinkedIn logo and its divider always show. When the author's Website field isn't a LinkedIn address, the logo links to Zoctech's LinkedIn page. Before, the logo was missing for authors without a LinkedIn link.
- Blog article, sidebar: while the header is slid away (scrolling down), the advisor form moves up to 16px from the top of the screen instead of keeping the 110px header gap, and slides back down with the header. The sidebar's height changes with it, so the bottom doesn't jump.

### Removed

- Blog article, sidebar: "Follow Us" and its LinkedIn logo (the site footer still has Follow Us).

## 1.1.83 - 2026-11-20

### Removed

- Leftovers from the theme-elementary starter that nothing uses:
  - `.vipgoci_phpcs_skip_folders`: settings for WordPress VIP's CI, which this theme doesn't use.
  - `inc/Abstracts/AbstractThemeFeature.php` and its test: no class extends it.

## 1.1.82 - 2026-11-20

### Fixed

- Section bar (zoctech/subnav), laptops and tablets: below 1200px the links are slimmer (14px padding, 15px text), so all seven fit at 1024px. Before, the last one was cut off at the edge. Where the bar still scrolls sideways (tablets, phones), the edge with more links behind it fades out, and the active link scrolls into view. When two links point at the same section (location pages: "Our Programs" and "Specializations"), only the first lights up.
- About Us, "Study from anywhere": on laptops (900–1199px) the two columns are even again and long web addresses wrap, so the partner cards' addresses stay inside the cards. They ran past the edges at 1024px.
- Buttons that went nowhere (`href="#"`) in the theme's patterns and block defaults:
  - View Case Studies → `/case-studies/`
  - View Success Stories → `/success-stories/`
  - the testimonials' View More → `/testimonials/`
  - the Scrolling section's 8 program links → their program pages
  The pages already on the site were fixed in their saved content.

## 1.1.81 - 2026-11-20

### Changed

- Footer, as in the new design:
  - The "Doctorate (DBA) Programs" column has bulleted, underlined links again, with the POPULAR badge on the heading's line (no asterisk).
  - "Doctorate Programs by Country" is a heading per country (USA, UK, Canada, UAE, West Africa) over its row of links, instead of one combined list.
  - A new "Get tech news" sign-up under the Doctorate column: an email field and a white Submit button (Contact Form 7 form "Newsletter", created by `bin/wp-cli/contact-form-7.php`; sign-ups are emailed to zocdeveloper@gmail.com). On phones it sits after the link groups.
  - More compact type: tabs and links 14–15px, column and office headings 16px, "Zoctech" 24px.
  - Copyright: "© 2018 to <year> imetworldwide.com. All rights reserved".
  - The footer template part has a saved copy on each site, which needs the new markup.
- Browser test for the footer sign-up (renders, needs an email, never sends).

### Fixed

- Page links under archives and search results (core Query Pagination): they ran together as "1234". Each number is now a 40px square with space between, the current page navy, and Previous/Next in navy.
- Blog program card, course-list version (`.bp-cta-courses`, used in the posts copied from imetworldwide.com): a compact list of the 8 course links with room under it. The photo keeps its own shape at the bottom of its column, so it's no longer cropped. On phones it's a 16:9 strip, so the card is about 150px shorter.

## 1.1.80 - 2026-11-20

### Changed

- Mobile and tablet menu (below 1200px) redesigned. It was a white page listing all 24 links at once, with no logo, a bare close icon in the corner, no Contact Us, and 30px-high links.
  - Phones: a full-screen menu. Tablets and laptops (640–1199px): a 416px panel that slides in from the right over the dimmed page, and a tap on the dimmed page closes it.
  - A top row with the logo and a round 44px close button.
  - The four groups (Online Doctorate, Online Master's, Discover, Resources) as an accordion: one open at a time, with an arrow that turns. The group holding the current page opens with the menu. Discover and Resources, which have no page of their own, also open from their label.
  - Every link is at least 44px tall. The current page is gold, with a gold bar. A full-width navy Contact Us button sits under the menu.
  The logo row, the accordion and the button come from `src/js/frontend/core-navigation.js`. Without it, every link shows as before. The desktop menu is unchanged.
- Browser tests for the mobile menu: logo, close and Contact Us; groups opening one at a time; the dimmed page closing the panel.

## 1.1.79 - 2026-11-19

### Changed

- Contact Us page redesigned (new pattern `zoctech/contact-page`, styles in `src/blocks-shared/_contact-page.scss`). It was a text page with bulleted office lists, the same email four times, an empty "24×7 Support" heading and a bold intro. Now:
  - a "24×7 Support" header with the title and intro;
  - email and phone cards, with clickable `mailto:` and `tel:` links;
  - the four offices (Dubai, Singapore, USA, UK) as cards with their round flags;
  - the Contact Form 7 form in a card that stays in view while the left column scrolls.
  On tablets and phones it's one column, with the form straight after the header. The form is placed by title (`[contact-form-7 title="Contact Us"]`), so the pattern works on any site. The title reads "Talk to a Mentor: Book Your 1:1 Mentoring Session" (was "Talk to Mentor! Fill The Form To Book 1:1 Mentoring Session").
- Browser test for the Contact page layout: 4 office cards with flags, email and phone links, and the form order on phones.

## 1.1.78 - 2026-11-19

### Fixed

- Blog articles: questions and expandable sections (core Details blocks) are styled as an accordion. Each question is bold, with a dividing line and an arrow that turns when it opens. Before, they read as plain text. The FAQs of the articles copied from imetworldwide.com use them (109 across 106 posts).

## 1.1.77 - 2026-11-19

### Fixed

- Deploy: the cache purge after each deploy runs WP-CLI under the PHP the site needs. Since Contact Form 7 6.2 (which needs PHP 8.3) went on staging, WP-CLI under the server's default command-line PHP (8.2) stopped at a fatal error, so deploys left the cache unpurged (the deploy itself still passed). The deploy action has a new optional `php-bin` input, used by the purge and rollback steps and read from the environment variable `WP_CLI_PHP` (staging: `/opt/alt/php83/usr/bin/php`). Without it, nothing changes.

## 1.1.76 - 2026-11-19

### Added

- Contact Us page (`/contact/`) uses a Contact Form 7 form ("Contact Us") instead of the theme's advisor form. It has the same fields: full name, country code and phone, email, LinkedIn URL, message, and the WhatsApp opt-in. Messages are emailed to zocdeveloper@gmail.com with Reply-To set to the visitor, and they aren't saved in WordPress. Requires the Contact Form 7 plugin.
- Theme styles for Contact Form 7 forms (`src/blocks-shared/_contact-form-7.scss`), matching the advisor form: fields, a joined country code and number, the opt-in, the submit button, the error under each field, and a green or red result message. They apply to any Contact Form 7 form.
- `bin/wp-cli/contact-form-7.php`: creates or updates the "Contact Us" form on any site (`wp eval 'require "…/contact-form-7.php";'`, not `wp eval-file`) and prints its shortcode.
- Browser test for the contact form (renders, labels, rejects an empty submission, never sends).

## 1.1.75 - 2026-11-19

### Changed

- Header, desktop dropdown (PR #122, Stephen Baraik): square panel with no inner padding, sized to its longest label, with labels on one line. The gold hover rule and black label stay, and the mobile overlay is unchanged. `editor-styles` theme support so the editor preview matches.
- Fee banner (PR #123, Stephen Baraik): the composition is centred. The cap artwork sits behind the "45%" ribbon with a fade on both edges, the ribbon sits fully inside the card, and the fee and scholarship groups are both centred. This replaces 1.1.71's left-aligned fee title and price.
- PR #124 (Qatar MOFA logo first on the DBA category pattern) merged. Its change already shipped in 1.1.74.

### Fixed

- Browser test for the fee banner: it checks that the cap artwork (now the card's `::before`, centred with a transform) stays inside the card, instead of checking that the fee column clips it.
- `package-lock.json` version in step with `package.json`.

## 1.1.74 - 2026-11-19

### Fixed

- DBA category page pattern: the first recognition logo is the Qatar Ministry of Foreign Affairs mark, like the MBA category, course and location patterns, instead of Singapore. From PR #124 by Stephen Baraik, taken on its own from its stack (#122, #123).

## 1.1.73 - 2026-11-18

### Added

- About Us, "What you gain with Zoctech": an interactive section in the style of leadershipprograms.ca/about. Six icons on a ring around the Zoctech logo, a numbered card and a row of chips (The Dr. title, Research publication, Public speaking, Flexible online study, EMI and scholarships, Personal branding). Hovering, focusing or clicking a chip or an icon shows its card. The card steps through all six every 4 seconds until someone interacts, and never with reduced motion. The chips are a keyboard tab list (arrow keys, Home, End). Without JavaScript all six cards show. The script (`src/js/frontend/gain-orbit.js`) loads only on a page with this section. It replaces the static circle picture and the single "The Dr. title" card. Saved copies of the About Us page need the new section content.
- About Us, "Study from anywhere": an interactive partner-centre map in the style of leadershipprograms.ca. Region chips (North America, Europe, Middle East, Asia Pacific) sit above the theme's world map. Partner countries are tinted, the selected region's countries turn navy with labelled, pulsing pins, and dashed routes run from Dubai. A label card shows the region, its countries and its centres. Hovering, focusing or clicking a chip, a pin or a partner-centre card selects its region. The map steps through the regions every 4.5 seconds until someone interacts, and never with reduced motion. The script (`src/js/frontend/partner-map.js`) swaps out the existing map picture, so the page's saved content needs no change. Without JavaScript the picture stays. On desktop the map takes the wider column, and on phones the label card sits under the map.
- Browser tests for both About Us sections.

### Fixed

- About Us, "Explore programs" button: navy (`btn-navy`), like the page's other buttons, instead of light grey.

### Changed

- Footer, tablet and desktop: "Doctorate Programs by Country" is one heading over one wrapping line of links divided by "|", instead of five separate country headings and rows. Phones keep the accordion with a heading per country.
- Footer: the "Doctorate (DBA) Programs" links are plain like the other columns (no bullets or underlines). The POPULAR badge stays.
- Footer: 30px under the link columns instead of 70px, so the rule sits evenly between the links and the office addresses.

## 1.1.72 - 2026-11-18

### Fixed

- Home "Publish your research paper" banner on tablets and phones: the journals graphic (IEEE, Google Scholar, Scopus, UGC, Web of Science) shows in full instead of being cut off at the bottom, and the card no longer leaves empty space under it. The desktop layout is unchanged.
- Footer "Doctorate Programs In …" rows: no stray "|" after the last link.

## 1.1.71 - 2026-11-18

### Added

- Playwright browser tests (`npm run test:e2e`, in `tests/e2e/`), run in Chrome at four sizes (1440, 1024, 768 and 390px) against staging, or any site via `BASE_URL`. They check 22 pages for sideways scrolling, content past the screen edge and broken images, plus the header menu (same items as imetworldwide.com, hover line, carets, phone menu), the fee banner, the Home success-story cards and the advisor form (rendered, required fields; it never submits a lead). Results go to `artifacts/e2e/` (git-ignored).

### Changed

- Fee banner: "Doctorate (DBA) Program Fee" and the price are left-aligned (40px in from the card's edge) instead of centred, on desktop and laptop. On phones and small tablets, where the banner stacks, they stay centred like the rest of the card.
- More room between sections on every page: 48px above and below each section on desktop, 40px on tablets and 32px on phones (Home was 32, 26 and 24px; the other pages 40, 32 and 24px). The hero, highlights, featured programs and fee banner keep their own spacing.
- Header menu on desktop, as on imetworldwide.com: hovering an item shows a 3px gold line across it near the bar's bottom edge and turns its text black, and the dropdown arrows are solid carets in the text colour instead of thin chevrons. The dropdown opens just under the line. The phone and tablet menu is unchanged.
- Patterns and the Specializations block link to pages with relative URLs (`/success-stories/`) instead of the hard-coded `https://imetworldwide.com/…`, so links stay on whichever site shows them. Three old addresses point straight at the page they redirect to. Two blog posts and the case-study PDF, which only exist on imetworldwide.com, keep the live domain at their current addresses.

### Fixed

- Home, "Our Success Stories" cards: the story on a card's back no longer loses its LinkedIn and "Read More" links. Four cards per row only from 1180px (three from 901px), and one card with a peek of the next below 640px (it was below 481px), so the back always fits its text.

## 1.1.70 - 2026-11-18

### Fixed

- Fee banner (`zoctech/cost-banner`) on desktop: the cap-and-diploma picture stays inside the card's fee side; it no longer rises above the card's top edge or shows through the "45%" ribbon and the scholarship text. The scholarship side is centred top-to-bottom with even room on both sides, and its heading tops out at 32px so it fits on one line beside the ribbon.

## 1.1.69 - 2026-11-17

### Added

- `home-why-online.webp`: the new picture for the "Online, Flexible & Affordable Program" card in the Home page's "Why Choose Zoctech" section (the page's own content points at it).

## 1.1.68 - 2026-11-17

### Added

- `home-why-brand.webp`: the new picture for the "Digital Presence & Brand Visibility" card in the Home page's "Why Choose Zoctech" section (the page's own content points at it).

### Fixed

- Home, "Why Choose Zoctech" cards on phones: the pictures are shown whole. A generic rule held them to 180px high, which cut the bottom (and the labels drawn in the picture) off the taller new pictures.

## 1.1.67 - 2026-11-17

### Added

- `home-why-research.webp`: the new picture for the "Personalized Research Guidance" card in the Home page's "Why Choose Zoctech" section (the page's own content points at it).

## 1.1.66 - 2026-11-17

### Changed

- Home, "Our Programs" tabs: new Doctorate, MBA and Diploma photos (`home-programs-*.webp`). A plain photo in a tab is now shown whole, in its own shape, centred beside the list (it used to be cropped to one fixed frame, which cut off labels that are part of the picture); on phones a tall photo is held to 255px high and a wide one takes the panel's width. The photo-with-labels group is unchanged.

## 1.1.65 - 2026-11-17

### Changed

- DBA course pages (Cybersecurity, AI/ML, Digital Transformation, Project Management, Generative AI, IT Governance, DBA Course), phones (640px and under): the photos of the Program Highlights, Requirements, Benefits and Curriculum sections are left out, as on the DBA category page; about 1,300px shorter. Location pages and the MBA pages keep their photos.

## 1.1.64 - 2026-11-17

### Changed

- DBA category page, phones (640px and under): the photos of the Overview, Our USPs, Who can Join and Doctoral Excellence sections are left out, which shortens the page by about 1,500px. The sections' text, lists and buttons stay; tablets, desktops and other pages keep the photos (`_dba-page.scss`).

## 1.1.63 - 2026-11-17

### Fixed

- "Executive Growth Pathways" cards (`zoctech/usp-bento`), on tablets and phones: the Flexibility and Executive Guidance text no longer runs over the photo (the text keeps clear of the photo's width, and the photos are 110px wide under 1000px); the Industry-Focused, Global Recognition and Executive Guidance titles wrap instead of being cut off at the card's edge under 1000px.
- Industry-Focused card: the tags behind the text fade out towards the text, so it stays readable.

## 1.1.62 - 2026-11-17

### Fixed

- "Executive Growth Pathways" cards (`zoctech/usp-bento`): the Flexibility card's photo fills the card from top to bottom again (it kept its own height and left a gap above it).

## 1.1.61 - 2026-11-17

### Fixed

- Header logo: it no longer shrinks when the menu is wide (it dropped to 20px at 1440px and around 1100px with the six-item menu). The logo keeps its size, the menu sits in the middle of the room between the logo and the button, and the menu collapses into the overlay below 1200px (was 1060px). The `navOffset` token is removed.
- Phones, small text: "upto" in the hero stats (0.5em, 12px on phones) and the figure on the overview photo's "job openings" label (never under 13px).
- Tap targets (44px): the footer LinkedIn logo, the LinkedIn links on testimonial cards and blog articles, the questions on text pages; the advisor form's consent checkbox is 20px.
- Text pages: long e-mail addresses and links wrap inside the card.

## 1.1.60 - 2026-11-17

### Fixed

- Phones, "Who can join" photo with labels (DBA course pages): the photo collapsed to no width under 900px (auto margins on a grid item that is an inline-size container), leaving one label printed over the next section. It now keeps its width.
- Phones, overview photo labels (DBA course pages, DBA landing page): the "job openings" label no longer covers the ROI card; in narrow photos it is anchored above the card and grows upward.

## 1.1.59 - 2026-11-16

### Added

- "Testimonials Page" pattern (Zoctech: Full Pages) and `_testimonials-page.scss`: a centred heading (eyebrow, title, lead) on a lavender-to-cream band and a full-width row of learner cards (photo, name, role, LinkedIn badge, quote) that glides sideways and loops (the shared `marquee`, with its pause button; hover, focus or touch pauses it; scrolls by hand without JavaScript or with reduced motion). Duplicate a card to add a learner. Four learner photos (`testimonial-*.webp`).
- Tokens: gradient `learners`, shadow `float`, sizes `304` and `416`.

## 1.1.58 - 2026-11-15

### Added

- "Text Page" pattern (Zoctech: Full Pages) and `_text-page.scss`: the Accreditation hero (breadcrumb, title, lead) with room below its text, then the text on a white card styled like a blog article (headings, lists, tables, questions as `core/details`) beside the sticky advisor form. Testimonial cards keep their own look inside it. Used for the pages rebuilt from the live site: Privacy Policy, Why Choose Zoctech, Contact, Assessment, Resources, Refer & Earn, Testimonials.
- Advisor form: a note naming the requested file for gated downloads (`.zoctech-advisor-form__download`, zoctech-core).

## 1.1.57 - 2026-11-15

### Changed

- Links follow the pages' live addresses (the pages move from the redevelopment's short slugs back to the live site's URLs): the Alumni page is `/alumni-speak/` (About, Alumni and Convocation patterns, footer button), About Us "Download Brochure" opens `/online-doctorate-business-administration-dba-programs/#advisor-form`, and the footer fallback lists and default menus use the real live USA, UAE and Canada addresses instead of the old footer's `/doctorate-in-usa/` and similar, which were never pages.

## 1.1.56 - 2026-11-14

### Changed

- Alumni page, matched to the design ("Zoctech Main file (22)"):
  - "Case Studies of our Alumni" box (also on Convocation and Success Stories): the design's proportions. A wide text column and a narrow (300px) column of compact case rows; the heading one size smaller (x-large); row text at caption size; the cut-out photos fill their row's height plus 12px, so the head always rises above the row.
  - Related Programs band: the standard heading size (the Alumni-only smaller size is removed) and narrow (214px) bold links whose text wraps to two lines, as in the design; on tablets and phones the links still span the band.
  - Side buttons: "Accreditation" is the gold one again, as in the design ("Alumni Speak" keeps `aria-current`).

## 1.1.55 - 2026-11-14

### Changed

- "Case Studies of our Alumni" box (Alumni, Convocation and Success Stories pages): Dr. Ernesto Rufino Jr. and Dr. Sona Saha Das use the design's cut-out photos (`ss-case-rufino-v2.webp`, `ss-case-sona-saha-das-v2.webp`, full head in frame; new file names so browsers do not keep the old ones).
- The same box laid out as in the design: a larger photo column (40%), the cut-out photos standing on each row's bottom edge with the head rising 24px above the row (`.is-cutout`; a photo with its own background stays inside its row), more room between rows, and the design's order (lavender, mint, peach rows: Dr. Srijit Nair until the design's first alumnus is named, Dr. Sona Saha Das, Dr. Ernesto Rufino Jr.).

## 1.1.54 - 2026-11-14

### Fixed

- "Case Studies of our Alumni" box (Alumni, Convocation and Success Stories pages): the three rows showed the same placeholder ("Achieving New Heights with the Power of a Doctorate." / "Dr. Ernesto Rufino Jr.") under three stock photos cut off at the top of the head. They now show three real alumni case studies from the old site, each with their own photo, cropped with room above the head (`ss-case-rufino.webp`, `ss-case-srijit-nair.webp`, `ss-case-sona-saha-das.webp`; the old `ss-case-1/2/3.webp` are removed), their doctorate, and their name linking to their case study PDF (Media Library). One shared markup file, `inc/pattern-parts/alumni-cases.php` (outside `patterns/`, which WordPress scans for patterns), included by the three patterns. The heading read "Publish your research paper in International"; it now ends "… in International Journals".
- Alumni page (pattern "Alumni Page"):
  - "See More" under the stories pointed at `/alumni-speak/`, which leads back to this page; it now opens Success Stories.
  - The side buttons highlighted "Accreditation"; the highlighted one is now the current page, "Alumni Speak" (`aria-current="page"`, linking to `/alumni-page/`).
- Tablets and phones: the section headers of the Alumni, Success Stories and Convocation pages ("Overview", "Related Programs", "Case Studies of our Alumni") centre their heading, text and button with the eyebrow, which already centred.

## 1.1.53 - 2026-11-14

### Fixed

- "Institutional Recognition & Credential Evaluation" logo strip on the program and location heroes (DBA, MBA, course, location pages): it hung 46px out of the bottom of its white card, under the next section, in an extra white box with dark dividers. The Accreditation page's logo-strip rules (`.ac-logos`, `_accreditation-page.scss`) were not scoped and reached these heroes; they are now limited to that page's hero (`.ac-hero`).

## 1.1.52 - 2026-11-14

### Fixed

- Footer: the "Alumni Speak" button links straight to the Alumni page (`/alumni-page/`), not the old site's `/alumni-speak/`.

## 1.1.51 - 2026-11-14

### Fixed

- About Us (pattern "About Page"): "Download Brochure" pointed at `#advisor-form`, which is not on that page. It now opens the advisor form on the DBA page (`/dba-category/#advisor-form`).

## 1.1.50 - 2026-11-14

### Fixed

- Program fee / scholarship band (zoctech/cost-banner: Home, DBA and MBA category and course pages): the "45%" ribbon now sits in the middle. The fee and scholarship sides are the same width (they were 402px and the rest, so the ribbon sat 95px left of centre on desktop), with the same 20px padding on both sides of the scholarship text (it was 22px / 40px). The ribbon stretches with the card, so its point stays 30px above the bottom when the text wraps.

## 1.1.49 - 2026-11-14

### Changed

- Location pages' "Program Insights" tabs (zoctech/tabs, `.is-cards`): laid out like the DBA and MBA pages' tabs. One grey panel per tab with its two cards side by side as columns, each opening with a green-ticked lead line, in Montserrat, the whole text shown. The cards' own grey boxes, the fold and the "Read More" / "Read Less" button (and its script in tabs/view.js) are gone. CSS only for the content: every location page keeps its saved text.

## 1.1.48 - 2026-11-14

### Fixed

- Hero laurels: the light laurel (`laurel-light.png`) is drawn the other way round from the old one (its bottom curves left), so the wreaths splayed outward. The left half is now the mirrored one, and both halves curve in under the text (zoctech/hero block and `.al-stat`).
- Alumni and Convocation stats on phones: they no longer squeeze into equal thirds, which pushed the labels onto the laurels; they keep their width and wrap, as the DBA hero does. Laurels are 24px there, inside the padding.

## 1.1.47 - 2026-11-13

### Fixed

- Hero stats (DBA, MBA, location heroes): the number and label no longer run into the laurels. The text was pulled 12px over each laurel, which the darker laurel hid; with the lighter one it read as broken. The text now sits between the laurels (54px, 34px on phones), as on the old site.

## 1.1.46 - 2026-11-13

### Changed

- Hero laurels ("wings" beside the stats): the old site's lighter gold laurel (`laurel-light.png`) replaces the darker `laurel.png`, on every page that has them: the DBA, MBA and location heroes (zoctech/hero block) and the Alumni and Convocation heroes (`.al-stat`).

## 1.1.45 - 2026-11-13

### Added

- Convocation page (pattern "Convocation Page", Zoctech: Full Pages), from the design ("Zoctech Main file (18)"): a hero on the blurred ceremony photo, navy to gold, with the speaker (`cv-hero-speaker.webp`), "Celebrating Achievement Convocation Ceremony", the laurel stats (18+, 450+, 98%) and Download Brochure; a "Convocation Highlights" card over its edge (five items with gold icons); "A Milestone Worth Celebrating" with a filter (All, Video, Photos and a "Video by city" menu with Dubai, London, Singapore, India) over the four ceremony videos from the old page (YouTube plays in place) and four ceremony photos, the Related Programs band, See More and the alumni case studies; the Alumni page's sidebar (Follow Us, the sticky advisor form, the page tabs). Reuses the Alumni, Success Stories and Blog components; `_convocation-page.scss` adds only the new parts.

## 1.1.44 - 2026-11-13

### Fixed

- DBA vs PhD comparison: the gold spark sits on the DBA card's top-right corner instead of over the intro text; the DBA answers are centred in their rows like the labels and PhD answers, so each row reads straight across; text 16px (was 18px) with row labels in 600; intro capped at 916px wide.

## 1.1.43 - 2026-11-13

### Changed

- FAQ "Compact" style (DBA program pages): answers 15px (were 14.5px), line height 1.65, like every other FAQ.

## 1.1.42 - 2026-11-13

### Fixed

- FAQ: questions and answers are always left-aligned (on the DBA page the list sat inside the centred header and the answers had been saved as "centred", so their lines centred under a left-aligned question); answers are 15px (were 13.5px, 13px on the MBA course pages), line height 1.65.

## 1.1.41 - 2026-11-13

### Changed

- Alumni page redesigned from the design ("Zoctech Main file (17)"): a rounded navy hero box with "Our Alumni Shaping Global Leadership", "Driving Leadership Across Global Institutions", the laurel stats, Download Brochure and three graduate cards (cut-outs on pastel, `al-grad-1..3.webp`); then "A Milestone Worth Celebrating" with the three podcast cards (YouTube plays in place), the Related Programs band, the three success-story cards, See More and the alumni case studies box; beside them Follow Us with the LinkedIn logo, the sticky advisor form and the page tabs (Accreditation in gold). The topic chips, the "More Ways to Explore" section and the closing banner are gone, as in the design. Styles under `.is-v2`, so a page saved before keeps its look until it is rebuilt.

## 1.1.40 - 2026-11-12

### Added

- Case Studies page (pattern "Case Studies Page", Zoctech: Full Pages), from the design: a light hero (lavender to cream, dashed arc) with six alumni avatars floating around the text (anchored to the text column so they never cover it; two below 1240px, none on phones) and "Read Latest Case Study"; person cards (photo, name, short text, Read More: posts in the "Case Studies" category) beside the sticky advisor form; the Related Programs band; three more case studies with View More; a Success Stories banner. Images cropped from the design (`cs-card.webp`, `cs-avatar-1..6.webp`).

### Changed

- `SuccessStories`: the "latest posts while the category is empty" fallback now works for any flagged loop's own category (Success Stories, Case Studies).

### Fixed

- Token audit: a comment in `_success-stories.scss` listed hex colours on a wrapped line, which the audit counted as raw values.

## 1.1.39 - 2026-11-12

### Changed

- Success Stories hero: the Figma's "Rectangle 4448" gradient over the photo (#FFE6BA at 32% → #FBE6C0 → #D1E9F9 → #CCE9FF at 41%, left to right), nearly solid behind the text so it reads clearly; replaces the round wash.

## 1.1.38 - 2026-11-12

### Changed

- Success Stories page, from the design review: the hero uses the design's convocation photo (`ss-hero-bg.webp`, from the Figma original) under a round gradient that keeps the text readable and the graduates visible at the sides; new hero copy ("Real leaders. Real journeys. Real impact.", "Read Latest Story"); the author is the story card's eyebrow ("BY …" in the eyebrow face); each alumni case card links to the case studies and lifts on hover; "Read story" on the cards.

### Fixed

- Success Stories page: while the "Success Stories" category has no published post, the story rows show the latest posts instead of collapsing (`SuccessStories`, Query Loops flagged `zoctechStories`); the first story filed in the category takes over.

## 1.1.37 - 2026-11-12

### Added

- Accreditation page (pattern "Accreditation Page", Zoctech: Full Pages), from the design: "Our Accreditation Framework" hero on the navy-to-gold gradient with "Speak to Career Advisor" and a strip of the five recognition logos over its bottom edge; "Globally Recognized. Credible. Career-Ready."; one section per accreditation (WES, MOFA UAE, MCA India, Ministry of Education India, MOFA Qatar: title with its gold part, logo, description); a "Ready to Get Globally Recognized?" band; a Contact Us card (email and contact page), which the hero button scrolls to. Uses the logos already in the theme (`_accreditation-page.scss`). Type kept compact (UI review): hero title 35px, headings 29px (24px on phones), text 17px.

## 1.1.36 - 2026-11-12

### Added

- Success Stories page (pattern "Success Stories Page", Zoctech: Full Pages), from the design: hero with the convocation photo under the blog's gradient wash and "Read Latest Article"; story cards (posts in the "Success Stories" category, every post until that category exists) with the author in gold ("by: …"), beside the sticky advisor form; a "Related Programs" band with links to the DBA and MBA programs; three more stories and View More; a "Case Studies of our Alumni" box with three alumni cards (photos cropped from the design, `ss-case-1..3.webp`). Built on the Blog page's layout (`_success-stories.scss` adds only the new parts).

## 1.1.35 - 2026-11-12

### Fixed

- DBA Course page (live): the Program Highlights picture was broken. The page was saved before 1.0.x replaced `course-highlights-v3.webp` with a photo plus text chips, and still points at the old file, which had been deleted; the file is back in the theme, so pages saved earlier show it again.

## 1.1.34 - 2026-11-12

### Changed

- About Us, Main USP: the cards are one row that glides sideways and loops (three in view on desktop, two on tablets, one and a bit on phones; hover, focus or touch pauses it), with a fourth card, "17 years institute", as in the Figma. The editor keeps the grid.
- About Us hero: the new graduates picture with the "18+" circle built in (`about-hero-avatars-18.webp`, from the design); the separate 18+ circle is hidden where the new picture is used.

## 1.1.33 - 2026-11-12

### Changed

- Blog page: the sidebar (advisor form, search, tags) stays in view while the articles scroll, just below the header (desktop, from 1101px). Each tab shows up to 12 articles (was 6) so the sidebar has room to stay pinned; "View More" still opens the full category.

## 1.1.32 - 2026-11-11

### Changed

- Blog page banner, from the Figma: the new photo (colleagues at a sticky-note wall, `blog-hero-bg.webp`, 1920px, 121 KB) under the design's gradient wash, warm peach on the left to light blue on the right, light enough that the people stay visible, with a soft white lift behind the text.

## 1.1.31 - 2026-11-11

### Changed

- Every hero has a "Download Brochure" button with the download icon (it goes to the advisor form, as on the program pages): Home and DBA Category swap their advisor button for it; About Us and the Alumni page get one under the hero text (white on the dark Alumni hero), with 30px above it (`hero-brochure`). Page patterns updated; saved pages are updated separately.

## 1.1.30 - 2026-11-11

### Fixed

- USP bento grid (DBA pages), from the design review: the badge on the alumni avatars says **500+** (was 50+), matching the big number (new file `bento-avatars-500.webp` so browsers don't keep showing the cached 50+; the old file name holds the same picture for pages saved earlier); the Global Accreditation map sits in the card's lower right with its pins clear of the title and text, which no longer runs under it.

## 1.1.29 - 2026-11-11

### Fixed

- MBA course pages (Cybersecurity, PMP, Data Analytics), Benefits section: 40px between the benefit cards and the photo on desktop (it was 0, so the cards touched the photo frame; that 0 suited the first artwork, which had white space at its left edge).

## 1.1.28 - 2026-11-11

### Changed

- The small gold labels above section headings ("eyebrows") no longer have a gold line under them: removed on the MBA course pages (MBA Cybersecurity, PMP, Data Analytics) and from the Location publish banner, with the space that held the line. The labels themselves stay.

## 1.1.27 - 2026-11-11

### Changed

- "Our USPs" benefit list (Overview block, default style; DBA and MBA pages): more breathing space, as in the Figma reference. Cards have 12px above and below the text (was 5px), 8px between the title and the description (was 2px), description line height 1.6 (was 1.45), 12px between cards (was 10px). The "Photo" style is unchanged. Token ratchet baseline lowered.

## 1.1.26 - 2026-11-11

### Changed

- Blog articles: the "Talk to an Advisor" form stays in view while the article scrolls (the whole sidebar is sticky, 110px from the top so it clears the floating header). The sidebar never gets taller than the screen: the form keeps its size and the table of contents list shrinks (to about three items on short screens) and scrolls inside. Below 1100px, where the sidebar sits under the article, nothing changes.

## 1.1.25 - 2026-11-11

### Fixed

- "Talk to an Advisor" form: even 10px spacing between every field. The Shortcode block's auto-paragraphs wrapped some fields in `<p>` (extra space above the phone and the checkbox, none between Email, LinkedIn URL and Message or before Submit); they no longer affect the layout. Applies wherever the form is used.

## 1.1.24 - 2026-11-11

### Changed

- Blog articles: headings inside the article are smaller: H2 25px at every width (new font size `25`), H3 20px, H4 18px. Only the article body of blog posts; the article title and other pages are unchanged.

## 1.1.23 - 2026-11-11

### Changed

- New footer from the design ("Zoctech Main file (12)"): darker navy band (new colour `navy-night`); five page tabs left-aligned with Accreditation in gold (adds Success Stories); the about column with Follow Us + the LinkedIn logo and Refer & Earn; link columns Main Menu · Courses by Category + Master's (MBA) Programs · Doctorate (DBA) Programs with a Popular badge and underlined links; the four offices with phone numbers over a faint world map (`world-map.svg`, public domain); doctorate programs grouped by country (USA, UK, Canada, UAE, West Africa) with a heading each. The "Book Free Mentorship Session" block is gone, as in the design.
- Footer on phones follows the phone design: logo beside the name, about text, Follow Us; "Quick Links" as boxed rows (Main Menu, Courses by Category, Doctorate (DBA), Master's (MBA), Doctorate Programs by Country); "Our Presence" as boxed rows with round flags; the referral centred; the page tabs as a list with Accreditation as a gold bar; the copyright on navy over one row of recognition logos. Same content as desktop, reordered in CSS.
- Menus: "Footer: Doctorate Programs by Country" becomes five locations, one per country heading (`footer-usa`, `footer-uk`, `footer-canada`, `footer-uae`, `footer-west-africa`), seeded on the next wp-admin visit (MenuSeeder version 3).

## 1.1.22 - 2026-11-11

### Changed

- Blog addresses follow the old site: articles at `/blogs/<article>/` (Settings > Permalinks: `/blogs/%postname%/`), categories at `/blogs/category/<category>/`. The Zoctech BLOG bar's built-in links and the seeded "Blog Categories" menu point to `/blogs/category/…`.

## 1.1.21 - 2026-11-11

### Added

- Blog author box: two fields in Users > Profile ("Blog author box"): **Job title**, shown under the author's name, and **Author photo** (an image address, used instead of the Gravatar picture). Bio and LinkedIn stay WordPress's own Biographical Info and Website fields (`AuthorProfile`).

### Fixed

- "Our Related Blogs" no longer disappears when an article is the only one in its category: it then shows the latest articles.
- Author box: the name is centred beside the photo when there is no job title, and an empty bio takes no space.

## 1.1.20 - 2026-11-10

### Changed

- LinkedIn testimonials ("What Our Clients Say") come in three shared versions that writers edit separately in Patterns > My patterns (Zoctech: Shared Sections): **Testimonials – Global** (the old "Clients Testimonials", renamed; used on Home), **Testimonials – MBA** and **Testimonials – DBA**. The MBA and DBA ones start as a copy of the Global one as it is today (the MBA intro says "online MBA experience"); after that each changes only its own pages. A title the team already changed is kept.
- The MBA page patterns (MBA category, MBA course) place the MBA version, the DBA page patterns (DBA landing, DBA course) the DBA version.
- Existing pages switch once, automatically, the first time an administrator opens wp-admin after the update (`SplitTestimonials`): pages whose address has "mba" in it move to the MBA version, "dba" or "doctorate" to the DBA version, every other page (Home) keeps the Global one. Only that block changes, and each page gets a revision.

## 1.1.19 - 2026-11-10

### Fixed

- Blog article without a featured image: the title, byline and share now take the width of the article column (they were squeezed into the image's half, leaving the right side empty).

## 1.1.18 - 2026-11-10

### Added

- Blog article template (`templates/single.html`), from the "DBA file 16/10" design: a navy "Zoctech BLOG" category bar (new menu location "Blog: Category bar", seeded with Cybersecurity, AI & Data, Doctorate, MBA, Career Growth and Leadership; the article's own categories are underlined), breadcrumbs and "Back to all Blogs", the featured image beside the title, byline, "Share this Resource" on LinkedIn and coloured tag chips; then the article beside the advisor form, a table of contents built from the article's H2 headings (the one being read is marked) and Follow Us; under the article an author box (avatar, name, bio, and their LinkedIn when the Website field of their profile is a LinkedIn address) and "Our Related Blogs" (three articles from the same categories).
- Article parts for editors (patterns in Zoctech: Sections): Blog: TL;DR box, Blog: Program card, Blog: Contact banner, Blog: Recommended reading; a "Comparison" style for tables; quotes and tables in articles follow the design.
- `SinglePost` (`[zoctech_share_linkedin]`, `[zoctech_author_linkedin]`, related-articles query).
- Design review (Figma notes): larger featured image (603×290 beside a 485px title column), byline and tags on the left with "Share this Resource" over the LinkedIn logo on the right, the official LinkedIn logo (`linkedin-logo.svg`), a table of contents with a slim always-visible scrollbar that fades out while more items wait below.
- Responsive: from 1100px down the title block stacks its byline, tags and share, the table of contents moves above the article and the advisor form follows it; "Back to all Blogs" has a 44px tap area. Checked at 1440, 1280, 1100, 1024, 900, 768, 640, 390 and 320px with no horizontal overflow.

## 1.1.17 - 2026-11-09

### Fixed

- MBA course pages (MBA Cybersecurity, Project Management, Data Analytics): the fee banner has the same 40px above and below (it was 85px below, with an extra divider line), and the hero's three stats sit on one row (the third wrapped; the hero no longer has extra side padding, so it lines up with the sections below, as on the DBA pages).

## 1.1.16 - 2026-11-09

### Fixed

- About Us spacing: the hero clears the floating header (its label sat 22px under it) and the logo card has room around the logo and its labels; Mission and Vision boxes, partner centre cards and the gallery box have more inner padding; the lead mentor's name tag no longer hangs into the next section.

## 1.1.15 - 2026-11-09

### Added

- New pattern **About Us Page** (`zoctech/about-page`, under Zoctech: Full Pages), from the design: hero with logo card and labels as text, main USPs, mission and vision, what you gain, partner centres with the world map, six photo cards, the Dubai convocation gallery, mentors and FAQs. Built from Zoctech Section blocks and the FAQ block; styles in `_about-page.scss`, scoped to its own section classes. 25 photos cut from the design (`about-*.webp`).

## 1.1.14 - 2026-11-09

### Fixed

- MBA Course Page spacing: every section has the same room above and below (40px, it ranged from 8px to 106px) and every section header sits 32px above its content (it ranged from 10px to 45px), as on the other pages. The opened requirements answer no longer overlaps its question, and no photo is pulled up into the element above.

## 1.1.13 - 2026-11-08

### Fixed

- DBA Eligibility Criteria photo: "AI Ethics & Security" and "Cyber Resilience" each sit on one line with a clear gap between them (they touched when the first wrapped to two lines).

## 1.1.12 - 2026-11-08

### Added

- Before publishing, the editor lists any photo on the page that is still the placeholder, including inside shared photo sections (it only warns; publishing is not blocked).
- `bin/photo-chips.js` + `bin/photo-chips.json`: the label positions of the photo sections come from one committed spec (`npm run photo-chips`; `npm run lint:photo-chips` fails when the SCSS is out of date, and is part of `lint:all`).
- `bin/verify-blocks.js`, `bin/shoot.js` and `bin/audit-layout.js` take `--channel chrome` to use the installed Chrome instead of Playwright's own browser.

### Changed

- The photo section labels and alt text are translatable (`zoctech`); the English output is unchanged.
- `wp zoctech link-photo-sections` reports a section it found but could not match as saved, instead of skipping it silently.
- No specificity hacks left in the photo and MBA Course styles: each conflict is settled in the block that owns the slot (highlights, tabs, overview, who-can-join). The Home tab photo now fills its cell on desktop and keeps the tabs block's 370px / 207px size on tablets and phones; on very narrow photos only the short labels show.
- MBA Course styles use the theme's tokens wherever one matches (77 values); the remaining raw values are design-only sizes.

## 1.1.11 - 2026-11-08

### Changed

- **Photo sections are synced patterns: change once, every page follows.** The 16 photos with labels (DBA Course eligibility and benefits, DBA Category, MBA Category, MBA Course, Location, Home tabs and "Why choose" cards) are synced patterns under "Zoctech: Shared Sections (reusable)", created on the next administrator visit. Their layout and design are shared; each page can still swap the photo and the label text (pattern overrides). The page patterns place them by reference.
- New command `wp zoctech link-photo-sections` links pages saved earlier to these synced sections: it swaps only the old photo block (everything else on the page stays), reports by default and saves with `--yes` (one revision per page).
- The link command never swaps a real photo for a section that still shows the placeholder: it keeps the page's photo, lists the section as waiting, and links it once the synced pattern has a real photo.

### Fixed

- MBA Course Page: no horizontal scroll between 1101 and 1299px (the highlights, requirements and benefits photos had fixed widths); they keep their design size at 1440 and narrow with their column.

## 1.1.10 - 2026-11-08

### Changed

- Every photo that had labels drawn into it now carries them as real text (a new "photo with chips" component, `_photo-chips.scss`): Home (doctorate tab, MBA tab, the four "Why choose" cards), DBA Category (highlights, graduate), MBA Category (highlights, USP), MBA Course (highlights, requirements, benefits), Location and DBA USA (highlights). Each uses one shared placeholder photo (`photo-placeholder.webp`) to be replaced in the editor; the frame keeps the original artwork's shape, and the labels are placed and sized with the photo at every width. New colour token `pink`. On narrow photos (phones) the career-path and ROI cards step aside so the short labels stay readable; the step-card text style no longer applies to these labels. Pages saved earlier keep their old images until the section is re-inserted.
- DBA Course Page: the labels on the Eligibility Criteria photo (AI Ethics & Security, Cyber Resilience, C-Suite Reporting) and the Benefits photo (3.5M+ job openings, Immediate ROI +85%, the career path to CISO) are real text over clean photos (`course-requirements-clean.webp`, `course-benefits-clean.webp`), placed in container units so they keep their place at every width. Pages saved earlier keep their old images until the section is re-inserted.
- MBA Course Page matched to its 1440 design: Montserrat copy, 22px eyebrows with a gold line, 38px titles, thin rules between sections, the hero, form, highlights, fee banner, requirements, benefits, tabs, process and CTA at the design's sizes and spacing. Scoped to the MBA hero's `is-mba-course` class (`_mba-course.scss`) and to desktop widths, so no other page changes. The pattern's logo card has no title and the highlights list four points, as in the design.

## 1.1.9 - 2026-11-08

### Added

- New pattern **MBA Course Page** (`zoctech/mba-course-page`): the Online MBA in Cybersecurity course page from the design, built from existing Zoctech blocks on the light hero, with four new photos (`mba-course-*.webp`).

### Fixed

- The hero's star rating and breadcrumb hover are readable on the light hero too (they were white); the dark hero is unchanged.

## 1.1.8 - 2026-11-07

### Added

- New pattern **DBA Location Page UI Doctorate Cybersecurity in USA** (`zoctech/dba-location-usa`), built from existing Zoctech blocks to the 1440 design. Its design details are scoped to the pattern (`is-dba-usa`), so other pages keep their look. FAQ cards can now start with one question and a "+" that shows the rest (`is-peek`).
## 1.1.7 - 2026-11-07

### Changed

- Testimonials glide on their own on every page: "What Our Clients Say" everywhere, and Home's "Our Success Stories" flip cards now move in one row too (four in view, two on tablets, one on phones; hover flips a card and pauses the row).
- Program cards (Related Programs / Other Doctorate Concentrations, Our Programs) glide on their own at every width in every style, also when all the cards fit on desktop (the five- and six-per-row styles stood still). Hover, focus or the pause button stops them.
- A new **Zoctech Testimonials** block (Blocks tab) starts with the real client quotes of "What Our Clients Say" (names, roles, LinkedIn) instead of the old placeholder text. To show the same testimonials on every page, insert the synced **Clients Testimonials** from Patterns > Zoctech: Shared Sections (reusable).

## 1.1.6 - 2026-11-07

### Changed

- Patterns are filed in three categories in the inserter and in Patterns: **Zoctech: Full Pages** (Home, DBA Category, DBA Course, MBA, Location, Alumni, Blog), **Zoctech: Sections** (single sections, a separate copy on each page) and **Zoctech: Shared Sections (reusable)** (the synced Offer Banner, Clients Testimonials, CTA, Achievements and Career Table; edit once, shown everywhere). Synced sections made before this get the category on the next administrator visit to wp-admin.

## 1.1.5 - 2026-11-07

### Added

- **Shared sections are synced patterns: fix once, shown everywhere.** Offer Banner, Clients Testimonials, CTA: Step Into Your Next Chapter, Our Achievements and Career Table live in WordPress (Patterns > My patterns). The first time an administrator opens wp-admin, the theme creates each one from its hidden source pattern (`SyncedSections`); after that the team owns them and theme updates never overwrite or duplicate them. The Home, DBA Category, DBA Course, MBA and Location page patterns place them by reference. Pages saved earlier keep their own copies until each copy is swapped for the synced pattern once.

### Removed

- The seven Zoctech page templates from 1.1.4. A page on one of them ignored what the team wrote in the page; synced patterns share sections without that. No live page used them.

## 1.1.4 - 2026-11-07

### Added

- **Auto-updating page templates**: Zoctech: Home, Zoctech: DBA Category, Zoctech: DBA Course, Zoctech: MBA Category, Zoctech: Location, Zoctech: Alumni and Zoctech: Blog (Page → Template in the editor). A page that uses one shows its page pattern straight from the theme on every visit, so every theme update reaches it with no editor step; the page's own saved content is not shown. Pick the template once per page. Editing the template in the Site Editor saves a copy that stops the updates until "Clear customizations".
- Shortcode blocks run their shortcode wherever they render (`ShortcodeBlock`), so the advisor form also appears inside a pattern shown by a template.
- The page spacing, header clearance and content styles that looked for the page content now also apply to the templates' content area (`.zoctech-page-content`).

## 1.1.3 - 2026-11-06

### Added

- **Blog Page** pattern (`zoctech/blog-page`), also used by the posts page template (`templates/home.html`): a hero with breadcrumbs and a "Read Latest Article" button (the newest post), the six newest articles of the Doctorate (`doctorate-blogs`) and MBA (`mba`) categories under two tabs with View More to each category, short card excerpts, and a sidebar with the advisor form, article search and the tag cloud. The categories are found by slug, so it works on any site that has them; without one, its tab lists every article. The hero photo is an Image block (swap it in the editor).

## 1.1.2 - 2026-11-06

### Added

- **Alumni Page** pattern (`zoctech/alumni-page`): a navy hero with three graduate portraits and laurel stats; alumni podcasts (played in place after the YouTube consent notice) and success stories, filtered by topic chips (Doctorate Journey, Leadership Insights, Life After Doctorate); a sidebar with the advisor form, program links and community stats that stays in view on desktop; "More Ways to Explore" link cards; and a closing "Join a Community of Change-Makers" banner. Styles in `src/blocks-shared/_alumni-page.scss`, behaviour in the blank section block's `view.js`.
- The YouTube consent notice styles moved from the video gallery block to the shared base (`_video-consent.scss`), so any block that plays a video can use them.

## 1.1.1 - 2026-11-06

### Changed

- Eyebrow labels look the same on every page: their font, size (18px, 16px on phones), weight, colour and the 4px gap to the heading come from theme.json (`settings.custom.eyebrow`), used by both the `.eyebrow-line` class and the editor's **Eyebrow** block style. The per-page and per-section eyebrow overrides are gone.
- DBA Course Page: the Program Highlights chips ("AI Ethics & Security", "+30% Salary Growth Potential") are real text over a plain photo instead of being part of the image.
- "What Our Clients Say" is one pattern, **Clients Testimonials** (`zoctech/clients-testimonials`), used by the Home, DBA Category, DBA Course and MBA page patterns, and insertable on its own from the Zoctech sections. Existing pages keep their saved copy until the pattern is inserted.

## 1.1.0 - 2026-10-29

### Added

- Removed 10 theme images that nothing used (alumni-video, avatar-1..3, bento-clock, bento-flex, bento-mentor, certificate, join-photo, video-thumb) and the "Verify Accreditations & Global Standing" button, which is not in the Home Figma.
- Home page matched to the new Home Figma (file 4): the "Internationally Validated" row shows the six embassy emblems with captions (UAE, Bahrain, United States, Qatar, New Zealand, Singapore), the "Why choose" header is centred with Personalized Research Guidance first, the alumni videos use the main-video-plus-thumbnails gallery under "What Our Clients Say", the hero lead and photo cards fill the 1186px row, and the publish banner and world map are wider. Existing pages keep their old blocks until the **Home (Zoctech)** pattern is inserted again.
- The header hides when scrolling down and returns on any scroll up (`header-scroll.js`); it stays visible near the top, while a menu is open and while focus is inside it, and respects reduced motion. Also fixes the header's sticky offset, which was an invalid `calc()` without an admin bar (so the header never stuck for visitors).
- Menus are managed in **Appearance > Menus**: six locations (Header menu, and the five footer link columns) with starting menus created from the original links the first time an administrator opens wp-admin (`MenuSeeder`, never replaces an assigned menu). The header Navigation block and the footer lists carry an `zoctech-menu-<location>` class and print the assigned menu (`MenuRenderer`, `NavWalker` keeps the core Navigation markup, dropdowns and mobile overlay); with no menu assigned they print as saved. The same menus are available over the REST API (`/wp/v2/menus`, `/menu-items`, `/menu-locations`). Footer text, contact blocks and the offer bar stay editable in the Site Editor.
- The gold underline below section eyebrow labels is removed on every page (the `::after` line under `.eyebrow-line` and `.alumni-eyebrow`).
- Phone spacing on every page: one 32px room above and below each content section (course, MBA, location and landing pages were 48px or mixed), one header-to-content gap, one gap for stacked cards, highlight lists share one text size and gap, more room above the fee banner heading.
- Location Page: the "Institutional Recognition & Credential Evaluation" card now sits under the dark hero, overlapping its bottom edge as in the Figma.
- Phone and tablet consistency on every page: section titles share one weight (600) and size, eyebrows one weight, forced line breaks in headings and lead text no longer leave a lone word (new `LineBreaks` module marks them, CSS hides them on phones), FAQ rows and "View More" links are 44px tall, and the "Publish your research" banner is centred. New `_responsive.scss`.
- New pattern **Location Page** (`zoctech/location-page`): the DBA city/country page from the Figma, built from existing blocks plus four opt-in variants: FAQ card (`is-card`), pale achievements (`is-light`), navy About band (`is-band`) and an edge-to-edge publish banner (`is-wide`). Replace `[City]` in the heading with the place. New image `loc-highlights.jpg`.
- MBA Category Page matched closer to the Figma: six specialization cards in one row (`is-style-six`), the overview section as one photo (`is-visual`), a narrower four-column table, the real Highlights and Qatar-logo images, a compact advisor form, two alumni thumbnails without on-image captions, semi-bold eyebrows (scope class `is-style-mba` on the hero).
- New pattern **MBA Category Page** (`zoctech/mba-category-page`): the Online Master's (MBA) category page from the Figma, built entirely from existing blocks (hero, subnav, highlights, specializations, cost banner, overview, achievements, who-can-join, embassy, career table, analytics, alumni video, cyber banner, testimonials, certificate, FAQ, CTA). The career table gets a four-column variant (`is-four`). New images `mba-usp.jpg`, `mba-certificate.jpg`.
- Pattern **Home (Zoctech)** (`patterns/home.php`): the Home hero (badge, heading, lead, button, graduate cards), the "Why choose Zoctech?" section with the advisor form, and the fee / scholarship offer banner.
- `[zoctech_advisor_form]` styles (`src/blocks-shared/_advisor-form.scss`); the form itself ships in the `zoctech-core` plugin.
- Palette colour `danger` for form errors.

### Changed

- Home styles of `zoctech/hero` and `zoctech/highlights` re-skinned to the new Home design (tokens only; saved markup unchanged, so existing pages stay valid but look like the new design).
- Deploys clear WordPress's cached pattern list, so new patterns appear right after a release.
- Home page layout rhythm (`src/blocks-shared/_home-rhythm.scss`, scoped to a page that starts with the Home hero): every content section has the same top and bottom padding (48px desktop, 40px laptop and tablet, 32px phone), one section-title size (35px easing to 26px, semi-bold) and one lead size; the "Why choose Zoctech" header and card track share one left edge on tablet and phone; the alumni videos form a three-column grid down to 700px; video captions keep one size on every device; the testimonial cards sit 20px from the screen edge like every other section.
- "Top Featured programs" cards scroll: all five cards (AI/ML included) in a row that glides sideways, four in view on desktop, two on tablets, one with a peek on phones, with a 20px gap (16px on tablets and phones) between cards; it pauses on hover, focus and touch, and swiping works. No card is highlighted by default: hovering or focusing a card turns it brand navy.
- Less empty space under the advisor form: the "Why choose" section's bottom padding is 24px (was 54px), so the form sits about 38px above the fee banner's ribbon as in the Figma, and the banner hands over to the next section's own padding (about 50px instead of 68px); stacked on tablets and phones the gap is 40px.
- Scrolling card rows (hero graduates, programs, logos, testimonials) no longer show a repeated card: the loop copies the helper adds are hidden while the cards fit in the row and only appear while it scrolls (`is-static`).
- "Our Success Stories" redesigned to the Figma: eyebrow, title and lead, then four pastel portrait cards (new photos `home-success-1…4.jpg`, cropped from the Figma) that flip on hover or keyboard focus to a navy back with the story, the LinkedIn link and "Read More"; a tap flips them on touch screens. Two columns on tablets, one on phones.
- Header, footer and the top offer bar are all edited in the block editor (Appearance → Editor → Patterns → Template parts): the offer bar ("Refer a Friend… earn up to $500") is its own global part, **Offer Bar (global)** (`parts/promo-bar.html`), used by the header and insertable anywhere with the Template Part block; the footer (`parts/footer.html`) is real blocks (lists, accordions, images, social links) instead of a locked pattern, and the old `zoctech/footer` pattern is gone; the menu is the header's Navigation block (25 editable items). The front end is pixel-identical. `[zoctech_year]` keeps the footer's copyright year current.
- The fee banner is centred at every width (it was 20px off at laptop and tablet widths); the advisor form's Submit button and text links are 44px tap targets on touch screens.
- `bin/audit-layout.js`: measures a page at 1440 / 1024 / 768 / 390 px (overflow, section padding, gutters, heading sizes, font usage, tap targets).
- Built block CSS and JS are versioned by file time (they used the fixed `1.0.0` from `block.json`, so the CDN and browsers kept serving old block styles after a deploy).
- "Top Featured Doctorate (DBA) & Masters (MBA) Programs" (`zoctech/specializations` Home style) rebuilt to the Figma, measured to the pixel on the 1440 frame: "Our Programs" eyebrow, four 271 × 135 cards on a yellow-to-lavender band, navy first card, brand-colour hover and focus, "View More" button. New tokens: gradient `programs` and sizes 44, 65, 88, 135, 255, 1102.


### Changed

- The theme now owns the 25 `zoctech/*` section blocks, their shared code and styles, the two DBA page patterns and their images (moved from the `zoctech-blocks` plugin, which is retired). Block names and saved markup are unchanged: the rendered HTML of every page is byte-identical, and every page still opens valid in the editor.
- Section buttons use the theme's button rules (the `.zoctech-section` exclusion is gone).
- `npm run build:blocks` builds with `--blocks-manifest`; `lint:css` lints only `.css`/`.scss`.
- `.wp-env.json` no longer loads a plugin, which fixes the PHPUnit CI job.

### Added

- `inc/Modules/Blocks` (block registration, default content), `inc/Modules/Media` (image loading hints, YouTube thumbnails).
- `bin/verify-blocks.js` (editor validity of `zoctech/*` blocks), `bin/shoot.js` (before/after screenshots) and a token ratchet (`bin/audit-tokens-baseline.json`).
- Companion plugin `zoctech-core` (FAQ schema, `wp zoctech migrate`).

## 1.0.0

First Zoctech release: the design system in `theme.json`, the Zoctech section blocks, the DBA page patterns, header, footer and templates.
