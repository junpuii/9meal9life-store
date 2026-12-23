<?php
// =============================================================================
// 9MEAL9LIFE - GMAIL SMTP NATIVE MAILER & OTP DISPATCHER
// Không phụ thuộc thư viện ngoài (Zero Composer/PHPMailer dependency)
// Kết nối trực tiếp ssl://smtp.gmail.com:465 qua OpenSSL socket
// =============================================================================

if (!defined('NINEMEAL_MAILER_LOADED')) {
    define('NINEMEAL_MAILER_LOADED', true);
}

/**
 * Đọc cấu hình SMTP từ file .env hoặc biến môi trường hệ thống
 */
function getNineMealMailConfig(): array {
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $envFile = dirname(__DIR__) . '/.env';
    $envVars = [];
    if (is_file($envFile) && is_readable($envFile)) {
        $lines = @file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }
            [$k, $v] = explode('=', $line, 2);
            $envVars[trim($k)] = trim($v, " \t\n\r\"'");
        }
    }

    $smtpUser = trim((string)(getenv('SMTP_USER') ?: ($envVars['SMTP_USER'] ?? '')));
    $smtpPass = trim((string)(getenv('SMTP_PASS') ?: ($envVars['SMTP_PASS'] ?? '')));
    // Xóa khoảng trắng nếu người dùng dán App Password dạng "abcd efgh ijkl mnop"
    $smtpPass = str_replace(' ', '', $smtpPass);

    $config = [
        'host'      => trim((string)(getenv('SMTP_HOST') ?: ($envVars['SMTP_HOST'] ?? 'smtp.gmail.com'))),
        'port'      => (int)(getenv('SMTP_PORT') ?: ($envVars['SMTP_PORT'] ?? 465)),
        'user'      => $smtpUser,
        'pass'      => $smtpPass,
        'from_name' => trim((string)(getenv('SMTP_FROM_NAME') ?: ($envVars['SMTP_FROM_NAME'] ?? '9MEAL9LIFE - Mâm Cơm Sơ Chế Sẵn'))),
        'secure'    => trim((string)(getenv('SMTP_SECURE') ?: ($envVars['SMTP_SECURE'] ?? 'ssl'))),
    ];

    return $config;
}

/**
 * Kiểm tra xem hệ thống đã được cấu hình tài khoản Gmail gửi thư chưa
 */
function isNineMealSmtpConfigured(): bool {
    $cfg = getNineMealMailConfig();
    return !empty($cfg['user']) && !empty($cfg['pass']);
}

/**
 * Gửi email thô qua giao thức SMTP Socket (hỗ trợ SSL/TLS native)
 */
