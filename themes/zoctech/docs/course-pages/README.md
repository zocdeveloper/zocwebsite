# Course pages

Every course page (PMP, Prince2, CISA, CISM…) uses one layout, the ZOC course design, and gets its content from
fields. Add a course in wp-admin, fill in the fields, and it gets its own page at `/courses/<slug>/`. You don't need to
write code or install ACF.

| I want to…                                           | Read                                            |
| ---------------------------------------------------- | ----------------------------------------------- |
| Understand how the pieces fit together               | [How it works](#how-it-works) (below)           |
| Add a new course, or change one                      | [Reusing the layout for a new course](reuse.md) |
| Change how a section looks, add a field or a section | [Redesigning a section](redesign-a-section.md)  |
| Put changes on the live site                         | [Deploying course changes](deploy.md)           |

## How it works

The work is split between two packages. The **plugin** holds the data and the **theme** draws the page. If the theme is
ever replaced, the courses and their content stay in the database.

```text
 wp-admin                       zoctech-core (plugin)                    zoctech (theme)
┌──────────────┐  save   ┌───────────────────────────────┐  read  ┌─────────────────────────────────────┐
│ Courses →    │ ──────▶ │ post type   zoc_course         │ ─────▶ │ templates/single-zoc_course.html    │
│ Edit course  │         │ post meta   _zoc_course_data   │        │   └ block zoctech/course-page       │
│ "Course page"│         │ (one object: section → field)  │        │       └ CourseSections → HTML       │
│  box         │         │ Schema = list of all fields    │        │ src/css/shared/_zoc-page.scss       │
└──────────────┘         └───────────────────────────────┘        └─────────────────────────────────────┘
```

1. **Post type.** `zoc_course` ("Courses" in the admin menu) is registered by the plugin. The post title is the course
   name, the excerpt is the search description and the slug is the URL (`/courses/pmp-certification-training/`).
2. **Fields.** All of a course's content is saved in one post meta, `_zoc_course_data`. It's an object keyed by section,
   then field:

   ```php
   [
     'hero' => [ 'title' => '…', 'checks' => [ '…', '…' ], 'bg' => 'https://…/hero.webp', … ],
     'fee'  => [ 'amount' => 'USD $ 350', … ],
     'faq'  => [ 'items' => [ [ 'question' => '…', 'answer' => '…' ], … ] ],
     …
   ]
   ```

   The list of sections and fields lives in **one place**, `zoctech-core/src/Course/Schema.php`. That list builds the
   edit form, decides how each value is cleaned when saved, and defines the REST API shape.

3. **Edit screen.** The plugin's "Course page" box shows one collapsible panel per section. Rows such as FAQs and features
   can be added, removed and moved up or down. Images are picked from the Media Library. List fields take one item per
   line. The box runs on plain PHP and a small JavaScript file, with no build step.
4. **Page.** The theme's `templates/single-zoc_course.html` holds the header, the `zoctech/course-page` block and the
   footer. The block reads the course with `zoctech_core_course_data( $post_id )` and passes it to
   `inc/Modules/Course/CourseSections.php`, which writes the HTML for each section. The styles are in
   `src/css/shared/_zoc-page.scss`, where every rule sits under `.zoc-page`.
5. **New courses start filled in.** When you add a course, the edit box already holds the PMP content
   (`inc/Modules/Course/CourseSample.php`, supplied through the plugin's `zoctech_core/course_defaults` filter). You edit
   a copy of the layout instead of starting from empty fields.
6. **The PMP pattern uses the same code.** The block pattern "PMP Course Page (ZOC Learnings)"
   (`patterns/pmp-course-page.php`) is built by `CourseSections` from `CourseSample`. A markup change made once shows up
   in both the pattern and every course.

### Rules the page follows on its own

- **Empty sections are hidden.** For example, a course with no fee amount shows no fee card, and a course with no FAQs
  shows no FAQ section. The full list is in [reuse.md](reuse.md#what-hides-a-section).
- **The tab bar lists only the sections that are on the page.** Labels are in `CourseSections::TABS`.
- **The enquiry form's "Interested Course" list** holds every published course, with the current course selected.
- **The hero heading** uses the post title when the Hero heading field is empty.
- **The Blogs section** shows the three latest blog posts when no posts are listed.
- **Without the plugin** (deactivated), the post type isn't registered, so `/courses/…` addresses return 404. The content
  stays in the database and comes back when the plugin is reactivated. The theme never errors: the block prints nothing
  when `zoctech_core_course_data()` doesn't exist.

## Files

| Package | File                                    | What it does                                                          |
| ------- | --------------------------------------- | --------------------------------------------------------------------- |
| plugin  | `zoctech-core.php`                      | Bootstrap and autoloader (`Zoctech\Core\` → `src/`)                   |
| plugin  | `src/Course/PostType.php`               | Registers `zoc_course` (`/courses/…`)                                 |
| plugin  | `src/Course/Schema.php`                 | **Every section and field**: labels, types, REST schema               |
| plugin  | `src/Course/Fields.php`                 | Meta registration, the "Course page" box, saving, cleaning            |
| plugin  | `src/Course/Duplicate.php`              | "Duplicate" link in the Courses list                                  |
| plugin  | `src/functions.php`                     | `zoctech_core_course_data( $post_id )` for the theme                  |
| plugin  | `assets/course-admin.js` / `.css`       | Add/remove/move rows, image picker, box styling                       |
| theme   | `inc/Modules/Course/CoursePage.php`     | Registers the `zoctech/course-page` block and supplies the defaults   |
| theme   | `inc/Modules/Course/CourseSections.php` | **Data → HTML**, one method per section                               |
| theme   | `inc/Modules/Course/CourseSample.php`   | The PMP content (the pattern and the starting values of a new course) |
| theme   | `templates/single-zoc_course.html`      | Course template: header, course block, footer                         |
| theme   | `patterns/pmp-course-page.php`          | The PMP pattern, built from the sample                                |
| theme   | `src/css/shared/_zoc-page.scss`         | **All course page styles**, one block per section                     |
| theme   | `assets/images/zoc/v2/`                 | Images used by the sample                                             |

## Hooks

| Hook                           | Type     | Use                                                                    |
| ------------------------------ | -------- | ---------------------------------------------------------------------- |
| `zoctech_core/course_schema`   | filter   | Add, remove or relabel sections and fields                             |
| `zoctech_core/course_defaults` | filter   | The values a new course starts with (the theme returns the PMP sample) |
| `zoctech_core_course_data()`   | function | A course's data in the full shape (missing fields are empty)           |

## REST API

The data can be read and written at `/wp-json/wp/v2/zoc_course/<id>` under `meta._zoc_course_data`. Writing needs a
user who can edit that course, and the same field-by-field cleaning runs as on the edit screen.
