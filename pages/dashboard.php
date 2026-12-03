<?php if (!defined('APP_ROOT')) exit;
$today = today();
$week  = date('Y-m-d', strtotime('+7 days'));
$monthStart = date('Y-m-01');

$openDeals   = one("SELECT COUNT(*) c, COALESCE(SUM(value),0) s FROM deals WHERE stage NOT IN ('won','lost')");
$wonMonth    = one("SELECT COUNT(*) c, COALESCE(SUM(value),0) s FROM deals WHERE stage = 'won' AND closed_at >= ?", [$monthStart]);
$openTasks   = (int)val("SELECT COUNT(*) FROM tasks WHERE status <> 'done'");
$overdue     = (int)val("SELECT COUNT(*) FROM tasks WHERE status <> 'done' AND due_date < ?", [$today]);

$pipeline = [];
foreach (stages() as $k => $label) $pipeline[$k] = ['c' => 0, 's' => 0];
foreach (all("SELECT stage, COUNT(*) c, COALESCE(SUM(value),0) s FROM deals GROUP BY stage") as $r) {
    if (isset($pipeline[$r['stage']])) $pipeline[$r['stage']] = $r;
}
$maxStage = max(1, ...array_map(fn($r) => (float)$r['s'], array_values($pipeline)));

$myTasks = all("SELECT t.*, d.title deal_title FROM tasks t LEFT JOIN deals d ON d.id = t.deal_id
                WHERE t.assignee_id = ? AND t.status <> 'done'
                ORDER BY CASE WHEN t.due_date IS NULL THEN 1 ELSE 0 END, t.due_date, t.id LIMIT 10", [$ME['id']]);

$upcoming = all("SELECT 'task' kind, t.id, t.title, t.due_date, t.deal_id, u.name who FROM tasks t LEFT JOIN users u ON u.id = t.assignee_id
                 WHERE t.status <> 'done' AND t.due_date IS NOT NULL AND t.due_date <= ?
                 UNION ALL
                 SELECT 'deal' kind, d.id, d.title, d.due_date, d.id deal_id, u.name who FROM deals d LEFT JOIN users u ON u.id = d.owner_id
                 WHERE d.stage NOT IN ('won','lost') AND d.due_date IS NOT NULL AND d.due_date <= ?
                 ORDER BY due_date LIMIT 12", [$week, $week]);

$activity = all("SELECT a.*, u.name uname, d.title deal_title FROM activity a
                 LEFT JOIN users u ON u.id = a.user_id LEFT JOIN deals d ON d.id = a.deal_id
                 ORDER BY a.id DESC LIMIT 12");

$actionLabels = [
    'deal_created'  => t('created deal'),
    'deal_updated'  => t('edited deal'),
    'deal_stage'    => t('changed the stage of'),
    'deal_deleted'  => t('deleted deal'),
    'task_created'  => t('added task'),
    'task_done'     => t('completed task'),
    'task_updated'  => t('edited task'),
    'note_added'    => t('added a note to'),
    'file_uploaded' => t('uploaded a file to'),
];
$firstName = explode(' ', trim($ME['name']))[0];
?>
<h1><?= e(t('Hello, %s', $firstName)) ?></h1>

<div class="cards">
  <a class="card stat" href="<?= url('deals', ['status' => 'open']) ?>">
    <div class="big"><?= (int)$openDeals['c'] ?></div><div class="lbl"><?= e(t('Active deals')) ?></div>
    <div class="sub"><?= money($openDeals['s']) ?></div>
  </a>
  <a class="card stat" href="<?= url('deals', ['stage' => 'won']) ?>">
    <div class="big"><?= (int)$wonMonth['c'] ?></div><div class="lbl"><?= e(t('Won this month')) ?></div>
    <div class="sub"><?= money($wonMonth['s']) ?></div>
  </a>
  <a class="card stat" href="<?= url('tasks') ?>">
    <div class="big"><?= $openTasks ?></div><div class="lbl"><?= e(t('Open tasks')) ?></div>
  </a>
  <a class="card stat <?= $overdue ? 'danger' : '' ?>" href="<?= url('tasks', ['when' => 'overdue']) ?>">
    <div class="big"><?= $overdue ?></div><div class="lbl"><?= e(t('Overdue tasks')) ?></div>
  </a>
</div>

<div class="grid2">
  <section class="card">
    <h2><?= e(t('Pipeline by stage')) ?></h2>
    <div class="pipeline">
      <?php foreach ($pipeline as $k => $r): ?>
        <a class="pl-row" href="<?= url('deals', ['stage' => $k]) ?>">
          <span class="pl-lbl"><span class="stage s-<?= e($k) ?>"><?= e(stage_label($k)) ?></span></span>
          <span class="pl-bar"><span style="width:<?= round((float)$r['s'] / $maxStage * 100) ?>%"></span></span>
          <span class="pl-val"><?= (int)$r['c'] ?> · <?= money($r['s']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="card">
    <h2><?= e(t('Due within 7 days')) ?> <a class="more" href="<?= url('deadlines') ?>"><?= e(t('all →')) ?></a></h2>
    <?php if (!$upcoming): ?><p class="muted"><?= e(t('No upcoming deadlines.')) ?></p><?php else: ?>
    <ul class="list">
      <?php foreach ($upcoming as $r): ?>
        <li>
          <?= due_badge($r['due_date']) ?>
          <span class="tag"><?= e($r['kind'] === 'deal' ? t('Deal') : t('Task')) ?></span>
          <a href="<?= $r['kind'] === 'deal' ? url('deal', ['id' => $r['id']]) : url('task_edit', ['id' => $r['id']]) ?>"><?= e($r['title']) ?></a>
          <span class="muted"><?= e($r['who'] ?? '') ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>

  <section class="card">
    <h2><?= e(t('My tasks')) ?> <a class="more" href="<?= url('tasks', ['assignee' => $ME['id']]) ?>"><?= e(t('all →')) ?></a></h2>
    <?php if (!$myTasks): ?><p class="muted"><?= e(t('You have no open tasks.')) ?> 🎉</p><?php else: ?>
    <ul class="list">
      <?php foreach ($myTasks as $t): ?>
        <li>
          <form method="post" action="<?= url('tasks') ?>" class="inline">
            <?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $t['id'] ?>">
            <input type="hidden" name="back" value="dashboard">
            <button class="check" title="<?= e(t('Mark as done')) ?>"></button>
          </form>
          <a href="<?= url('task_edit', ['id' => $t['id']]) ?>"><?= e($t['title']) ?></a>
          <?php if ($t['deal_title']): ?><span class="muted">· <?= e($t['deal_title']) ?></span><?php endif; ?>
          <span class="right"><?= due_badge($t['due_date']) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>

  <section class="card">
    <h2><?= e(t('Recent activity')) ?></h2>
    <?php if (!$activity): ?><p class="muted"><?= e(t('No activity yet.')) ?></p><?php else: ?>
    <ul class="list compact">
      <?php foreach ($activity as $a): ?>
        <li>
          <span class="muted small"><?= fdatetime($a['created_at']) ?></span>
          <strong><?= e($a['uname'] ?? '—') ?></strong> <?= e($actionLabels[$a['action']] ?? $a['action']) ?>
          <?php if ($a['deal_id'] && $a['deal_title']): ?>
            <a href="<?= url('deal', ['id' => $a['deal_id']]) ?>"><?= e($a['deal_title']) ?></a>
          <?php endif; ?>
          <?php
            $det = $a['details'];
            // Stage changes are stored as "old>new" keys, so they show in the reader's language
            if ($a['action'] === 'deal_stage' && preg_match('/^([\w-]+)>([\w-]+)$/', $det, $mm)) $det = stage_label($mm[1]) . ' → ' . stage_label($mm[2]);
          ?>
          <?php if ($det): ?><span class="muted">— <?= e($det) ?></span><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>
</div>
