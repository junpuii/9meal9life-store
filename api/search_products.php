<?php
// =============================================================================
// FILE: api/search_products.php
// Lightweight JSON product index for DesignBookmark Command Palette (0ms client filter)
// =============================================================================
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=120');

require_once __DIR__ . '/../config/database.php';
session_write_close(); // GIẢI PHÓNG SESSION LOCK NGAY LẬP TỨC (0ms)

try {
    $stmt = $pdo->query("
        SELECT s.MaSP, s.TenSP, s.GiaBan, s.LoaiSP, COALESCE(d.TenDM, '') AS TenDM
        FROM sanpham s
        LEFT JOIN danhmuc d ON s.MaDM = d.MaDM
        ORDER BY s.LuotBan DESC, s.TenSP ASC
        LIMIT 300
    ");
    $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

    $items = [];
    foreach ($rows as $r) {
        $items[] = [
            'id'    => (string)$r['MaSP'],
            'name'  => (string)$r['TenSP'],
            'price' => (int)round((float)$r['GiaBan']),
            'type'  => (string)$r['LoaiSP'],
            'cat'   => (string)$r['TenDM'],
            'url'   => 'details.php?id=' . rawurlencode((string)$r['MaSP']),
        ];
    }

    echo json_encode(['ok' => true, 'items' => $items], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'items' => []], JSON_UNESCAPED_UNICODE);
}
