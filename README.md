# Nihil

The original gray reading panels, woodland photo, avatar, and narrow menu bar.

## Screenshots

### English (LTR)

![Nihil in English on WordPress 7.2](docs/restored-en.png)

### فارسی (RTL)

![Nihil in Persian on WordPress 7.2](docs/restored.png)

[Original screenshot](docs/original-screenshot.png)

## Install

Upload the theme ZIP under **Appearance → Themes → Add New → Upload Theme**. When upgrading, keep the `nihil` directory name so WordPress retains the theme’s saved settings.

Set the site name and tagline in **Settings → General**. Publish pages for the menu and add widgets to **Footer**. The newsletter box accepts signups when the Newsletter plugin is active.

Tested on WordPress 7.2 and PHP 8.5.

**Appearance → Theme Settings → Theme Language** offers English, فارسی, Türkçe, Azerbaijani, and <bdi lang="azb" dir="rtl">آذربایجان تۆرکجه‌سی</bdi>. The setting controls public-facing labels and layout direction, not the dashboard, posts, or custom menu labels. Choose **Use WordPress Site Language** to follow WordPress instead.

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content-en.xml) or [فارسی](demo/content.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Theme Language** and choose **Your latest posts** under **Settings → Reading**.

## WordPress 7.2 changes

### Compatibility and original design

- Restored the woodland header, avatar, and bundled Mitra font.
- Removed the fixed-address mail script. The newsletter form uses the Newsletter plugin when installed and active.
- Adopted WordPress document titles, site icons, feeds, versioned assets, and native comments and replies. Descriptions come from the site or current content when an SEO plugin is not providing them.
- Kept the footer widget area and page and category navigation in their original layout.

### English and Persian

- Brought pagination into the article column, removed the navigation’s overflowing margins, and aligned post headings and bylines to the reading edge.
- The mobile panel opens from the reading edge. Its close button and Escape return focus to the menu button.
- Kept comments inside the reading column at tablet widths. Comment and newsletter labels follow the site language.

### Screenshots and packaging

- Added separate English and Persian WordPress imports and browser screenshots, and kept the original screenshot in `docs/`.
- Verified both languages on WordPress 7.2 and PHP 8.5. The stylesheet header records the version, requirements, and Araz Gray’s author details; the ZIP uses the `nihil/` directory.

[Restoration #2](https://github.com/arazgray/nihil/pull/2) · [Bilingual demos #3](https://github.com/arazgray/nihil/pull/3)

## Notes

The custom mail script has been removed. It sent to a fixed address and could not subscribe readers to a site’s list.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
