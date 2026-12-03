<?php if (!defined('APP_ROOT')) exit;
$STAGES = stages();
$view   = ($_GET['view'] ?? 'list') === 'board' ? 'board' : 'list';
$qstr   = trim((string)($_GET['q'] ?? ''));
$stage  = (string)($_GET['stage'] ?? '');
$owner  = (string)($_GET['owner'] ?? '');
$status = (string)($_GET['status'] ?? ($stage === '' && $qstr === '' ? 'open' : 'all'));
$sort   = (string)($_GET['sort'] ?? 'updated');

$where = [];
$par = [];
if ($qstr !== '') {
    $where[] = '(d.title LIKE ? OR d.company LIKE ? OR d.contact_name LIKE ? OR d.contact_email LIKE ? OR d.contact_phone LIKE ?)';
    $like = '%' . $qstr . '%';
    array_push($par, $like, $like, $like, $like, $like);
}
if ($stage !== '' && isset($STAGES[$stage])) { $where[] = 'd.stage = ?'; $par[] = $stage; }
if ($owner !== '') { $where[] = 'd.owner_id = ?'; $par[] = (int)$owner; }
if ($status === 'open')   $where[] = "d.stage NOT IN ('won','lost')";
if ($status === 'closed') $where[] = "d.stage IN ('won','lost')";

$orders = [
    'updated' => 'd.updated_at DESC',
    'due'     => 'CASE WHEN d.due_date IS NULL THEN 1 ELSE 0 END, d.due_date',
    'value'   => 'd.value DESC',
    'title'   => 'd.title',
];
$order = $orders[$sort] ?? $orders['updated'];

$sql = "SELECT d.*, u.name owner_name,
          (SELECT COUNT(*) FROM tasks t WHERE t.deal_id = d.id AND t.status <> 'done') open_tasks
        FROM deals d LEFT JOIN users u ON u.id = d.owner_id"
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . " ORDER BY $order LIMIT 500";
$deals = all($sql, $par);
$total = array_sum(array_map(fn($d) => (float)$d['value'], $deals));
$keep = array_filter(['q' => $qstr, 'stage' => $stage, 'owner' => $owner, 'status' => $status, 'sort' => $sort], fn($v) => $v !== '');
?>
<div class="page-head">
  <h1><?= e(t('Deals')) ?></h1>
  <div class="actions">
    <a class="btn ghost <?= $view === 'list' ? 'on' : '' ?>" href="<?= url('deals', ['view' => 'list'] + $keep) ?>"><?= e(t('List')) ?></a>
    <a class="btn ghost <?= $view === 'board' ? 'on' : '' ?>" href="<?= url('deals', ['view' => 'board'] + $keep) ?>"><?= e(t('Board')) ?></a>
    <a class="btn" href="<?= url('deal_edit') ?>">+ <?= e(t('New deal')) ?></a>
  </div>
</div>

<form class="filters" method="get">
  <input type="hidden" name="p" value="deals"><input type="hidden" name="view" value="<?= $view ?>">
  <input type="search" name="q" value="<?= e($qstr) ?>" placeholder="<?= e(t('Search…')) ?>">
  <select name="status"><?= options(['open' => t('Active'), 'closed' => t('Closed'), 'all' => t('All')], $status) ?></select>
  <select name="stage"><option value=""><?= e(t('All stages')) ?></option><?= options($STAGES, $stage) ?></select>
  <select name="owner"><option value=""><?= e(t('All owners')) ?></option><?= user_options($owner === '' ? null : (int)$owner, false) ?></select>
  <select name="sort"><?= options(['updated' => t('Recently updated'), 'due' => t('By deadline'), 'value' => t('By value'), 'title' => t('By name')], $sort) ?></select>
  <button class="btn ghost"><?= e(t('Filter')) ?></button>
</form>

<p class="muted"><?= e(t('Deals: %d', count($deals))) ?> · <?= e(t('total')) ?> <?= money($total) ?></p>

<?php if ($view === 'board'): ?>
  <div class="board">
    <?php foreach ($STAGES as $k => $label):
      $col = array_filter($deals, fn($d) => $d['stage'] === $k);
      if (($status === 'open' && is_closed_stage($k)) || ($status === 'closed' && !is_closed_stage($k))) continue; ?>
      <div class="col">
        <div class="col-head"><span class="stage s-<?= e($k) ?>"><?= e($label) ?></span>
          <span class="muted small"><?= count($col) ?> · <?= money(array_sum(array_column($col, 'value'))) ?></span></div>
        <?php foreach ($col as $d): ?>
          <a class="deal-card" href="<?= url('deal', ['id' => $d['id']]) ?>">
            <strong><?= e($d['title']) ?></strong>
            <?php if ($d['company']): ?><div class="muted small"><?= e($d['company']) ?></div><?php endif; ?>
            <div class="row-between small"><span><?= money($d['value']) ?></span><?= due_badge($d['due_date'], is_closed_stage($d['stage'])) ?></div>
            <?php if ($d['owner_name']): ?><div class="muted small">👤 <?= e($d['owner_name']) ?></div><?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <?php if (!$deals): ?>
    <div class="card empty"><?= e(t('No deals match these filters.')) ?> <a href="<?= url('deal_edit') ?>"><?= e(t('Add a new one')) ?></a>.</div>
  <?php else: ?>
  <div class="table-wrap card">
  <table class="table">
    <thead><tr><th><?= e(t('Deal')) ?></th><th><?= e(t('Client')) ?></th><th><?= e(t('Stage')) ?></th><th class="num"><?= e(t('Value')) ?></th><th><?= e(t('Deadline')) ?></th><th><?= e(t('Owner')) ?></th><th class="num"><?= e(t('Tasks')) ?></th></tr></thead>
    <tbody>
    <?php foreach ($deals as $d): ?>
      <tr>
        <td><a href="<?= url('deal', ['id' => $d['id']]) ?>"><strong><?= e($d['title']) ?></strong></a></td>
        <td><?= e($d['company']) ?><?php if ($d['contact_name']): ?><div class="muted small"><?= e($d['contact_name']) ?></div><?php endif; ?></td>
        <td><span class="stage s-<?= e($d['stage']) ?>"><?= e(stage_label($d['stage'])) ?></span></td>
        <td class="num"><?= money($d['value']) ?></td>
        <td><?= due_badge($d['due_date'], is_closed_stage($d['stage'])) ?></td>
        <td><?= e($d['owner_name'] ?? '—') ?></td>
        <td class="num"><?= (int)$d['open_tasks'] ?: '' ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>
<?php endif; ?>
