<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
define('UPLOAD_DIR', APP_ROOT . '/uploads');
define('FRANKYCRM_VERSION', '1.0.0');

require APP_ROOT . '/inc/i18n.php';

if (!is_file(APP_ROOT . '/config.php')) {
    header('Location: install.php');
    exit;
}
$CFG = require APP_ROOT . '/config.php';
date_default_timezone_set($CFG['timezone'] ?? 'UTC');

// --- Session ---
$secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $secure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_name('frankycrm');
session_start();

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

// --- Database ---
function db(): PDO
{
    static $pdo = null;
    global $CFG;
    if ($pdo) return $pdo;
    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    if (($CFG['db_driver'] ?? 'mysql') === 'sqlite') {
        $pdo = new PDO('sqlite:' . $CFG['sqlite_path'], null, null, $opts);
        $pdo->exec('PRAGMA foreign_keys = ON');
    } else {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $CFG['db_host'], $CFG['db_name']);
        $pdo = new PDO($dsn, $CFG['db_user'], $CFG['db_pass'], $opts);
    }
    return $pdo;
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}
function one(string $sql, array $params = []): ?array
{
    $r = q($sql, $params)->fetch();
    return $r === false ? null : $r;
}
function all(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}
function val(string $sql, array $params = [])
{
    $v = q($sql, $params)->fetchColumn();
    return $v === false ? null : $v;
}

// --- Helpers ---
function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
function url(string $page, array $params = []): string
{
    return 'index.php?' . http_build_query(['p' => $page] + $params);
}
function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}
function flash(?string $msg = null, string $type = 'ok')
{
    if ($msg !== null) {
        $_SESSION['flash'][] = [$type, $msg];
        return null;
    }
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}
function now(): string
{
    return date('Y-m-d H:i:s');
}
function today(): string
{
    return date('Y-m-d');
}
function post(string $k, $default = '')
{
    $v = $_POST[$k] ?? $default;
    return is_string($v) ? trim($v) : $v;
}
function nullable_date($v): ?string
{
    $v = trim((string)$v);
    if ($v === '') return null;
    $d = DateTime::createFromFormat('Y-m-d', $v);
    return $d && $d->format('Y-m-d') === $v ? $v : null;
}
function nullable_int($v): ?int
{
    return ($v === '' || $v === null) ? null : (int)$v;
}
function money($v): string
{
    global $CFG;
    $n = number_format((float)$v, 2, lmeta('decimal', '.'), lmeta('thousands', ','));
    $cur = e($CFG['currency'] ?? '');
    return lmeta('currency_before', false) ? "$cur $n" : "$n $cur";
}
function fdate(?string $d): string
{
    if (!$d) return '—';
    $t = strtotime($d);
    return $t ? date(lmeta('date', 'Y-m-d'), $t) : '—';
}
function fdatetime(?string $d): string
{
    if (!$d) return '—';
    $t = strtotime($d);
    return $t ? date(lmeta('datetime', 'Y-m-d H:i'), $t) : '—';
}
/** Deadline badge: overdue / today / soon */
function due_badge(?string $date, bool $done = false): string
{
    if (!$date) return '<span class="muted">—</span>';
    $txt = fdate($date);
    if ($done) return '<span class="muted">' . $txt . '</span>';
    $diff = (int)floor((strtotime($date) - strtotime(today())) / 86400);
    if ($diff < 0)  return '<span class="badge red" title="' . e(t('Overdue')) . '">' . $txt . '</span>';
    if ($diff === 0) return '<span class="badge orange">' . e(t('Today')) . '</span>';
    if ($diff <= 3) return '<span class="badge yellow">' . $txt . '</span>';
    return '<span>' . $txt . '</span>';
}

// Default labels of the built-in stages (translated via lang files)
const STAGE_LABELS = [
    'new' => 'New', 'contacted' => 'Contacted', 'proposal' => 'Proposal',
    'negotiation' => 'Negotiation', 'won' => 'Won', 'lost' => 'Lost',
];
const CLOSED_STAGES = ['won', 'lost'];

