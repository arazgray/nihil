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

Tested on WordPress 7.2 and PHP 8.5. Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. For another language, start with [`languages/nihil.pot`](languages/nihil.pot).

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content-en.xml) or [فارسی](demo/content.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Site Language** and choose **Your latest posts** under **Settings → Reading**.

## WordPress 7.2 changes

- Restored the woodland header, avatar, and bundled Mitra font.
- Fixed the mobile slide menu so it opens with a button and closes with Escape.
- Removed the fixed-address mail script. The newsletter form uses the Newsletter plugin when installed and active.
- Switched to WordPress document titles, enqueued assets, and core comment forms and replies.

[Restoration PR #2](https://github.com/arazgray/nihil/pull/2)

## Notes

The custom mail script has been removed. It sent to a fixed address and could not subscribe readers to a site’s list.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
