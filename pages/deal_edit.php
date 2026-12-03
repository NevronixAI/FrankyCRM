<?php if (!defined('APP_ROOT')) exit;
$STAGES = stages();
$id = (int)($_GET['id'] ?? 0);
$deal = $id ? one('SELECT * FROM deals WHERE id = ?', [$id]) : null;
if ($id && !$deal) { echo '<div class="card empty">' . e(t('Deal not found.')) . '</div>'; return; }

$d = $deal ?? [
    'title' => '', 'company' => '', 'contact_name' => '', 'contact_email' => '', 'contact_phone' => '',
    'value' => '', 'stage' => array_key_first($STAGES), 'owner_id' => $ME['id'], 'due_date' => '', 'description' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('action') === 'delete' && $deal) {
        // Remove the stored files from disk as well
        $stored = all('SELECT stored_name FROM files WHERE deal_id = ?', [$id]);
        q('DELETE FROM deals WHERE id = ?', [$id]);
        foreach ($stored as $f) @unlink(UPLOAD_DIR . '/' . basename($f['stored_name']));
        log_activity('deal_deleted', null, $deal['title']);
        flash(t('The deal was deleted.'));
        redirect(url('deals'));
    }

    $d = [
        'title'         => mb_substr(post('title'), 0, 200),
        'company'       => mb_substr(post('company'), 0, 200),
        'contact_name'  => mb_substr(post('contact_name'), 0, 150),
        'contact_email' => mb_substr(post('contact_email'), 0, 190),
        'contact_phone' => mb_substr(post('contact_phone'), 0, 50),
        'value'         => post('value'),
        'stage'         => post('stage'),
        'owner_id'      => nullable_int(post('owner_id')),
        'due_date'      => nullable_date(post('due_date')),
        'description'   => post('description'),
    ];
    // Accept "1 500,50", "1,500.50", "1500.5"
    $num = str_replace([' ', "\u{00A0}"], '', $d['value']);
    if (preg_match('/^\d{1,3}(,\d{3})+(\.\d+)?$/', $num)) $num = str_replace(',', '', $num);
    else $num = str_replace(',', '.', $num);

    if ($d['title'] === '') $errors[] = t('Enter a deal name.');
    if ($num !== '' && !is_numeric($num)) $errors[] = t('The value must be a number.');
    if (!isset($STAGES[$d['stage']])) $errors[] = t('Invalid stage.');
    if ($d['contact_email'] !== '' && !filter_var($d['contact_email'], FILTER_VALIDATE_EMAIL)) $errors[] = t('Invalid contact email.');

    if (!$errors) {
        $d['value'] = (float)($num ?: 0);
        $closed = is_closed_stage($d['stage']);
        if ($deal) {
            $closedAt = $closed ? ($deal['closed_at'] ?: now()) : null;
            q('UPDATE deals SET title=?, company=?, contact_name=?, contact_email=?, contact_phone=?, value=?, stage=?, owner_id=?, due_date=?, description=?, updated_at=?, closed_at=? WHERE id=?',
              [$d['title'], $d['company'], $d['contact_name'], $d['contact_email'], $d['contact_phone'], $d['value'], $d['stage'], $d['owner_id'], $d['due_date'], $d['description'], now(), $closedAt, $id]);
            if ($deal['stage'] !== $d['stage']) log_activity('deal_stage', $id, $deal['stage'] . '>' . $d['stage']);
            else log_activity('deal_updated', $id);
            flash(t('The deal was saved.'));
        } else {
            q('INSERT INTO deals (title, company, contact_name, contact_email, contact_phone, value, stage, owner_id, due_date, description, created_by, created_at, updated_at, closed_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
              [$d['title'], $d['company'], $d['contact_name'], $d['contact_email'], $d['contact_phone'], $d['value'], $d['stage'], $d['owner_id'], $d['due_date'], $d['description'], $ME['id'], now(), now(), $closed ? now() : null]);
            $id = (int)db()->lastInsertId();
            log_activity('deal_created', $id);
            flash(t('The deal was created.'));
        }
        redirect(url('deal', ['id' => $id]));
    }
}
$pageTitle = $deal ? t('Edit: %s', $deal['title']) : t('New deal');
?>
<div class="page-head">
  <h1><?= e($pageTitle) ?></h1>
  <?php if ($deal): ?><a class="btn ghost" href="<?= url('deal', ['id' => $id]) ?>">← <?= e(t('Back')) ?></a><?php endif; ?>
</div>
<?php foreach ($errors as $er): ?><div class="flash err"><?= e($er) ?></div><?php endforeach; ?>

<form method="post" class="card form grid-form">
  <?= csrf_field() ?>
  <label class="span2"><?= e(t('Deal name')) ?> * <input name="title" value="<?= e($d['title']) ?>" required maxlength="200" autofocus></label>
  <label><?= e(t('Company / client')) ?> <input name="company" value="<?= e($d['company']) ?>"></label>
  <label><?= e(t('Contact person')) ?> <input name="contact_name" value="<?= e($d['contact_name']) ?>"></label>
  <label><?= e(t('Email')) ?> <input type="email" name="contact_email" value="<?= e($d['contact_email']) ?>"></label>
  <label><?= e(t('Phone')) ?> <input name="contact_phone" value="<?= e($d['contact_phone']) ?>"></label>
  <label><?= e(t('Value')) ?> (<?= e($CFG['currency']) ?>) <input name="value" inputmode="decimal" value="<?= e($d['value']) ?>"></label>
  <label><?= e(t('Stage')) ?> <select name="stage"><?= options($STAGES, $d['stage']) ?></select></label>
  <label><?= e(t('Owner')) ?> <select name="owner_id"><?= user_options($d['owner_id'] ? (int)$d['owner_id'] : null) ?></select></label>
  <label><?= e(t('Deadline')) ?> <input type="date" name="due_date" value="<?= e($d['due_date']) ?>"></label>
  <label class="span2"><?= e(t('Description')) ?> <textarea name="description" rows="5"><?= e($d['description']) ?></textarea></label>
  <div class="span2 row-between">
    <button class="btn"><?= e(t('Save')) ?></button>
  </div>
</form>

<?php if ($deal): ?>
<form method="post" class="danger-zone" <?= confirm_attr(t('Delete this deal together with all its tasks, notes and files?')) ?>>
  <?= csrf_field() ?><input type="hidden" name="action" value="delete">
  <button class="btn danger"><?= e(t('Delete deal')) ?></button>
</form>
<?php endif; ?>
