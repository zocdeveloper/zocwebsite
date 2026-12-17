# Zoctech Core

Companion plugin of the [Zoctech theme](https://github.com/Anupkankale/zoctech): functionality that must outlive the theme.
Requires WordPress 6.6+ and PHP 8.2+. No other plugins (no ACF).

## Courses post type

**Courses** in wp-admin (`zoc_course`, at `/courses/<slug>/`): one post per course page (PMP, Prince2, CISA…), all in the
ZOC course layout. The theme renders it (`templates/single-zoc_course.html` → block `zoctech/course-page`).

- **Course page** box: one collapsible panel per section of the page (hero, overview and enquiry form, training fee,
  eligibility, curriculum, benefits, related programs, career snapshot, learn-more tabs, testimonials, blogs, FAQs).
  Repeatable rows can be added, removed and moved; images come from the Media Library; lists take one item per line; text boxes have a small editor for bold, italic, links and line breaks.
- A **new course** opens filled with the PMP content (from the theme), so you edit a copy of the layout.
- **Duplicate** (Courses list, under a title) copies a course, fields and all, into a new draft.
- An empty section is not shown on the page, and the tab bar only links to the sections that are there.
- The enquiry form's course list shows every published course.
- Title = course name (also the hero heading unless one is set), excerpt = search description.

Data: one post meta object `_zoc_course_data` (section → field), shape defined in `src/Course/Schema.php`, readable and
writable in the REST API (`meta._zoc_course_data` on `/wp/v2/zoc_course`). For the theme:
`zoctech_core_course_data( $post_id )`.

Filters: `zoctech_core/course_schema` (sections and fields), `zoctech_core/course_defaults` (a new course's values; the
theme supplies the PMP sample).

## Documentation

Full guides live in the theme, in `docs/course-pages/`: how it works (`README.md`), reusing the layout for a
new course (`reuse.md`), redesigning a section or adding fields and sections (`redesign-a-section.md`) and deploying
(`deploy.md`).

## Layout

```
zoctech-core.php        bootstrap (autoloader for Zoctech\Core\ → src/)
src/functions.php       zoctech_core_course_data()
src/Course/PostType.php the post type
src/Course/Schema.php   sections and fields
src/Course/Fields.php   meta, Course page box, save and sanitising
src/Course/Duplicate.php Duplicate row action
assets/                 the box's script and styles (no build step)
```
