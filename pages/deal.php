<?php if (!defined('APP_ROOT')) exit;
$STAGES = stages();
$id = (int)($_GET['id'] ?? 0);
$deal = one('SELECT d.*, u.name owner_name, c.name creator_name FROM deals d
             LEFT JOIN users u ON u.id = d.owner_id LEFT JOIN users c ON c.id = d.created_by WHERE d.id = ?', [$id]);
if (!$deal) { echo '<div class="card empty">' . e(t('Deal not found.')) . '</div>'; return; }
$self = url('deal', ['id' => $id]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    $touch = fn() => q('UPDATE deals SET updated_at = ? WHERE id = ?', [now(), $id]);

    if ($action === 'stage') {
        $st = post('stage');
        if (isset($STAGES[$st]) && $st !== $deal['stage']) {
            q('UPDATE deals SET stage = ?, updated_at = ?, closed_at = ? WHERE id = ?',
              [$st, now(), is_closed_stage($st) ? ($deal['closed_at'] ?: now()) : null, $id]);
            log_activity('deal_stage', $id, $deal['stage'] . '>' . $st);
            flash(t('Stage changed to “%s”.', $STAGES[$st]));
        }
    }

    if ($action === 'note') {
        $body = post('body');
        if ($body !== '') {
            q('INSERT INTO notes (deal_id, user_id, body, created_at) VALUES (?,?,?,?)', [$id, $ME['id'], $body, now()]);
            $touch();
            log_activity('note_added', $id, mb_substr($body, 0, 80));
            flash(t('The note was added.'));
        }
    }

    if ($action === 'note_delete') {
        $n = one('SELECT * FROM notes WHERE id = ? AND deal_id = ?', [(int)post('note_id'), $id]);
        if ($n && ((int)$n['user_id'] === (int)$ME['id'] || is_admin())) {
            q('DELETE FROM notes WHERE id = ?', [$n['id']]);
            flash(t('The note was deleted.'));
        }
    }

    if ($action === 'task') {
        $title = mb_substr(post('title'), 0, 200);
        if ($title !== '') {
            q('INSERT INTO tasks (deal_id, title, description, assignee_id, due_date, priority, status, created_by, created_at) VALUES (?,?,?,?,?,?,?,?,?)',
              [$id, $title, '', nullable_int(post('assignee_id')), nullable_date(post('due_date')), 'normal', 'open', $ME['id'], now()]);
            $touch();
            log_activity('task_created', $id, $title);
            flash(t('The task was added.'));
        }
    }

    if ($action === 'upload') {
        $f = $_FILES['file'] ?? null;
        if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
            flash(t('Choose a file.'), 'err');
        } elseif ($f['error'] !== UPLOAD_ERR_OK) {
            flash(t('Upload error (code %d). The file may be too large.', (int)$f['error']), 'err');
        } elseif ($f['size'] > $CFG['max_upload']) {
            flash(t('The file is larger than %s.', human_size($CFG['max_upload'])), 'err');
        } else {
            $orig = basename(str_replace('\\', '/', $f['name']));
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            if (!in_array($ext, $CFG['allowed_ext'], true)) {
                flash(t('This file type is not allowed (.%s).', $ext), 'err');
            } else {
                // Stored under a random name with no executable extension
                $stored = bin2hex(random_bytes(16)) . '.bin';
                if (move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $stored)) {
                    $mime = function_exists('mime_content_type') ? (mime_content_type(UPLOAD_DIR . '/' . $stored) ?: '') : '';
                    q('INSERT INTO files (deal_id, user_id, original_name, stored_name, mime, size, created_at) VALUES (?,?,?,?,?,?,?)',
                      [$id, $ME['id'], mb_substr($orig, 0, 255), $stored, $mime, (int)$f['size'], now()]);
                    $touch();
                    log_activity('file_uploaded', $id, $orig);
                    flash(t('The file was uploaded.'));
                } else {
                    flash(t('Could not save the file. Check the permissions of the uploads/ folder.'), 'err');
                }
            }
        }
    }

    if ($action === 'file_delete') {
        $fl = one('SELECT * FROM files WHERE id = ? AND deal_id = ?', [(int)post('file_id'), $id]);
        if ($fl && ((int)$fl['user_id'] === (int)$ME['id'] || is_admin())) {
            @unlink(UPLOAD_DIR . '/' . basename($fl['stored_name']));
            q('DELETE FROM files WHERE id = ?', [$fl['id']]);
            flash(t('The file was deleted.'));
        }
    }

    redirect($self . '#' . ($action === 'upload' || $action === 'file_delete' ? 'files' : ($action === 'task' ? 'tasks' : 'notes')));
}

