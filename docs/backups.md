# Backups

**Shape: VERTICAL (process).** What is backed up from the droplet, where the copies go, how to check them, and how to restore from them.

## Decision

Owner, 2026-11-05: the droplet dumps its databases every night, and the owner's PC copies the dumps off it. DigitalOcean's droplet backups are not used. Why:

- Only the data can't be rebuilt. Pick55's code is in git, and [`provision-new-droplet.sh`](../scripts/provision-new-droplet.sh) and [`migrate-unpack.sh`](../scripts/migrate-unpack.sh) write the server's setup; the 2026-10-27 move rebuilt everything in a day ([droplet-migration.md](droplet-migration.md)).
- A dump is consistent. Most of `pick`'s tables are MyISAM, which a disk image taken while MySQL runs can catch halfway through a write.
- It costs nothing. DigitalOcean's backups would add a share of the droplet's price every month.
- The copy that matters is the one on the PC. Copies on the droplet die with it, and anyone who breaks in can delete them.

## What is copied

| File | Holds | Made |
|---|---|---|
| `pick-YYYY-MM-DD.sql.gz` | the `pick` database, every table, `er_users` included | every night at 03:30 Central |
| `golf-YYYY-MM-DD.sql.gz` | pick9's database | every night at 03:30 Central |
| `files-YYYY-MM-DD.tar.gz` | `/etc/letsencrypt`, Pick55's `inc/_config.php`, and all of `/home/beanstalk/pick9` (its code is an SVN export, not in git, and holds its own `inc/_config.php`) | Sundays at 03:30, and at install |

The droplet keeps 14 days of them in `/var/backups/pick55`. The PC keeps 90 days in `C:\Users\utexa\pick55-backups`.

Not copied, because they come back without a backup:

- Pick55's code: git.
- The server's setup (Apache, PHP, MySQL settings, swap, log rotation, `beanstalk`'s crontab): the two scripts above.
- `scrape/raw/` (157 MB of past VegasInsider pages on 2026-11-10): the next scheduled scrape starts it again.

## On the droplet

*Concept key: `PII_TABLE_EXCLUDED`.* The `pick` dump holds `er_users`, so every backup file is `root` mode 600. The directory is mode 755, so `claude` can list the names, dates and sizes but can't open a file.

- **Script:** [`scripts/backup.sh`](../scripts/backup.sh). `--install` copies it to `/usr/local/sbin/pick55-backup` (root, mode 700), writes `/etc/cron.d/pick55-backup`, creates the directory and the log, and takes a first backup with the files. Cron runs the copy, never the repo file, because `beanstalk` owns the tree and root must not run what another account can change.
- **Dump:** `mysqldump` as MySQL's `root` through auth_socket, with routines, triggers and events. Each database is read-locked (`READ LOCAL`) for the seconds its dump takes; new rows can still be inserted meanwhile. A dump without mysqldump's closing `-- Dump completed` line is thrown away and the run fails.
- **Log:** `/var/log/pick55-backup.log`, `root:adm` mode 640, so `claude` can read it. One line per file made or deleted, and `FAILED (exit N)` after any error.

## On the PC

- **Script:** [`scripts/backup-pull.ps1`](../scripts/backup-pull.ps1). The owner copies it to `C:\Users\utexa\pick55-backups\backup-pull.ps1`, and the scheduled task runs that copy. A change to the repo file does nothing until the owner copies it again.
- **Scheduled task:** "Pick55 backup pull", daily at 09:00. If the PC was off or asleep, it runs as soon as it can.
- **Login:** it logs in as `root@137.184.150.9`, the owner's login, since only root may read the dumps. It can't use the `pick55` alias, which logs in as `claude`. `BatchMode` makes a key that needs a passphrase fail at once instead of waiting.
- **Each run:**
  - it copies every droplet file the PC doesn't have yet, through a `.part` name, keeping the droplet's file time
  - it deletes PC copies older than 90 days
  - it fails if the newest `pick` dump is more than 36 hours old
- **Log:** `C:\Users\utexa\pick55-backups\pull.log`.
- **On failure:** a line in the log, a message box, and exit code 1, which Task Scheduler shows as the last result.

If the PC is off for a few days, nothing is lost unless the droplet dies in that time; the next run copies every night it missed, up to 14.

## Checking

Claude, read-only:

```bash
ssh pick55 'ls -l /var/backups/pick55; tail -n 8 /var/log/pick55-backup.log'
```

And on the PC, the newest lines of `C:\Users\utexa\pick55-backups\pull.log`. Claude never opens a dump file (`PII_TABLE_EXCLUDED`).

## Restoring

*Concept key: `LIVE_WRITE_GATE`.* A restore on the droplet is a production write. Claude shows the exact commands first, the owner says go in a later turn, and the owner runs them as root.

- **A whole database, back to one night:** the dump drops and recreates each table, so this replaces every table in it.

  ```bash
  gunzip -c /var/backups/pick55/pick-2026-11-10.sql.gz | mysql pick
  ```

- **One table, or a few rows:** load the night into a scratch database, copy what is needed across, then drop the scratch database.

  ```bash
  mysql -e 'CREATE DATABASE pick_restore'
  gunzip -c /var/backups/pick55/pick-2026-11-10.sql.gz | mysql pick_restore
  mysql -e 'DROP DATABASE pick_restore'
  ```

- **From the PC:** when the droplet's copy is gone, `scp` the file from `C:\Users\utexa\pick55-backups` up to the droplet first.
- **A lost droplet:**
  - Build a new one with [droplet-migration.md](droplet-migration.md)'s steps, using these files in place of the migration's pack.
  - `tar -xzf files-YYYY-MM-DD.tar.gz -C /` puts back the certificate, both configs and pick9.
  - The two dumps load into empty `pick` and `golf` databases.

## Updating the scripts

- **`backup.sh`:** after the change is pushed and deployed, the owner runs `--install` again. It replaces the copy and the cron file, and takes a backup.
- **`backup-pull.ps1`:** the owner copies it over `C:\Users\utexa\pick55-backups\backup-pull.ps1` again.

## State

2026-11-10: both scripts are written and committed, not yet installed.

- `backup.sh` was run locally against a throwaway database, with the paths swapped. It passed the dump, the closing-line check, the files copy, the 14-day pruning, and a failing dump (logged `FAILED`, no `.part` left behind).
- `backup-pull.ps1` was run as `claude` against fake files in `claude`'s home on the droplet. It passed the copy, skipping files it already has, 90-day pruning, the 36-hour alarm, and a failed listing (exit 1 each time).
- The owner's Windows `ssh-agent` service is disabled. So the task works only if the root key has no passphrase; the first run by hand shows whether it does.
