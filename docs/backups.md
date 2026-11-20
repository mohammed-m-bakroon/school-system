# Backups

Every night the school system makes one zip with:

- `db-dumps/mysql-<database>.sql.gz`: the whole database
- `private/`: payment receipts, course files, assignment submissions
- `public/`: student photos and payment method logos

Lecture videos are stored on VdoCipher, so they are not in the backup. Temporary upload pieces are skipped.

| Time  | Command          | What it does                                                              |
|-------|------------------|---------------------------------------------------------------------------|
| 01:30 | `backup:clean`   | Deletes old backups (keeps every backup for 7 days, then fewer over 2 years) |
| 02:00 | `backup:run`     | Makes tonight's backup                                                    |
| 09:00 | `backup:monitor` | Emails `BACKUP_NOTIFY_EMAIL` if the newest backup is older than a day     |

A failed backup is also emailed. If no emails arrive, the backups are working.

## Setup

1. In `.env`:

   ```
   DB_DUMP_BINARY_PATH=D:\xampp\mysql\bin
   BACKUP_ARCHIVE_PASSWORD=<a long password, kept somewhere other than this server>
   BACKUP_NOTIFY_EMAIL=admin@your-school.ps
   ```

   Email must already work (`php artisan school:test-email you@example.com`).

2. Run the scheduler every minute. Without it, nothing scheduled runs (backups, video upload cleanup).

   - **Windows (XAMPP)**, in a Command Prompt run as administrator:

     ```
     schtasks /create /sc minute /mo 1 /tn "School system scheduler" /ru SYSTEM ^
       /tr "D:\xampp\php\php.exe D:\xampp\htdocs\school-system\artisan schedule:run"
     ```

   - **Linux**: `* * * * * cd /path/to/school-system && php artisan schedule:run >> /dev/null 2>&1`

3. Make a first backup by hand and check it:

   ```
   php artisan backup:run
   php artisan backup:list
   ```

   Backups are saved in `storage/app/backups/<BACKUP_NAME>/`.

## Off-site copy (strongly recommended)

A backup on the same computer is lost together with that computer. To keep a second copy online on
Backblaze B2, Cloudflare R2 or AWS S3:

1. `composer require league/flysystem-aws-s3-v3 "^3.0"`
2. Create a private bucket and an access key that can only use that bucket.
3. In `.env`:

   ```
   BACKUP_DISKS=backups,backup-remote
   BACKUP_S3_KEY=...
   BACKUP_S3_SECRET=...
   BACKUP_S3_BUCKET=school-backups
   BACKUP_S3_ENDPOINT=https://<endpoint of your provider>
   BACKUP_S3_REGION=auto
   ```

4. `php artisan config:clear && php artisan backup:run`, then check that the zip appears in the bucket.

If the internet is down at 02:00, the local copy is still made and the off-site copy fails. The
morning check then emails you.

## Restore

Do a practice restore once a month on another computer or a test database. A backup that has never
been restored is not proven to work.

1. Pick a zip from `storage/app/backups/...` (or download it from the bucket) and open it with
   **7-Zip** using `BACKUP_ARCHIVE_PASSWORD`. Windows Explorer cannot open password-protected zips.
2. Database: extract `db-dumps/mysql-<database>.sql.gz` (7-Zip opens `.gz` too), then:

   ```
   D:\xampp\mysql\bin\mysql.exe -u root -p <database> < mysql-<database>.sql
   ```

   This replaces the current data in that database.
3. Files: copy `private/` and `public/` from the zip over `storage/app/private` and `storage/app/public`.
4. Run `php artisan storage:link` (if photos don't show), `php artisan optimize:clear`, and log in to
   check payments, course files and photos.
