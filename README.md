# FrankyCRM

**A tiny, self-hosted CRM for small teams.** Deals, tasks, notes, files, deadlines and a dashboard, in plain PHP. Upload it to any shared host and it runs.

[Български](README.bg.md) · English

![Dashboard](docs/screenshots/dashboard.png)

The name comes from *frank*: open, honest and straightforward. FrankyCRM is open source, hides nothing and keeps everything simple.

## Why FrankyCRM?

- **Runs anywhere PHP runs.** No framework, no Composer, no Node and no build step. Copy the files, open `install.php`, done.
- **Small on purpose.** About 2,000 lines of readable PHP that you can audit in an afternoon and change to fit your team.
- **Multilingual.** English and Bulgarian are included. Each user picks their own language, and adding a new one is a single file.
- **Your data stays with you.** MySQL/MariaDB or a single SQLite file on your own server.

## Features

| | |
|---|---|
| **Dashboard** | Active pipeline value, deals won this month, open and overdue tasks, pipeline by stage, deadlines in the next 7 days, my tasks, team activity feed |
| **Deals** | Company, contact, value, stage, owner, deadline, description. List view or board view (columns by stage), filters, search, one-click stage change |
| **Tasks** | Linked to a deal or standalone. Assignee, deadline, priority, status. Tick to complete. Quick filters: mine / overdue / today / this week |
| **Notes** | A timeline of calls, meetings and agreements on each deal |
| **Files** | Attach documents to a deal. Stored with random names, downloadable only by logged-in users |
| **Deadlines** | Monthly calendar plus a grouped list (overdue / today / 7 days / 30 days / later), for everyone or just you |
| **Users** | Admin and user roles, deactivation (history is kept), password reset, per-user language |

| Deal | Board (Bulgarian UI) |
|---|---|
| ![Deal](docs/screenshots/deal.png) | ![Board](docs/screenshots/board-bg.png) |

## Requirements

- PHP **8.1+** with PDO (`pdo_mysql` or `pdo_sqlite`)
- MySQL 5.7+ / MariaDB 10.3+, **or** SQLite 3
- Apache with `.htaccess` support (standard on shared hosting). For nginx, see [Security](#security).

## Installation

1. Create a MySQL database and user in your hosting panel (cPanel → *MySQL Databases*). Skip this step if you'll use SQLite.
2. Upload the files to your web root or a subfolder (e.g. `public_html/crm/`).
3. Make sure `uploads/` is writable by PHP (usually `755`, sometimes `775`).
4. Open `https://your-domain/crm/install.php` and fill in the database details and the first admin account.
5. **Delete `install.php`** from the server.
6. Log in and add your colleagues under *Users*.

If the installer can't write `config.php`, it shows the content so you can create the file yourself.

### Local development

```bash
php -S localhost:8000
# open http://localhost:8000/install.php and choose SQLite
```

## Configuration

All settings live in `config.php` (see [`config.sample.php`](config.sample.php)):

| Key | Description |
|---|---|
| `default_lang` | Language for the login page and new users (`en`, `bg`) |
| `currency`, `timezone` | Shown next to deal values / used for dates |
| `stages` | Pipeline stages in order. Built-in keys are translated automatically. Add your own as `'key' => 'Label'`. Keep `won` and `lost`, because they mark a deal as closed. |
| `max_upload`, `allowed_ext` | Upload limits. Also raise `upload_max_filesize` / `post_max_size` in PHP if needed. |

## Languages

Each user chooses a language in *Profile* or from the switcher in the header. Without a saved preference, FrankyCRM checks the language cookie, then the browser's `Accept-Language`, then `default_lang`.

**Adding a language** takes three steps:

```bash
php tools/i18n-check.php --stub de > lang/de.php   # every string, ready to translate
# copy the 'meta' block from lang/en.php and adapt dates, separators, month names
php tools/i18n-check.php                           # shows anything still missing
```

The new language appears in the switcher automatically. Pull requests with translations are very welcome.

## Security

- Passwords are hashed with `password_hash()`, and sessions are regenerated on login.
- Every form is protected by a CSRF token, and all SQL uses prepared statements.
- All output is escaped, and the security headers `X-Frame-Options`, `X-Content-Type-Options` and `Referrer-Policy` are sent.
- Uploads are stored as `random.bin`. Only a whitelist of extensions is accepted, and only PDFs and images are ever shown inline.
- `.htaccess` blocks direct access to `config.php`, `uploads/`, `inc/`, `pages/`, `lang/` and `tools/`.
- Repeated failed logins are slowed down.

**Always use HTTPS.** Let's Encrypt is free in most hosting panels.

**On nginx** (no `.htaccess`), add rules that deny `/config.php`, `/uploads/`, `/inc/`, `/pages/`, `/lang/` and `/tools/`.

Found a vulnerability? See [SECURITY.md](SECURITY.md).

## Backups

Back up the database (phpMyAdmin → *Export*, or the `.sqlite` file in `uploads/`) and the `uploads/` folder regularly.

## Project structure

```
index.php        router and layout (?p=dashboard, deals, …)
login.php, logout.php, download.php, install.php
inc/             bootstrap (db, auth, helpers), i18n, schema
pages/           one file per screen
lang/            en.php (locale settings), bg.php (translations)
assets/          style.css, app.js
tools/           i18n-check.php
uploads/         uploaded files (and the SQLite database)
```

## Contributing

Bug reports, translations and small focused pull requests are welcome. Read [CONTRIBUTING.md](CONTRIBUTING.md) first. The project deliberately stays small and dependency-free, so please open an issue before starting a large feature.

## License

[MIT](LICENSE)
