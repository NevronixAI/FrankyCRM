<?php if (!defined('APP_ROOT')) exit;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    if ($action === 'profile') {
        $name = mb_substr(post('name'), 0, 100);
        $lng = post('lang');
        if ($name === '') $errors[] = t('Enter a name.');
        else {
            q('UPDATE users SET name = ?, lang = ? WHERE id = ?', [$name, lang_valid($lng) ? $lng : null, $ME['id']]);
            if (lang_valid($lng)) { lang_remember($lng); lang_set($lng); }
            flash(t('Your profile was saved.'));
            redirect(url('profile'));
        }
    }
    if ($action === 'password') {
        $cur = (string)($_POST['current'] ?? '');
        $new = (string)($_POST['new'] ?? '');
        if (!password_verify($cur, $ME['password_hash'])) $errors[] = t('The current password is wrong.');
        elseif (mb_strlen($new) < 8) $errors[] = t('The new password must be at least 8 characters.');
        elseif ($new !== (string)($_POST['new2'] ?? '')) $errors[] = t('The passwords do not match.');
        else {
            q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $ME['id']]);
            session_regenerate_id(true);
            flash(t('The password was changed.'));
            redirect(url('profile'));
        }
    }
}
?>
<h1><?= e(t('My profile')) ?></h1>
<?php foreach ($errors as $er): ?><div class="flash err"><?= e($er) ?></div><?php endforeach; ?>
<div class="grid2">
  <form method="post" class="card form">
    <h2><?= e(t('Details')) ?></h2>
    <?= csrf_field() ?><input type="hidden" name="action" value="profile">
    <label><?= e(t('Name')) ?> <input name="name" value="<?= e($ME['name']) ?>" required></label>
    <label><?= e(t('Email')) ?> <input value="<?= e($ME['email']) ?>" disabled></label>
    <label><?= e(t('Language')) ?> <?= lang_switcher('lang', $ME['lang'] ?: lang()) ?></label>
    <button class="btn"><?= e(t('Save')) ?></button>
  </form>
  <form method="post" class="card form">
    <h2><?= e(t('Change password')) ?></h2>
    <?= csrf_field() ?><input type="hidden" name="action" value="password">
    <label><?= e(t('Current password')) ?> <input type="password" name="current" required autocomplete="current-password"></label>
    <label><?= e(t('New password')) ?> <input type="password" name="new" minlength="8" required autocomplete="new-password"></label>
    <label><?= e(t('Repeat the new password')) ?> <input type="password" name="new2" minlength="8" required autocomplete="new-password"></label>
    <button class="btn"><?= e(t('Change password')) ?></button>
  </form>
</div>
