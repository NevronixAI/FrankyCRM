<?php
require __DIR__ . '/inc/bootstrap.php';
require_login();

$f = one('SELECT * FROM files WHERE id = ?', [(int)($_GET['id'] ?? 0)]);
$path = $f ? UPLOAD_DIR . '/' . basename($f['stored_name']) : '';
if (!$f || !is_file($path)) {
    http_response_code(404);
    exit(e(t('File not found.')));
}

$name = $f['original_name'];
$ascii = preg_replace('/[^A-Za-z0-9._-]/', '_', $name);
$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
// Only safe types are shown inline in the browser; everything else is downloaded
$inline = in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp'], true) && !isset($_GET['dl']);
$mimeMap = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp'];

while (ob_get_level()) ob_end_clean();
header('Content-Type: ' . ($inline ? $mimeMap[$ext] : 'application/octet-stream'));
header('Content-Length: ' . filesize($path));
header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . $ascii . '"; filename*=UTF-8\'\'' . rawurlencode($name));
header('Cache-Control: private, max-age=0');
readfile($path);
