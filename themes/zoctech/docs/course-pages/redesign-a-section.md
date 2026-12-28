# Redesigning a section

This guide is for developers changing how course pages look or what they hold. Read the [overview](README.md) first.
Every change here applies to **all courses and the PMP pattern at once**, because they share one renderer and one
stylesheet.

## Pick the right kind of change

| You want to…                                              | Touch                                                                | Recipe                                     |
| --------------------------------------------------------- | -------------------------------------------------------------------- | ------------------------------------------ |
| Change colours, spacing, fonts or the layout of a section | `src/css/shared/_zoc-page.scss` only                                 | [A](#a-restyle-a-section-css-only)         |
| Change a section's HTML (order, wrappers, new element)    | `CourseSections.php` (+ SCSS)                                        | [B](#b-change-a-sections-markup)           |
| Let editors fill in something new in an existing section  | plugin `Schema.php` + theme `CourseSample.php`, `CourseSections.php` | [C](#c-add-a-field-to-a-section)           |
| Add a whole new section                                   | all of the above                                                     | [D](#d-add-a-new-section)                  |
| Rename or remove a field                                  | as C, plus moving the saved data                                     | [E](#e-rename-or-remove-a-field)           |
| Offer two designs of a section and let each course choose | as C (a select field) + B                                            | [F](#f-a-second-design-editors-can-choose) |

## Where each section lives

| Section          | Wrapper class (`.zoc-page.…`) | `CourseSections` method | Schema key     | SCSS heading in `_zoc-page.scss`   |
| ---------------- | ----------------------------- | ----------------------- | -------------- | ---------------------------------- |
| Hero             | `zoc-hero`                    | `hero()`                | `hero`         | `---- Hero`                        |
| Tab bar          | `zoc-tabs`                    | `tabs()` + `TABS`       | (automatic)    | `---- On-page tabs`                |
| Overview + form  | `zoc-overview`                | `overview()`, `form()`  | `overview`     | `---- Overview + enquiry form`     |
| Training fee     | `zoc-fee`                     | `fee()`                 | `fee`          | `---- Training fee`                |
| Eligibility      | `zoc-elig`                    | `eligibility()`         | `eligibility`  | `---- Eligibility`                 |
| Curriculum       | `zoc-curr`                    | `curriculum()`          | `curriculum`   | `---- Curriculum`                  |
| Benefits         | `zoc-benefits`                | `benefits()`            | `benefits`     | `---- Benefits (two marquee rows)` |
| Related programs | `zoc-related`                 | `related()`             | `related`      | `---- Related programs`            |
| Career snapshot  | `zoc-snap`                    | `snapshot()`            | `snapshot`     | `---- Career impact snapshot`      |
| Learn more       | `zoc-learn`                   | `learn()`               | `learn`        | `---- Learn more (tabs)`           |
| Testimonials     | `zoc-testi`                   | `testimonials()`        | `testimonials` | `---- Testimonials`                |
| Blogs            | `zoc-blogs`                   | `blogs()`               | `blogs`        | `---- Blogs`                       |
| FAQ              | `zoc-faq`                     | `faq()`                 | `faq`          | `---- FAQ`                         |

Each section is printed as `<section id="…" class="wp-block-group alignfull zoc-page zoc-…">`. The page order and the
anchors are the `$parts` list at the top of `CourseSections::sections()`.

## Set up

```bash
npm start                      # rebuilds CSS/JS on save (see ../local-development.md)
```

Use the local site's course, `http://zoctech.local/courses/pmp-certification-training/`, to see changes. The Zoctech
theme and the zoctech-core plugin must both be active there.

## A. Restyle a section (CSS only)

1. Find the section's block in `src/css/shared/_zoc-page.scss` (headings above). Everything is nested under
   `.zoc-page.zoc-<section>`, so a change can't leak into other pages.
2. Use the design tokens instead of raw values. ZOC page values are under `custom.zp` and `custom.size` in `theme.json`
   (`var(--wp--custom--zp--…)`, `var(--wp--custom--size--…)`), colours under `zoc-*`. Adding a token means editing
   `theme.json`, then `npm run lint:tokens` checks the token names. See [Design system](../design-system.md).
3. Breakpoints: `$bp-zoc-desktop` (1200px, desktop layout), `$bp-zoc-hero` (1366px, hero photo) and the shared ones
   in `src/css/shared/_breakpoints.scss`. Write desktop first, then `@media (max-width: #{$bp-zoc-desktop - 1})`, the
   same way as the existing blocks.
4. Check at **1440, 1280, 1024, 768 and 390px**: no horizontal scroll, the tab bar fits, nothing overlaps.
5. `npm run lint:css`.

The editor shares this stylesheet (`src/css/editor/editor.scss` imports it), so the pattern looks the same in the block
editor.

## B. Change a section's markup

1. Open `inc/Modules/Course/CourseSections.php` and find the section's method. Each method gets its data from
   `$this->d['<section>']` and returns an HTML string. An **empty string hides the section** (and its tab).
2. Build the HTML with the helpers, which escape for you and skip empty values:

   | Helper                                                     | Gives                                           |
   | ---------------------------------------------------------- | ----------------------------------------------- |
   | `$this->s( $group, 'key' )`                                | A text field ('' when missing)                  |
   | `$this->list( $group, 'key' )`                             | A list field (array of strings)                 |
   | `$this->rows( $group, 'key' )`                             | A repeater's rows (array of arrays)             |
   | `$this->p( 'class', $text )`                               | `<p class>` or '' when empty                    |
   | `$this->h( 2, 'class', $text )`                            | `<h2 class>` or ''                              |
   | `$this->eyebrow( $text, $center )`                         | The small blue label above headings             |
   | `$this->ul( 'class', $items )`                             | `<ul>` of plain items, or ''                    |
   | `$this->img( $src, $alt, $w, $h, 'class', $extra, $lazy )` | `<img>` with width/height, lazy by default      |
   | `$this->link( $url, $text )`                               | `<a>`, or plain text when there's no URL        |
   | `$this->theme_img( 'file.webp' )`                          | URL of a fixed image in `assets/images/zoc/v2/` |

3. **Escape everything** you print that isn't from a helper: `esc_html()` for text, `esc_url()` for links and images,
   `esc_attr()` inside attributes. Field values are cleaned when saved, but they're also escaped here on output.
4. Keep the existing class names when you can. The CSS and any analytics or tests depend on them. New elements get BEM
   names under the section (`zoc-fee__badge`, `zoc-fee__badge--gold`).
5. Style the new markup in the section's SCSS block (recipe A).
6. Check that both the pattern and a course page still render. You can compare the pattern's output before and after:

   ```bash
   # From the WordPress root (Local: app/public). Prints the pattern's HTML.
   wp eval 'echo ( new Zoctech\Theme\Modules\Course\CourseSections( Zoctech\Theme\Modules\Course\CourseSample::data() ) )->blocks();' > /tmp/after.html
   ```

## C. Add a field to a section

Example: a "Duration" line under the fee amount.

1. **Plugin, `src/Course/Schema.php`**: add the field to the section's `fields`, in the order it should appear in the
   edit box:

   ```php
   'fee' => [
       'label'  => __( 'Training fee', 'zoctech-core' ),
       'fields' => [
           …
           'note'     => self::f( 'text', __( 'Note under the amount', 'zoctech-core' ) ),
           'duration' => self::f( 'text', __( 'Duration', 'zoctech-core' ) ),   // new
           …
   ```

   Field types: `text`, `textarea` (plain text, for alt text), `rich` (bold, italic, links and line breaks, with a
   small editor; print it through `CourseSections::p()` or `rich()`), `url`, `image`, `select` (with `[ 'options' => [ 'value' => 'Label' ] ]`), `list`,
   and `repeater` (`self::repeater( $label, [ …sub-fields… ] )`, whose sub-fields can be any type except list and
   repeater). The type decides the input, the cleaning on save and the REST schema. Nothing else needs to change in the
   plugin.

2. **Theme, `CourseSample.php`**: add a sample value (`'duration' => '35 hours'`), so the pattern and new courses show it.
3. **Theme, `CourseSections.php`**: print it in `fee()`, for example
   `$this->p( 'zoc-fee__duration', $this->s( $f, 'duration' ) )`, and style `.zoc-fee__duration` in the SCSS.
4. **Existing courses** don't have the field yet. It reads as empty (`''` or `[]`), so the markup must cope with an empty
   value: the helpers already return '' for empty text. Fill it in on each course afterwards.

## D. Add a new section

Example: a "Training modes" section between Curriculum and Benefits.

1. **Plugin, `Schema.php`**: add a section key in page order, with its fields:

   ```php
   'modes' => [
       'label'  => __( 'Training modes', 'zoctech-core' ),
       'help'   => __( 'Hidden when there are no modes.', 'zoctech-core' ),
       'fields' => [
           'eyebrow' => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
           'title'   => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
           'items'   => self::repeater( __( 'Modes', 'zoctech-core' ), [
               'icon'  => self::f( 'image', __( 'Icon', 'zoctech-core' ) ),
               'title' => self::f( 'text', __( 'Title', 'zoctech-core' ) ),
               'text'  => self::f( 'textarea', __( 'Text', 'zoctech-core' ) ),
           ] ),
       ],
   ],
   ```

2. **Theme, `CourseSample.php`**: add `'modes' => [ … ]` with the design's content.
3. **Theme, `CourseSections.php`**:
   - Add a method that returns '' when the section has no content:

     ```php
     private function modes(): string {
         $m     = $this->d['modes'] ?? [];
         $items = $this->rows( $m, 'items' );

         if ( [] === $items ) {
             return '';
         }

         $cards = '';
         foreach ( $items as $item ) {
             $cards .= '<li class="zoc-modes__card">'
                 . ( $this->s( $item, 'icon' ) ? $this->img( $item['icon'], '', 48, 48 ) : '' )
                 . $this->h( 3, 'zoc-modes__title', $this->s( $item, 'title' ) )
                 . $this->p( 'zoc-modes__text', $this->s( $item, 'text' ) )
                 . "</li>\n";
         }

         return $this->eyebrow( $this->s( $m, 'eyebrow' ), true )
             . $this->h( 2, 'zoc-h2 zoc-center', $this->s( $m, 'title' ) )
             . '<ul class="zoc-modes__list">' . "\n" . $cards . "</ul>\n";
     }
     ```

   - Add it to `$parts` in `sections()` at its place: `[ 'section', 'modes', 'zoc-modes', $this->modes() ],` (tag,
     anchor or '' for none, class, HTML).
   - If it needs a tab, add `'modes' => 'Training Modes'` to `TABS` in tab order. Check that the bar still fits at
     1440px. The tab spacing in the SCSS (`li:nth-child(n)` margins) is set per position, so it may need adjusting.
4. **SCSS**: add a `// ---- Training modes ----` block with `.zoc-page.zoc-modes { … }` in page order.
5. Existing courses have no `modes` data, so the section stays hidden on them until someone fills it in. New courses
   get it from the sample.

## E. Rename or remove a field

Saved data is keyed by field name. When a key is no longer in the schema, its value is **dropped the next time that
course is saved**. Removing a field is just deleting it from `Schema.php`, `CourseSample.php` and `CourseSections.php`.

To **rename** without losing content, copy the old values over before deploying the renamed schema, then update the
three files:

```bash
# Example: fee.head → fee.grant_title, on every course. Run on each site (local, staging, live).
wp eval '
foreach ( get_posts( [ "post_type" => "zoc_course", "post_status" => "any", "numberposts" => -1, "fields" => "ids" ] ) as $id ) {
    $d = get_post_meta( $id, "_zoc_course_data", true );
    if ( is_array( $d ) && isset( $d["fee"]["head"] ) ) {
        $d["fee"]["grant_title"] = $d["fee"]["head"];
        update_post_meta( $id, "_zoc_course_data", $d );
        echo "$id\n";
    }
}'
```

Back up the database first (`wp db export`).

## F. A second design editors can choose

Example: a "compact" fee card for short courses.

1. Schema: add `'style' => self::f( 'select', __( 'Card style', 'zoctech-core' ), [ 'options' => [ 'default' => 'Default', 'compact' => 'Compact' ] ] )`.
   The first option is the default.
2. Sample: `'style' => 'default'`.
3. `fee()`: add a modifier class, `'<div class="zoc-fee__card' . ( 'compact' === $this->s( $f, 'style' ) ? ' zoc-fee__card--compact' : '' ) . '">'`,
   or branch to a different markup.
4. SCSS: `.zoc-fee__card--compact { … }`.

## Checklist before deploying

- [ ] `composer phpcs && composer phpstan` (theme). `php -l` on any changed plugin file.
- [ ] `npm run lint:css` and `npm run build:prod`.
- [ ] The PMP course page renders every section, and an emptied section disappears together with its tab.
- [ ] A new course (Courses → Add course) shows the new fields filled from the sample, and saving keeps them.
- [ ] 1440 / 1024 / 390px: no horizontal scroll, the tab bar fits, images keep their shape.
- [ ] `CHANGELOG.md` entry and a version bump (theme: `package.json`, `package-lock.json`, `style.css`; plugin:
      `zoctech-core.php` header and `ZOCTECH_CORE_VERSION`).

Then follow [Deploying course changes](deploy.md).
