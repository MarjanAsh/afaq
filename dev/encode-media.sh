#!/usr/bin/env bash
# Background footage pipeline. Run from anywhere:  dev/encode-media.sh [key ...]
#
# For every master in media-masters/<key>.mp4 this writes
#   assets/videos/<key>-{720,1080,1440}.{webm,mp4}   landscape renditions (VP9 + H.264)
#   assets/videos/<key>-portrait.{webm,mp4}          9:16 centre crop for phones held upright
#   assets/images/posters/<key>.{avif,webp}          first frame, shown until the video plays
#   assets/images/posters/<key>-m.{avif,webp}        portrait poster for phones
#   assets/images/posters/<key>-thumb.webp           square thumbnail for the hero rail
#
# Rules:
#   - Every clip becomes a silent seamless loop: the last second is cross-dissolved into the first.
#   - A rendition is only written when the master can carry it: never more than 1.5x the master's
#     height. A 720p master gives 720 and 1080; a 2160p master gives 720, 1080 and 1440.
#     The page offers only the files that exist (see bg_media() in inc/bootstrap.php).
#   - Nothing is deleted. Work files go to media-masters/.work/ and are overwritten on the next run.
set -euo pipefail
cd "$(dirname "$0")/.."

SRC=media-masters
WORK=$SRC/.work
VID=assets/videos
IMG=assets/images/posters
LOOP=8      # seconds in the finished loop
FADE=1      # seconds of cross-dissolve
FPS=24
mkdir -p "$WORK" "$VID" "$IMG"

if [ "$#" -gt 0 ]; then keys=("$@"); else keys=(design build finance acquire record vision quarry); fi

even() { echo $(( ($1 / 2) * 2 )); }

for k in "${keys[@]}"; do
  in="$SRC/$k.mp4"
  if [ ! -f "$in" ]; then echo "skip $k: $in not found"; continue; fi
  h=$(ffprobe -v error -select_streams v:0 -show_entries stream=height -of csv=p=0 "$in")
  # A master that was itself upscaled states its true height in media-masters/<key>.native (one number).
  if [ -f "$SRC/$k.native" ]; then h=$(tr -dc '0-9' < "$SRC/$k.native"); fi
  dur=$(ffprobe -v error -show_entries format=duration -of csv=p=0 "$in")
  take=$(awk -v d="$dur" -v want=$((LOOP + FADE)) 'BEGIN { printf "%.3f", (d < want ? d : want) }')
  off=$(awk -v t="$take" -v f="$FADE" 'BEGIN { printf "%.3f", t - 2 * f }')
  echo "== $k: master ${h}p, ${dur}s -> loop $(awk -v t="$take" -v f="$FADE" 'BEGIN { print t - f }')s"

  # Optional colour correction, one ffmpeg filter per clip in media-masters/<key>.grade (for example "eq=saturation=0.8").
  grade=null
  if [ -f "$SRC/$k.grade" ]; then grade=$(tr -d '\n' < "$SRC/$k.grade"); fi

  # 1. Seamless loop at the master's own resolution (near-lossless work file).
  loop="$WORK/$k-loop.mp4"
  ffmpeg -v error -y -i "$in" -an -filter_complex \
    "[0:v]fps=$FPS,trim=0:$take,setpts=PTS-STARTPTS,$grade,split[a][b];[a]trim=$FADE:$take,setpts=PTS-STARTPTS[m];[b]trim=0:$FADE,setpts=PTS-STARTPTS[hd];[m][hd]xfade=transition=fade:duration=$FADE:offset=$off,format=yuv420p[o]" \
    -map "[o]" -c:v libx264 -preset fast -crf 6 "$loop"

  encode() { # name  filter  vp9-crf  x264-crf  cap-kbps (busy clips are held to this average so every loop stays light)
    local name=$1 vf=$2 vcrf=$3 xcrf=$4 cap=$5
    ffmpeg -v error -y -i "$loop" -an -vf "$vf" -c:v libvpx-vp9 -b:v "${cap}k" -crf "$vcrf" -deadline good -cpu-used 2 \
      -row-mt 1 -tile-columns 2 -g 240 -pix_fmt yuv420p "$VID/$k-$name.webm"
    ffmpeg -v error -y -i "$loop" -an -vf "$vf" -c:v libx264 -preset slow -crf "$xcrf" -maxrate "${cap}k" -bufsize "$((cap * 2))k" -profile:v high \
      -pix_fmt yuv420p -movflags +faststart "$VID/$k-$name.mp4"
    echo "   $name  webm $(du -k "$VID/$k-$name.webm" | cut -f1) KB   mp4 $(du -k "$VID/$k-$name.mp4" | cut -f1) KB"
  }

  # 2. Landscape renditions.
  for r in 720 1080 1440; do
    if [ $(( r * 2 )) -gt $(( h * 3 )) ]; then echo "   $r  skipped (master is ${h}p)"; continue; fi
    vf="scale=-2:$r:flags=lanczos"
    if [ "$r" -gt "$h" ]; then vf="$vf,unsharp=5:5:0.6:5:5:0.0"; fi
    case $r in 720) vc=36; xc=26; cap=1400 ;; 1080) vc=38; xc=27; cap=2400 ;; *) vc=39; xc=28; cap=4200 ;; esac
    encode "$r" "$vf" "$vc" "$xc" "$cap"
  done

  # 3. Portrait crop for phones: full height, centre 9:16, at most 1280 tall and at most 1.5x the master.
  ph=$(( h * 3 / 2 )); if [ "$ph" -gt 1280 ]; then ph=1280; fi; ph=$(even "$ph")
  pw=$(even $(( ph * 9 / 16 )))
  pvf="crop=ih*9/16:ih,scale=$pw:$ph:flags=lanczos"
  if [ "$ph" -gt "$h" ]; then pvf="$pvf,unsharp=5:5:0.6:5:5:0.0"; fi
  encode portrait "$pvf" 36 26 1200

  # 4. Posters from the loop's first frame, so the hand-over from poster to video does not jump.
  frame="$WORK/$k-poster.png"
  ffmpeg -v error -y -i "$loop" -frames:v 1 -vf "scale=1920:1080:flags=lanczos" "$frame"
  ffmpeg -v error -y -i "$frame" -frames:v 1 -c:v libwebp -quality 74 "$IMG/$k.webp"
  ffmpeg -v error -y -i "$frame" -frames:v 1 -c:v libaom-av1 -still-picture 1 -crf 34 -cpu-used 4 -pix_fmt yuv420p "$IMG/$k.avif"
  ffmpeg -v error -y -i "$frame" -frames:v 1 -vf "crop=ih*9/16:ih,scale=720:1280:flags=lanczos" -c:v libwebp -quality 72 "$IMG/$k-m.webp"
  ffmpeg -v error -y -i "$frame" -frames:v 1 -vf "crop=ih*9/16:ih,scale=720:1280:flags=lanczos" -c:v libaom-av1 -still-picture 1 -crf 34 -cpu-used 4 -pix_fmt yuv420p "$IMG/$k-m.avif"
  ffmpeg -v error -y -i "$frame" -frames:v 1 -vf "crop=ih:ih,scale=360:360:flags=lanczos" -c:v libwebp -quality 78 "$IMG/$k-thumb.webp"
done
echo "done"
