<?php if (!defined('APP_ROOT')) exit;
$id = (int)($_GET['id'] ?? 0);
$task = $id ? one('SELECT * FROM tasks WHERE id = ?', [$id]) : null;
if ($id && !$task) { echo '<div class="card empty">' . e(t('Task not found.')) . '</div>'; return; }

$t = $task ?? [
    'title' => '', 'description' => '', 'deal_id' => (int)($_GET['deal_id'] ?? 0) ?: null,
    'assignee_id' => $ME['id'], 'due_date' => '', 'priority' => 'normal', 'status' => 'open',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('action') === 'delete' && $task) {
        q('DELETE FROM tasks WHERE id = ?', [$id]);
        flash(t('The task was deleted.'));
        redirect($task['deal_id'] ? url('deal', ['id' => $task['deal_id']]) . '#tasks' : url('tasks'));
    }
    $t = [
        'title'       => mb_substr(post('title'), 0, 200),
        'description' => post('description'),
        'deal_id'     => nullable_int(post('deal_id')),
        'assignee_id' => nullable_int(post('assignee_id')),
        'due_date'    => nullable_date(post('due_date')),
        'priority'    => post('priority'),
        'status'      => post('status'),
    ];
    if ($t['title'] === '') $errors[] = t('Enter a title.');
    if (!isset(priorities()[$t['priority']])) $t['priority'] = 'normal';
    if (!isset(task_statuses()[$t['status']])) $t['status'] = 'open';
    if ($t['deal_id'] && !val('SELECT id FROM deals WHERE id = ?', [$t['deal_id']])) $t['deal_id'] = null;

    if (!$errors) {
        $completed = $t['status'] === 'done' ? (($task['completed_at'] ?? null) ?: now()) : null;
        if ($task) {
            q('UPDATE tasks SET title=?, description=?, deal_id=?, assignee_id=?, due_date=?, priority=?, status=?, completed_at=? WHERE id=?',
              [$t['title'], $t['description'], $t['deal_id'], $t['assignee_id'], $t['due_date'], $t['priority'], $t['status'], $completed, $id]);
            log_activity($t['status'] === 'done' && $task['status'] !== 'done' ? 'task_done' : 'task_updated', $t['deal_id'], $t['title']);
            flash(t('The task was saved.'));
        } else {
            q('INSERT INTO tasks (deal_id, title, description, assignee_id, due_date, priority, status, created_by, created_at, completed_at) VALUES (?,?,?,?,?,?,?,?,?,?)',
              [$t['deal_id'], $t['title'], $t['description'], $t['assignee_id'], $t['due_date'], $t['priority'], $t['status'], $ME['id'], now(), $completed]);
            log_activity('task_created', $t['deal_id'], $t['title']);
            flash(t('The task was created.'));
        }
        redirect($t['deal_id'] ? url('deal', ['id' => $t['deal_id']]) . '#tasks' : url('tasks'));
    }
}

$deals = all("SELECT id, title, company FROM deals WHERE stage NOT IN ('won','lost') OR id = ? ORDER BY title", [(int)($t['deal_id'] ?? 0)]);
$pageTitle = $task ? t('Task: %s', $task['title']) : t('New task');
$creator = $task ? val('SELECT name FROM users WHERE id = ?', [$task['created_by']]) : null;
?>
<div class="page-head">
  <h1><?= e($pageTitle) ?></h1>
  <a class="btn ghost" href="<?= $t['deal_id'] ? url('deal', ['id' => $t['deal_id']]) : url('tasks') ?>">← <?= e(t('Back')) ?></a>
</div>
<?php foreach ($errors as $er): ?><div class="flash err"><?= e($er) ?></div><?php endforeach; ?>

<form method="post" class="card form grid-form">
  <?= csrf_field() ?>
  <label class="span2"><?= e(t('Title')) ?> * <input name="title" value="<?= e($t['title']) ?>" required maxlength="200" autofocus></label>
  <label><?= e(t('Deal')) ?>
    <select name="deal_id"><option value=""><?= e(t('— no deal —')) ?></option>
      <?php foreach ($deals as $d): ?>
        <option value="<?= $d['id'] ?>" <?= (int)$t['deal_id'] === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['title']) ?><?= $d['company'] ? ' (' . e($d['company']) . ')' : '' ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label><?= e(t('Assignee')) ?> <select name="assignee_id"><?= user_options($t['assignee_id'] ? (int)$t['assignee_id'] : null) ?></select></label>
  <label><?= e(t('Deadline')) ?> <input type="date" name="due_date" value="<?= e($t['due_date']) ?>"></label>
  <label><?= e(t('Priority')) ?> <select name="priority"><?= options(priorities(), $t['priority']) ?></select></label>
  <label><?= e(t('Status')) ?> <select name="status"><?= options(task_statuses(), $t['status']) ?></select></label>
  <label class="span2"><?= e(t('Description')) ?> <textarea name="description" rows="5"><?= e($t['description']) ?></textarea></label>
  <div class="span2 row-between">
    <button class="btn"><?= e(t('Save')) ?></button>
    <?php if ($task): ?><span class="muted small"><?= e($creator ? t('Created %s by %s', fdatetime($task['created_at']), $creator) : t('Created %s', fdatetime($task['created_at']))) ?></span><?php endif; ?>
  </div>
</form>

<?php if ($task): ?>
<form method="post" class="danger-zone" <?= confirm_attr(t('Delete this task?')) ?>>
  <?= csrf_field() ?><input type="hidden" name="action" value="delete">
  <button class="btn danger"><?= e(t('Delete task')) ?></button>
</form>
<?php endif; ?>