function sendSmtpSocketMail(string $toEmail, string $toName, string $subject, string $htmlBody, string $textAlt = ''): array {
    $toEmail = str_replace(["\r", "\n"], '', trim($toEmail));
    if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        return [
            'sent'  => false,
            'error' => "Địa chỉ email người nhận không hợp lệ: $toEmail"
        ];
    }

    $cfg = getNineMealMailConfig();
    if (empty($cfg['user']) || empty($cfg['pass'])) {
        return [
            'sent'  => false,
            'error' => 'Chưa cấu hình tài khoản SMTP_USER hoặc SMTP_PASS trong file .env'
        ];
    }

    $timeout = 15;
    $secureMode = strtolower(trim((string)$cfg['secure']));
    $useImplicitSsl = ($secureMode === 'ssl') || ($cfg['port'] === 465 && $secureMode !== 'tls');
    $useStartTls = !$useImplicitSsl && ($secureMode === 'tls' || $cfg['port'] === 587);
    $scheme = $useImplicitSsl ? 'ssl://' : '';
    $remote = $scheme . $cfg['host'] . ':' . $cfg['port'];

    $errno = 0;
    $errstr = '';
    $context = stream_context_create([
        'ssl' => [
            'verify_peer'       => true,
            'verify_peer_name'  => true,
            'allow_self_signed' => false,
        ]
    ]);

    $socket = @stream_socket_client($remote, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) {
        return [
            'sent'  => false,
            'error' => "Không thể kết nối đến máy chủ SMTP ({$remote}): $errstr ($errno)"
        ];
    }

    stream_set_timeout($socket, $timeout);

    $readResponse = function() use ($socket): string {
        $data = '';
        while (!feof($socket)) {
            $line = fgets($socket, 512);
            if ($line === false) break;
            $data .= $line;
            // Dòng cuối cùng của response SMTP bắt đầu bằng 3 chữ số và dấu cách (ví dụ "250 ")
            if (preg_match('/^\d{3}\s/', $line)) {
                break;
            }
        }
        return $data;
    };

    $sendCommand = function(string $cmd, array $expectedCodes = [250]) use ($socket, $readResponse): array {
        fputs($socket, $cmd . "\r\n");
        $res = $readResponse();
        $code = (int)substr($res, 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            return ['ok' => false, 'code' => $code, 'response' => trim($res)];
        }
        return ['ok' => true, 'code' => $code, 'response' => trim($res)];
    };

    // 1. Chờ banner chào từ server
    $banner = $readResponse();
    if ((int)substr($banner, 0, 3) !== 220) {
        fclose($socket);
        return ['sent' => false, 'error' => "SMTP Banner không hợp lệ: $banner"];
    }

    // 2. EHLO
    $ehlo = $sendCommand("EHLO " . gethostname(), [250]);
    if (!$ehlo['ok']) {
        fclose($socket);
        return ['sent' => false, 'error' => "EHLO thất bại: " . $ehlo['response']];
    }

    // Nếu dùng port 587 và STARTTLS
    if ($useStartTls) {
        $tls = $sendCommand("STARTTLS", [220]);
        if (!$tls['ok']) {
            fclose($socket);
            return ['sent' => false, 'error' => "STARTTLS thất bại: " . $tls['response']];
        }
        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            fclose($socket);
            return ['sent' => false, 'error' => "Bật mã hóa TLS socket thất bại"];
        }
        $ehlo2 = $sendCommand("EHLO " . gethostname(), [250]);
        if (!$ehlo2['ok']) {
            fclose($socket);
            return ['sent' => false, 'error' => "EHLO sau TLS thất bại: " . $ehlo2['response']];
        }
    }

    // 3. AUTH LOGIN
    $auth = $sendCommand("AUTH LOGIN", [334]);
    if (!$auth['ok']) {
        fclose($socket);
        return ['sent' => false, 'error' => "AUTH LOGIN bị từ chối: " . $auth['response']];
    }

    $userRes = $sendCommand(base64_encode($cfg['user']), [334]);
    if (!$userRes['ok']) {
        fclose($socket);
        return ['sent' => false, 'error' => "Tài khoản Gmail không hợp lệ: " . $userRes['response']];
    }

    $passRes = $sendCommand(base64_encode($cfg['pass']), [235]);
    if (!$passRes['ok']) {
        fclose($socket);
        return ['sent' => false, 'error' => "Mật khẩu ứng dụng Gmail (App Password) không chính xác: " . $passRes['response']];
    }

    // 4. MAIL FROM
    $mailFrom = $sendCommand("MAIL FROM:<{$cfg['user']}>", [250]);
    if (!$mailFrom['ok']) {
        fclose($socket);
        return ['sent' => false, 'error' => "MAIL FROM thất bại: " . $mailFrom['response']];
    }

    // 5. RCPT TO
    $rcptTo = $sendCommand("RCPT TO:<{$toEmail}>", [250, 251]);
    if (!$rcptTo['ok']) {
        fclose($socket);
        return ['sent' => false, 'error' => "RCPT TO bị từ chối với địa chỉ {$toEmail}: " . $rcptTo['response']];
    }

    // 6. DATA
    $dataCmd = $sendCommand("DATA", [354]);
    if (!$dataCmd['ok']) {
        fclose($socket);
        return ['sent' => false, 'error' => "DATA command bị từ chối: " . $dataCmd['response']];
    }

    // 7. Chuẩn bị Header và Body RFC 2822 chuẩn
    $boundary = '=_nine_meal_' . bin2hex(random_bytes(12));
    $encodedFrom = '=?UTF-8?B?' . base64_encode($cfg['from_name']) . '?= <' . $cfg['user'] . '>';
    $cleanToName = trim($toName) !== '' ? $toName : 'Quý Khách';
    $encodedTo   = '=?UTF-8?B?' . base64_encode($cleanToName) . '?= <' . $toEmail . '>';
    $encodedSub  = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $messageId   = '<' . time() . '.' . bin2hex(random_bytes(8)) . '@' . $cfg['host'] . '>';
    $dateHeader  = date('r');

    if ($textAlt === '') {
        $textAlt = strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], "\n", $htmlBody));
    }

    $headers = [];
    $headers[] = "Date: $dateHeader";
    $headers[] = "From: $encodedFrom";
    $headers[] = "Reply-To: <{$cfg['user']}>";
    $headers[] = "To: $encodedTo";
    $headers[] = "Subject: $encodedSub";
    $headers[] = "Message-ID: $messageId";
    $headers[] = "X-Mailer: 9MEAL9LIFE Engine v2026";
    $headers[] = "MIME-Version: 1.0";
    $headers[] = "Content-Type: multipart/alternative; boundary=\"$boundary\"";

    $messageBody  = implode("\r\n", $headers) . "\r\n\r\n";
    
    // Plain text alternative
    $messageBody .= "--$boundary\r\n";
    $messageBody .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $messageBody .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $messageBody .= chunk_split(base64_encode($textAlt)) . "\r\n";

    // HTML part
    $messageBody .= "--$boundary\r\n";
    $messageBody .= "Content-Type: text/html; charset=UTF-8\r\n";
    $messageBody .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $messageBody .= chunk_split(base64_encode($htmlBody)) . "\r\n";

    $messageBody .= "--$boundary--\r\n";

    // Gửi dữ liệu và kết thúc bằng .\r\n
    fputs($socket, $messageBody . ".\r\n");
    $dataRes = $readResponse();
    $dataCode = (int)substr($dataRes, 0, 3);

    // 8. QUIT
    fputs($socket, "QUIT\r\n");
    fclose($socket);

    if ($dataCode !== 250) {
        return [
            'sent'  => false,
            'error' => "Server không tiếp nhận nội dung thư (Mã: $dataCode): $dataRes"
        ];
    }

    return [
        'sent'  => true,
        'error' => ''
    ];
}

