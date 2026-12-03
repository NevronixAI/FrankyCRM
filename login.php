<?php
require __DIR__ . '/inc/bootstrap.php';

if (current_user()) redirect(url('dashboard'));

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // Simple brute-force slowdown after repeated failures
    $_SESSION['login_fails'] = $_SESSION['login_fails'] ?? 0;
    if ($_SESSION['login_fails'] >= 5) sleep(min(10, $_SESSION['login_fails'] - 3));

    $email = mb_strtolower(post('email'));
    $u = one('SELECT * FROM users WHERE email = ? AND active = 1', [$email]);
    if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id'];
        $_SESSION['login_fails'] = 0;
        if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
            q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($_POST['password'], PASSWORD_DEFAULT), $u['id']]);
        }
        // First login: keep the language chosen on the login page
        if (empty($u['lang'])) q('UPDATE users SET lang = ? WHERE id = ?', [lang(), $u['id']]);
        redirect(url('dashboard'));
    }
    $_SESSION['login_fails']++;
    $error = t('Wrong email or password.');
}
?>
<!doctype html>
<html lang="<?= e(lang()) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(t('Log in')) ?> – <?= e($CFG['app_name']) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth">
<form method="post" class="auth-box form">
  <div class="lang-corner">
    <?php foreach (available_langs() as $code => $name): ?>
      <a href="?lang=<?= e($code) ?>" class="<?= $code === lang() ? 'on' : '' ?>"><?= e($name) ?></a>
    <?php endforeach; ?>
  </div>
  <h1><?= e($CFG['app_name']) ?></h1>
  <?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <label><?= e(t('Email')) ?> <input type="email" name="email" value="<?= e(post('email')) ?>" required autofocus></label>
  <label><?= e(t('Password')) ?> <input type="password" name="password" required></label>
  <button class="btn block"><?= e(t('Log in')) ?></button>
</form>
</body>
</html>
