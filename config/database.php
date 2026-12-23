<?php
// =============================================================================
// 9MEAL9LIFE - HỆ THỐNG BÁN LẺ THỰC PHẨM TƯƠI & MÂM CƠM SƠ CHẾ SẴN
// "9 Phút Nấu Nhanh — Trọn Vị Cuộc Sống"
// =============================================================================

date_default_timezone_set('Asia/Ho_Chi_Minh');

if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), geolocation=()');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }

    if (!in_array('ob_gzhandler', ob_list_handlers(), true)) {
        if (extension_loaded('zlib') && !ini_get('zlib.output_compression')) {
            ob_start('ob_gzhandler');
        } elseif (!ob_get_level()) {
            ob_start();
        }
    }
}

function getNineMealEnv(string $key, string $default = ''): string {
    static $envCache = null;
    if ($envCache === null) {
        $envCache = [];
        $envFile = dirname(__DIR__) . '/.env';
        if (is_file($envFile) && is_readable($envFile)) {
            $lines = @file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }
                [$k, $v] = explode('=', $line, 2);
                $envCache[trim($k)] = trim($v, " \t\n\r\"'");
            }
        }
    }
    $sysVal = getenv($key);
    if ($sysVal !== false && $sysVal !== '') {
        return (string)$sysVal;
    }
    if (array_key_exists($key, $envCache) && $envCache[$key] !== '') {
        return $envCache[$key];
    }
    return $default;
}

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $secure,
    ]);
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

$db_host = getNineMealEnv('DB_HOST', '127.0.0.1');
$db_name = getNineMealEnv('DB_NAME', 'csdl_9meal9life'); // CSDL chính thức của đồ án 9MEAL9LIFE
$db_user = getNineMealEnv('DB_USER', 'root');
$db_pass = getNineMealEnv('DB_PASS', '');

try {
    // Kết nối CSDL chính thức đồ án 9MEAL9LIFE
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_STRINGIFY_FETCHES  => false,
    ]);
    $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("SET time_zone = '+07:00'");

    // Chạy nâng cấp schema 1 lần duy nhất (có file stamp, 0 DDL mỗi request thường)
    if (!file_exists(__DIR__ . '/.schema_migrated_v2026_perf') || !file_exists(__DIR__ . '/.schema_migrated_v2026_sec')) {
        require_once __DIR__ . '/schema_maintenance.php';
        runNineMealSchemaMaintenanceOnce($pdo);
    }
} catch (PDOException $e) {
    http_response_code(503);
    echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>Chưa kết nối CSDL 9MEAL9LIFE</title>'
       . '<style>body{font-family:Segoe UI,sans-serif;background:#F8FAFC;color:#1E293B;display:flex;min-height:100vh;align-items:center;justify-content:center;margin:0}'
       . '.box{max-width:620px;background:#fff;border:1px solid #E2E8F0;border-radius:18px;padding:32px;box-shadow:0 10px 30px rgba(0,0,0,.06)}'
       . 'h1{color:#880737;font-size:20px;margin:0 0 12px}code{background:#FAF0F4;padding:2px 6px;border-radius:6px;color:#880737}</style></head><body><div class="box">'
       . '<h1>9MEAL9LIFE — Hệ thống Cửa Hàng Thực Phẩm</h1>'
       . '<p>Chưa kết nối được cơ sở dữ liệu MySQL. Vui lòng bật XAMPP MySQL và kiểm tra lại cấu hình kết nối.</p>'
       . '</div></body></html>';
    exit;
}

// ---------- HỆ THỐNG TIỆN ÍCH CHUẨN ----------
function e($str): string {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}

function formatMoney($number): string {
    return number_format((float)$number, 0, ',', '.') . 'đ';
}

function redirect(string $url): void {
    if (!headers_sent()) {
        header('Location: ' . $url);
        exit;
    }
    echo '<script>window.location.href = ' . json_encode($url) . ';</script>';
    exit;
}

