# FrankyCRM

**A tiny, self-hosted CRM for small teams.** Deals, tasks, notes, files, deadlines and a dashboard, in plain PHP. Upload it to any shared host and it runs.

[Български](README.bg.md) · English

![FrankyCRM dashboard](docs/screenshots/dashboard.png)

The name comes from *frank*: open, honest and straightforward. FrankyCRM is open source, hides nothing and keeps everything simple.

- **Runs on any shared hosting.** Plain PHP with no framework, no Composer and no build step. Standard Apache + PHP 8.1 + MySQL hosting is all it needs.
- **Installs in 5 minutes.** Upload the files, open your site and fill in one form.
- **Made for small teams.** Built for 2–20 people who need a shared view of deals and tasks, not a sales department.
- **English and Bulgarian.** Each user picks their own language, and adding a new one takes a single file.
- **Your data stays with you.** It lives in your own MySQL/MariaDB database or a single SQLite file.

---

## Contents

- [Installation](#installation)
- [A tour of FrankyCRM](#a-tour-of-frankycrm)
- [Configuration](#configuration)
- [Languages](#languages)
- [Troubleshooting](#troubleshooting)
- [Security](#security)
- [Backups and updates](#backups-and-updates)
- [For developers](#for-developers)

---

## Installation

**You need:** a hosting account with PHP 8.1 or newer and MySQL. Almost every shared host has both, including cPanel, Plesk, SiteGround and Hostinger.

### 1. Download

On GitHub, click **Code → Download ZIP**, or download the latest release.

### 2. Create a database

In cPanel open **MySQL® Database Wizard**:

1. Create a database, for example `frankycrm`.
2. Create a user with a strong password.
3. Tick **ALL PRIVILEGES** and finish.

Write down the three values: **database name, user and password**. cPanel usually adds your account name in front, for example `myacc_frankycrm`. Use the full names exactly as cPanel shows them.

### 3. Upload the files to your site's main folder

In cPanel open **File Manager** and go to `public_html`, the main folder of your website.

1. Click **Upload** and upload the ZIP.
2. Right-click the ZIP and choose **Extract**.
3. Open the extracted folder (for example `frankycrm-main`), **select all files** and **move** them to `public_html`.
4. Delete the empty folder and the ZIP.

When you are done, `index.php`, `install.php` and the `uploads` folder must be **directly inside `public_html`**.

> **Don't forget the hidden files.** The `.htaccess` files protect your configuration and uploaded documents. In File Manager open **Settings → Show Hidden Files (dotfiles)** before you select and move everything.

You can also upload with an FTP client such as FileZilla. Upload the *contents* of the folder, not the folder itself, and turn on **Server → Force showing hidden files** so that `.htaccess` is included.

The `docs/` and `.github/` folders aren't needed on the server. You can leave them out.

### 4. Run the installer

Open your website, for example `https://yourcompany.com`. FrankyCRM notices it isn't installed yet and opens the installer.

<p align="center"><img src="docs/screenshots/install-1-form.png" width="560" alt="The FrankyCRM installer"></p>

Fill in:

- **Database:** the three values from step 2. Host is almost always `localhost`.
- **Application:** the name shown in the header, the default language, currency and time zone.
- **Administrator:** your name, email and password. This is your login.

Click **Install**.

| Done | Log in |
|---|---|
| ![Installation complete](docs/screenshots/install-2-done.png) | ![Login](docs/screenshots/install-3-login.png) |

### 5. Delete `install.php` and log in

In File Manager, **delete `install.php`** from `public_html`. Then click **Go to login** and sign in with the email and password from step 4.

Add your colleagues under **Users** and you're ready.

> **Install in a subfolder or on a subdomain instead?** Both work. Put the files in `public_html/crm/` and open `yourcompany.com/crm`, or create a subdomain such as `crm.yourcompany.com` in cPanel and upload the files to its folder.

> **No MySQL?** Choose **SQLite** in the installer. Everything then lives in one file inside `uploads/`, and you can skip step 2.

---

## A tour of FrankyCRM

### Dashboard

When you log in, the dashboard shows:
- active deals and their value, and the deals won this month;
- open and overdue tasks, and the pipeline by stage;
- everything due in the next 7 days;
- your own tasks and what the team did recently.

![Dashboard](docs/screenshots/dashboard.png)

### Deals

Each deal has a company, contact, value, stage, owner and deadline. You can see them as a **list** with filters, search and sorting, or as a **board** with one column per stage.

| List | Board |
|---|---|
| ![Deals list](docs/screenshots/deals-list.png) | ![Deals board](docs/screenshots/deals-board.png) |

### Deal page

Everything about a deal is on one page:
- the details;
- the tasks, with one-click done;
- the notes from calls and meetings;
- the attached files.

You change the stage from the dropdown in the top right.

![Deal page](docs/screenshots/deal.png)

### Tasks

Tasks can belong to a deal or stand alone. Each one has an assignee, deadline, priority and status, and quick filters show **Mine**, **Overdue**, **Today** and **This week**.

| Task list | Editing a task |
|---|---|
| ![Tasks](docs/screenshots/tasks.png) | ![Task](docs/screenshots/task-edit.png) |

### Deadlines

Every open deadline from deals and tasks appears in a monthly calendar and in a grouped list: overdue, today, the next 7 days, within 30 days and later. You can show them for everyone or only for yourself.

![Deadlines](docs/screenshots/deadlines.png)

### Users

Administrators add colleagues, change roles, reset passwords and deactivate people who leave. Their history is kept.

![Users](docs/screenshots/users.png)

### New deal

![New deal](docs/screenshots/deal-edit.png)

### On the phone

The whole interface works on mobile. On a small screen the menu folds away behind the ☰ button.

| | |
|---|---|
| <img src="docs/screenshots/mobile-dashboard.png" width="300" alt="Mobile dashboard"> | <img src="docs/screenshots/mobile-deal.png" width="300" alt="Mobile deal"> |

### In Bulgarian

Each user picks their language from the header or in their profile. Dates, numbers and the calendar follow the language too.

![Bulgarian interface](docs/screenshots/dashboard-bg.png)

---

## Configuration

The installer creates `config.php`. You can edit it later in File Manager. See [`config.sample.php`](config.sample.php) for every option.

| Setting | What it does |
|---|---|
| `app_name` | The name shown in the header |
| `default_lang` | Language of the login page and of new users (`en` or `bg`) |
| `currency`, `timezone` | Currency shown next to values, and the time zone for dates |
| `stages` | Pipeline stages in order. Add your own as `'key' => 'Label'`. Keep `won` and `lost`, because they mark a deal as closed. |
| `max_upload`, `allowed_ext` | Maximum file size and the allowed file types |

## Languages

FrankyCRM picks the language in this order:
1. the user's choice in their profile;
2. the last language chosen on this browser;
3. the browser's language;
4. `default_lang` from `config.php`.

To **add a language**:

```bash
php tools/i18n-check.php --stub de > lang/de.php   # every string, ready to translate
# copy the 'meta' block from lang/en.php and adapt dates, separators, month names
php tools/i18n-check.php                           # shows anything still missing
```

The new language appears in the switcher automatically. Translations are very welcome as pull requests.

## Troubleshooting

| Problem | Fix |
|---|---|
| Blank page or **500 error** | Your PHP version is probably too old. In cPanel open **Select PHP Version** and choose 8.1 or newer. |
| **Access denied for user** in the installer | Check the database name and user. In cPanel they usually start with your account name (`myacc_…`), and the user must be added to the database with all privileges. |
| **The uploads/ folder is not writable** | In File Manager right-click `uploads` → **Change Permissions** → `755`. If that doesn't help, use `775`. |
| The installer shows the content of `config.php` | PHP couldn't create the file. Create `config.php` in `public_html` yourself and paste the content shown. |
| Large files fail to upload | Raise `upload_max_filesize` and `post_max_size` under **Select PHP Version → Options** in cPanel. |
| Wrong times on tasks | Set `timezone` in `config.php`, for example `Europe/London`. |

## Security

- Passwords are hashed with `password_hash()`. Every form has CSRF protection, all database queries use prepared statements and all output is escaped.
- Uploaded files get random names. Only allowed file types are accepted, and only logged-in users can download them.
- The included `.htaccess` files block direct access to `config.php`, `uploads/`, `inc/`, `pages/`, `lang/` and `tools/`.
- Repeated failed logins are slowed down.

**Always use HTTPS.** Let's Encrypt certificates are free in most hosting panels.

**Delete `install.php`** after installing.

**On nginx** there is no `.htaccess`, so deny those paths in your server config.

To report a vulnerability, see [SECURITY.md](SECURITY.md).

## Backups and updates

**Backup:** in cPanel, export the database through **phpMyAdmin → Export**, and download the `uploads/` folder. With SQLite the database is the `.sqlite` file inside `uploads/`.

**Update:**
1. Back up first.
2. Upload the new files over the old ones. Don't touch `config.php` or `uploads/`.
3. Delete `install.php` again.

## For developers

```bash
php -S localhost:8000        # then open http://localhost:8000 and choose SQLite
```

```
index.php        router and layout (?p=dashboard, deals, …)
login.php, logout.php, download.php, install.php
inc/             bootstrap (db, auth, helpers), i18n, schema
pages/           one file per screen
lang/            en.php (locale settings), bg.php (translations)
assets/          style.css, app.js
tools/           i18n-check.php
uploads/         uploaded files (and the SQLite database)
docs/            screenshots for this README (not needed on the server)
```

Bug reports, translations and small focused pull requests are welcome. Read [CONTRIBUTING.md](CONTRIBUTING.md) first. FrankyCRM deliberately stays small and dependency-free, so please open an issue before starting a large feature.

## License

[MIT](LICENSE). Free for personal and commercial use.
