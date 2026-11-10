#!/usr/bin/env bash
# Backups on the droplet: a dump of each database (pick, and pick9's golf) every night at
# 03:30 Central, and on Sundays a copy of the files that live on the droplet and nowhere
# else. They go to /var/backups/pick55, readable by root only (the pick dump holds
# er_users), and are kept 14 days. The owner's PC copies them off the droplet with
# scripts/backup-pull.ps1. See docs/backups.md.
#
# Install, or update after a deploy changed this file, as root. It also takes a first
# backup, files included:
#
#   ssh root@137.184.150.9 "bash /home/beanstalk/pick55/scripts/backup.sh --install"
#
# Cron runs the installed copy, /usr/local/sbin/pick55-backup, which only root can change:
# root never runs this repo file on a schedule, since beanstalk owns the tree. --files
# takes the files copy on any day.
set -euo pipefail

DEST=/var/backups/pick55
KEEP_DAYS=14
LOG=/var/log/pick55-backup.log
BIN=/usr/local/sbin/pick55-backup
DBS="pick golf"

if [ "$(id -u)" != 0 ]; then
	echo "run as root" >&2
	exit 1
fi

if [ "${1:-}" = "--install" ]; then
	install -o root -g root -m 700 "$0" "$BIN"
	# The directory is listable so claude can check the dates and sizes; the files are not readable
	install -d -o root -g root -m 755 "$DEST"
	touch "$LOG"
	chown root:adm "$LOG"
	chmod 640 "$LOG"
	cat > /etc/cron.d/pick55-backup <<EOF
# Pick55 and pick9 backups (pick55 scripts/backup.sh, docs/backups.md)
30 3 * * * root $BIN >> $LOG 2>&1
EOF
	chmod 644 /etc/cron.d/pick55-backup
	echo "installed $BIN and /etc/cron.d/pick55-backup (03:30 nightly); first backup:"
	"$BIN" --files 2>&1 | tee -a "$LOG"
	ls -l "$DEST"
	exit 0
fi

DAY=$(date +%F)
PART=""
umask 077

say() { echo "$(date '+%F %H:%M') $*"; }
finish() {
	local rc=$?
	if [ -n "$PART" ]; then
		rm -f "$PART"
	fi
	if [ $rc != 0 ]; then
		say "FAILED (exit $rc)"
	fi
}
trap finish EXIT

keep() {
	mv "$PART" "$1"
	PART=""
	say "$(basename "$1") $(du -h "$1" | cut -f1)"
}

# MySQL's root logs in through the server's root account (auth_socket). Each database is
# read-locked (READ LOCAL) for the few seconds its dump takes, so the MyISAM tables are
# consistent; new rows can still be inserted meanwhile.
for db in $DBS; do
	out="$DEST/$db-$DAY.sql.gz"
	PART="$out.part"
	mysqldump --default-character-set=utf8mb4 --routines --triggers --events --hex-blob "$db" | gzip -9 > "$PART"
	# A dump that stopped early has no closing line
	if ! zcat "$PART" | tail -n 1 | grep -q '^-- Dump completed'; then
		say "$db: the dump has no closing line"
		exit 1
	fi
	keep "$out"
done

# Everything else on the droplet comes back from git and scripts/ (docs/backups.md)
if [ "$(date +%u)" = 7 ] || [ "${1:-}" = "--files" ]; then
	out="$DEST/files-$DAY.tar.gz"
	PART="$out.part"
	# Exit 1 only means a file changed while it was read (pick9's scraper writes every 5 minutes)
	tar -czf "$PART" --warning=no-file-changed -C / \
		etc/letsencrypt \
		home/beanstalk/pick55/inc/_config.php \
		home/beanstalk/pick9 \
		|| [ $? = 1 ]
	keep "$out"
fi

find "$DEST" -maxdepth 1 -name '*.gz' -mtime +$((KEEP_DAYS - 1)) -print -delete | sed "s|^|$(date '+%F %H:%M') deleted |"