function getCurrentUser(): ?array {
    static $validatedUser = false;
    if ($validatedUser !== false) {
        return $validatedUser;
    }

    $user = null;
    if (!empty($_SESSION['user']) && is_array($_SESSION['user'])) {
        $user = $_SESSION['user'];
    } elseif (!empty($_SESSION['user_id'])) {
        $user = [
            'id'      => (int)$_SESSION['user_id'],
            'name'    => $_SESSION['user_name'] ?? 'Khách Hàng',
            'email'   => $_SESSION['user_email'] ?? '',
            'role'    => ($_SESSION['user_role'] ?? 'khachhang') === 'admin' ? 'admin' : 'customer',
            'sdt'     => $_SESSION['user_phone'] ?? '',
            'dia_chi' => $_SESSION['user_address'] ?? '',
            'pw_ver'  => (int)($_SESSION['user_pw_ver'] ?? 0),
        ];
    }

    if ($user !== null && !empty($user['id']) && isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
        try {
            $stmtVer = $GLOBALS['pdo']->prepare("SELECT VaiTro, PasswordVersion FROM khachhang WHERE MaKH = :id LIMIT 1");
            $stmtVer->execute([':id' => (int)$user['id']]);
            $rowVer = $stmtVer->fetch(PDO::FETCH_ASSOC);
            if (!$rowVer) {
                unset($_SESSION['user'], $_SESSION['user_id'], $_SESSION['user_role'], $_SESSION['user_pw_ver']);
                $validatedUser = null;
                return null;
            }
            $dbPwVer = (int)($rowVer['PasswordVersion'] ?? 1);
            $sessPwVer = (int)($user['pw_ver'] ?? 0);
            if ($sessPwVer > 0 && $sessPwVer !== $dbPwVer) {
                // Mật khẩu vừa được đổi ở thiết bị khác -> vô hiệu hóa phiên cũ ngay
                unset($_SESSION['user'], $_SESSION['user_id'], $_SESSION['user_role'], $_SESSION['user_pw_ver']);
                $validatedUser = null;
                return null;
            }
            if ($sessPwVer === 0) {
                $_SESSION['user']['pw_ver'] = $dbPwVer;
                $user['pw_ver'] = $dbPwVer;
            }
            // Đồng bộ vai trò trực tiếp từ CSDL (nếu bị thu hồi quyền admin sẽ có hiệu lực ngay)
            $liveRole = ($rowVer['VaiTro'] === 'admin') ? 'admin' : 'customer';
            if (($user['role'] ?? 'customer') !== $liveRole) {
                $user['role'] = $liveRole;
                $_SESSION['user']['role'] = $liveRole;
                $_SESSION['user_role'] = $rowVer['VaiTro'];
            }
        } catch (Throwable $e) {
            // Bỏ qua nếu bảng chưa hoàn tất migration
        }
    }

    $validatedUser = $user;
    return $validatedUser;
}

function isLoggedIn(): bool {
    return getCurrentUser() !== null;
}

