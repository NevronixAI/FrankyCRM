<?php if (!defined('APP_ROOT')) exit;
require_admin();
$errors = [];
$form = ['name' => '', 'email' => '', 'role' => 'user', 'lang' => $CFG['default_lang'] ?? lang()];
$roles = ['user' => t('User'), 'admin' => t('Administrator')];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    if ($action === 'create') {
        $form = ['name' => post('name'), 'email' => mb_strtolower(post('email')), 'role' => post('role'), 'lang' => post('lang')];
        $pass = (string)($_POST['password'] ?? '');
        if ($form['name'] === '') $errors[] = t('Enter a name.');
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors[] = t('Invalid email.');
        elseif (val('SELECT id FROM users WHERE email = ?', [$form['email']])) $errors[] = t('A user with this email already exists.');
        if (mb_strlen($pass) < 8) $errors[] = t('The password must be at least 8 characters.');
        if (!isset($roles[$form['role']])) $form['role'] = 'user';
        if (!lang_valid($form['lang'])) $form['lang'] = null;
        if (!$errors) {
            q('INSERT INTO users (name, email, password_hash, role, active, lang, created_at) VALUES (?,?,?,?,1,?,?)',
              [mb_substr($form['name'], 0, 100), $form['email'], password_hash($pass, PASSWORD_DEFAULT), $form['role'], $form['lang'], now()]);
            flash(t('The user was created. Send them their email and password.'));
            redirect(url('users'));
        }
    }
    $uid = (int)post('id');
    if ($uid && $uid !== (int)$ME['id']) {
        if ($action === 'toggle') {
            q('UPDATE users SET active = 1 - active WHERE id = ?', [$uid]);
            flash(t('The status was changed.'));
        }
        if ($action === 'role' && isset($roles[post('role')])) {
            q('UPDATE users SET role = ? WHERE id = ?', [post('role'), $uid]);
            flash(t('The role was changed.'));
        }
        if ($action === 'reset') {
            $pass = (string)($_POST['password'] ?? '');
            if (mb_strlen($pass) < 8) flash(t('The password must be at least 8 characters.'), 'err');
            else { q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $uid]); flash(t('The password was changed.')); }
        }
        redirect(url('users'));
    }
}
$users = all("SELECT u.*,
    (SELECT COUNT(*) FROM deals d WHERE d.owner_id = u.id AND d.stage NOT IN ('won','lost')) deals_open,
    (SELECT COUNT(*) FROM tasks t WHERE t.assignee_id = u.id AND t.status <> 'done') tasks_open
    FROM users u ORDER BY u.active DESC, u.name");
$langs = available_langs();
?>
<h1><?= e(t('Users')) ?></h1>
<p class="muted"><?= e(t('Deactivated users cannot log in, but their history is kept.')) ?></p>

<div class="table-wrap card">
<table class="table">
  <thead><tr><th><?= e(t('Name')) ?></th><th><?= e(t('Email')) ?></th><th><?= e(t('Role')) ?></th><th><?= e(t('Language')) ?></th><th class="num"><?= e(t('Deals')) ?></th><th class="num"><?= e(t('Tasks')) ?></th><th><?= e(t('Status')) ?></th><th></th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): $self = (int)$u['id'] === (int)$ME['id']; ?>
    <tr class="<?= $u['active'] ? '' : 'done' ?>">
      <td class="nowrap"><strong><?= e($u['name']) ?></strong><?= $self ? ' <span class="muted small">(' . e(t('you')) . ')</span>' : '' ?></td>
      <td><?= e($u['email']) ?></td>
      <td>
        <?php if ($self): ?><?= e($roles[$u['role']] ?? $u['role']) ?>
        <?php else: ?>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="role"><input type="hidden" name="id" value="<?= $u['id'] ?>">
            <select name="role" onchange="this.form.submit()" aria-label="<?= e(t('Role')) ?>"><?= options($roles, $u['role']) ?></select></form>
        <?php endif; ?>
      </td>
      <td><?= e($langs[$u['lang'] ?? ''] ?? '—') ?></td>
      <td class="num"><?= (int)$u['deals_open'] ?></td>
      <td class="num"><?= (int)$u['tasks_open'] ?></td>
      <td><?= $u['active'] ? '<span class="badge green">' . e(t('active')) . '</span>' : '<span class="badge">' . e(t('inactive')) . '</span>' ?></td>
      <td class="row-actions">
        <?php if (!$self): ?>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $u['id'] ?>">
            <button class="link small"><?= e($u['active'] ? t('deactivate') : t('activate')) ?></button></form>
          <details class="inline-details"><summary class="link small"><?= e(t('new password')) ?></summary>
            <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="reset"><input type="hidden" name="id" value="<?= $u['id'] ?>">
              <input type="text" name="password" minlength="8" placeholder="<?= e(t('min. 8 characters')) ?>" required><button class="btn small">OK</button></form>
          </details>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>

<h2 class="section-gap"><?= e(t('New user')) ?></h2>
<?php foreach ($errors as $er): ?><div class="flash err"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" class="card form grid-form">
  <?= csrf_field() ?><input type="hidden" name="action" value="create">
  <label><?= e(t('Name')) ?> <input name="name" value="<?= e($form['name']) ?>" required></label>
  <label><?= e(t('Email')) ?> <input type="email" name="email" value="<?= e($form['email']) ?>" required></label>
  <label><?= e(t('Password')) ?> <input type="text" name="password" minlength="8" required autocomplete="new-password"></label>
  <label><?= e(t('Role')) ?> <select name="role"><?= options($roles, $form['role']) ?></select></label>
  <label><?= e(t('Language')) ?> <?= lang_switcher('lang', $form['lang']) ?></label>
  <div class="span2"><button class="btn"><?= e(t('Create')) ?></button></div>
</form>