/** Stage key => translated label, in the order from config. */
function stages(): array
{
    global $CFG;
    $out = [];
    foreach ($CFG['stages'] ?? array_keys(STAGE_LABELS) as $k => $v) {
        // Supports both ['new', 'won', …] and ['new' => 'Custom label', …]
        $key = is_int($k) ? $v : $k;
        $label = is_int($k) ? (STAGE_LABELS[$key] ?? ucfirst($key)) : $v;
        $out[$key] = t($label);
    }
    return $out;
}
function stage_label(string $k): string
{
    return stages()[$k] ?? $k;
}
function is_closed_stage(string $k): bool
{
    return in_array($k, CLOSED_STAGES, true);
}
function human_size(int $b): string
{
    $u = ['B', 'KB', 'MB', 'GB'];
    $i = 0;
    $f = (float)$b;
    while ($f >= 1024 && $i < 3) { $f /= 1024; $i++; }
    return round($f, 1) . ' ' . $u[$i];
}

function priorities(): array
{
    return ['low' => t('Low'), 'normal' => t('Normal'), 'high' => t('High')];
}
function task_statuses(): array
{
    return ['open' => t('Open'), 'in_progress' => t('In progress'), 'done' => t('Done')];
}

/** onsubmit attribute that asks for confirmation with a translated message */
function confirm_attr(string $msg): string
{
    return 'onsubmit="return confirm(' . e(json_encode($msg, JSON_UNESCAPED_UNICODE)) . ')"';
}

// --- CSRF ---
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}
function csrf_check(): void
{
    $t = $_POST['_csrf'] ?? '';
    if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(400);
        exit(e(t('Invalid request (CSRF). Reload the page and try again.')));
    }
}

// --- Users ---
function current_user(): ?array
{
    static $u = false;
    if ($u !== false) return $u;
    $id = $_SESSION['uid'] ?? null;
    $u = $id ? one('SELECT * FROM users WHERE id = ? AND active = 1', [$id]) : null;
    return $u;
}
function require_login(): array
{
    $u = current_user();
    if (!$u) redirect('login.php');
    return $u;
}
function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}
function require_admin(): void
{
    if (!is_admin()) {
        http_response_code(403);
        exit(e(t('Access denied.')));
    }
}
function users_list(): array
{
    static $l = null;
    return $l ??= all('SELECT id, name FROM users WHERE active = 1 ORDER BY name');
}
function user_options(?int $selected, bool $allowEmpty = true): string
{
    $h = $allowEmpty ? '<option value="">' . e(t('— nobody —')) . '</option>' : '';
    foreach (users_list() as $u) {
        $h .= '<option value="' . $u['id'] . '"' . ((int)$selected === (int)$u['id'] ? ' selected' : '') . '>' . e($u['name']) . '</option>';
    }
    return $h;
}
function options(array $map, ?string $selected): string
{
    $h = '';
    foreach ($map as $k => $label) {
        $h .= '<option value="' . e($k) . '"' . ((string)$selected === (string)$k ? ' selected' : '') . '>' . e($label) . '</option>';
    }
    return $h;
}

// --- Activity log ---
function log_activity(string $action, ?int $dealId = null, string $details = ''): void
{
    q('INSERT INTO activity (user_id, deal_id, action, details, created_at) VALUES (?,?,?,?,?)',
        [current_user()['id'] ?? null, $dealId, $action, mb_substr($details, 0, 250), now()]);
}

// --- Language ---
// ?lang=xx switches the language (and saves it for logged-in users)
if (isset($_GET['lang']) && lang_valid($_GET['lang'])) {
    lang_remember($_GET['lang']);
    if (!empty($_SESSION['uid'])) {
        q('UPDATE users SET lang = ? WHERE id = ?', [$_GET['lang'], $_SESSION['uid']]);
    }
}
lang_set(lang_detect(current_user()['lang'] ?? null, $CFG['default_lang'] ?? 'en'));