function isAdmin(): bool {
    $u = getCurrentUser();
    return ($u !== null && isset($u['role']) && $u['role'] === 'admin');
}

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function csrfValid(?string $extraToken = null): bool {
    $token = $extraToken ?? ($_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return (!empty($token) && is_string($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token));
}

function getClientIp(): string {
    $ip = trim((string)($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'));
    return preg_replace('/[^0-9a-fA-F:.,]/', '', $ip) ?: '127.0.0.1';
}

function getNineMealAppSecret(): string {
    static $secret = null;
    if ($secret !== null) {
        return $secret;
    }
    $envSecret = getNineMealEnv('APP_SECRET', '');
    if ($envSecret !== '') {
        $secret = $envSecret;
        return $secret;
    }
    $secret = hash('sha256', __DIR__ . '|' . getNineMealEnv('SMTP_PASS', '9meal9life') . '|' . getNineMealEnv('DB_NAME', 'csdl_9meal9life'));
    return $secret;
}

function hashOtpCode(string $otpCode, string $context = ''): string {
    return hash_hmac('sha256', trim($otpCode) . '|' . $context, getNineMealAppSecret());
}

function verifyOtpHash(?string $storedHash, string $inputOtp, string $context = ''): bool {
    $storedHash = trim((string)$storedHash);
    $inputOtp = trim($inputOtp);
    if ($storedHash === '' || $inputOtp === '') {
        return false;
    }
    // Hỗ trợ chuẩn HMAC-SHA256 (64 hex chars) và tương thích ngược bản ghi OTP cũ (6 số)
    if (strlen($storedHash) === 64 && ctype_xdigit($storedHash)) {
        return hash_equals($storedHash, hashOtpCode($inputOtp, $context));
    }
    return hash_equals($storedHash, $inputOtp);
}

function checkRateLimit(string $scope, string $identifier, int $maxAttempts, int $windowSeconds, int &$retryAfter = 0): bool {
    $retryAfter = 0;
    $dir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '9meal9life_rl';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    $file = $dir . DIRECTORY_SEPARATOR . hash('sha256', $scope . '|' . strtolower(trim($identifier))) . '.json';
    if (!is_file($file)) {
        return true;
    }
    $now = time();
    $fp = @fopen($file, 'rb');
    if (!$fp) {
        return true;
    }
    @flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    @flock($fp, LOCK_UN);
    fclose($fp);

    $timestamps = json_decode((string)$raw, true);
    if (!is_array($timestamps)) {
        return true;
    }
    $valid = array_values(array_filter($timestamps, fn($t) => is_int($t) && ($now - $t) < $windowSeconds));
    if (count($valid) >= $maxAttempts) {
        $oldest = min($valid);
        $retryAfter = max(1, $windowSeconds - ($now - $oldest));
        return false;
    }
    return true;
}

function hitRateLimit(string $scope, string $identifier, int $windowSeconds): void {
    $dir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '9meal9life_rl';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    $file = $dir . DIRECTORY_SEPARATOR . hash('sha256', $scope . '|' . strtolower(trim($identifier))) . '.json';
    $now = time();
    $fp = @fopen($file, 'c+b');
    if (!$fp) {
        return;
    }
    if (@flock($fp, LOCK_EX)) {
        $raw = stream_get_contents($fp);
        $timestamps = json_decode((string)$raw, true);
        if (!is_array($timestamps)) {
            $timestamps = [];
        }
        $timestamps = array_values(array_filter($timestamps, fn($t) => is_int($t) && ($now - $t) < $windowSeconds));
        $timestamps[] = $now;
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode($timestamps));
        fflush($fp);
        @flock($fp, LOCK_UN);
    }
    fclose($fp);
}

function clearRateLimit(string $scope, string $identifier): void {
    $dir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '9meal9life_rl';
    $file = $dir . DIRECTORY_SEPARATOR . hash('sha256', $scope . '|' . strtolower(trim($identifier))) . '.json';
    if (is_file($file)) {
        @unlink($file);
    }
}

function validateStrongPassword(string $password, ?string &$errorReason = null, bool $isAdmin = false): bool {
    if (strlen($password) < 8) {
        $errorReason = 'Mật khẩu phải có tối thiểu 8 ký tự để đảm bảo an toàn.';
        return false;
    }
    if (strlen($password) > 128) {
        $errorReason = 'Mật khẩu không được vượt quá 128 ký tự.';
        return false;
    }
    if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errorReason = 'Mật khẩu phải bao gồm cả chữ cái và chữ số.';
        return false;
    }
    if ($isAdmin && (!preg_match('/[A-Z]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password))) {
        $errorReason = 'Mật khẩu Quản trị viên phải dài tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt.';
        return false;
    }
    return true;
}

function sanitizeCsvCell($value): string {
    $str = (string)($value ?? '');
    if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str)) {
        return "'" . $str;
    }
    return $str;
}

function getWeeklyMealCatalog(): array {
    return [
        'thứ hai' => [
            'day'     => 'Thứ Hai',
            'name'    => 'Bò Mỹ Xào Cần Tỏi & Canh Ngao',
            'price'   => 89000.0,
            'image'   => 'images/set_gaubo_xaocantoi_real.jpg',
            'masp'    => 'SET_GAUBO_XAOCANTOI',
            'portion' => '1 Mâm (2-3 Người)',
        ],
        'thứ ba' => [
            'day'     => 'Thứ Ba',
            'name'    => 'Ba Rọi Kho Tiêu & Rau Củ Luộc',
            'price'   => 79000.0,
            'image'   => 'images/baroi_khotieu.jpg',
            'masp'    => '9M_GD_BAROI',
            'portion' => '1 Mâm (2-3 Người)',
        ],
        'thứ tư' => [
            'day'     => 'Thứ Tư',
            'name'    => 'Cá Hồi Áp Chảo & Salad Ức Gà',
            'price'   => 119000.0,
            'image'   => 'images/set_cahoi_botonam_perfect.jpg',
            'masp'    => 'SET_CAHOI_BOTONAM',
            'portion' => '1 Mâm (2-3 Người)',
        ],
        'thứ năm' => [
            'day'     => 'Thứ Năm',
            'name'    => 'Sườn Non Xào Chua Ngọt & Canh Cải',
            'price'   => 85000.0,
            'image'   => 'images/suon_xaochuangot.jpg',
            'masp'    => '9M_GD_SUONXAO',
            'portion' => '1 Mâm (2-3 Người)',
        ],
        'thứ sáu' => [
            'day'     => 'Thứ Sáu',
            'name'    => 'Tôm Sú Rim & Canh Cua Mồng Tơi',
            'price'   => 95000.0,
            'image'   => 'images/tomrim_manngot.jpg',
            'masp'    => 'NL_TOM_SU',
            'portion' => '1 Mâm (2-3 Người)',
        ],
        'thứ bảy' => [
            'day'     => 'Thứ Bảy',
            'name'    => 'Set Lẩu Bò Mỹ Tomyum Mini 2 Người',
            'price'   => 129000.0,
            'image'   => 'images/9m_ln_lauthai.jpg',
            'masp'    => '9M_LN_LAUTHAI',
            'portion' => '1 Mâm (2-3 Người)',
        ],
        'chủ nhật' => [
            'day'     => 'Chủ Nhật',
            'name'    => 'Gà Hấp Lá Chanh & Canh Bóng',
            'price'   => 149000.0,
            'image'   => 'images/set_gata_lachanh_real.jpg',
            'masp'    => 'SET_GATA_HAPLACHANH',
            'portion' => '1 Mâm (2-3 Người)',
        ],
    ];
}

function isValidEmail(string $email): bool {
    $email = strtolower(trim($email));
    if (strlen($email) < 6 || strlen($email) > 100) {
        return false;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    // Bắt buộc định dạng tên_miền.tld với TLD ít nhất 2 chữ cái (ví dụ: .vn, .com, .edu.vn)
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)) {
        return false;
    }
    $parts = explode('@', $email);
    if (count($parts) !== 2) return false;
    $domain = $parts[1];
    if (strpos($domain, '..') !== false || substr($domain, 0, 1) === '.' || substr($domain, -1) === '.') {
        return false;
    }
    $disallowed = ['localhost', 'test', 'demo', 'example', 'fake', 'invalid', 'mailinator', 'tempmail', '10minutemail', 'guerrillamail', 'trashmail', 'yopmail'];
    $domainBase = explode('.', $domain)[0];
    if (in_array($domainBase, $disallowed, true)) {
        return false;
    }
    // Kiểm tra bản ghi DNS MX thời gian thực (Mail Exchange record) của tên miền
    if (function_exists('checkdnsrr')) {
        if (!@checkdnsrr($domain, 'MX') && !@checkdnsrr($domain, 'A')) {
            return false;
        }
    }
    return true;
}

