# Contributing to FrankyCRM

Thanks for helping! FrankyCRM is meant to stay **small, readable and dependency-free**, so it keeps running on the cheapest shared host. Please keep that in mind when you propose changes.

## Ways to help

- **Report bugs.** Open an issue with the steps to reproduce, what you expected to happen and your PHP and database versions.
- **Translate.** This is the easiest way to contribute. See below.
- **Fix bugs or improve the UI.** Small, focused pull requests are merged fastest.
- **Propose features.** Open an issue first so we can agree on the scope before you write code.

## Ground rules

- PHP 8.1+, no Composer packages, no JavaScript frameworks, no build step.
- Plain SQL through the `q()`, `one()`, `all()` and `val()` helpers, always with placeholders and never by concatenating user input.
- Escape all output with `e()`.
- Every form that changes data must use `POST` and include `<?= csrf_field() ?>`.
- Each change must work on **both MySQL/MariaDB and SQLite**, so keep SQL portable.
- Write all user-facing text in English inside `t('…')`, then add the Bulgarian translation to `lang/bg.php`.
- Follow `.editorconfig` (4 spaces in PHP).

## Running locally

```bash
php -S localhost:8000
# open http://localhost:8000/install.php and choose SQLite
```

Before you open a pull request, run:

```bash
find . -name '*.php' -print0 | xargs -0 -n1 php -l   # syntax check
php tools/i18n-check.php --strict                     # every string translated
```

The same checks run automatically on GitHub Actions.

## Translations

The source strings are the English texts in the code (`t('Deals')`). A language file maps them to translations:

```php
// lang/de.php
return [
    'meta' => [
        'name' => 'Deutsch',
        'date' => 'd.m.Y', 'datetime' => 'd.m.Y H:i',
        'decimal' => ',', 'thousands' => '.', 'currency_before' => false,
        'week_start' => 1,
        'months' => ['Januar', /* … */],
        'weekdays_short' => ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'],
    ],
    'strings' => [
        'Deals' => 'Deals',
        // …
    ],
];
```

1. Generate a stub with every string: `php tools/i18n-check.php --stub de > lang/de.php`
2. Fill in the `meta` block (copy it from `lang/en.php`) and translate the strings.
3. Run `php tools/i18n-check.php` until nothing is missing. It also checks that `%s` and `%d` placeholders match.

Keep `%s` and `%d` in the translation. Their order must stay the same as in the English text.

## Commit messages

Use short messages in the imperative mood, for example `Fix overdue badge on closed deals` or `Add German translation`.

## Code of conduct

Be kind and assume good intent. Harassment of any kind is not tolerated.
