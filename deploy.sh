#!/usr/bin/env bash
set -euo pipefail

# Deploy the maintained Studio Avelin child-theme files to IONOS.
# Required before running:
#   export IONOS_SFTP_USER='...'
#   read -rs 'IONOS_SFTP_PASSWORD?IONOS-Passwort: '
#   export IONOS_SFTP_PASSWORD

REMOTE_HOST="${IONOS_SFTP_HOST:-access-5020051294.webspace-host.com}"
REMOTE_USER="${IONOS_SFTP_USER:?Set IONOS_SFTP_USER before deploying.}"
: "${IONOS_SFTP_PASSWORD:?Set IONOS_SFTP_PASSWORD before deploying.}"
REMOTE_DIR="${IONOS_SFTP_REMOTE_DIR:-clickandbuilds/StudioAvelin/wp-content/themes/studio-avelin-child}"
LOCAL_DIR="${IONOS_LOCAL_DIR:-studio-avelin-child}"
BACKUP_DIR="${IONOS_BACKUP_DIR:-.deploy-backups/$(date +%Y%m%d-%H%M%S)}"

FILES=(
  "style.css"
  "theme.json"
  "front-page.php"
  "functions.php"
  "404.php"
	"single-experiment.php"
	"page-experiments.php"
	"page-about-me.php"
	"page-datenschutzerklaerung.php"
	"page-impressum.php"
	"page-work.php"
	"page-werkstatt.php"
	"page-work-hawaiimassage.php"
	"page-work-stan.php"
	"page-work-stat.php"
	"page-work-stau.php"
	"assets/img/favicons/favicon.svg"
	"assets/img/favicons/favicon.ico"
	"assets/img/favicons/favicon-16x16.png"
	"assets/img/favicons/favicon-32x32.png"
	"assets/img/favicons/favicon-48x48.png"
	"assets/img/favicons/apple-touch-icon.png"
	"assets/img/favicons/android-chrome-192x192.png"
	"assets/img/favicons/android-chrome-512x512.png"
	"assets/img/favicons/site.webmanifest"
	"assets/img/portrait.jpg"
	"assets/img/about/michael.jpg"
	"assets/img/og-default.png"
	"assets/img/work/hawaiimassage/screen.jpg"
	"assets/img/work/hawaiimassage/hero.jpg"
	"assets/img/work/hawaiimassage/lomi.jpg"
	"assets/img/work/hawaiimassage/aromaoel.jpg"
	"assets/img/work/hawaiimassage/hotstone.jpg"
	"assets/img/work/stan/overview.jpg"
	"assets/img/work/stan/login.jpg"
	"assets/img/work/stan/note.jpg"
	"assets/img/work/stan/light.jpg"
	"assets/img/work/stau/dashboard.jpg"
	"assets/img/work/stau/trips.jpg"
	"assets/img/work/stau/trip.jpg"
	"assets/img/work/stau/memories.jpg"
	"assets/img/og/stan.jpg"
	"assets/img/og/stau.jpg"
	"assets/img/og/hawaiimassage.jpg"
	"assets/img/og/home.jpg"
	"assets/img/og/work.jpg"
	"assets/img/og/about-me.jpg"
	"assets/img/og/experiments.jpg"
	"assets/img/og/werkstatt.jpg"
	"assets/img/og/exp-avelin-signal-grid.jpg"
	"assets/img/og/exp-poster-generator.jpg"
	"parts/sa-header.php"
	"parts/sa-project-note.php"
  "parts/sa-footer.php"
	"patterns/datenschutz.php"
	"patterns/impressum.php"
	"assets/css/sa-fonts.css"
	"assets/css/sa-base.css"
	"assets/css/home.css"
	"assets/css/pages.css"
	"assets/js/home.js"
	"assets/js/sa-cursor-wave.js"
	"assets/js/sa-play.js"
	"assets/css/sa-play.css"
	"assets/js/sa-index.js"
	"assets/css/sa-index.css"
	"assets/fonts/poppins-300-latin.woff2"
	"assets/fonts/poppins-300-latin-ext.woff2"
	"assets/fonts/poppins-400-latin.woff2"
	"assets/fonts/poppins-400-latin-ext.woff2"
	"assets/fonts/poppins-500-latin.woff2"
	"assets/fonts/poppins-500-latin-ext.woff2"
	"assets/fonts/poppins-600-latin.woff2"
	"assets/fonts/poppins-600-latin-ext.woff2"
	"assets/fonts/raleway-latin.woff2"
	"assets/fonts/raleway-latin-ext.woff2"
)