function isValidPhone(string $phone): bool {
    $phone = trim($phone);
    // Bắt buộc đúng 10 chữ số di động thuộc các dải mạng thực tế tại Việt Nam 2026:
    // Viettel: 086, 096, 097, 098, 032-039
    // Mobifone: 089, 090, 093, 070, 076-079
    // Vinaphone: 088, 091, 094, 081-085
    // Vietnamobile: 092, 056, 058
    // Gmobile / Itelecom / Wintel: 099, 059, 087, 055
    if (!preg_match('/^(03[2-9]|05[25689]|07[06-9]|08[1-9]|09[0-9])[0-9]{7}$/', $phone)) {
        return false;
    }

    // Chặn số ảo / số rác: 6 chữ số cuối giống hệt nhau (ví dụ: 0981111111, 0900000000, 0355555555)
    $last6 = substr($phone, 4);
    if (preg_match('/^(\d)\1{5}$/', $last6)) {
        return false;
    }

    // Chặn các dãy phím rác phổ biến
    $disallowedSequences = ['0123456789', '0987654321', '0901234567', '0912345678', '0900000000'];
    if (in_array($phone, $disallowedSequences, true)) {
        return false;
    }

    return true;
}

function isValidCustomerRegistrationEmail(string $email, ?string &$errorReason = null): bool {
    $email = strtolower(trim($email));
    if (!isValidEmail($email)) {
        $errorReason = 'Địa chỉ Email không đúng định dạng chuẩn RFC.';
        return false;
    }

    $parts = explode('@', $email, 2);
    if (count($parts) !== 2) {
        $errorReason = 'Địa chỉ Email thiếu tên miền.';
        return false;
    }
    [$local, $domain] = $parts;

    // Chỉ chấp nhận domain @gmail.com cho khách hàng hoặc @9meal9life.vn cho ban quản trị
    if (!in_array($domain, ['gmail.com', '9meal9life.vn'], true)) {
        $errorReason = 'Hệ thống chỉ chấp nhận hộp thư Gmail chính thức (@gmail.com) để gửi mã OTP xác thực.';
        return false;
    }

    // Kiểm tra quy chuẩn hộp thư Google Gmail:
    if ($domain === 'gmail.com') {
        $len = strlen($local);
        if ($len < 6 || $len > 30) {
            $errorReason = 'Tên hộp thư Gmail phải có độ dài từ 6 đến 30 ký tự theo quy định của Google.';
            return false;
        }
        if (str_starts_with($local, '.') || str_ends_with($local, '.') || str_contains($local, '..')) {
            $errorReason = 'Tên hộp thư Gmail không được bắt đầu, kết thúc hoặc chứa 2 dấu chấm liên tiếp.';
            return false;
        }
        if (!preg_match('/^[a-z0-9.]+$/', $local)) {
            $errorReason = 'Tên hộp thư Gmail chỉ được gồm chữ cái, chữ số và dấu chấm (không chứa ký tự đặc biệt).';
            return false;
        }

        // Chặn các chuỗi rác / spam / giả mạo
        $junkPrefixes = ['test', 'fake', 'demo', 'sample', 'asdf', 'qwerty', '111111', '123456', 'abcdef', 'spam', 'trash', 'temp'];
        $cleanLocal = str_replace('.', '', $local);
        foreach ($junkPrefixes as $junk) {
            if ($cleanLocal === $junk || str_starts_with($cleanLocal, $junk . '_') || str_starts_with($cleanLocal, $junk . '.')) {
                $errorReason = 'Không chấp nhận email thử nghiệm hoặc email rác. Vui lòng dùng hộp thư Gmail cá nhân thật.';
                return false;
            }
        }
        if (preg_match('/^(\d)\1{5,}$/', $cleanLocal)) {
            $errorReason = 'Tên hộp thư không hợp lệ (chuỗi số lặp ảo). Vui lòng dùng Gmail cá nhân thật.';
            return false;
        }
    }

    // Kiểm tra máy chủ nhận thư thời gian thực
    if (function_exists('checkdnsrr') && !@checkdnsrr($domain, 'MX')) {
        $errorReason = "Máy chủ tiếp nhận email của tên miền {$domain} không hoạt động hoặc không tồn tại.";
        return false;
    }

    return true;
}