/**
 * Xây dựng giao diện HTML email 9MEAL9LIFE chuẩn nhận diện thương hiệu
 */
function buildNineMealOtpEmailHtml(string $recipientName, string $otpCode, string $purposeTitle, string $purposeDescription, int $expireMinutes = 5): string {
    $safeName  = htmlspecialchars($recipientName ?: 'Quý Khách', ENT_QUOTES, 'UTF-8');
    $safeOtp   = htmlspecialchars($otpCode, ENT_QUOTES, 'UTF-8');
    $safeTitle = htmlspecialchars($purposeTitle, ENT_QUOTES, 'UTF-8');
    $safeDesc  = $purposeDescription;

    return <<<HTML
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>9MEAL9LIFE - Mã Xác Thực OTP</title>
</head>
<body style="margin:0;padding:0;background-color:#F8FAFC;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1E293B;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F8FAFC;padding:30px 15px;">
    <tr>
      <td align="center">
        <!-- Main Container -->
        <table role="presentation" width="100%" style="max-width:540px;background:#FFFFFF;border-radius:20px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.06);border:1px solid #E2E8F0;" cellspacing="0" cellpadding="0" border="0">
          
          <!-- Header Banner -->
          <tr>
            <td style="background:linear-gradient(135deg,#880737 0%,#E30B5C 100%);padding:32px 24px;text-align:center;">
              <div style="display:inline-block;background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.3);border-radius:12px;padding:6px 16px;margin-bottom:12px;">
                <span style="font-size:18px;font-weight:900;color:#FFFFFF;letter-spacing:1.5px;">9MEAL9LIFE</span>
              </div>
              <h1 style="color:#FFFFFF;font-size:22px;font-weight:800;margin:0 0 6px;letter-spacing:-0.3px;">{$safeTitle}</h1>
              <p style="color:rgba(255,255,255,0.9);font-size:13px;margin:0;font-weight:500;">9 Phút Nấu Nhanh — Trọn Vị Cuộc Sống</p>
            </td>
          </tr>

          <!-- Content Body -->
          <tr>
            <td style="padding:32px 28px;">
              <p style="font-size:15px;color:#1E293B;margin:0 0 16px;line-height:1.6;">
                Xin chào <strong>{$safeName}</strong>,
              </p>
              
              <p style="font-size:14px;color:#475569;margin:0 0 24px;line-height:1.65;">
                {$safeDesc}
              </p>

              <!-- OTP Highlight Card -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:24px 0;">
                <tr>
                  <td align="center" style="background:#FAF0F4;border:2px dashed #880737;border-radius:16px;padding:22px 16px;">
                    <span style="display:block;font-size:12px;font-weight:800;color:#880737;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">
                      MÃ XÁC THỰC BẢO MẬT (OTP)
                    </span>
                    <span style="display:block;font-size:38px;font-weight:900;letter-spacing:10px;color:#880737;font-family:Consolas,monaco,monospace;">
                      {$safeOtp}
                    </span>
                    <span style="display:inline-block;margin-top:10px;background:#FFFFFF;border:1px solid rgba(136,7,55,0.2);border-radius:20px;padding:4px 12px;font-size:12px;color:#880737;font-weight:600;">
                      ⏱ Hiệu lực trong {$expireMinutes} phút
                    </span>
                  </td>
                </tr>
              </table>

              <!-- Security Notice -->
              <div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:12px;padding:14px 16px;margin:24px 0 20px;">
                <p style="margin:0;font-size:12.5px;color:#92400E;line-height:1.55;">
                  <strong>⚠️ Cảnh báo an toàn:</strong> Tuyệt đối <strong>KHÔNG</strong> chia sẻ mã OTP này cho bất kỳ ai, kể cả người tự xưng là nhân viên hoặc quản trị viên của 9MEAL9LIFE.
                </p>
              </div>

              <p style="font-size:12.5px;color:#64748B;line-height:1.6;margin:0;">
                Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email hoặc đổi mật khẩu ngay để bảo vệ tài khoản.
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#F1F5F9;padding:20px 24px;border-top:1px solid #E2E8F0;text-align:center;">
              <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#475569;">
                9MEAL9LIFE — Cửa Hàng Thực Phẩm Tươi &amp; Mâm Cơm Sơ Chế Sẵn
              </p>
              <p style="margin:0;font-size:11px;color:#94A3B8;">
                Email: support@9meal9life.vn • Hotline: 1900 9999 • TP. Hồ Chí Minh
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;
}

