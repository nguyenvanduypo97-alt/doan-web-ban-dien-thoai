<?php
// Điểm vào duy nhất của website: index.php?p=<trang>
require __DIR__ . '/app/core.php';

$PAGES = ['home', 'shop', 'product', 'stores', 'compare', 'login', 'register', 'cart', 'checkout', 'order', 'invoice', 'warranty', 'track', 'account', 'booking', 'kiosk', 'credits', '404'];
$ADMIN = ['dashboard', 'orders', 'checkin', 'products', 'product_edit', 'inventory', 'stores', 'vouchers', 'appointments', 'customers', 'reviews'];
$p = in('p', 'home');

function render(string $file): void {
    $title = 'PhoneStore'; $bare = false; $p = in('p', 'home');
    ob_start(); require $file; $content = ob_get_clean();
    require __DIR__ . '/app/layout.php';
}
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $p !== 'api') {
        check_csrf();
        require __DIR__ . '/app/actions.php';
        handle_action(in('action'));
    } elseif ($p === 'api') {
        require __DIR__ . '/app/api.php';
    } elseif ($p === 'admin') {
        need_staff();
        $a = in('a', 'dashboard');
        $adminPage = in_array($a, $ADMIN, true) ? $a : 'dashboard';
        ob_start(); $title = 'Quản trị'; require __DIR__ . "/app/admin/$adminPage.php"; $content = ob_get_clean();
        require __DIR__ . '/app/admin/layout.php';
    } else {
        if (!in_array($p, $PAGES, true)) $p = '404';
        if ($p === '404') http_response_code(404);
        render(__DIR__ . "/app/views/$p.php");
    }
} catch (UserError $e) {
    while (ob_get_level() > 0) ob_end_clean();
    if ($p === 'api') json_out(['error' => $e->getMessage()], 400);
    flash($e->getMessage(), 'err');
    $b = back_url(url());
    go($_SERVER['REQUEST_METHOD'] === 'POST' ? $b : ($b === here() ? url() : $b));
} catch (PDOException $e) {
    while (ob_get_level() > 0) ob_end_clean();
    error_log((string)$e); http_response_code(500);
    if ($p === 'api') json_out(['error' => 'Máy chủ dữ liệu đang gặp sự cố.'], 500);
    echo '<!doctype html><meta charset="utf-8"><title>Lỗi dữ liệu</title><body style="font:16px/1.6 system-ui;max-width:560px;margin:15vh auto;padding:0 20px"><h1>Chưa truy cập được dữ liệu</h1><p>Hãy kiểm tra MySQL đã bật chưa và thông tin trong <b>config.php</b>, rồi tải lại trang.</p>';
}