function detectLoginAccountType(string $input): string {
    $input = trim($input);
    if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
        return 'email';
    }
    if (preg_match('/^[0-9+\s().-]{8,15}$/', $input)) {
        return 'phone';
    }
    return 'invalid';
}

function isValidFullName(string $name): bool {
    $name = trim(preg_replace('/\s+/', ' ', $name));
    $len = mb_strlen($name, 'UTF-8');
    if ($len < 2 || $len > 50) {
        return false;
    }
    // Chỉ cho phép chữ cái tiếng Việt và khoảng trắng (Unicode \p{L})
    if (!preg_match('/^[\p{L} ]{2,50}$/u', $name)) {
        return false;
    }
    // Tối thiểu 2 từ (ví dụ: "Văn An")
    $words = explode(' ', $name);
    if (count($words) < 2) {
        return false;
    }
    // Chặn các từ khóa SQL, lệnh can thiệp dữ liệu
    $blocked = ['select', 'insert', 'update', 'delete', 'drop', 'where', 'union', 'exec', 'script', 'null'];
    foreach ($words as $w) {
        if (in_array(strtolower($w), $blocked, true)) {
            return false;
        }
    }
    return true;
}

function getPortionMultiplier(string $portion): float {
    return match ($portion) {
        '2 Người', '2' => 1.8,
        '3-4 Người', '4 Người', '4' => 2.8,
        'Gia đình 5-6 Người', '5-6 Người', '6 Người', '6' => 4.0,
        default => 1.0,
    };
}

