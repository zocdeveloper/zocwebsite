# Reusing the layout for a new course

This guide is for anyone adding or editing course pages in wp-admin. You don't need code. How the parts fit together is
in the [overview](README.md).

## Make a new course

You can start a course in either of two ways:

| Start from…            | How                                                                                      | Good for                                        |
| ---------------------- | ---------------------------------------------------------------------------------------- | ----------------------------------------------- |
| **The PMP layout**     | **Courses → Add course**. Every field already holds the PMP content.                     | A course unlike any other existing course       |
| **An existing course** | **Courses → All courses**, hover over a course, click **Duplicate**. A draft copy opens. | A course close to one you have (CISA from CISM) |

Then:

1. **Title**: the course name, e.g. `CISA Certification Training`. It's also the hero heading (unless the Hero
   heading field is filled) and the name in every enquiry form's course list.
2. **Permalink** (under the title, _Edit_): the address, e.g. `cisa-certification-training` → `/courses/cisa-certification-training/`.
   A duplicate starts as `…-copy`, so change it.
3. **Course page** box: work through the panels top to bottom (_Expand all_ opens them all). Replace every bit of PMP
   text that doesn't apply.
4. **Excerpt**: one or two sentences for search results. If Rank Math is used, set the SEO title and description there.
5. **Featured image** (optional): used when the course is shared or listed. The page itself doesn't show it.
6. **Preview**, then **Publish**.

> The PMP sample still contains placeholder text from the design (IMET, doctorate and cybersecurity wording, the same
> testimonial three times). Check every panel before you publish.

## Field types

| What you see in the box              | How to fill it                                                                                     |
| ------------------------------------ | -------------------------------------------------------------------------------------------------- |
| One-line box                         | Plain text. HTML tags are removed.                                                                 |
| Larger box                           | Plain text. Line breaks are kept, but only the Learn-more tab headings show them on the page.      |
| "one per line" box                   | A list: each line is one item, and empty lines are ignored.                                        |
| Link box                             | `/page/` (on this site), `#enquire` (jump on the page) or a full `https://…` address.              |
| Image (thumbnail + **Choose image**) | Click **Choose image** and pick or upload in the Media Library, or paste an image address.         |
| Numbered rows with ↑ ↓ ✕             | Repeating items: **+ Add row** adds one at the bottom, ↑ ↓ reorder, ✕ removes (gone after Update). |
| Drop-down (Colour)                   | One of the design's colours.                                                                       |

Images: use the size the design expects, or bigger at the same shape. A different shape stretches or gets cropped.

| Image                      | Size in the design (px) |
| -------------------------- | ----------------------- |
| Hero background            | 1440 × 625              |
| Certification bodies logos | 468 × 36                |
| Feature / skill icons      | 28 × 28                 |
| Eligibility icons          | 30 × 30                 |
| Eligibility side image     | 494 × 452               |
| Benefit card icons         | 60 × 60                 |
| Stats icons                | 73 × 73                 |
| Industry chart (donut)     | 232 × 225               |
| Salary chart               | 372 × 248               |
| Trend chart                | 545 × 200               |
| Fee card background        | 1179 × 244              |

Upload them at **2×** (e.g. 56 × 56 for a 28 px icon) so they stay sharp on retina screens. WebP keeps them small.

Charts (industry, salary, trend) are **images**. For a new course, export new chart images from the design and fill in
their "description (alt text)" field with the numbers, so screen readers and search engines get them too.

## The panels, section by section

| Panel                     | On the page                                                  | Notes                                                                       |
| ------------------------- | ------------------------------------------------------------ | --------------------------------------------------------------------------- |
| Hero                      | Top band: badges, heading, ticked points, two buttons, logos | The advisor button always jumps to the enquiry form                         |
| Overview and enquiry form | "Key Features" list and the Enquire Now form                 | The form's course list is automatic                                         |
| Training fee              | Fee card with the grant ribbon                               | The ribbon shows only when a percentage is filled                           |
| Eligibility               | Accordion of requirements and a side image                   | The first item opens by default                                             |
| Curriculum                | Intro, brochure button, accordion of terms/modules           | Label is the bold part ("Term 1:")                                          |
| Course benefits           | Two rows of scrolling cards                                  | Fewer than 6 cards are repeated to fill the rows                            |
| Related programs          | Row of links to other programs                               | Link each to its course page                                                |
| Career impact snapshot    | Charts, three stats, trend chart, top job roles              | Legend: up to 5 lines; job roles: up to 7 (the bar widths are styled for 7) |
| Learn more tabs           | Four tabs: skills, who should do, exam info, take-away       | A tab with an empty list is not shown                                       |
| Testimonials              | Quote cards                                                  | LinkedIn link is optional                                                   |
| Latest blogs              | Three coloured blog cards                                    | Empty list: the three latest posts                                          |
| FAQs                      | "Other FAQs" links and the questions                         | Answers are plain text                                                      |

## What hides a section

Empty these to remove a section from one course (the tab bar then drops its tab):

| Section          | Hidden when empty                                        |
| ---------------- | -------------------------------------------------------- |
| Training fee     | Amount                                                   |
| Eligibility      | Requirements rows                                        |
| Curriculum       | Terms rows                                               |
| Course benefits  | Benefit cards rows                                       |
| Related programs | Programs rows                                            |
| Career snapshot  | Heading **and** Stats rows                               |
| Learn more       | All four lists                                           |
| Testimonials     | Testimonials rows                                        |
| Latest blogs     | Heading **and** Posts rows, or no blog posts on the site |
| FAQs             | Questions rows                                           |

The hero and the overview with the enquiry form always show, because the advisor buttons jump to the form.

## Tips

- **Duplicate the course closest to the new one.** Less to change, and the Related programs links already point at
  real courses.
- After adding a course, update **Related programs** on the other courses so they link to it.
- Trashing a course removes its page, and it leaves the enquiry form lists. Restore it from the Trash to bring it back.
- Revisions are kept for the title and excerpt. Field changes have no revision history, so duplicate a course before a
  large rewrite if you want a copy to go back to.
- Content edits are made **per site**. A course written on staging doesn't appear on live; write it on live (or copy the
  fields over the REST API).
