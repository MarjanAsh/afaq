# Aria Seif Group website

PHP 8 site with no framework and no build step. Hosted on Hostinger (LiteSpeed, `.htaccess`).

## Folders

```
index.php            Homepage: hero, our businesses, track record, group card, vision
company.php          The four company pages (clean URLs, see .htaccess); built from sections/company/
founder.php          Founder page
contact.php          Form endpoint (POST only)
.htaccess            Clean URLs, caching, blocked folders
inc/                 bootstrap.php (helpers), data.php (all copy and settings), config.example.php
sections/            Page parts: head, header, hero, intent-bar, businesses, record, ledger, group-card,
                     vision, founder-bio, contact-form, materials (switched off), footer
sections/company/    Company page parts: hero, about, services, feature, gallery, find-us, siblings
sections/lender/     American Direct Lender's page: card, hero, about, programs, turn, calculators, approach,
                     apply, faq
assets/css/          site.css, lender.css (the lender's page only)
assets/js/           site.js, lender.js (the lender's page only)
assets/icons/        sprite.svg (Phosphor, licence beside it)
assets/fonts/        Urbanist, Gilda Display (self-hosted)
assets/images/       brand/, companies/<key>/, founder/, fx/, materials/, posters/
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
| `/aria-seif-group` | `company.php` | adds the A-to-Z lifecycle |
| `/american-alliance-construction` | `company.php` | adds project figures and cities, the project bar and the Start a project form |
| `/american-direct-lender` | `company.php` + `sections/lender/` | its own layout: see American Direct Lender's page |
| `/luxury-houses` | `company.php` | adds the realized outcomes table |
| `/founder` | `founder.php` | |

Company order, names, one-line descriptions and slugs live in `inc/data.php` (`companies`).
`contact_slug` in the same file names the page that carries the form; every "Start a project" link goes there.
`show_materials` switches the international materials section back on.

The project bar (Your project / City / Start / Budget) sits in the American Alliance Construction page hero.
It is no longer on the homepage: `show_chapter_bar` in `inc/data.php` switches it back on inside that
company's chapter. The list beside the first chapter is that company's `points` (its design services);
its `lifecycle` is the A-to-Z section on the company page.

Explore menu: in the hero, Explore opens a small menu instead of leaving at once: "Explore the company" (the
company's page) and "Explore social media" (Instagram, Facebook, TikTok, Google Business). The links are the
company's `contact` values in `inc/data.php` (`instagram`, `facebook`, `tiktok`, `google_business`, each a full
`https://` address); an account with no link shows as "Coming soon" and becomes a link once its address is filled
in. The markup is in `sections/hero.php`, the placement in `placeMenu()` in `assets/js/site.js`: under the button
on phones, and on wider screens under it where there is room, otherwise beside it. Without JavaScript Explore is a
plain link to the company's page.

Hero fog: the cloud bank and the dark fade at the foot of the hero show only under the copy. `layout()` in
`assets/js/site.js` measures the lowest line of text or button on any slide and sets `--fog-cut` and
`--fade-cut`; the masks on `.clouds` and `.hero-fade` in `assets/css/site.css` read them. The boxes do not
move, so nothing shifts when the fonts arrive.
"Start a project" on the Aria Seif Group and Luxury Houses pages opens the form with their service chosen
(`?plan=<key>`). The lender's page has "Apply for Loan" instead.

## Company pages

Every block reads from the company's entry in `inc/data.php`:

