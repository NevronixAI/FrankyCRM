<?php
/**
 * FrankyCRM – translation checker (CLI only).
 *
 *   php tools/i18n-check.php            # report missing / unused strings for every language
 *   php tools/i18n-check.php --strict   # exit with code 1 if anything is missing (for CI)
 *   php tools/i18n-check.php --stub xx  # print a PHP array with every string, to start a new language
 */
if (PHP_SAPI !== 'cli') exit;

$root = dirname(__DIR__);
$files = array_merge(glob("$root/*.php"), glob("$root/inc/*.php"), glob("$root/pages/*.php"));

// 1. Collect every literal passed as the first argument of t(...)
$used = [];
foreach ($files as $f) {
    $tokens = token_get_all(file_get_contents($f));
    $n = count($tokens);
    for ($i = 0; $i < $n; $i++) {
        $tk = $tokens[$i];
        if (!is_array($tk) || $tk[0] !== T_STRING || $tk[1] !== 't') continue;
        // previous significant token must not be -> / :: / function
        $j = $i - 1;
        while ($j >= 0 && is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) $j--;
        if ($j >= 0 && is_array($tokens[$j]) && in_array($tokens[$j][0], [T_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION], true)) continue;
        $k = $i + 1;
        while ($k < $n && is_array($tokens[$k]) && $tokens[$k][0] === T_WHITESPACE) $k++;
        if (($tokens[$k] ?? null) !== '(') continue;
        $k++;
        while ($k < $n && is_array($tokens[$k]) && $tokens[$k][0] === T_WHITESPACE) $k++;
        if (is_array($tokens[$k] ?? null) && $tokens[$k][0] === T_CONSTANT_ENCAPSED_STRING) {
            $used[eval('return ' . $tokens[$k][1] . ';')] = basename($f);
        }
    }
}
// 2. Strings translated dynamically (stage labels)
$boot = file_get_contents("$root/inc/bootstrap.php");
if (preg_match('/const STAGE_LABELS = \[(.*?)\];/s', $boot, $m)) {
    preg_match_all("/=>\s*'([^']+)'/", $m[1], $mm);
    foreach ($mm[1] as $s) $used[$s] = 'bootstrap.php (STAGE_LABELS)';
}
ksort($used);

if (($argv[1] ?? '') === '--stub') {
    echo "<?php\nreturn [\n    'meta' => [\n        'name' => '" . ($argv[2] ?? 'xx') . "',\n        // copy the other keys from lang/en.php\n    ],\n    'strings' => [\n";
    foreach ($used as $s => $_) echo '        ' . var_export($s, true) . " => '',\n";
    echo "    ],\n];\n";
    exit;
}

// 3. Compare with every language file (English is the source and needs no strings)
$missingTotal = 0;
foreach (glob("$root/lang/*.php") as $lf) {
    $code = basename($lf, '.php');
    if ($code === 'en') continue;
    $data = require $lf;
    $have = $data['strings'] ?? [];
    $missing = array_diff_key($used, array_filter($have, fn($v) => $v !== ''));
    $unused = array_diff_key($have, $used);
    // placeholders must match (%s, %d …)
    $bad = [];
    foreach ($have as $src => $tr) {
        if ($tr === '') continue;
        preg_match_all('/%[sd]/', $src, $a); preg_match_all('/%[sd]/', $tr, $b);
        if ($a[0] !== $b[0]) $bad[] = $src;
    }
    printf("[%s] %d strings used, %d missing, %d unused, %d placeholder mismatches\n", $code, count($used), count($missing), count($unused), count($bad));
    foreach ($missing as $s => $where) echo "  MISSING  " . var_export($s, true) . "  ($where)\n";
    foreach ($unused as $s => $_) echo "  UNUSED   " . var_export($s, true) . "\n";
    foreach ($bad as $s) echo "  PLACEHOLDER  " . var_export($s, true) . "\n";
    $missingTotal += count($missing) + count($bad);
}
if (in_array('--strict', $argv, true) && $missingTotal) exit(1);