function calculatePortionPrice(float $basePrice, string $portion): float {
    $mult = getPortionMultiplier($portion);
    return round($basePrice * $mult, -3); // Làm tròn đến nghìn đồng
}

function productImage(?string $path): string {
    if (empty($path)) {
        return 'images/hero_9meal9life.jpg';
    }
    // ƯU TIÊN WEBP THUMBNAIL TỐI ƯU (TIẾT KIỆM 96.3% BĂNG THÔNG)
    $filename = basename($path);
    $baseName = pathinfo($filename, PATHINFO_FILENAME);
    $thumbPath = 'images/thumbs/' . $baseName . '.webp';
    if (file_exists(__DIR__ . '/../' . $thumbPath)) {
        return $thumbPath;
    }
    if (file_exists(__DIR__ . '/../' . $path)) {
        return $path;
    }
    return 'images/hero_9meal9life.jpg';
}

function productAdminThumb(?string $path): string {
    if (empty($path)) {
        $fallbackSmall = 'images/thumbs_sm/hero_9meal9life.webp';
        return file_exists(__DIR__ . '/../' . $fallbackSmall) ? $fallbackSmall : 'images/hero_9meal9life.jpg';
    }
    $filename = basename($path);
    $baseName = pathinfo($filename, PATHINFO_FILENAME);
    $smallPath = 'images/thumbs_sm/' . $baseName . '.webp';
    if (file_exists(__DIR__ . '/../' . $smallPath)) {
        return $smallPath;
    }
    return productImage($path);
}

function getCartCount(): int {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0;
    }
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += (int)($item['qty'] ?? 1);
    }
    return $total;
}

function getCartTotal(): float {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0.0;
    }
    $total = 0.0;
    foreach ($_SESSION['cart'] as $item) {
        $total += (float)($item['price'] ?? 0) * (int)($item['qty'] ?? 1);
    }
    return $total;
}

function getWishlistCount(): int {
    if (!isset($_SESSION['wishlist']) || !is_array($_SESSION['wishlist'])) {
        return 0;
    }
    return count($_SESSION['wishlist']);
}

function isWishlisted(string $maSP): bool {
    if (!isset($_SESSION['wishlist']) || !is_array($_SESSION['wishlist'])) {
        return false;
    }
    return in_array($maSP, $_SESSION['wishlist'], true);
}


function getAllProductRatings(PDO $pdo): array {
    static $allRatingsCache = null;
    if ($allRatingsCache !== null) {
        return $allRatingsCache;
    }
    $allRatingsCache = [];
    try {
        $stmt = $pdo->query("SELECT MaSP, AVG(SoSao) as avg_score, COUNT(*) as total_reviews FROM danhgia GROUP BY MaSP");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $allRatingsCache[$row['MaSP']] = [
                'avg' => round((float)$row['avg_score'], 1),
                'count' => (int)$row['total_reviews']
            ];
        }
    } catch (Exception $e) {
        // Fallback an toàn nếu bảng danhgia có vấn đề
    }
    return $allRatingsCache;
}

function getProductRating(PDO $pdo, string $maSP): array {
    static $cache = [];
    if (isset($cache[$maSP])) {
        return $cache[$maSP];
    }
    $stmt = $pdo->prepare("SELECT AVG(SoSao) as avg_score, COUNT(*) as total_reviews FROM danhgia WHERE MaSP = :id");
    $stmt->execute([':id' => $maSP]);
    $row = $stmt->fetch();
    $avg = $row && $row['total_reviews'] > 0 ? round((float)$row['avg_score'], 1) : 5.0;
    $count = $row ? (int)$row['total_reviews'] : 0;
    $cache[$maSP] = ['avg' => $avg, 'count' => $count];
    return $cache[$maSP];
}