| Block | Reads |
|---|---|
| About | `text`, `tags`, `licence` |
| Services | `list`, `icons`, pictures `s1`..`s6` (the lender's programs: see its own section) |
| Pictures | `gallery` (one alt text per picture `g1`..`g3`) |
| Find us | `contact` |

**Find us** stays hidden until something is entered. Fill the company's `contact` values in `inc/data.php`:
`phone`, `email`, `address`, `google_business` (profile link), `maps_link`, `maps_embed` (the `src` from Google
Maps > Share > Embed a map; it must start with `https://www.google.com/maps/embed`), and `instagram`,
`facebook`, `linkedin`, `youtube`, `tiktok`. Links must be `https://`. The map loads only when the visitor asks for it.
American Alliance Construction and American Direct Lender have their Google Business profile, Instagram, Facebook
and TikTok filled in (Dec 2026). No address or map is entered for either yet.

## American Direct Lender's page

The lender has its own layout (Dec 2026 brief). `company.php` switches to it when the company's entry in
`inc/data.php` has a `page` block; the parts are in `sections/lender/`, the styles in `assets/css/lender.css` and
the script in `assets/js/lender.js` (both loaded on this page only, through `$PAGE['css']` and `$PAGE['js']`).

Order: hero with the card, the strip of page links, about, loan programs, the turning card, calculators, approach,
pictures, application, questions, inquiry form, Find us, the other companies.

| Part | File | Words come from (`page` in `inc/data.php`) |
|---|---|---|
| Hero | `hero.php`, `card.php` | `hero` (`line`, `lead`), `apply_url` |
| About | `about.php` | `about`, plus the company's `tags` and `licence` |
| Loan programs | `programs.php` | `programs`: `[title, text, icon, picture]` |
| Turning card | `turn.php` | `turn` (`heading`, `lead`, `words`) |
| Calculators | `calculators.php` | labels and example figures are in the file |
| Approach | `approach.php` | `approach` |
| Application | `apply.php` | `apply_url`, `apply_host` |
| Questions, form | `faq.php` | `faq`: `[question, answer]` |

- **The card** is drawn in CSS (`lender_card()` in `card.php`): company name, ADL mark, group name on the front;
  the first five programs on the back. Like the group card it is not a payment card and must not gain a chip, a
  number or a network mark. In the hero it comes forward and settles on its plinth, then the copy and the buttons
  appear (CSS only). Further down the same card turns with the scroll in a pinned stage (`initTurn()`); with
  reduced motion, data-saver, no JavaScript or a window under 561px high both are plain and still.
- **Hero buttons**: Apply for Loan, Loan programs (to the programs part) and Loan Calculator (white, to the calculators part).
- **Apply for Loan** goes to `apply_url` (the lender's Floify portal) in a new tab. Change the address in one place
  and every button follows. The header button on this page goes to the Application part.
- **Application part**: a link to the portal, and "Open the application here", which loads the portal in a frame
  only when pressed. The portal's host has to be listed under `frame-src` in the `Content-Security-Policy` line of
  `.htaccess`; if the address moves to another host, change it there too. Nothing entered in the portal passes
  through or is stored on this site.
- **Calculators** (`CALC` in `assets/js/lender.js`): mortgage payment (standard fixed-rate amortization, optional
  tax / insurance / HOA, yearly schedule), payment and amortization (a loan amount, fixed or adjustable rate, first
  payment month and year, year-by-year and month-by-month schedules, and "Print the schedule", which prints that
  panel alone in black on white), refinance break-even (closing costs divided by the monthly saving; none
  when the payment does not fall), rent vs own, and early payoff. They work in the browser only and keep nothing.
  For an adjustable rate the schedule is the highest path the limits allow (the rate rises by the full step at every
  change, up to the starting rate plus the lifetime limit, and the payment is worked out again on the balance left);
  the panel says so, and that it is not a forecast. Every panel says the figures are estimates, not an approval or a rate. APR, debt consolidation, DSCR, rate
  buydown, tax savings and TRID calculators are not built: the brief holds them for compliance review.
- **Inquiry form**: name, email, phone (optional), message. It posts to `contact.php` with `from` set to this
  page, so the no-JavaScript answer returns here, and is stored and mailed like the main form.
- The wording of the hero line, the about paragraph and the answers under Questions is the brief's proposed text
  and the client's earlier page; it awaits the client's approval, as does the NMLS number (`nmls` in the config).

## Group card (homepage)

`sections/group-card.php` sits between Realized outcomes and The vision. The card is drawn in CSS (no image):
the front carries the group name, the AS mark and the founder; the back lists the four companies and the two
licence numbers. Its words and the pictures that circle it are in `inc/data.php` under `group_card`
(`heading`, `holder`, `place`, `licences`, and `ring`: twelve `[company key, picture name]` pairs from
`assets/images/companies/`). Company names and roles on the back come from `companies`.

With JavaScript the section is a pinned stage driven by the scroll position (`initGroupCard()` in
`assets/js/site.js`). Without JavaScript, with reduced motion, on data-saver or in a window under 561px high
it is a plain section: both faces side by side, heading, links, pictures in a row. It is not a payment card
and must not gain a chip, a number or a network mark.

## Company pictures

```bash
dev/encode-images.sh           # every picture in the manifest
dev/encode-images.sh build     # one company
dev/encode-images.sh build g3  # one picture
```

Pictures are stills from the generated clips in `media-masters/stills/`; `manifest.tsv` there says which clip
and which second each one comes from. The script writes AVIF and WebP at 640 and 1280 wide into
`assets/images/companies/<key>/`. A service card without a picture falls back to its icon.

`s1` to `s6` sit on the service cards. `g1` to `g3` are the picture band near the foot of the company page
(`sections/company/gallery.php`, at most three); each needs its description in the company's `gallery` list
in `inc/data.php`, in the same order. A picture without a file is left out.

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

Sizes: each rendition has a bitrate ceiling in `dev/encode-media.sh` (WebM / MP4, kbps: phone 800 / 900,
720 at 1000 / 1100, 1080 at 1600 / 1800). Busy clips are encoded in two passes to that ceiling; calm clips
stay well under it. An 8 second loop at 1600 kbps is about 1.6 MB.

First view: no footage is requested until the page has loaded and painted (`releaseFootage()` in
`assets/js/site.js`), and the posters of the hero slides that are not on screen wait for the same moment
(`bg_media(..., $defer)`). The next hero slide's video is fetched about two seconds before its turn. The
hero thumbnails have a 240px copy for phones (`<key>-thumb-240.webp`).

## Deploying

Upload everything except `dev/`, `docs/`, `media-masters/`, `.gitignore` and `inc/config.example.php`.
Never upload or overwrite `inc/config.php`, `inc/secret.php` or `storage/` on the server.

`dev/deploy/push.py` does this through a Hostinger file-manager session and deletes nothing. The
session comes from the Hostinger connector operation `hosting_files_generate-upload-url` for the
site; export its three values as `FB_BASE`, `FB_AUTH` and `FB_REST` (never commit them), then:

```
BASELINE=<last deployed commit> python3 dev/deploy/push.py . plan     # list what would go up
BASELINE=<last deployed commit> python3 dev/deploy/push.py . upload
BASELINE=<last deployed commit> python3 dev/deploy/push.py . verify   # sizes on the server vs the repo
```

Last deployed commit: `59a4055` (round 10: the payment and amortization calculator on the lender page).

## Checks

`dev/checks/` holds the Playwright scripts used after each round. They run against the local preview,
or against any address given in `BASE`:

```
node dev/checks/flow.js       # navigation, forms and behaviour (20)
node dev/checks/flow2.js      # project bar, first chapter's points and company pages (31)
node dev/checks/card.js       # the group card (43)
node dev/checks/gallery.js    # the picture band on the four company pages (8)
node dev/checks/hero.js       # footage waits for the page; fog stays under the copy and the button (34)
node dev/checks/explore.js    # the hero's Explore menu: company page and social accounts (64)
node dev/checks/lender.js     # American Direct Lender's page: card, calculators, application, form (50 local)
node dev/checks/weight.js     # bytes transferred per screen size
node dev/checks/cardshot.js 1440 900 out   # pictures of the card at steps of the scroll
```

`lender.js` sends the inquiry form twice, on a local preview only (the handler allows six sends an hour from one
address; once that is used up the run skips the sends and says so), and opens the portal in its frame unless `FRAME=0`.