/**
 * Hàm phân phối mã OTP chuyên dụng cho 3 luồng: Đăng ký, Đăng nhập (2FA), Quên mật khẩu
 * 
 * @param string $toEmail         Email người nhận (định dạng @gmail.com)
 * @param string $recipientName   Họ tên người nhận
 * @param string $otpCode         Mã OTP 6 số
 * @param string $purpose         'register' | 'login' | 'forgot_password'
 * @return array                  ['success' => bool, 'sent' => bool, 'mode' => string, 'code' => string, 'error' => string]
 */
function sendNineMealOtpEmail(string $toEmail, string $recipientName, string $otpCode, string $purpose = 'register'): array {
    $toEmail = trim($toEmail);
    $recipientName = trim($recipientName) !== '' ? trim($recipientName) : 'Quý Khách';

    switch ($purpose) {
        case 'register':
            $subject = "[9MEAL9LIFE] Mã xác thực đăng ký tài khoản: {$otpCode}";
            $title   = "Xác Thực Đăng Ký Tài Khoản";
            $desc    = "Cảm ơn bạn đã lựa chọn <strong>9MEAL9LIFE</strong>! Để hoàn tất quy trình mở tài khoản và nhận ưu đãi giảm 20.000đ cho đơn đầu tiên, vui lòng nhập mã OTP 6 chữ số dưới đây vào màn hình đăng ký:";
            $minutes = 5;
            break;

        case 'login':
            $subject = "[9MEAL9LIFE] Mã OTP xác minh đăng nhập (2FA): {$otpCode}";
            $title   = "Xác Minh Đăng Nhập 2 Lớp (2FA)";
            $desc    = "Hệ thống ghi nhận yêu cầu đăng nhập vào tài khoản của bạn. Để bảo đảm an toàn dữ liệu, vui lòng nhập mã OTP 6 chữ số bên dưới để hoàn tất đăng nhập:";
            $minutes = 5;
            break;

        case 'forgot_password':
        default:
            $subject = "[9MEAL9LIFE] Mã xác nhận đặt lại mật khẩu: {$otpCode}";
            $title   = "Khôi Phục Mật Khẩu Tài Khoản";
            $desc    = "Bạn vừa yêu cầu lấy lại mật khẩu đăng nhập tại <strong>9MEAL9LIFE</strong>. Vui lòng nhập mã OTP 6 chữ số bên dưới để tiếp tục tiến trình đặt lại mật khẩu mới:";
            $minutes = 10;
            break;
    }

    $html = buildNineMealOtpEmailHtml($recipientName, $otpCode, $title, $desc, $minutes);

    // Kiểm tra cấu hình SMTP
    if (!isNineMealSmtpConfigured()) {
        // Chưa điền thông tin SMTP_USER / SMTP_PASS trong .env
        return [
            'success' => false,
            'sent'    => false,
            'mode'    => 'dev_fallback',
            'code'    => $otpCode,
            'error'   => 'Hệ thống chưa cấu hình SMTP_USER và SMTP_PASS trong .env'
        ];
    }

    // Tiến hành gửi email qua Gmail SMTP thực tế
    $result = sendSmtpSocketMail($toEmail, $recipientName, $subject, $html);

    if ($result['sent']) {
        return [
            'success' => true,
            'sent'    => true,
            'mode'    => 'smtp',
            'code'    => $otpCode,
            'error'   => ''
        ];
    }

    // Trường hợp gửi SMTP thất bại (sai App Password hoặc lỗi mạng)
    return [
        'success' => false,
        'sent'    => false,
        'mode'    => 'smtp_error',
        'code'    => $otpCode,
        'error'   => $result['error']
    ];
}
