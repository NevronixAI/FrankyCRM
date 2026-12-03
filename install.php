<?php
declare(strict_types=1);
// FrankyCRM installer: creates config.php, the tables and the first admin.
// DELETE this file from the server after a successful installation.

require __DIR__ . '/inc/i18n.php';
require __DIR__ . '/inc/schema.php';

$root = __DIR__;
if (isset($_GET['lang']) && lang_valid($_GET['lang'])) lang_remember($_GET['lang']);
lang_set(lang_detect($_POST['default_lang'] ?? null, 'en'));

$errors = [];
$done = false;
$configText = null;

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Already installed? Stop.
if (is_file("$root/config.php")) {
    try {
        $CFG = require "$root/config.php";
        $pdo = ($CFG['db_driver'] === 'sqlite')
            ? new PDO('sqlite:' . $CFG['sqlite_path'])
            : new PDO("mysql:host={$CFG['db_host']};dbname={$CFG['db_name']};charset=utf8mb4", $CFG['db_user'], $CFG['db_pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
            exit(h(t('FrankyCRM is already installed. Delete install.php from the server.')));
        }
    } catch (Throwable $e) {
        // tables do not exist yet – continue
    }
}

$in = [
    'db_driver'    => $_POST['db_driver'] ?? 'mysql',
    'db_host'      => trim($_POST['db_host'] ?? 'localhost'),
    'db_name'      => trim($_POST['db_name'] ?? ''),
    'db_user'      => trim($_POST['db_user'] ?? ''),
    'db_pass'      => $_POST['db_pass'] ?? '',
    'app_name'     => trim($_POST['app_name'] ?? 'FrankyCRM'),
    'default_lang' => $_POST['default_lang'] ?? lang(),
    'currency'     => strtoupper(trim($_POST['currency'] ?? 'EUR')),
    'timezone'     => trim($_POST['timezone'] ?? date_default_timezone_get()),
    'admin_name'   => trim($_POST['admin_name'] ?? ''),
    'admin_email'  => trim($_POST['admin_email'] ?? ''),
    'admin_pass'   => $_POST['admin_pass'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (version_compare(PHP_VERSION, '8.1.0', '<')) $errors[] = t('PHP 8.1 or newer is required (current: %s).', PHP_VERSION);
    if (!in_array($in['db_driver'], ['mysql', 'sqlite'], true)) $errors[] = t('Invalid database type.');
    if (!lang_valid($in['default_lang'])) $in['default_lang'] = 'en';
    if (!in_array($in['timezone'], timezone_identifiers_list(), true)) $errors[] = t('Invalid time zone.');
    if (!preg_match('/^[A-Z]{3}$/', $in['currency'])) $errors[] = t('Currency must be a 3-letter code, e.g. EUR.');
    if ($in['admin_name'] === '') $errors[] = t('Enter the administrator name.');
    if (!filter_var($in['admin_email'], FILTER_VALIDATE_EMAIL)) $errors[] = t('Invalid email.');
    if (mb_strlen($in['admin_pass']) < 8) $errors[] = t('The password must be at least 8 characters.');
    if ($in['db_driver'] === 'mysql' && ($in['db_name'] === '' || $in['db_user'] === '')) $errors[] = t('Fill in the MySQL details.');
    if (!is_writable("$root/uploads")) $errors[] = t('The uploads/ folder is not writable. Set its permissions to 755 or 775.');

    if (!$errors) {
        try {
            $opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
            if ($in['db_driver'] === 'sqlite') {
                $pdo = new PDO('sqlite:' . "$root/uploads/frankycrm.sqlite", null, null, $opts);
                $pdo->exec('PRAGMA foreign_keys = ON');
            } else {
                $pdo = new PDO("mysql:host={$in['db_host']};dbname={$in['db_name']};charset=utf8mb4", $in['db_user'], $in['db_pass'], $opts);
            }
            foreach (schema_sql($in['db_driver']) as $sql) {
                try { $pdo->exec($sql); }
                catch (PDOException $ex) {
                    // index already exists – ignore
                    if (stripos($sql, 'CREATE INDEX') !== 0) throw $ex;
                }
            }
            $st = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, active, lang, created_at) VALUES (?,?,?,?,1,?,?)');
            $st->execute([$in['admin_name'], mb_strtolower($in['admin_email']),
                password_hash($in['admin_pass'], PASSWORD_DEFAULT), 'admin', lang(), date('Y-m-d H:i:s')]);

            // Build config.php from the sample
            $tpl = file_get_contents("$root/config.sample.php");
            $repl = [
                "'db_driver' => 'mysql'"  => "'db_driver' => " . var_export($in['db_driver'], true),
                "'db_host' => 'localhost'" => "'db_host' => " . var_export($in['db_host'], true),
                "'db_name' => 'frankycrm'"   => "'db_name' => " . var_export($in['db_name'], true),
                "'db_user' => 'frankycrm'"   => "'db_user' => " . var_export($in['db_user'], true),
                "'db_pass' => 'change_me'" => "'db_pass' => " . var_export($in['db_pass'], true),
                "'app_name' => 'FrankyCRM'"  => "'app_name' => " . var_export($in['app_name'] ?: 'FrankyCRM', true),
                "'default_lang' => 'en'"  => "'default_lang' => " . var_export($in['default_lang'], true),
                "'currency' => 'EUR'"     => "'currency' => " . var_export($in['currency'], true),
                "'timezone' => 'Europe/Sofia'" => "'timezone' => " . var_export($in['timezone'], true),
            ];
            $configText = strtr($tpl, $repl);
            if (@file_put_contents("$root/config.php", $configText) !== false) {
                $configText = null;
            }
            $done = true;
        } catch (Throwable $ex) {
            $errors[] = t('Error: %s', $ex->getMessage());
        }
    }
}
?>
<!doctype html>
<html lang="<?= h(lang()) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h(t('Install')) ?> – FrankyCRM</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth">
<div class="auth-box wide">
  <div class="lang-corner">
    <?php foreach (available_langs() as $code => $name): ?>
      <a href="?lang=<?= h($code) ?>" class="<?= $code === lang() ? 'on' : '' ?>"><?= h($name) ?></a>
    <?php endforeach; ?>
  </div>
  <h1><?= h(t('Install FrankyCRM')) ?></h1>
  <?php if ($done): ?>
    <div class="flash ok"><?= h(t('Done! The tables and the administrator have been created.')) ?></div>
    <?php if ($configText !== null): ?>
      <p><?= h(t('I could not write config.php. Create it manually in the main folder with this content:')) ?></p>
      <textarea rows="16" readonly style="width:100%;font-family:monospace"><?= h($configText) ?></textarea>
    <?php endif; ?>
    <p><strong><?= h(t('Important:')) ?></strong> <?= h(t('delete install.php from the server.')) ?></p>
    <p><a class="btn" href="login.php"><?= h(t('Go to login →')) ?></a></p>
  <?php else: ?>
    <?php foreach ($errors as $er): ?><div class="flash err"><?= h($er) ?></div><?php endforeach; ?>
    <form method="post" class="form">
      <fieldset>
        <legend><?= h(t('Database')) ?></legend>
        <label><?= h(t('Type')) ?>
          <select name="db_driver" onchange="document.getElementById('my').style.display=this.value==='mysql'?'':'none'">
            <option value="mysql" <?= $in['db_driver']==='mysql'?'selected':'' ?>>MySQL / MariaDB</option>
            <option value="sqlite" <?= $in['db_driver']==='sqlite'?'selected':'' ?>><?= h(t('SQLite (no separate database)')) ?></option>
          </select>
        </label>
        <div id="my" <?= $in['db_driver']==='sqlite'?'style="display:none"':'' ?>>
          <label><?= h(t('Host')) ?> <input name="db_host" value="<?= h($in['db_host']) ?>"></label>
          <label><?= h(t('Database name')) ?> <input name="db_name" value="<?= h($in['db_name']) ?>"></label>
          <label><?= h(t('User')) ?> <input name="db_user" value="<?= h($in['db_user']) ?>"></label>
          <label><?= h(t('Password')) ?> <input type="password" name="db_pass" value=""></label>
        </div>
      </fieldset>
      <fieldset>
        <legend><?= h(t('Application')) ?></legend>
        <label><?= h(t('Name')) ?> <input name="app_name" value="<?= h($in['app_name']) ?>"></label>
        <label><?= h(t('Default language')) ?> <?= lang_switcher('default_lang', $in['default_lang']) ?></label>
        <label><?= h(t('Currency')) ?> <input name="currency" value="<?= h($in['currency']) ?>" maxlength="3"></label>
        <label><?= h(t('Time zone')) ?> <input name="timezone" value="<?= h($in['timezone']) ?>" list="tz"></label>
        <datalist id="tz"><?php foreach (timezone_identifiers_list() as $tz): ?><option value="<?= h($tz) ?>"><?php endforeach; ?></datalist>
      </fieldset>
      <fieldset>
        <legend><?= h(t('Administrator')) ?></legend>
        <label><?= h(t('Your name')) ?> <input name="admin_name" value="<?= h($in['admin_name']) ?>" required></label>
        <label><?= h(t('Email (used to log in)')) ?> <input type="email" name="admin_email" value="<?= h($in['admin_email']) ?>" required></label>
        <label><?= h(t('Password (min. 8 characters)')) ?> <input type="password" name="admin_pass" required minlength="8"></label>
      </fieldset>
      <button class="btn"><?= h(t('Install')) ?></button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
