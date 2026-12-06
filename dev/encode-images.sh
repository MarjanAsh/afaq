#!/usr/bin/env bash
# Company-page pictures: stills taken from the generated clips in media-masters/stills/.
#
#   dev/encode-images.sh            every line of the manifest
#   dev/encode-images.sh build      only one company
#   dev/encode-images.sh build g3   only one picture
#
# media-masters/stills/manifest.tsv has one picture per line, tab-separated:
#   company   name   clip (without .mp4)   time in seconds
# Each becomes assets/images/companies/<company>/<name>-{640,1280}.{avif,webp}.
# The clips are 1280x720, so 1280 is the largest size written; nothing is enlarged. Nothing is deleted.
set -euo pipefail
cd "$(dirname "$0")/.."
SRC=media-masters/stills
only="${1:-}"
one="${2:-}"

while IFS=$'\t' read -r company name clip at; do
  [ -z "$company" ] && continue
  case "$company" in \#*) continue ;; esac
  [ -n "$only" ] && [ "$only" != "$company" ] && continue
  [ -n "$one" ] && [ "$one" != "$name" ] && continue
  out="assets/images/companies/$company"
  mkdir -p "$out" "$SRC/.work"
  frame="$SRC/.work/$company-$name.png"
  ffmpeg -v error -y -ss "$at" -i "$SRC/$clip.mp4" -frames:v 1 "$frame" </dev/null
  for w in 640 1280; do
    vf="scale=$w:-2:flags=lanczos"
    ffmpeg -v error -y -i "$frame" -frames:v 1 -vf "$vf" -c:v libwebp -quality 76 "$out/$name-$w.webp" </dev/null
    ffmpeg -v error -y -i "$frame" -frames:v 1 -vf "$vf" -c:v libaom-av1 -still-picture 1 -crf 32 -cpu-used 4 -pix_fmt yuv420p "$out/$name-$w.avif" </dev/null
  done
  echo "$company/$name  $(du -k "$out/$name-1280.avif" | cut -f1)K avif  $(du -k "$out/$name-1280.webp" | cut -f1)K webp"
done < "$SRC/manifest.tsv"
