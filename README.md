# ERP System (PHP) — Project Overview

Small marketing/demo site for an ERP product built with PHP + Bootstrap. Drop this folder into your local web server (e.g. XAMPP) and open it in a browser.

## Quick start

1. Place the project folder in your web server document root (example: `c:\xampp\htdocs\ERP`).
2. Start Apache (and PHP) using XAMPP or your preferred stack.
3. Open http://localhost/ERP/index.php

## Project files

- Main pages
  - [index.php](index.php)
  - [about.php](about.php)
  - [contact.php](contact.php)
  - [mobileapp.php](mobileapp.php)
  - [price.php](price.php)
  - [services.php](services.php)
  - [fetures.php](fetures.php) — (note: filename currently misspelled; navigation links point here)
- Shared UI
  - [`menu.php`](menu.php) — site navigation component included by pages
  - [footer.php](footer.php) — site footer included by pages
- Assets
  - [assets/css/main.css](assets/css/main.css)
  - assets/img/ (images)
  - assets/js/ (custom scripts)

Open any file above to edit the page content or layout.

## Notes & recommendations

- Navigation currently links to [fetures.php](fetures.php) (typo). If you prefer `features.php`:
  - Rename `fetures.php` → `features.php`.
  - Update the link in [`menu.php`](menu.php) to point to `features.php`.
- The site uses Bootstrap and Font Awesome via CDN — ensure internet access or replace CDN links with local copies for offline use.
- Pages include shared components:
  - Each page uses `<?php include 'menu.php'; ?>` and `<?php include 'footer.php'; ?>` for consistent layout.

## Development tips

- Edit page content directly in the corresponding PHP file (e.g. [index.php](index.php)).
- Styles are centralized in [assets/css/main.css](assets/css/main.css).
- To test changes quickly:
  1. Save the file in the project folder.
  2. Reload the browser at http://localhost/ERP/<page>.php

## Contributing

- Keep markup consistent across pages.
- Use `menu.php` and `footer.php` for global updates instead of editing every page.

## License

Add a license file if you intend to publish this repository publicly.
