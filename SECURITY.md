# Security policy

## Supported versions

Only the latest release receives security fixes.

## Reporting a vulnerability

Please **do not open a public issue** for security problems.

Use GitHub's private vulnerability reporting instead (*Security → Report a vulnerability* on the repository page). Include:

- what an attacker can do and under which conditions (logged in? which role?),
- steps or a request to reproduce it,
- the FrankyCRM version and PHP/database versions.

You should get an answer within a few days. Once a fix is released you'll be credited in the changelog, unless you prefer otherwise.

## Hardening checklist for administrators

- Serve FrankyCRM over HTTPS only.
- Delete `install.php` after installation.
- Make sure `config.php`, `uploads/`, `inc/`, `pages/`, `lang/` and `tools/` are not reachable from the web (Apache does this through the bundled `.htaccess` files, while nginx needs explicit rules).
- Keep PHP up to date and back up the database and `uploads/` regularly.
