<?php if (!defined('APP_ROOT')) exit;
$mine = isset($_GET['mine']);
$ym = preg_match('/^\d{4}-\d{2}$/', (string)($_GET['m'] ?? '')) ? $_GET['m'] : date('Y-m');
$first = $ym . '-01';
$last  = date('Y-m-t', strtotime($first));

$uTask = $mine ? ' AND t.assignee_id = ' . (int)$ME['id'] : '';
$uDeal = $mine ? ' AND d.owner_id = ' . (int)$ME['id'] : '';

// All open deadlines (for the list)
$items = all("SELECT 'task' kind, t.id, t.title, t.due_date, t.priority, d.title deal_title, t.deal_id, u.name who
              FROM tasks t LEFT JOIN deals d ON d.id = t.deal_id LEFT JOIN users u ON u.id = t.assignee_id
              WHERE t.status <> 'done' AND t.due_date IS NOT NULL $uTask
              UNION ALL
              SELECT 'deal' kind, d.id, d.title, d.due_date, 'normal' priority, d.company deal_title, d.id deal_id, u.name who
              FROM deals d LEFT JOIN users u ON u.id = d.owner_id
              WHERE d.stage NOT IN ('won','lost') AND d.due_date IS NOT NULL $uDeal
              ORDER BY due_date");

$today = today();
$weekEnd = date('Y-m-d', strtotime('+7 days'));
$monthEnd = date('Y-m-d', strtotime('+30 days'));
$groups = [
    'overdue' => [t('Overdue'), []],
    'today'   => [t('Today'), []],
    'week'    => [t('Next 7 days'), []],
    'month'   => [t('Within 30 days'), []],
    'later'   => [t('Later'), []],
];
$byDay = [];
foreach ($items as $it) {
    $dd = $it['due_date'];
    $g = $dd < $today ? 'overdue' : ($dd === $today ? 'today' : ($dd <= $weekEnd ? 'week' : ($dd <= $monthEnd ? 'month' : 'later')));
    $groups[$g][1][] = $it;
    if ($dd >= $first && $dd <= $last) $byDay[$dd][] = $it;
}
$link = fn($it) => $it['kind'] === 'deal' ? url('deal', ['id' => $it['id']]) : url('task_edit', ['id' => $it['id']]);

// Calendar
$months = lmeta('months');               // 12 names, January first
$weekdays = lmeta('weekdays_short');     // 7 names, Monday first
$weekStart = (int)lmeta('week_start', 1); // 1 = Monday, 0 = Sunday
if ($weekStart === 0) array_unshift($weekdays, array_pop($weekdays));
$ts = strtotime($first);
$prev = date('Y-m', strtotime('-1 month', $ts));
$next = date('Y-m', strtotime('+1 month', $ts));
$startPad = $weekStart === 0 ? (int)date('w', $ts) : (int)date('N', $ts) - 1;
$days = (int)date('t', $ts);
$mineQ = $mine ? ['mine' => 1] : [];
?>
<div class="page-head">
  <h1><?= e(t('Deadlines')) ?></h1>
  <div class="quick-filters">
    <a href="<?= url('deadlines', ['m' => $ym]) ?>" class="<?= !$mine ? 'on' : '' ?>"><?= e(t('Everyone')) ?></a>
    <a href="<?= url('deadlines', ['m' => $ym, 'mine' => 1]) ?>" class="<?= $mine ? 'on' : '' ?>"><?= e(t('Only mine')) ?></a>
  </div>
</div>

<div class="grid2 wide-left">
  <section class="card">
    <div class="cal-head">
      <a class="btn ghost" href="<?= url('deadlines', ['m' => $prev] + $mineQ) ?>" aria-label="<?= e(t('Previous month')) ?>">‹</a>
      <h2><?= e($months[(int)date('n', $ts) - 1]) ?> <?= date('Y', $ts) ?></h2>
      <a class="btn ghost" href="<?= url('deadlines', ['m' => $next] + $mineQ) ?>" aria-label="<?= e(t('Next month')) ?>">›</a>
    </div>
    <div class="calendar">
      <?php foreach ($weekdays as $wd): ?><div class="wd"><?= e($wd) ?></div><?php endforeach; ?>
      <?php for ($i = 0; $i < $startPad; $i++): ?><div class="day empty"></div><?php endfor; ?>
      <?php for ($dnum = 1; $dnum <= $days; $dnum++):
        $date = sprintf('%s-%02d', $ym, $dnum);
        $cls = $date === $today ? 'today' : ($date < $today ? 'past' : ''); ?>
        <div class="day <?= $cls ?>">
          <div class="dnum"><?= $dnum ?></div>
          <?php foreach ($byDay[$date] ?? [] as $it): ?>
            <a class="ev <?= $it['kind'] ?> <?= $date < $today ? 'late' : '' ?>" href="<?= $link($it) ?>" title="<?= e($it['title'] . ($it['who'] ? ' – ' . $it['who'] : '')) ?>"><?= e($it['title']) ?></a>
          <?php endforeach; ?>
        </div>
      <?php endfor; ?>
    </div>
    <p class="legend small muted"><span class="ev deal"><?= e(t('Deal')) ?></span> <span class="ev task"><?= e(t('Task')) ?></span> <span class="ev late"><?= e(t('Overdue')) ?></span></p>
  </section>

  <section class="card">
    <h2><?= e(t('Upcoming')) ?></h2>
    <?php $any = false; foreach ($groups as $g => [$label, $list]): if (!$list) continue; $any = true; ?>
      <h3 class="<?= $g === 'overdue' ? 'red-text' : '' ?>"><?= e($label) ?> <span class="muted">(<?= count($list) ?>)</span></h3>
      <ul class="list compact">
        <?php foreach ($list as $it): ?>
          <li>
            <span class="tag"><?= e($it['kind'] === 'deal' ? t('Deal') : t('Task')) ?></span>
            <a href="<?= $link($it) ?>"><?= e($it['title']) ?></a>
            <?php if ($it['kind'] === 'task' && $it['deal_title']): ?><span class="muted small">· <?= e($it['deal_title']) ?></span><?php endif; ?>
            <span class="right"><?= due_badge($it['due_date']) ?></span>
            <div class="muted small"><?= e($it['who'] ?? t('unassigned')) ?></div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
    <?php if (!$any): ?><p class="muted"><?= e(t('No open deadlines.')) ?></p><?php endif; ?>
  </section>
</div>
