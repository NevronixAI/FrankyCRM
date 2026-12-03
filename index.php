<?php
require __DIR__ . '/inc/bootstrap.php';
$ME = require_login();

$pages = [
    'dashboard' => t('Dashboard'),
    'deals'     => t('Deals'),
    'deal'      => t('Deal'),
    'deal_edit' => t('Deal'),
    'tasks'     => t('Tasks'),
    'task_edit' => t('Task'),
    'deadlines' => t('Deadlines'),
    'users'     => t('Users'),
    'profile'   => t('Profile'),
];
$p = $_GET['p'] ?? 'dashboard';
if (!is_string($p) || !isset($pages[$p])) $p = 'dashboard';

if ($_SERVER['REQUEST_METHOD'] === 'POST') csrf_check();

// Pages may redirect before producing output, so buffer them
ob_start();
require APP_ROOT . "/pages/$p.php";
$content = ob_get_clean();
$title = $pageTitle ?? $pages[$p];

$nav = [
    'dashboard' => [t('Dashboard'), '◧'],
    'deals'     => [t('Deals'), '◆'],
    'tasks'     => [t('Tasks'), '✓'],
    'deadlines' => [t('Deadlines'), '◷'],
];
if (is_admin()) $nav['users'] = [t('Users'), '☺'];
$active = ['deal' => 'deals', 'deal_edit' => 'deals', 'task_edit' => 'tasks'][$p] ?? $p;
$myOverdue = (int)val("SELECT COUNT(*) FROM tasks WHERE assignee_id = ? AND status <> 'done' AND due_date < ?", [$ME['id'], today()]);
?>
<!doctype html>
<html lang="<?= e(lang()) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> – <?= e($CFG['app_name']) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <button class="menu-btn" onclick="document.body.classList.toggle('nav-open')" aria-label="<?= e(t('Menu')) ?>">☰</button>
  <a class="brand" href="<?= url('dashboard') ?>"><?= e($CFG['app_name']) ?></a>
  <form class="search" method="get" action="index.php">
    <input type="hidden" name="p" value="deals">
    <input type="search" name="q" placeholder="<?= e(t('Search deals, companies, contacts…')) ?>" value="<?= e($_GET['q'] ?? '') ?>">
  </form>
  <div class="user">
    <?php if (count(available_langs()) > 1): ?>
      <form method="get" class="inline lang-form">
        <?php foreach ($_GET as $k => $v): if ($k === 'lang' || !is_string($v)) continue; ?>
          <input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>">
        <?php endforeach; ?>
        <?= lang_switcher('lang', null, 'onchange="this.form.submit()"') ?>
      </form>
    <?php endif; ?>
    <a class="desktop-only" href="<?= url('profile') ?>"><?= e($ME['name']) ?></a>
    <form method="post" action="logout.php" class="inline"><?= csrf_field() ?><button class="link"><?= e(t('Log out')) ?></button></form>
  </div>
</header>
<nav class="sidebar">
  <?php foreach ($nav as $k => [$label, $ico]): ?>
    <a href="<?= url($k) ?>" class="<?= $active === $k ? 'active' : '' ?>">
      <span class="ico"><?= $ico ?></span><?= e($label) ?>
      <?php if ($k === 'tasks' && $myOverdue): ?><span class="pill red" title="<?= e(t('Overdue')) ?>"><?= $myOverdue ?></span><?php endif; ?>
    </a>
  <?php endforeach; ?>
  <div class="sidebar-actions">
    <a class="btn block" href="<?= url('deal_edit') ?>">+ <?= e(t('New deal')) ?></a>
    <a class="btn block ghost" href="<?= url('task_edit') ?>">+ <?= e(t('New task')) ?></a>
    <a class="mobile-only" href="<?= url('profile') ?>">👤 <?= e($ME['name']) ?></a>
    <div class="version muted small">FrankyCRM <?= FRANKYCRM_VERSION ?></div>
  </div>
</nav>
<main class="content">
  <?php foreach (flash() as [$t, $m]): ?><div class="flash <?= e($t) ?>"><?= e($m) ?></div><?php endforeach; ?>
  <?= $content ?>
</main>
<script src="assets/app.js"></script>
</body>
</html>
