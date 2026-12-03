<?php if (!defined('APP_ROOT')) exit;
// Quick done/open toggle (also used from the dashboard and the deal page)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && post('action') === 'toggle') {
    $t = one('SELECT * FROM tasks WHERE id = ?', [(int)post('id')]);
    if ($t) {
        if ($t['status'] === 'done') {
            q("UPDATE tasks SET status = 'open', completed_at = NULL WHERE id = ?", [$t['id']]);
        } else {
            q("UPDATE tasks SET status = 'done', completed_at = ? WHERE id = ?", [now(), $t['id']]);
            log_activity('task_done', $t['deal_id'] ? (int)$t['deal_id'] : null, $t['title']);
        }
    }
    $back = post('back');
    if ($back === 'dashboard') redirect(url('dashboard'));
    if ($back === 'deal' && $t && $t['deal_id']) redirect(url('deal', ['id' => $t['deal_id']]) . '#tasks');
    $refQ = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_QUERY);
    redirect($refQ ? 'index.php?' . $refQ : url('tasks'));
}

$PRIO = priorities();
$assignee = (string)($_GET['assignee'] ?? '');
$status   = (string)($_GET['status'] ?? 'active');
$when     = (string)($_GET['when'] ?? '');
$qstr     = trim((string)($_GET['q'] ?? ''));

$where = []; $par = [];
if ($assignee === 'none') $where[] = 't.assignee_id IS NULL';
elseif ($assignee !== '') { $where[] = 't.assignee_id = ?'; $par[] = (int)$assignee; }
if ($status === 'active') $where[] = "t.status <> 'done'";
elseif (isset(task_statuses()[$status])) { $where[] = 't.status = ?'; $par[] = $status; }
if ($when === 'overdue') { $where[] = "t.due_date < ? AND t.status <> 'done'"; $par[] = today(); }
if ($when === 'today')   { $where[] = 't.due_date = ?'; $par[] = today(); }
if ($when === 'week')    { $where[] = 't.due_date BETWEEN ? AND ?'; array_push($par, today(), date('Y-m-d', strtotime('+7 days'))); }
if ($when === 'nodate')  $where[] = 't.due_date IS NULL';
if ($qstr !== '') { $where[] = '(t.title LIKE ? OR t.description LIKE ?)'; array_push($par, "%$qstr%", "%$qstr%"); }

$tasks = all("SELECT t.*, u.name assignee_name, d.title deal_title FROM tasks t
              LEFT JOIN users u ON u.id = t.assignee_id LEFT JOIN deals d ON d.id = t.deal_id"
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . " ORDER BY CASE WHEN t.status = 'done' THEN 1 ELSE 0 END, CASE WHEN t.due_date IS NULL THEN 1 ELSE 0 END, t.due_date,
                CASE t.priority WHEN 'high' THEN 0 WHEN 'normal' THEN 1 ELSE 2 END, t.id DESC LIMIT 500", $par);
?>
<div class="page-head">
  <h1><?= e(t('Tasks')) ?></h1>
  <a class="btn" href="<?= url('task_edit') ?>">+ <?= e(t('New task')) ?></a>
</div>

<div class="quick-filters">
  <a href="<?= url('tasks', ['assignee' => $ME['id']]) ?>" class="<?= $assignee === (string)$ME['id'] && $when === '' ? 'on' : '' ?>"><?= e(t('Mine')) ?></a>
  <a href="<?= url('tasks', ['when' => 'overdue']) ?>" class="<?= $when === 'overdue' ? 'on' : '' ?>"><?= e(t('Overdue')) ?></a>
  <a href="<?= url('tasks', ['when' => 'today']) ?>" class="<?= $when === 'today' ? 'on' : '' ?>"><?= e(t('Today')) ?></a>
  <a href="<?= url('tasks', ['when' => 'week']) ?>" class="<?= $when === 'week' ? 'on' : '' ?>"><?= e(t('This week')) ?></a>
  <a href="<?= url('tasks') ?>" class="<?= $assignee === '' && $when === '' && $status === 'active' && $qstr === '' ? 'on' : '' ?>"><?= e(t('All active')) ?></a>
</div>

<form class="filters" method="get">
  <input type="hidden" name="p" value="tasks">
  <input type="search" name="q" value="<?= e($qstr) ?>" placeholder="<?= e(t('Search…')) ?>">
  <select name="assignee"><option value=""><?= e(t('Everyone')) ?></option><option value="none" <?= $assignee === 'none' ? 'selected' : '' ?>><?= e(t('Unassigned')) ?></option><?= user_options(ctype_digit($assignee) ? (int)$assignee : null, false) ?></select>
  <select name="status"><?= options(['active' => t('Active'), 'all' => t('All')] + task_statuses(), $status) ?></select>
  <select name="when"><?= options(['' => t('Any deadline'), 'overdue' => t('Overdue'), 'today' => t('Today'), 'week' => t('Within 7 days'), 'nodate' => t('No deadline')], $when) ?></select>
  <button class="btn ghost"><?= e(t('Filter')) ?></button>
</form>

<?php if (!$tasks): ?>
  <div class="card empty"><?= e(t('No tasks match these filters.')) ?></div>
<?php else: ?>
<div class="table-wrap card">
<table class="table">
  <thead><tr><th style="width:36px"></th><th><?= e(t('Task')) ?></th><th><?= e(t('Deal')) ?></th><th><?= e(t('Assignee')) ?></th><th><?= e(t('Priority')) ?></th><th><?= e(t('Deadline')) ?></th></tr></thead>
  <tbody>
  <?php foreach ($tasks as $t): $done = $t['status'] === 'done'; ?>
    <tr class="<?= $done ? 'done' : '' ?>">
      <td>
        <form method="post" class="inline">
          <?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $t['id'] ?>">
          <button class="check <?= $done ? 'on' : '' ?>" title="<?= e($done ? t('Reopen') : t('Mark as done')) ?>"></button>
        </form>
      </td>
      <td><a href="<?= url('task_edit', ['id' => $t['id']]) ?>"><?= e($t['title']) ?></a>
        <?php if ($t['status'] === 'in_progress'): ?><span class="tag"><?= e(t('In progress')) ?></span><?php endif; ?></td>
      <td><?php if ($t['deal_id']): ?><a href="<?= url('deal', ['id' => $t['deal_id']]) ?>"><?= e($t['deal_title']) ?></a><?php else: ?><span class="muted">—</span><?php endif; ?></td>
      <td><?= e($t['assignee_name'] ?? '—') ?></td>
      <td><span class="prio p-<?= e($t['priority']) ?>"><?= e($PRIO[$t['priority']] ?? $t['priority']) ?></span></td>
      <td><?= due_badge($t['due_date'], $done) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
