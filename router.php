<?php
// =============================================================================
// FILE: router.php - ULTRA-FAST HIGH-CONCURRENCY ROUTER FOR PHP BUILT-IN SERVER
// Phục vụ file tĩnh với Cache-Control & Content-Type tối ưu, triệt tiêu nghẽn I/O
// BẢO MẬT TUYỆT ĐỐI: Chặn rò rỉ file ẩn, file nhạy cảm và file ngoài whitelist
// =============================================================================

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = rawurldecode($uri);
$docRoot = realpath(__DIR__) ?: __DIR__;

// 1. KIỂM TRA BẢO MẬT ĐẦU VÀO & CHỐNG DIRECTORY TRAVERSAL
if (str_contains($uri, '..') || str_contains($uri, '\\')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo "403 Forbidden: Invalid URI path.";
    exit;
}

// 2. CHẶN TRUY CẬP FILE/THƯ MỤC ẨN (bắt đầu bằng dấu chấm, ví dụ /.env, /.git, /.schema_migrated*)
$pathSegments = explode('/', trim($uri, '/'));
foreach ($pathSegments as $segment) {
    if ($segment !== '' && str_starts_with($segment, '.')) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo "403 Forbidden: Access to hidden files is denied.";
        exit;
    }
}

// 2b. CHẶN TRUY CẬP TRỰC TIẾP CÁC THƯ MỤC NỘI BỘ (ĐỒNG BỘ VỚI .htaccess)
$blockedDirs = ['csdl', 'config', 'includes', 'views', 'server_ai', 'migrations'];
$firstSegment = strtolower((string)($pathSegments[0] ?? ''));
if ($firstSegment !== '' && in_array($firstSegment, $blockedDirs, true)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo "403 Forbidden: Direct access to internal directory is denied.";
    exit;
}

// 3. CHẶN TRUY CẬP PHẦN MỞ RỘNG NHẠY CẢM (.sql, .env, .md, .json, .lock, .yml, .yaml, .git, .bak, .log, v.v.)
$sensitiveExtensions = [
    'sql', 'env', 'md', 'json', 'lock', 'yml', 'yaml', 'git', 'bak', 'log',
    'ini', 'sh', 'bat', 'conf', 'config', 'dist', 'example'
];
$ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));
if (in_array($ext, $sensitiveExtensions, true)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo "403 Forbidden: Access to sensitive file type is denied.";
    exit;
}

$filePath = $docRoot . $uri;

// 4. NẾU URI LÀ FILE PHP (.php), KIỂM TRA FILE TỒN TẠI VÀ AN TOÀN ĐỂ PHP SAPI TỰ THỰC THI
if ($ext === 'php') {
    if (file_exists($filePath) && !is_dir($filePath)) {
        return false; // Trả về false để PHP built-in server tự parse & execute
    }
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo "404 Not Found: " . htmlspecialchars($uri, ENT_QUOTES, 'UTF-8');
    exit;
}

// 5. WHITELIST MIME TYPES CHO PHỤC VỤ FILE TĨNH AN TOÀN
$mimeTypes = [
    'webp'  => 'image/webp',
    'jpg'   => 'image/jpeg',
    'jpeg'  => 'image/jpeg',
    'png'   => 'image/png',
    'gif'   => 'image/gif',
    'svg'   => 'image/svg+xml',
    'ico'   => 'image/x-icon',
    'css'   => 'text/css; charset=utf-8',
    'js'    => 'application/javascript; charset=utf-8',
    'woff'  => 'font/woff',
    'woff2' => 'font/woff2',
    'ttf'   => 'font/ttf',
    'eot'   => 'application/vnd.ms-fontobject',
];

// Phục vụ tài nguyên file tĩnh hợp lệ
if ($uri !== '/' && file_exists($filePath) && !is_dir($filePath)) {
    if (isset($mimeTypes[$ext])) {
        $mtime = filemtime($filePath);
        $etag = sprintf('"%x-%x"', $mtime, filesize($filePath));

        // Hỗ trợ HTTP 304 Not Modified (linh hoạt với cả quoted và unquoted ETag)
        $clientEtag = trim($_SERVER['HTTP_IF_NONE_MATCH'] ?? '');
        $cleanClientEtag = trim($clientEtag, " \t\n\r\0\x0B\"'");
        $cleanServerEtag = trim($etag, "\"");
        $etagMatched = ($clientEtag !== '' && ($clientEtag === $etag || $cleanClientEtag === $cleanServerEtag || str_contains($clientEtag, $cleanServerEtag)));

        $clientModified = isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) ? strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE']) : false;
        $timeMatched = ($clientModified !== false && $clientModified >= $mtime);

        if ($etagMatched || $timeMatched) {
            http_response_code(304);
            header('ETag: ' . $etag);
            header('Cache-Control: public, max-age=86400, immutable');
            exit;
        }

        header('Content-Type: ' . $mimeTypes[$ext]);
        header('Cache-Control: public, max-age=86400, immutable');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
        header('ETag: ' . $etag);
        header('Content-Length: ' . filesize($filePath));

        // Đọc stream file nhanh
        readfile($filePath);
        exit;
    }

    // Nếu file tồn tại trên đĩa nhưng KHÔNG phải PHP và KHÔNG nằm trong whitelist $mimeTypes: CHẶN TUYỆT ĐỐI
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo "403 Forbidden: Direct access to this file type is denied.";
    exit;
}

// 6. CHUYỂN TIẾP REQUEST PHP (ROUTING ỨNG DỤNG)
// Trang chủ
if ($uri === '/' || $uri === '') {
    require $docRoot . '/index.php';
    exit;
}

// Route không có đuôi .php (ví dụ /products -> products.php)
if (file_exists($filePath . '.php') && !is_dir($filePath . '.php')) {
    require $filePath . '.php';
    exit;
}

// Thư mục có index.php bên trong
if (is_dir($filePath) && file_exists($filePath . '/index.php')) {
    require $filePath . '/index.php';
    exit;
}

// 404 Fallback
http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo "404 Not Found: " . htmlspecialchars($uri, ENT_QUOTES, 'UTF-8');
exit;