# Optional: deploy only the files given as arguments (paths relative to the theme),
# e.g. ./deploy.sh parts/sa-project-note.php assets/css/home.css
if [[ $# -gt 0 ]]; then
  FILES=("$@")
fi

for file in "${FILES[@]}"; do
  [[ -f "${LOCAL_DIR}/${file}" ]] || {
    echo "Missing deployment file: ${LOCAL_DIR}/${file}" >&2
    exit 1
  }
done

for file in "${FILES[@]}"; do
  mkdir -p "${BACKUP_DIR}/$(dirname "${file}")"
done
echo "Backing up every file before it is replaced. Files that do not exist on the server yet are skipped."
echo "Deploying ${#FILES[@]} child-theme files to IONOS..."

expect -f - "$REMOTE_USER" "$REMOTE_HOST" "$REMOTE_DIR" "$LOCAL_DIR" "$BACKUP_DIR" "${FILES[@]}" <<'EXPECT'
set timeout 60

set remote_user [lindex $argv 0]
set remote_host [lindex $argv 1]
set remote_dir  [lindex $argv 2]
set local_dir   [lindex $argv 3]
set backup_dir  [lindex $argv 4]
set files       [lrange $argv 5 end]

proc wait_for_prompt {context {allow_failure 0}} {
  expect {
    -re "(?i)(permission denied|couldn't|not found|no such file)" {
      puts stderr "$context failed"
      exit 1
    }
    -re "(?i)failure" {
      if {$allow_failure} {
        exp_continue
      }
      puts stderr "$context failed"
      exit 1
    }
    "sftp>" { return }
    timeout { puts stderr "$context timed out"; exit 1 }
    eof { puts stderr "Connection closed during $context"; exit 1 }
  }
}

spawn sftp -o StrictHostKeyChecking=accept-new -- "${remote_user}@${remote_host}"
expect {
  -re "(?i)password:" { send -- "$env(IONOS_SFTP_PASSWORD)\r" }
  timeout { puts stderr "Password prompt timed out"; exit 1 }
  eof { puts stderr "Connection closed before authentication"; exit 1 }
}
wait_for_prompt "authentication"

# Back up every file that is about to be replaced. A file that is new on the
# server ("not found") is skipped; any other error still aborts the deploy.
proc backup_file {remote local context} {
  send -- "get $remote $local\r"
  expect {
    -re "(?i)(not found|no such file)" {
      puts "$context: not on server yet, skipped"
      exp_continue
    }
    -re "(?i)(permission denied|couldn't|failure)" {
      puts stderr "$context failed"
      exit 1
    }
    "sftp>" { return }
    timeout { puts stderr "$context timed out"; exit 1 }
    eof { puts stderr "Connection closed during $context"; exit 1 }
  }
}

foreach file $files {
  backup_file "$remote_dir/$file" "$backup_dir/$file" "backup of $file"
}

foreach directory [list \
  "$remote_dir/inc" \
  "$remote_dir/parts" \
	"$remote_dir/patterns" \
  "$remote_dir/assets" \
  "$remote_dir/assets/css" \
  "$remote_dir/assets/fonts" \
  "$remote_dir/assets/img" \
  "$remote_dir/assets/img/favicons" \
  "$remote_dir/assets/img/about" \
  "$remote_dir/assets/img/work" \
  "$remote_dir/assets/img/og" \
  "$remote_dir/assets/img/work/hawaiimassage" \
  "$remote_dir/assets/img/work/stan" \
  "$remote_dir/assets/img/work/stau" \
  "$remote_dir/assets/js"] {
  send -- "mkdir $directory\r"
  wait_for_prompt "creating $directory" 1
}

# Upload under a temporary name, then rename over the live file, so PHP never
# reads (and caches) a half-written file.
foreach file $files {
  send -- "put $local_dir/$file $remote_dir/$file.uploading\r"
  wait_for_prompt "upload of $file"
  send -- "rename $remote_dir/$file.uploading $remote_dir/$file\r"
  wait_for_prompt "rename of $file"
}

send -- "bye\r"
expect eof
EXPECT

echo "Child-theme deployment completed successfully."
echo "Previous site files saved in: ${BACKUP_DIR}"
