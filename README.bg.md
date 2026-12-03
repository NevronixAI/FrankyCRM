<div align="center">

# FrankyCRM

### Малко CRM за малки екипи, което държите на свой сървър

Сделки, задачи, бележки, файлове и срокове в едно изчистено табло.<br>
Чист PHP, без зависимости. Качвате го на всеки споделен хостинг и просто работи.

<br>

[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL или SQLite](https://img.shields.io/badge/DB-MySQL%20%7C%20SQLite-4479A1?logo=mysql&logoColor=white)](#-инсталация)
[![Без зависимости](https://img.shields.io/badge/dependencies-zero-2ea44f)](#-защо-frankycrm)
[![Български и английски](https://img.shields.io/badge/i18n-BG%20%7C%20EN-f39c12)](lang/)
[![Лиценз: MIT](https://img.shields.io/badge/license-MIT-blue)](LICENSE)

<br>

<a href="https://franky.nevronix.com/">
  <img src="https://img.shields.io/badge/%E2%96%B6%20%20%D0%9F%D1%80%D0%BE%D0%B1%D0%B2%D0%B0%D0%B9%D1%82%D0%B5%20%D0%B4%D0%B5%D0%BC%D0%BE%D1%82%D0%BE-franky.nevronix.com-2f5bea?style=for-the-badge" alt="Пробвайте демото" height="40">
</a>

<sub>Вход с <b><code>demo@demo.com</code></b> / <b><code>demo1234</code></b>, без регистрация.<br>
Демото е общо, пълно с примерни данни и се изчиства редовно. Разглеждайте свободно, но не въвеждайте истински данни на клиенти.</sub>

<br><br>

<a href="https://franky.nevronix.com/"><img src="docs/screenshots/hero.png" alt="Табло на FrankyCRM" width="100%"></a>

<sub><a href="README.md">English</a> · Български</sub>

</div>

<br>

## 📸 Екрани

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/dashboard-bg.png" alt="Табло на български"><p align="center"><b>Табло</b>: всичко важно с един поглед</p></td>
    <td width="50%"><img src="docs/screenshots/deals-board.png" alt="Табло на сделките"><p align="center"><b>Фуния</b>: сделките по етапи</p></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/deal.png" alt="Сделка"><p align="center"><b>Сделка</b>: данни, задачи, бележки и файлове на едно място</p></td>
    <td><img src="docs/screenshots/tasks.png" alt="Задачи"><p align="center"><b>Задачи</b>: възлагане, приоритети и отметка с един клик</p></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/deadlines.png" alt="Срокове"><p align="center"><b>Срокове</b>: календар и просрочени задачи за целия екип</p></td>
    <td><img src="docs/screenshots/users.png" alt="Потребители"><p align="center"><b>Екип</b>: роли, езици и достъп</p></td>
  </tr>
</table>

## ✨ Защо FrankyCRM

<table>
  <tr>
    <td width="33%" valign="top">
      <h4>🚀 Работи навсякъде</h4>
      Нужен е само стандартен споделен хостинг с Apache, PHP 8.1 и MySQL. Без Composer, без Node, без build стъпка и без настройка на сървър.
    </td>
    <td width="33%" valign="top">
      <h4>⚡ Инсталация за 5 минути</h4>
      Качвате файловете, отваряте сайта и попълвате една форма. Инсталаторът създава таблиците и вашия администраторски акаунт.
    </td>
    <td width="33%" valign="top">
      <h4>🔒 Данните са ваши</h4>
      Всичко е във ваша MySQL/MariaDB база или в един SQLite файл. Без абонаменти, без такса на потребител и без проследяване.
    </td>
  </tr>
  <tr>
    <td valign="top">
      <h4>🎯 Точно колкото трябва</h4>
      Сделки, задачи, бележки, файлове, срокове и табло. Нищо излишно.
    </td>
    <td valign="top">
      <h4>🌍 Многоезичен</h4>
      Български и английски, като всеки потребител си избира езика. Нов език се добавя с един файл.
    </td>
    <td valign="top">
      <h4>🧩 Лесен за промяна</h4>
      Около 2000 реда четим PHP, които можете да прегледате за един следобед и да нагодите за екипа си.
    </td>
  </tr>
</table>

## 🚀 Инсталация

**Трябва ви** хостинг с **PHP 8.1+** и **MySQL**. Почти всеки споделен хостинг ги има: cPanel, Plesk, SuperHosting, ICDSoft и други.

1. **Изтеглете** ZIP от GitHub (**Code → Download ZIP**).
2. **Създайте база данни.** В cPanel отворете **MySQL® Database Wizard**, създайте база и потребител и му дайте **ALL PRIVILEGES**. Запишете си името на базата, потребителя и паролата.
3. **Качете файловете** в главната папка на сайта, `public_html`. Във File Manager:
   1. качете ZIP файла и изберете **Extract**;
   2. влезте в разархивираната папка и преместете **всички файлове** в `public_html`;
   3. включете **Settings → Show Hidden Files**, за да се преместят и `.htaccess` файловете.

   Накрая `index.php` трябва да е директно в `public_html`.
4. **Отворете сайта си.** Инсталаторът се стартира сам. Въведете данните за базата и създайте администраторски акаунт.
5. **Изтрийте `install.php`** и влезте.

<table>
  <tr>
    <td width="50%" rowspan="2" valign="top"><img src="docs/screenshots/install-1-form.png" alt="Инсталатор"><p align="center"><b>1.</b> Попълвате една форма</p></td>
    <td width="50%" valign="top"><img src="docs/screenshots/install-2-done.png" alt="Готово"><p align="center"><b>2.</b> Готово за секунди</p></td>
  </tr>
  <tr>
    <td valign="top"><img src="docs/screenshots/install-3-login.png" alt="Вход"><p align="center"><b>3.</b> Влизате и каните екипа</p></td>
  </tr>
</table>

> [!TIP]
> **Нямате MySQL?** Изберете **SQLite** в инсталатора и пропуснете стъпка 2.
> **Искате подпапка или поддомейн?** И двете работят, например `вашафирма.bg/crm` или `crm.вашафирма.bg`.

> [!IMPORTANT]
> В cPanel имената на базите обикновено започват с името на акаунта (`myacc_frankycrm`). Ползвайте ги точно както са показани. Ползвайте FrankyCRM винаги през **HTTPS** и изтрийте `install.php` след инсталацията.

<details>
<summary><b>🛠️ Ако нещо не работи</b></summary>

<br>

| Проблем | Решение |
|---|---|
| Празна страница или **грешка 500** | Вероятно PHP е стар. В cPanel отворете **Select PHP Version** и изберете 8.1 или по-нов. |
| **Access denied for user** | Проверете името на базата и потребителя (обикновено `myacc_…`) и дали потребителят е добавен към базата с всички права. |
| **uploads/ няма права за запис** | Във File Manager: десен бутон върху `uploads` → **Change Permissions** → `755`. Ако не помогне, сложете `775`. |
| Инсталаторът показва съдържанието на `config.php` | PHP не е успял да създаде файла. Създайте `config.php` в `public_html` и поставете показаното съдържание. |
| Големи файлове не се качват | Увеличете `upload_max_filesize` и `post_max_size` от **Select PHP Version → Options**. |
| Грешен час | Задайте `timezone` в `config.php`, например `Europe/Sofia`. |

</details>

<details>
<summary><b>⚙️ Настройки</b></summary>

<br>

Инсталаторът създава `config.php`, който можете да редактирате по-късно. Всички настройки са описани в [`config.sample.php`](config.sample.php).

| Настройка | Какво прави |
|---|---|
| `app_name` | Името в горната лента |
| `default_lang` | Езикът на страницата за вход и на новите потребители (`bg` или `en`) |
| `currency`, `timezone` | Валутата до стойностите и часовата зона за датите |
| `stages` | Етапите на сделките по ред. Свои добавяте като `'ключ' => 'Етикет'`. Не махайте `won` и `lost`, защото те отбелязват приключените сделки. |
| `max_upload`, `allowed_ext` | Максималният размер и разрешените типове файлове |

</details>

<details>
<summary><b>🔐 Сигурност</b></summary>

<br>

- Паролите се пазят хеширани.
- Всички форми имат CSRF защита, заявките към базата са подготвени (prepared statements), а изходът е екраниран.
- Файловете се пазят с произволни имена и се свалят само от влезли потребители.
- `.htaccess` спира директния достъп до `config.php`, `uploads/`, `inc/`, `pages/`, `lang/` и `tools/`.
- Опитите за налучкване на паролата се забавят.

Открили сте уязвимост? Вижте [SECURITY.md](SECURITY.md).

</details>

<details>
<summary><b>💾 Архивиране и обновяване</b></summary>

<br>

**Архивиране:** експортирайте базата от **phpMyAdmin → Export** и свалете папка `uploads/`. При SQLite базата е `.sqlite` файлът в `uploads/`.

**Обновяване:**
1. Първо направете архив.
2. Качете новите файлове върху старите, без да пипате `config.php` и `uploads/`.
3. Изтрийте отново `install.php`.

</details>

## 🤝 Принос

Сигнали за грешки, преводи и малки, фокусирани pull request-и са добре дошли. Вижте [CONTRIBUTING.md](CONTRIBUTING.md).

<div align="center">

<br>

**[▶ Пробвайте демото](https://franky.nevronix.com/)** · **[Съобщете за грешка](https://github.com/NevronixAI/FrankyCRM/issues)** · **[Предложете функция](https://github.com/NevronixAI/FrankyCRM/issues)**

<sub>Лиценз [MIT](LICENSE), свободен за лично и търговско ползване.<br>
Името идва от английското *frank*: открит, честен, прям.</sub>

</div>
