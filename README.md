# RiversEdge Jacksonville

Website for a riverfront redevelopment on the St. Johns River.

## How it was built

Hand-coded HTML, CSS and UIkit, then converted to a custom WordPress theme where every page is assembled from ACF Pro flexible-content sections that can be added, swapped and reordered in the editor.

**Tech:** WordPress, PHP, ACF Pro, HTML, CSS, UIkit, JavaScript

## What's here

| Path | What it is |
|---|---|
| `wp-theme/riversedge` | WordPress theme (ACF Pro sections) |
| `riversedge/2023/wp-content/themes/frankel-base` | earlier WordPress theme, kept for reference |
| `riversedge/static-html` | static HTML version (open `index.html`) |
| `riversedge/static` | early static draft |

## Run it

**Static version:** open the HTML page listed above in a browser. There is no build step.

**WordPress theme:** Copy `wp-theme/riversedge` into `wp-content/themes/` of a WordPress install, install and activate **Advanced Custom Fields PRO** (paid, not included), activate the theme, then run **Tools > Import Site Content**. That adds the pages, sections, images, header and footer. Edit pages under Pages, and the header, footer and form email under Site Settings.

## Notes

- Lorem ipsum text and images marked "Placeholder" stand in for client content that is not included here.
- Form entries are saved in WordPress under Form Entries and emailed. Sending email needs a working mail setup on the server.
- `static-html/Vision-Book.pdf` is a one-page placeholder; the client brochure is not included.
- The earlier theme: built on Frankel Agency's WordPress base theme (derived from HTML5 Blank, MIT; see the theme's LICENSE.md).
- Left out of this repository: commercial fonts are not included, so text falls back to similar system fonts; the large `riversedge-toll-brothers.mp4` video is not included.
