<?php
// Bộ định tuyến cho máy chủ PHP tích hợp: chỉ phục vụ tệp tĩnh trong /assets.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (str_starts_with($path, '/assets/') && !str_contains($path, '..') && !preg_match('/\.(php|phtml|phar|htaccess)$/i', $path) && is_file(__DIR__ . $path)) {
    return false;
}
if ($path !== '/' && $path !== '/index.php') { http_response_code(404); $_GET = ['p' => '404']; }
require __DIR__ . '/index.php';