function isLocalEnvironment(): bool {
    $appEnv = strtolower(trim((string)(getenv('APP_ENV') ?: ($_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? ''))));
    if (in_array($appEnv, ['production', 'prod'], true)) {
        return false;
    }
    $host = strtolower(trim((string)($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '')));
    $hostNoPort = preg_replace('/:\d+$/', '', $host);
    $remote = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    return in_array($hostNoPort, ['localhost', '127.0.0.1', '::1'], true)
        || in_array($remote, ['127.0.0.1', '::1'], true);
}

function maskEmail(string $email): string {
    $email = trim($email);
    if (!str_contains($email, '@')) {
        return '***';
    }
    [$local, $domain] = explode('@', $email, 2);
    $len = mb_strlen($local, 'UTF-8');
    if ($len <= 2) {
        $maskedLocal = mb_substr($local, 0, 1, 'UTF-8') . '***';
    } else {
        $maskedLocal = mb_substr($local, 0, 2, 'UTF-8') . str_repeat('*', min(5, $len - 2)) . mb_substr($local, -1, 1, 'UTF-8');
    }
    return $maskedLocal . '@' . $domain;
}

function maskPhone(string $phone): string {
    $digits = preg_replace('/\D+/', '', $phone);
    $len = strlen($digits);
    if ($len < 6) {
        return '***';
    }
    return substr($digits, 0, 3) . str_repeat('*', max(3, $len - 6)) . substr($digits, -3);
}