$tasks = all("SELECT t.*, u.name assignee_name FROM tasks t LEFT JOIN users u ON u.id = t.assignee_id
              WHERE t.deal_id = ? ORDER BY CASE WHEN t.status = 'done' THEN 1 ELSE 0 END, CASE WHEN t.due_date IS NULL THEN 1 ELSE 0 END, t.due_date, t.id", [$id]);
$notes = all('SELECT n.*, u.name uname FROM notes n LEFT JOIN users u ON u.id = n.user_id WHERE n.deal_id = ? ORDER BY n.id DESC', [$id]);
$files = all('SELECT f.*, u.name uname FROM files f LEFT JOIN users u ON u.id = f.user_id WHERE f.deal_id = ? ORDER BY f.id DESC', [$id]);
$closed = is_closed_stage($deal['stage']);
$pageTitle = $deal['title'];
?>
<div class="page-head">
  <div>
    <a class="muted small" href="<?= url('deals') ?>">← <?= e(t('Deals')) ?></a>
    <h1><?= e($deal['title']) ?></h1>
  </div>
  <div class="actions">
    <form method="post" class="inline stage-form">
      <?= csrf_field() ?><input type="hidden" name="action" value="stage">
      <select name="stage" onchange="this.form.submit()" aria-label="<?= e(t('Stage')) ?>"><?= options($STAGES, $deal['stage']) ?></select>
    </form>
    <a class="btn ghost" href="<?= url('deal_edit', ['id' => $id]) ?>"><?= e(t('Edit')) ?></a>
  </div>
</div>

<div class="deal-layout">
  <aside class="card info">
    <dl>
      <dt><?= e(t('Stage')) ?></dt><dd><span class="stage s-<?= e($deal['stage']) ?>"><?= e(stage_label($deal['stage'])) ?></span></dd>
      <dt><?= e(t('Value')) ?></dt><dd><strong><?= money($deal['value']) ?></strong></dd>
      <dt><?= e(t('Deadline')) ?></dt><dd><?= due_badge($deal['due_date'], $closed) ?></dd>
      <dt><?= e(t('Owner')) ?></dt><dd><?= e($deal['owner_name'] ?? '—') ?></dd>
      <dt><?= e(t('Company')) ?></dt><dd><?= e($deal['company'] ?: '—') ?></dd>
      <dt><?= e(t('Contact')) ?></dt><dd><?= e($deal['contact_name'] ?: '—') ?></dd>
      <?php if ($deal['contact_email']): ?><dt><?= e(t('Email')) ?></dt><dd><a href="mailto:<?= e($deal['contact_email']) ?>"><?= e($deal['contact_email']) ?></a></dd><?php endif; ?>
      <?php if ($deal['contact_phone']): ?><dt><?= e(t('Phone')) ?></dt><dd><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $deal['contact_phone'])) ?>"><?= e($deal['contact_phone']) ?></a></dd><?php endif; ?>
      <dt><?= e(t('Created')) ?></dt><dd class="small"><?= fdatetime($deal['created_at']) ?><?= $deal['creator_name'] ? ' · ' . e($deal['creator_name']) : '' ?></dd>
      <?php if ($deal['closed_at']): ?><dt><?= e(t('Closed')) ?></dt><dd class="small"><?= fdatetime($deal['closed_at']) ?></dd><?php endif; ?>
    </dl>
    <?php if (trim((string)$deal['description']) !== ''): ?>
      <h3><?= e(t('Description')) ?></h3>
      <div class="prose"><?= nl2br(e($deal['description'])) ?></div>
    <?php endif; ?>
  </aside>

  <div class="stack">
    <section class="card" id="tasks">
      <h2><?= e(t('Tasks')) ?></h2>
      <form method="post" class="inline-add">
        <?= csrf_field() ?><input type="hidden" name="action" value="task">
        <input name="title" placeholder="<?= e(t('New task…')) ?>" required maxlength="200">
        <select name="assignee_id" aria-label="<?= e(t('Assignee')) ?>"><?= user_options((int)$ME['id']) ?></select>
        <input type="date" name="due_date" aria-label="<?= e(t('Deadline')) ?>">
        <button class="btn"><?= e(t('Add')) ?></button>
      </form>
      <?php if (!$tasks): ?><p class="muted"><?= e(t('No tasks.')) ?></p><?php else: ?>
      <ul class="list">
        <?php foreach ($tasks as $t): $done = $t['status'] === 'done'; ?>
          <li class="<?= $done ? 'done' : '' ?>">
            <form method="post" action="<?= url('tasks') ?>" class="inline">
              <?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $t['id'] ?>">
              <input type="hidden" name="back" value="deal">
              <button class="check <?= $done ? 'on' : '' ?>" title="<?= e($done ? t('Reopen') : t('Mark as done')) ?>"></button>
            </form>
            <a href="<?= url('task_edit', ['id' => $t['id']]) ?>"><?= e($t['title']) ?></a>
            <?php if ($t['priority'] === 'high'): ?><span class="badge red" title="<?= e(t('High')) ?>">!</span><?php endif; ?>
            <?php if ($t['status'] === 'in_progress'): ?><span class="tag"><?= e(t('In progress')) ?></span><?php endif; ?>
            <span class="muted small"><?= e($t['assignee_name'] ?? '') ?></span>
            <span class="right"><?= due_badge($t['due_date'], $done) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </section>

    <section class="card" id="notes">
      <h2><?= e(t('Notes')) ?></h2>
      <form method="post" class="note-form">
        <?= csrf_field() ?><input type="hidden" name="action" value="note">
        <textarea name="body" rows="3" placeholder="<?= e(t('Call, meeting, agreement…')) ?>" required></textarea>
        <button class="btn"><?= e(t('Add note')) ?></button>
      </form>
      <?php foreach ($notes as $n): ?>
        <div class="note">
          <div class="note-head">
            <strong><?= e($n['uname'] ?? '—') ?></strong>
            <span class="muted small"><?= fdatetime($n['created_at']) ?></span>
            <?php if ((int)$n['user_id'] === (int)$ME['id'] || is_admin()): ?>
              <form method="post" class="inline right" <?= confirm_attr(t('Delete this note?')) ?>>
                <?= csrf_field() ?><input type="hidden" name="action" value="note_delete"><input type="hidden" name="note_id" value="<?= $n['id'] ?>">
                <button class="link danger small"><?= e(t('delete')) ?></button>
              </form>
            <?php endif; ?>
          </div>
          <div class="prose"><?= nl2br(e($n['body'])) ?></div>
        </div>
      <?php endforeach; ?>
    </section>

    <section class="card" id="files">
      <h2><?= e(t('Files')) ?></h2>
      <form method="post" enctype="multipart/form-data" class="inline-add">
        <?= csrf_field() ?><input type="hidden" name="action" value="upload">
        <input type="file" name="file" required>
        <button class="btn"><?= e(t('Upload')) ?></button>
        <span class="muted small"><?= e(t('up to %s', human_size($CFG['max_upload']))) ?></span>
      </form>
      <?php if (!$files): ?><p class="muted"><?= e(t('No files uploaded.')) ?></p><?php else: ?>
      <ul class="list">
        <?php foreach ($files as $f): ?>
          <li>
            <span class="ico">📄</span>
            <a href="download.php?id=<?= $f['id'] ?>"><?= e($f['original_name']) ?></a>
            <span class="muted small"><?= human_size((int)$f['size']) ?> · <?= e($f['uname'] ?? '') ?> · <?= fdate($f['created_at']) ?></span>
            <?php if ((int)$f['user_id'] === (int)$ME['id'] || is_admin()): ?>
              <form method="post" class="inline right" <?= confirm_attr(t('Delete this file?')) ?>>
                <?= csrf_field() ?><input type="hidden" name="action" value="file_delete"><input type="hidden" name="file_id" value="<?= $f['id'] ?>">
                <button class="link danger small"><?= e(t('delete')) ?></button>
              </form>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </section>
  </div>
</div>
