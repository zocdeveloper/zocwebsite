# ZOC Tech: theme and plugin

The WordPress code of the ZOC Tech site, laid out like `wp-content`:

| Folder | What | Version |
| --- | --- | --- |
| `themes/zoctech/` | The block theme (design, templates, course page sections) | 1.1.124 |
| `plugins/zoctech-core/` | The Courses post type, its fields, the Course page box and Duplicate | 1.0.0 |

Both keep their full git history. The theme needs the plugin for course pages: the plugin holds the data, the theme renders it. See `themes/zoctech/docs/course-pages/README.md`.

## Install

Copy (or symlink) each folder into a site's `wp-content/themes/` and `wp-content/plugins/`, then build the theme:

```sh
cd themes/zoctech
npm ci
npm run build
```

## Note on GitHub Actions

The theme's workflows are in `themes/zoctech/.github/workflows/`. GitHub only runs workflows from `.github/` at the repository root, so in this repository they do not run, the deploy included. They need moving to the root, with paths pointed at `themes/zoctech/`, before they can.
