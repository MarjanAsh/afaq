# Aria Seif Group website

PHP 8 site with no framework and no build step. Hosted on Hostinger (LiteSpeed, `.htaccess`).

## Folders

```
index.php            Homepage: hero, our businesses, track record, vision
company.php          One template for the four company pages (clean URLs, see .htaccess)
founder.php          Founder page
contact.php          Form endpoint (POST only)
.htaccess            Clean URLs, caching, blocked folders
inc/                 bootstrap.php (helpers), data.php (all copy and settings), config.example.php
sections/            Page parts: head, header, hero, intent-bar, businesses, record, vision,
                     founder-bio, contact-form, materials (switched off), footer
assets/css/          site.css
assets/js/           site.js
assets/icons/        sprite.svg (Phosphor, licence beside it)
assets/fonts/        Urbanist, Gilda Display (self-hosted)
assets/images/       brand/, founder/, fx/, materials/, posters/
assets/videos/       Background loops: <key>-<720|1080|1440|portrait>.<webm|mp4>
media-masters/       Source clips and their notes. Not deployed.
dev/                 Local tools. Not deployed.
docs/                This file and image credits. Not deployed.
```

Not in the repository: `inc/config.php`, `inc/secret.php` and `storage/`. They exist only on the server.
Copy `inc/config.example.php` to `inc/config.php` and put any random string in `inc/secret.php` for local work.

## Pages and URLs

| URL | File | Notes |
|---|---|---|
| `/` | `index.php` | |
| `/aria-seif-group` | `company.php` | placeholder |
| `/american-alliance-construction` | `company.php` | placeholder, plus the project bar and the Start a project form |
| `/american-direct-lender` | `company.php` | placeholder |
| `/luxury-houses` | `company.php` | placeholder |
| `/founder` | `founder.php` | |

Company order, names, one-line descriptions and slugs live in `inc/data.php` (`companies`).
`contact_slug` in the same file names the page that carries the form; every "Start a project" link goes there.
`show_materials` switches the international materials section back on.

## Local preview

```bash
php -S 127.0.0.1:8080 dev/router.php
```

## Background footage

```bash
dev/encode-media.sh            # every master
dev/encode-media.sh design     # one clip
```

The script reads `media-masters/<key>.mp4` and writes the loops and posters. The page offers only the files
that exist: `bg_media()` in `inc/bootstrap.php` lists them and `rendition()` in `assets/js/site.js` picks one.

| Screen | Rendition |
|---|---|
| 1920px and wider | 1440 if present, else 1080 |
| Laptops and tablets | 1080 |
| Phones, landscape | 720 |
| Phones, portrait | portrait (9:16 crop) |

Videos load when their section scrolls into view, pause when it leaves, and never load with
`prefers-reduced-motion` or data saver (the poster stays). See `media-masters/README.md` for what the
masters are and why there is no 1440 rendition yet.

## Deploying

Upload everything except `dev/`, `docs/`, `media-masters/`, `.gitignore` and `inc/config.example.php`.
Never upload or overwrite `inc/config.php`, `inc/secret.php` or `storage/` on the server.
