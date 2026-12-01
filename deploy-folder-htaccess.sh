#!/usr/bin/env bash
set -euo pipefail

# Upload <folder>/.htaccess from this repo to the same folder in the webroot.
# Usage:  ./deploy-folder-htaccess.sh <folder>
# Staging: IONOS_SFTP_REMOTE_ROOT=clickandbuilds/StudioAvelinStaging ./deploy-folder-htaccess.sh <folder>
#
# Safety: the remote folder is checked first. If it already has a .htaccess,
# that file is downloaded to the backup folder and NOTHING is uploaded, so an
# existing rule set (e.g. rewrites for sub-pages) is never overwritten blindly.
# Merge by hand, then rerun with FORCE=1.
#
# Required before running:
#   export IONOS_SFTP_USER='...'
#   read -rs 'IONOS_SFTP_PASSWORD?IONOS-Passwort: '
#   export IONOS_SFTP_PASSWORD

FOLDER="${1:?Usage: $0 <folder>}"
FOLDER="${FOLDER%/}"
REMOTE_HOST="${IONOS_SFTP_HOST:-access-5020051294.webspace-host.com}"
REMOTE_USER="${IONOS_SFTP_USER:?Set IONOS_SFTP_USER before deploying.}"
: "${IONOS_SFTP_PASSWORD:?Set IONOS_SFTP_PASSWORD before deploying.}"
REMOTE_ROOT="${IONOS_SFTP_REMOTE_ROOT:-clickandbuilds/StudioAvelin}"
LOCAL_FILE="${FOLDER}/.htaccess"
BACKUP_DIR="${IONOS_BACKUP_DIR:-.deploy-backups/htaccess-${FOLDER}-$(date +%Y%m%d-%H%M%S)}"
FORCE="${FORCE:-0}"

[[ -f "$LOCAL_FILE" ]] || { echo "Missing ${LOCAL_FILE}" >&2; exit 1; }
mkdir -p "$BACKUP_DIR"

echo "Checking ${REMOTE_ROOT}/${FOLDER}/.htaccess ..."

set +e
expect -f - "$REMOTE_USER" "$REMOTE_HOST" "$REMOTE_ROOT/$FOLDER" "$LOCAL_FILE" "$BACKUP_DIR" "$FORCE" <<'EXPECT'
set timeout 60
set remote_user [lindex $argv 0]
set remote_host [lindex $argv 1]
set remote_dir  [lindex $argv 2]
set local_file  [lindex $argv 3]
set backup_dir  [lindex $argv 4]
set force       [lindex $argv 5]

proc wait_for_prompt {context} {
  expect {
    -re "(?i)(permission denied|couldn't|not found|no such file|failure)" {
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

# The folder itself must exist; never create it.
send -- "cd $remote_dir\r"
wait_for_prompt "cd into $remote_dir"

set existing 0
send -- "get .htaccess $backup_dir/.htaccess\r"
expect {
  -re "(?i)(not found|no such file|couldn't stat)" { set existing 0; exp_continue }
  -re "Fetching" { set existing 1; exp_continue }
  "sftp>" {}
  timeout { puts stderr "backup timed out"; exit 1 }
}

if {$existing && $force ne "1"} {
  puts stderr "\nA .htaccess already exists in $remote_dir and was saved to $backup_dir/.htaccess."
  puts stderr "Nothing was uploaded. Merge the X-Robots-Tag block into it, then rerun with FORCE=1."
  send -- "bye\r"
  expect eof
  exit 3
}

send -- "put $local_file .htaccess\r"
wait_for_prompt "upload of .htaccess"

send -- "bye\r"
expect eof
EXPECT
status=$?
set -e

if [[ $status -eq 0 ]]; then
  echo "${FOLDER}/.htaccess deployed. Backup folder: ${BACKUP_DIR}"
  echo "Rollback: delete ${REMOTE_ROOT}/${FOLDER}/.htaccess (or upload the backup, if one was saved)."
fi
exit $status
