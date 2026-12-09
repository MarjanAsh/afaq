# Background footage masters

Source clips for the looping section backgrounds. Nothing in this folder is deployed.
`dev/encode-media.sh` turns each master into the web renditions in `assets/videos/` and the
posters in `assets/images/posters/`.

## Where the clips come from

All clips except `quarry` were generated on 5 Dec 2026 through the Muse VPS connector
(route `muse_primary`). They are computer-generated and show no real project, person or place.

| Key | Used in | Subject | Delivered file | Native render |
|---|---|---|---|---|
| `design` | Hero slide 1, Aria Seif Group | Luxury living room, slow dolly | 1280x720, 24 fps, 10 s | 1280x720 |
| `build` | Hero slide 2, American Alliance Construction | Hillside home under construction, aerial (second render: the first showed a brand mark on machinery) | 1280x720, 24 fps, 10 s | 1280x720 |
| `finance` | Hero slide 3, American Direct Lender | City at blue hour, aerial | 1920x1080, 24 fps, 10 s | 1280x720 |
| `acquire` | Hero slide 4, Luxury Houses | Coastal estate at golden hour, aerial | 1920x1080, 24 fps, 10 s | 1280x720 |
| `record` | Track record | Residential hillside at dusk, aerial | 1920x1080, 24 fps, 10 s | 1280x720 |
| `vision` | Vision quote | Coastline at dawn | 1920x1080, 24 fps, 10 s | 1280x720 |
| `quarry` | Materials (section switched off) | Marble quarry | 1280x720, Mixkit free stock video | 1280x720 |

## Resolution, stated plainly

The brief asked for 4K masters. The generator behind the Muse routes renders **1280x720 only**; it has
no resolution selector. Where a 1920x1080 file was delivered, Muse had enlarged its own 720p render
with a Lanczos filter, so the detail in it is still 720p. Those masters carry a `<key>.native` file
holding `720`, and the encode script uses that number, not the file's size, to decide which
renditions are honest to make:

- 720p and a portrait crop: native detail.
- 1080p: an enlargement of the 720p render (at most 1.5x), lightly sharpened.
- 1440p: **not produced**. It would be a 2x enlargement with no added detail and twice the download.

When real 4K masters exist (licensed stock, a shoot, or a generator that renders 4K), drop them here
as `<key>.mp4`, delete the matching `<key>.native`, and run `dev/encode-media.sh <key>`. The 1440p
rendition is then written and the page starts serving it to screens 1920px and wider, with no code change.

## Per-clip settings

- `<key>.native`: true render height when the file itself was enlarged.
- `<key>.grade`: one ffmpeg filter applied before encoding (used to calm the colour of `finance` and `record`).

## Company page pictures (`stills/`)

The pictures on the four company pages are single frames from short clips generated on 5 Dec 2026 through
the same Muse VPS connector. Each clip is a montage of unrelated shots with hard cuts, 1280x720, 24 fps, 10 s.
`stills/manifest.tsv` lists, for every picture, the clip and the second it is taken from;
`dev/encode-images.sh` cuts the frame and writes it at 640 and 1280 wide. Nothing is enlarged.
`gallery-a` and `gallery-b` were generated the same way on 6 Dec 2026 for the third picture-band slots (`g2`, `g3`).
Like the footage, the pictures are computer-generated and illustrative. They show no real project, and the
company pages and the footer say so. Replace them by adding real photographs as clips or by pointing the
manifest at new sources.
