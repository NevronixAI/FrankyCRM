<?php
/**
 * FrankyCRM – minimal i18n (gettext-style).
 *
 * Source strings in the code are in English: t('Deals').
 * Each lang/xx.php file returns ['meta' => [...], 'strings' => ['English' => 'Translation']].
 * A missing translation falls back to the English source string.
 */

const LANG_COOKIE = 'frankycrm_lang';

/** List of available languages: code => native name (read from lang/*.php). */
function available_langs(): array
{
    static $list = null;
    if ($list !== null) return $list;
    $list = [];
    foreach (glob(dirname(__DIR__) . '/lang/*.php') ?: [] as $f) {
        $code = basename($f, '.php');
        if (!preg_match('/^[a-z]{2}(_[A-Z]{2})?$/', $code)) continue;
        $data = require $f;
        $list[$code] = $data['meta']['name'] ?? $code;
    }
    ksort($list);
    return $list;
}

function lang_valid(?string $code): bool
{
    return $code !== null && isset(available_langs()[$code]);
}

/** Pick the language: explicit > user setting > cookie > browser > default. */
function lang_detect(?string $userLang = null, string $default = 'en'): string
{
    $cookie = $_COOKIE[LANG_COOKIE] ?? null;
    foreach ([$userLang, $cookie] as $c) {
        if (lang_valid($c)) return $c;
    }
    $accept = strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
    if (preg_match_all('/([a-z]{2})(?:-[a-z]{2})?(?:;q=([0-9.]+))?/', $accept, $m, PREG_SET_ORDER)) {
        usort($m, fn($a, $b) => ((float)($b[2] ?? 1) ?: 1) <=> ((float)($a[2] ?? 1) ?: 1));
        foreach ($m as $x) if (lang_valid($x[1])) return $x[1];
    }
    return lang_valid($default) ? $default : 'en';
}

function lang_set(string $code): void
{
    global $LANG, $L;
    if (!lang_valid($code)) $code = 'en';
    $LANG = $code;
    $L = require dirname(__DIR__) . "/lang/$code.php";
}

function lang_remember(string $code): void
{
    if (!lang_valid($code)) return;
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    setcookie(LANG_COOKIE, $code, ['expires' => time() + 31536000, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
    $_COOKIE[LANG_COOKIE] = $code;
}

function lang(): string
{
    return $GLOBALS['LANG'] ?? 'en';
}

/** Translate. Extra arguments are passed to sprintf: t('%d deals', 5). */
function t(string $s, ...$args): string
{
    $tr = $GLOBALS['L']['strings'][$s] ?? $s;
    if ($tr === '') $tr = $s;
    return $args ? vsprintf($tr, $args) : $tr;
}

/** Locale metadata (date formats, separators, month names…). */
function lmeta(string $key, $default = null)
{
    return $GLOBALS['L']['meta'][$key] ?? $default;
}

/** <select> with the available languages. */
function lang_switcher(string $name = 'lang', ?string $selected = null, string $attrs = ''): string
{
    $selected ??= lang();
    $h = '<select name="' . $name . '" ' . $attrs . ' aria-label="Language">';
    foreach (available_langs() as $code => $label) {
        $h .= '<option value="' . $code . '"' . ($code === $selected ? ' selected' : '') . '>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</option>';
    }
    return $h . '</select>';
}
