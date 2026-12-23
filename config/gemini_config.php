<?php
// Cấu hình AI thật cho Trợ lý Bếp Trưởng 9MEAL9LIFE
// Tự động nạp biến môi trường từ hệ thống hoặc file .env nội bộ (đã chặn truy cập HTTP qua .htaccess)
$localEnvFile = __DIR__ . '/../.env';
$localEnvVars = [];
if (is_file($localEnvFile) && is_readable($localEnvFile)) {
    foreach (file($localEnvFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $localEnvVars[trim($k)] = trim($v, " \t\n\r\"'");
    }
}

if (!defined('GROQ_API_KEY')) {
    $groqKey = trim((string)(getenv('GROQ_API_KEY') ?: ($localEnvVars['GROQ_API_KEY'] ?? '')));
    define('GROQ_API_KEY', $groqKey);
}

if (!defined('GEMINI_API_KEY')) {
    $geminiKey = trim((string)(getenv('GEMINI_API_KEY') ?: ($localEnvVars['GEMINI_API_KEY'] ?? '')));
    define('GEMINI_API_KEY', $geminiKey);
}
