<div align="center">

# FrankyCRM

### The tiny, self-hosted CRM for small teams

Deals, tasks, notes, files and deadlines in one clean dashboard.<br>
Plain PHP, no dependencies. Upload it to any shared host and it just runs.

<br>

[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL or SQLite](https://img.shields.io/badge/DB-MySQL%20%7C%20SQLite-4479A1?logo=mysql&logoColor=white)](#-installation)
[![Zero dependencies](https://img.shields.io/badge/dependencies-zero-2ea44f)](#-why-frankycrm)
[![English and Bulgarian](https://img.shields.io/badge/i18n-EN%20%7C%20BG-f39c12)](lang/)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue)](LICENSE)

<br>

<a href="https://franky.nevronix.com/">
  <img src="https://img.shields.io/badge/%E2%96%B6%20%20Try%20the%20live%20demo-franky.nevronix.com-2f5bea?style=for-the-badge" alt="Try the live demo" height="40">
</a>

<sub>Log in with <b><code>demo@demo.com</code></b> / <b><code>demo1234</code></b>. No sign-up needed.<br>
This is a shared playground filled with sample data and reset regularly, so click around freely, but please don't enter real customer details.</sub>

<br><br>

<a href="https://franky.nevronix.com/"><img src="docs/screenshots/hero.png" alt="FrankyCRM dashboard" width="100%"></a>

<sub>English · <a href="README.bg.md">Български</a></sub>

</div>

<br>

## 📸 Screenshots

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/deals-board.png" alt="Deals board"><p align="center"><b>Pipeline board</b>: every deal by stage, at a glance</p></td>
    <td width="50%"><img src="docs/screenshots/deal.png" alt="Deal page"><p align="center"><b>Deal page</b>: details, tasks, notes and files in one place</p></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/tasks.png" alt="Tasks"><p align="center"><b>Tasks</b>: assign, prioritise and tick off with one click</p></td>
    <td><img src="docs/screenshots/deadlines.png" alt="Deadlines"><p align="center"><b>Deadlines</b>: calendar and overdue list for the whole team</p></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/deals-list.png" alt="Deals list"><p align="center"><b>Deals list</b>: search, filter and sort</p></td>
    <td><img src="docs/screenshots/users.png" alt="Users"><p align="center"><b>Team</b>: roles, languages and access</p></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/task-edit.png" alt="Task"><p align="center"><b>Task details</b>: deadline, priority, status</p></td>
    <td><img src="docs/screenshots/dashboard-bg.png" alt="Bulgarian interface"><p align="center"><b>Bilingual</b>: every user picks English or Bulgarian</p></td>
  </tr>
</table>

## ✨ Why FrankyCRM

<table>
  <tr>
    <td width="33%" valign="top">
      <h4>🚀 Runs anywhere</h4>
      Standard shared hosting with Apache, PHP 8.1 and MySQL is all it needs. No Composer, no Node, no build step and no server setup.
    </td>
    <td width="33%" valign="top">
      <h4>⚡ Five-minute install</h4>
      Upload the files, open your site and fill in one form. The installer creates the database tables and your admin account.
    </td>
    <td width="33%" valign="top">
      <h4>🔒 Your data, your server</h4>
      Data stays in your own MySQL/MariaDB database or a single SQLite file. No subscriptions, no per-seat pricing and no tracking.
    </td>
  </tr>
  <tr>
    <td valign="top">
      <h4>🎯 Just what small teams need</h4>
      Deals, tasks, notes, files, deadlines and a dashboard. Nothing you'll never use.
    </td>
    <td valign="top">
      <h4>🌍 Multilingual</h4>
      English and Bulgarian are built in, and each user picks their own. Adding a language takes one file.
    </td>
    <td valign="top">
      <h4>🧩 Easy to change</h4>
      About 2,000 lines of readable PHP. You can audit it in an afternoon and adapt it to your team.
    </td>
  </tr>
</table>

### Features

- **Dashboard:** pipeline value, deals won this month, open and overdue tasks, pipeline by stage, deadlines in the next 7 days and team activity
- **Deals:** company, contact, value, stage, owner and deadline, shown as a list or a board, with one-click stage changes
- **Tasks:** linked to a deal or standalone, with assignee, priority, status and quick filters (mine, overdue, today, this week)
- **Notes and files:** a timeline of calls and meetings, plus documents attached to each deal
- **Deadlines:** a monthly calendar and a grouped list, for everyone or just you
- **Users:** admin and user roles, deactivation (history is kept), password reset and a language per user
- **Mobile-friendly**, with search across deals, companies and contacts

## 🚀 Installation

**You need** hosting with **PHP 8.1+** and **MySQL**. Almost every shared host has both, including cPanel, Plesk, SiteGround and Hostinger.

1. **Download** the ZIP from GitHub (**Code → Download ZIP**).
2. **Create a database.** In cPanel, open **MySQL® Database Wizard**, create a database and a user, and give the user **ALL PRIVILEGES**. Note the database name, user and password.
3. **Upload the files** into your site's main folder, `public_html`. In File Manager:
   1. upload the ZIP and choose **Extract**;
   2. open the extracted folder and move **all its files** into `public_html`;
   3. turn on **Settings → Show Hidden Files** so the `.htaccess` files are moved too.

   When you're done, `index.php` must sit directly in `public_html`.
4. **Open your website.** The installer starts automatically. Enter the database details and create your admin account.
5. **Delete `install.php`** and log in.

<table>
  <tr>
    <td width="50%" rowspan="2" valign="top"><img src="docs/screenshots/install-1-form.png" alt="Installer"><p align="center"><b>1.</b> Fill in one form</p></td>
    <td width="50%" valign="top"><img src="docs/screenshots/install-2-done.png" alt="Done"><p align="center"><b>2.</b> Done in seconds</p></td>
  </tr>
  <tr>
    <td valign="top"><img src="docs/screenshots/install-3-login.png" alt="Login"><p align="center"><b>3.</b> Log in and invite your team</p></td>
  </tr>
</table>

> [!TIP]
> **No MySQL?** Choose **SQLite** in the installer and skip step 2.
> **Prefer a subfolder or subdomain?** Both work, for example `yourcompany.com/crm` or `crm.yourcompany.com`.

> [!IMPORTANT]
> In cPanel, database names usually start with your account name (`myacc_frankycrm`). Use them exactly as shown. Always serve FrankyCRM over **HTTPS**, and delete `install.php` after installing.

<details>
<summary><b>🛠️ Troubleshooting</b></summary>

<br>

| Problem | Fix |
|---|---|
| Blank page or **500 error** | Your PHP version is probably too old. In cPanel open **Select PHP Version** and choose 8.1 or newer. |
| **Access denied for user** | Check the database name and user (usually `myacc_…`), and make sure the user is added to the database with all privileges. |
| **uploads/ is not writable** | In File Manager right-click `uploads` → **Change Permissions** → `755`. If that doesn't help, use `775`. |
| Installer shows the content of `config.php` | PHP couldn't create the file. Create `config.php` in `public_html` and paste the content shown. |
| Large files fail to upload | Raise `upload_max_filesize` and `post_max_size` in **Select PHP Version → Options**. |
| Wrong times | Set `timezone` in `config.php`, for example `Europe/London`. |

</details>

<details>
<summary><b>⚙️ Configuration</b></summary>

<br>

The installer creates `config.php`, which you can edit later. Every option is described in [`config.sample.php`](config.sample.php).

| Setting | What it does |
|---|---|
| `app_name` | The name shown in the header |
| `default_lang` | Language of the login page and of new users (`en` or `bg`) |
| `currency`, `timezone` | Currency shown next to values, and the time zone for dates |
| `stages` | Pipeline stages in order. Add your own as `'key' => 'Label'`. Keep `won` and `lost`, because they mark a deal as closed. |
| `max_upload`, `allowed_ext` | Upload size limit and the allowed file types |

</details>

<details>
<summary><b>🌍 Languages</b></summary>

<br>

FrankyCRM picks the language in this order:
1. the user's choice in their profile;
2. the last language chosen on this browser;
3. the browser's language;
4. `default_lang`.

To add a language:

```bash
php tools/i18n-check.php --stub de > lang/de.php   # every string, ready to translate
php tools/i18n-check.php                           # shows anything still missing
```

Copy the `meta` block (date formats, separators, month names) from `lang/en.php`. The new language appears in the switcher automatically. Translations are very welcome as pull requests.

</details>

<details>
<summary><b>🔐 Security</b></summary>

<br>

- Passwords are hashed with `password_hash()`, and sessions are regenerated on login.
- Every form has CSRF protection, all SQL uses prepared statements and all output is escaped.
- Uploaded files get random names. Only whitelisted file types are accepted, and only logged-in users can download them.
- `.htaccess` blocks direct access to `config.php`, `uploads/`, `inc/`, `pages/`, `lang/` and `tools/`. On nginx, add equivalent rules.
- Repeated failed logins are slowed down.

Found a vulnerability? See [SECURITY.md](SECURITY.md).

</details>

<details>
<summary><b>💾 Backups and updates</b></summary>

<br>

**Backup:** export the database in **phpMyAdmin → Export** and download the `uploads/` folder. With SQLite, the database is the `.sqlite` file in `uploads/`.

**Update:**
1. Back up first.
2. Upload the new files over the old ones. Don't touch `config.php` or `uploads/`.
3. Delete `install.php` again.

</details>

<details>
<summary><b>👩‍💻 Development</b></summary>

<br>

```bash
php -S localhost:8000      # open http://localhost:8000 and choose SQLite
```

```
index.php        router and layout (?p=dashboard, deals, …)
inc/             bootstrap (db, auth, helpers), i18n, schema
pages/           one file per screen
lang/            en.php (locale settings), bg.php (translations)
assets/          style.css, app.js
tools/           i18n-check.php
uploads/         uploaded files (and the SQLite database)
docs/            README screenshots (not needed on the server)
```

</details>

## 🤝 Contributing

Bug reports, translations and small, focused pull requests are welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md) first. FrankyCRM deliberately stays small and dependency-free, so open an issue before starting a big feature.

<div align="center">

<br>

**[▶ Try the demo](https://franky.nevronix.com/)** · **[Report a bug](https://github.com/NevronixAI/FrankyCRM/issues)** · **[Request a feature](https://github.com/NevronixAI/FrankyCRM/issues)**

<sub>Released under the [MIT License](LICENSE). Free for personal and commercial use.<br>
The name comes from *frank*: open, honest and straightforward.</sub>

</div>