function syncUserWishlistFromDb(PDO $pdo, int $userId): void {
    if ($userId <= 0) {
        return;
    }
    if (!isset($_SESSION['wishlist']) || !is_array($_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = [];
    }
    $sessionId = session_id();
    try {
        // Hợp nhất các món khách đã bấm tim trước khi đăng nhập vào bảng yeuthich
        if (!empty($_SESSION['wishlist'])) {
            $ins = $pdo->prepare("INSERT IGNORE INTO yeuthich (MaKH, SessionId, MaSP) VALUES (:uid, :sid, :pid)");
            foreach ($_SESSION['wishlist'] as $pid) {
                $pid = trim((string)$pid);
                if ($pid !== '') {
                    $ins->execute([':uid' => $userId, ':sid' => $sessionId, ':pid' => $pid]);
                }
            }
        }
        // Tải toàn bộ danh sách yêu thích bền vững từ CSDL
        $stmt = $pdo->prepare("SELECT MaSP FROM yeuthich WHERE MaKH = :uid ORDER BY MaYT DESC");
        $stmt->execute([':uid' => $userId]);
        $dbIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $_SESSION['wishlist'] = array_values(array_unique(array_filter(array_map('strval', $dbIds))));
        $_SESSION['wishlist_synced_uid'] = $userId;
    } catch (Throwable $e) {
        // Giữ nguyên session hiện tại nếu bảng chưa sẵn sàng
    }
}

function recalculateCartVoucher(PDO $pdo): array {
    $subtotal = getCartTotal();
    if (empty($_SESSION['cart']) || $subtotal <= 0) {
        unset($_SESSION['voucher']);
        return ['discount' => 0.0, 'code' => '', 'removed' => false, 'notice' => ''];
    }
    if (empty($_SESSION['voucher']['code'])) {
        return ['discount' => 0.0, 'code' => '', 'removed' => false, 'notice' => ''];
    }

    $code = strtoupper(trim((string)$_SESSION['voucher']['code']));
    try {
        $stmtV = $pdo->prepare("SELECT * FROM magiamgia WHERE (MaCode = :c1 OR MaVoucher = :c2) AND (NgayHetHan IS NULL OR NgayHetHan >= CURDATE()) AND TrangThai = 1 AND (ConLai IS NULL OR ConLai > 0) LIMIT 1");
        $stmtV->execute([':c1' => $code, ':c2' => $code]);
        $v = $stmtV->fetch();

        if (!$v) {
            unset($_SESSION['voucher']);
            return ['discount' => 0.0, 'code' => '', 'removed' => true, 'notice' => "Mã {$code} đã hết hiệu lực và được gỡ tự động."];
        }

        $minOrder = (float)($v['DonToiThieu'] ?? 0);
        if ($subtotal < $minOrder) {
            unset($_SESSION['voucher']);
            return [
                'discount' => 0.0,
                'code'     => '',
                'removed'  => true,
                'notice'   => "Mã {$code} đã được gỡ vì đơn hàng chưa đạt mức tối thiểu " . formatMoney($minOrder) . '.'
            ];
        }

        $ptGiam = (int)($v['PhanTramGiam'] ?? 0);
        if ($ptGiam <= 0 && ($v['LoaiGiam'] ?? '') === 'percent') {
            $ptGiam = (int)$v['GiaTri'];
        }
        if ($ptGiam > 0) {
            $discount = round(($subtotal * $ptGiam) / 100);
            if ((float)($v['GiamToiDa'] ?? 0) > 0 && $discount > (float)$v['GiamToiDa']) {
                $discount = (float)$v['GiamToiDa'];
            }
        } else {
            $discount = (float)($v['GiaTri'] ?: ($v['GiamToiDa'] ?? 0));
        }
        $discount = min($subtotal, max(0.0, $discount));

        $voucherCode = !empty($v['MaCode']) ? $v['MaCode'] : $v['MaVoucher'];
        $voucherDesc = !empty($v['MoTa']) ? $v['MoTa'] : ('Giảm ' . ($ptGiam > 0 ? "{$ptGiam}%" : formatMoney($discount)));
        $_SESSION['voucher'] = [
            'code'     => $voucherCode,
            'discount' => $discount,
            'desc'     => $voucherDesc,
        ];
        return ['discount' => $discount, 'code' => $voucherCode, 'removed' => false, 'notice' => ''];
    } catch (Throwable $e) {
        return ['discount' => (float)($_SESSION['voucher']['discount'] ?? 0.0), 'code' => $code, 'removed' => false, 'notice' => ''];
    }
}

function getCatalogTotalCount(PDO $pdo): int {
    static $cachedCount = null;
    if ($cachedCount !== null) {
        return $cachedCount;
    }
    try {
        $cachedCount = (int)$pdo->query("SELECT COUNT(*) FROM sanpham")->fetchColumn();
    } catch (Throwable $e) {
        $cachedCount = 161;
    }
    return $cachedCount;
}

function formatRecipeSteps(?string $text): string {
    $raw = trim((string)($text ?? ''));
    if ($raw === '') {
        return "Bước 1: Mở túi chân không nguyên liệu, để ráo nước 1 phút.\nBước 2: Cho dầu vào chảo làm nóng, trút nguyên liệu và đảo săn 4 phút.\nBước 3: Rưới gói sốt độc quyền 9MEAL9LIFE vào đảo đều thêm 3 phút rồi tắt bếp dọn ra đĩa.";
    }
    // Chuẩn hóa hướng dẫn 1 dòng dạng "1. ... 2. ... 3. ..." thành nhiều dòng rõ ràng
    $normalized = str_replace(["\r\n", "\r"], "\n", $raw);
    $normalized = preg_replace('/(?<!^)(?<!\n)\s+(?=(?:Bước\s*)?[2-9][\.:]\s)/ui', "\n", $normalized);
    return trim((string)$normalized);
}

function sanitizeLocalRedirect(string $raw): string {
    $raw = trim($raw);
    if ($raw === '' || preg_match('/[\r\n]/', $raw) || str_starts_with($raw, '//') || str_contains($raw, '://')) {
        return '';
    }
    $parts = parse_url($raw);
    if ($parts === false || !empty($parts['scheme']) || !empty($parts['host'])) {
        return '';
    }
    $path = $parts['path'] ?? '';
    if (str_contains($path, '..')) {
        return '';
    }
    $file = basename($path);
    $allowedFiles = [
        'index.php', 'products.php', 'details.php', 'fridge.php',
        'blog.php', 'wishlist.php', 'cart.php', 'checkout.php',
        'orders.php', 'contact.php', 'change_password.php', 'admin.php',
    ];
    if (!in_array($file, $allowedFiles, true)) {
        return '';
    }
    $query = isset($parts['query']) && $parts['query'] !== '' ? ('?' . $parts['query']) : '';
    return $file . $query;
}

// Nạp helper View Engine MVC chuẩn 2026
require_once __DIR__ . '/../includes/view_engine.php';

// Nạp hệ thống gửi email OTP chuyên dụng
require_once __DIR__ . '/../includes/mailer.php';


