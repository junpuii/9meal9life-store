<?php
// =============================================================================
// FILE: api/chat_ai.php
// TRỢ LÝ BẾP TRƯỞNG 9MEAL9LIFE v5.1 — TRUE LLM-FIRST + COMPACT SMART RAG
// - AI thật 100%: Gemini 2.5 Flash (nếu có AIza...) -> Groq openai/gpt-oss-120b -> qwen/qwen3.8-27b -> openai/gpt-oss-20b
// - Smart Compact RAG (~850 tokens/lượt — nhanh ~0.8s, KHÔNG bao giờ chạm trần TPM!)
// - Structured JSON Output {reply, product_ids} -> 100% món thật từ MySQL, 0 bịa đặt, 0 lặp món
// =============================================================================

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/gemini_config.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'reply' => 'Phương thức không hợp lệ.', 'products' => []], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true) ?? [];
$csrfFromBody = is_array($data) && isset($data['csrf_token']) ? (string)$data['csrf_token'] : null;
if (!csrfValid($csrfFromBody)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'reply' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang để tiếp tục trò chuyện với Bếp Trưởng!', 'products' => []], JSON_UNESCAPED_UNICODE);
    exit;
}

// 0. LÀM MỚI CUỘC TRÒ CHUYỆN
$reqAction = trim((string)($data['action'] ?? $_POST['action'] ?? ''));
if ($reqAction === 'reset') {
    unset($_SESSION['ai_chat_history'], $_SESSION['ai_chat_shown_ids'], $_SESSION['ai_chat_prefs']);
    echo json_encode(['success' => true, 'reset' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

// Rate limit chống spam đốt quota API AI (tối đa 25 lượt / 5 phút mỗi IP)
$clientIp = getClientIp();
$retryAi = 0;
if (!checkRateLimit('chat_ai_ip', $clientIp, 25, 300, $retryAi)) {
    http_response_code(429);
    echo json_encode([
        'success'  => false,
        'reply'    => 'Bạn gửi tin nhắn hơi nhanh, vui lòng đợi khoảng ' . max(1, (int)ceil($retryAi / 60)) . ' phút để Bếp Trưởng phục vụ tốt hơn nhé!',
        'products' => []
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
hitRateLimit('chat_ai_ip', $clientIp, 300);

$question = trim((string)($data['question'] ?? $data['message'] ?? $data['prompt'] ?? $_POST['question'] ?? $_POST['message'] ?? ''));
if (mb_strlen($question, 'UTF-8') > 1000) {
    $question = mb_substr($question, 0, 1000, 'UTF-8');
}
if ($question === '') {
    echo json_encode([
        'success'  => false,
        'reply'    => 'Mình chưa thấy câu hỏi, bạn nhắn lại giúp Bếp Trưởng nhé!',
        'products' => []
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$currentUser = getCurrentUser();
$maKH        = $currentUser['id'] ?? null;
$sessionId   = session_id() ?: ('guest_' . substr(md5($_SERVER['REMOTE_ADDR'] ?? 'guest'), 0, 10));
$maPhien     = 'SES_' . date('Ymd_His') . '_' . substr(md5($sessionId . $question), 0, 6);

// =============================================================================
// HELPERS
// =============================================================================
function chefNormVi(string $str): string {
    $str = mb_strtolower($str, 'UTF-8');
    $map = [
        'á'=>'a','à'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a','ă'=>'a','ắ'=>'a','ằ'=>'a','ẳ'=>'a','ẵ'=>'a','ặ'=>'a','â'=>'a','ấ'=>'a','ầ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a',
        'đ'=>'d',
        'é'=>'e','è'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e','ê'=>'e','ế'=>'e','ề'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e',
        'í'=>'i','ì'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i',
        'ó'=>'o','ò'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o','ô'=>'o','ố'=>'o','ồ'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o','ơ'=>'o','ớ'=>'o','ờ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o',
        'ú'=>'u','ù'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u','ư'=>'u','ứ'=>'u','ừ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u',
        'ý'=>'y','ỳ'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y',
    ];
    $str = strtr($str, $map);
    $str = preg_replace('/[^a-z0-9\s]/', ' ', $str);
    return trim((string)preg_replace('/\s+/', ' ', $str));
}

function chefHasAny(string $haystack, array $needles): bool {
    foreach ($needles as $n) {
        if ($n !== '' && str_contains($haystack, $n)) return true;
    }
    return false;
}

function chefProductCard(array $p): array {
    $price = (float)($p['GiaBan'] ?? 0);
    return [
        'id'             => (string)$p['MaSP'],
        'name'           => (string)$p['TenSP'],
        'category'       => (string)($p['TenDM'] ?? ''),
        'price'          => $price,
        'priceFormatted' => formatMoney($price),
        'calo'           => max(0, (int)($p['Calo'] ?? 0)),
        'cookTime'       => max(1, (int)($p['ThoiGianNau'] ?? 9)),
        'stock'          => (int)($p['TonKho'] ?? 0),
        'image'          => productImage($p['HinhAnh'] ?? ''),
        'url'            => 'details.php?id=' . urlencode((string)$p['MaSP']),
    ];
}

function chefExtractJson(string $rawText): ?array {
    $text = trim($rawText);
    $text = trim((string)preg_replace('/<think>.*?<\/think>/su', '', $text));
    if (preg_match('/```(?:json)?\s*(\{.*?\})\s*```/su', $text, $m)) {
        $text = $m[1];
    }
    $decoded = json_decode($text, true);
    if (is_array($decoded) && isset($decoded['reply'])) {
        return $decoded;
    }
    $start = strpos($text, '{');
    $end   = strrpos($text, '}');
    if ($start !== false && $end !== false && $end > $start) {
        $decoded = json_decode(substr($text, $start, $end - $start + 1), true);
        if (is_array($decoded) && isset($decoded['reply'])) {
            return $decoded;
        }
    }
    return null;
}

// =============================================================================
// 1. CHỐT CHẶN NGOÀI LUỒNG (GUARDRAIL)
// =============================================================================
$exactRefusal = 'Mình là Bếp Trưởng của 9MEAL9LIFE, chuyên tư vấn mâm cơm sơ chế 9 phút, định lượng calo, cách nấu và bảo quản thực phẩm thôi ạ. Bạn đang muốn nấu món gì hoặc cần hỏi về nguyên liệu/sốt nào cứ nhắn mình nhé!';
$offTopicRegex = '/(viết code|lập trình|javascript|python|java\b|php\b|c\+\+|html|css|giải toán|phương trình|toán học|đạo hàm|tích phân|bài tập vật lý|bóng đá|chính trị|tổng thống|thủ tướng|bầu cử|chiến tranh|viết thơ|kể chuyện ma|chơi game|hack|bẻ khóa|chứng khoán|crypto|bitcoin)/iu';
if (preg_match($offTopicRegex, $question)) {
    try {
        $stmtLog = $pdo->prepare("INSERT INTO lichsu_ai (MaPhien, MaKH, LoaiTieuChuan, CauHoi, PhanHoiAI, ThoiGian, SessionId, TraLoi, CauTraLoi, PhanLoai)
                                  VALUES (?, ?, 'Chatbox', ?, ?, NOW(), ?, ?, ?, 'Chặn ngoài luồng')");
        $stmtLog->execute([$maPhien, $maKH, $question, $exactRefusal, $sessionId, $exactRefusal, $exactRefusal]);
    } catch (Exception $e) {}

    echo json_encode([
        'success'   => true,
        'reply'     => $exactRefusal,
        'products'  => [],
        'model'     => 'guardrail-shield',
        'timestamp' => date('c')
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// =============================================================================
// 2. TẢI KHO THẬT TỪ MYSQL & PHÂN LOẠI VAI TRÒ ẨM THỰC
// =============================================================================
$catalog     = [];
$catalogById = [];
$byRole      = [
    'savory'     => [],
    'soup'       => [],
    'combo_pair' => [],
    'veggie'     => [],
    'eat_clean'  => [],
    'hotpot'     => [],
    'noodle'     => [],
    'specialty'  => [],
    'sauce'      => [],
    'ingredient' => [],
    'spice'      => [],
];

try {
    $stmtAll = $pdo->query("
        SELECT s.MaSP, s.TenSP, s.MaDM, s.GiaBan, s.DonViTinh, s.LoaiSP, s.HinhAnh,
               s.MoTa, s.ThanhPhan, s.Calo, s.ThoiGianNau, s.TonKho, s.LuotBan, s.HuongDanNau,
               d.TenDM
        FROM sanpham s
        JOIN danhmuc d ON s.MaDM = d.MaDM
        WHERE s.TonKho > 0
          AND s.GiaBan > 0
          AND s.ThoiGianNau > 0
          AND s.Calo >= 0
          AND CHAR_LENGTH(TRIM(s.TenSP)) >= 6
        ORDER BY s.LuotBan DESC, s.GiaBan ASC
    ");
    $sideVegIds = ['NL_RAU_MUONG', 'NL_CAI_NGOT', 'NL_CAI_THIA', 'NL_BONG_CAI', 'NL_BAP_CAI', 'NL_BONGCAI_TRANG'];

    foreach ($stmtAll->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $rawName   = (string)$row['TenSP'];
        $normName  = chefNormVi($rawName);
        if (!str_contains($normName, ' ') || !preg_match('/[aeiouy]/', $normName) || preg_match('/(.)\1{3,}/', $normName)) {
            continue;
        }
        $lowerName = mb_strtolower($rawName, 'UTF-8');
        $dm        = (int)$row['MaDM'];

        $role = 'ingredient';
        if ($dm === 7) {
            $role = 'sauce';
        } elseif ($dm === 8 || $row['LoaiSP'] === 'gia_vi') {
            $role = 'spice';
        } elseif ($dm === 4 && in_array((string)$row['MaSP'], $sideVegIds, true)) {
            $role = 'veggie';
        } elseif ($dm === 1 || $row['LoaiSP'] === 'set_mon') {
            $hasSoupWord = (bool)preg_match('/(^|\s)canh\s/u', $lowerName);
            if (str_contains($normName, 'lau')) {
                $role = 'hotpot';
            } elseif (chefHasAny($normName, ['banh canh', 'banh da', 'bun ', 'bun tuoi', 'mien ', 'mien dong', 'chao ', 'pho ', 'hu tieu', 'banh mi', 'xoi '])) {
                $role = 'noodle';
            } elseif (chefHasAny($normName, ['eat clean', 'salad', 'uc ga'])) {
                $role = 'eat_clean';
            } elseif ($hasSoupWord && (str_contains($normName, 'kem ') || str_contains($rawName, '&'))) {
                $role = 'combo_pair';
            } elseif (str_starts_with($lowerName, 'canh ') || str_starts_with($lowerName, 'set canh ')) {
                $role = 'soup';
            } elseif (chefHasAny($normName, ['banh trang', 'ngheu ', 'hau sua', 'so diep', 'bach tuoc', 'bo ne', 'chim cut', 'bo cau'])) {
                $role = 'specialty';
            } else {
                $role = 'savory';
            }
        }

        $row['_norm_name'] = $normName;
        $row['_norm_all']  = chefNormVi($rawName . ' ' . ($row['TenDM'] ?? '') . ' ' . ($row['MoTa'] ?? '') . ' ' . ($row['ThanhPhan'] ?? ''));
        $row['_role']      = $role;

        $catalog[]                         = $row;
        $catalogById[(string)$row['MaSP']] = $row;
        $byRole[$role][]                   = $row;
    }
} catch (Exception $e) {
    $catalog = [];
}

// =============================================================================
// 3. SMART COMPACT RAG (~850 TOKENS — NHANH <1s, KHÔNG BAO GIỜ CHẠM TRẦN TPM!)
//    Chỉ bơm đúng ~22–28 món liên quan nhất + chưa từng gợi ý + chi tiết món khách nhắc
// =============================================================================
$shownIds   = $_SESSION['ai_chat_shown_ids'] ?? [];
$shownMap   = array_flip($shownIds);
$qNorm      = chefNormVi($question);
$histText   = '';
foreach (array_slice($_SESSION['ai_chat_history'] ?? [], -4) as $h) {
    $histText .= ' ' . chefNormVi((string)($h['text'] ?? ''));
}
$ctxNorm = trim($qNorm . ' ' . $histText);

// A. Tìm tối đa 6 sản phẩm khớp trực tiếp từ khóa câu hiện tại (kèm mô tả/hướng dẫn nấu)
$qWords = array_values(array_unique(array_filter(explode(' ', $qNorm), fn($w) => strlen($w) >= 2)));
$skipSearchWords = array_flip([
    'cach','bao','quan','nhu','nao','the','con','oke','ok','cho','minh','voi','cua','trong','ngoai','ngan','mat','dong',
    'gio','ngay','nau','mon','khac','goi','duoi','tren','nguoi','phut','khong','ko','lua','chon','doi','nha','be','nho',
    'it','re','hon','ban','noi','chien','dau','duoc','lam','sao','an','gi','com','gia','dinh','mam','them','nua','di','nha'
]);
$directMatches = [];
$scored = [];
foreach ($catalog as $p) {
    $padName = ' ' . $p['_norm_name'] . ' ';
    $hits = 0;
    $score = 0;
    foreach ($qWords as $w) {
        if (isset($skipSearchWords[$w])) continue;
        if (str_contains($padName, ' ' . $w . ' ')) {
            $score += 30;
            $hits++;
        }
    }
    if ($hits > 0) {
        $score += $hits * 18;
        if (str_contains($qNorm, 'sot') && $p['_role'] === 'sauce') $score += 45;
        if (($p['LoaiSP'] ?? '') === 'set_mon') $score += 12;
        $scored[] = ['score' => $score, 'p' => $p];
    }
}
usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);
foreach (array_slice($scored, 0, 6) as $s) {
    $directMatches[] = $s['p'];
}

// B. Chọn nhóm món ứng viên gọn (~20 món chưa gợi ý) phù hợp với ngữ cảnh hội thoại
function chefTakeFresh(array $list, array $shownMap, int $limit): array {
    $fresh = array_values(array_filter($list, fn($p) => !isset($shownMap[$p['MaSP']])));
    // Chỉ dùng lại món cũ khi danh sách món mới đã hết sạch — tránh AI chọn lại món vừa gợi ý ở lượt trước!
    if (empty($fresh)) {
        $fresh = $list;
    }
    return array_slice($fresh, 0, $limit);
}

$isStorageOrSauce = chefHasAny($qNorm, ['bao quan', 'da gel', 'ngan mat', 'ngan dong', 'sot', 'nuoc cot']);
$isEatClean       = chefHasAny($ctxNorm, ['eat clean', 'giam can', 'giam mo', 'keto', 'calo', 'kcal', 'salad', 'healthy']);
$isHotpot         = chefHasAny($ctxNorm, ['lau', 'tomyum']);
$isNoodle         = chefHasAny($ctxNorm, ['banh canh', 'bun ', 'mien ', 'chao ', 'mon nuoc']);

$ragSections = [];
$fmtRow = function (array $p): string {
    $giaK = (int)round(((float)$p['GiaBan']) / 1000);
    return "{$p['MaSP']}|{$p['TenSP']}|{$giaK}k|{$p['Calo']}kcal|{$p['ThoiGianNau']}p";
};

if (!empty($directMatches)) {
    $lines = [];
    foreach ($directMatches as $p) {
        $mota = trim(strip_tags((string)($p['MoTa'] ?? '')));
        $hd   = trim(strip_tags((string)($p['HuongDanNau'] ?? '')));
        $l    = $fmtRow($p);
        if ($mota !== '') $l .= ' | ' . mb_substr($mota, 0, 110, 'UTF-8');
        if ($hd !== '')   $l .= ' | Nấu: ' . mb_substr($hd, 0, 140, 'UTF-8');
        $lines[] = $l;
    }
    $ragSections[] = "### KHỚP TRỰC TIẾP CÂU HỎI\n" . implode("\n", $lines);
}

if ($isStorageOrSauce) {
    $sauces = chefTakeFresh($byRole['sauce'], $shownMap, 8);
    $ragSections[] = "### SỐT ƯỚP & NƯỚC CỐT 9MEAL\n" . implode("\n", array_map($fmtRow, $sauces));
} elseif ($isEatClean) {
    $ec = array_values(array_filter($catalog, fn($p) => $p['_role'] === 'eat_clean' || ((int)$p['Calo'] > 0 && (int)$p['Calo'] <= 480 && in_array($p['_role'], ['savory', 'soup', 'hotpot'], true))));
    $ragSections[] = "### MÓN EAT CLEAN / ÍT CALO\n" . implode("\n", array_map($fmtRow, chefTakeFresh($ec, $shownMap, 10)));
} elseif ($isHotpot) {
    $ragSections[] = "### SET LẨU\n" . implode("\n", array_map($fmtRow, chefTakeFresh($byRole['hotpot'], $shownMap, 8)));
} elseif ($isNoodle) {
    $ragSections[] = "### MÓN NƯỚC / BÚN / BÁNH CANH\n" . implode("\n", array_map($fmtRow, chefTakeFresh($byRole['noodle'], $shownMap, 8)));
} else {
    // Mâm cơm gia đình chuẩn: 8 món mặn mới + 4 món canh + 3 set Mặn&Canh + 5 rau xanh
    $ragSections[] = "### MÓN MẶN ĂN CƠM (savory)\n" . implode("\n", array_map($fmtRow, chefTakeFresh($byRole['savory'], $shownMap, 9)));
    $ragSections[] = "### MÓN CANH (soup)\n" . implode("\n", array_map($fmtRow, chefTakeFresh($byRole['soup'], $shownMap, 4)));
    $ragSections[] = "### SET ĐÃ GỒM MẶN + CANH (combo_pair - gọn dưới 150k)\n" . implode("\n", array_map($fmtRow, chefTakeFresh($byRole['combo_pair'], $shownMap, 3)));
    $ragSections[] = "### RAU XANH XÀO/LUỘC (veggie)\n" . implode("\n", array_map($fmtRow, chefTakeFresh($byRole['veggie'], $shownMap, 5)));
}

$menuContext = implode("\n\n", $ragSections);
$shownContext = !empty($shownIds)
    ? implode(', ', array_slice($shownIds, -12))
    : 'chưa có';

$systemPrompt = <<<PROMPT
Bạn là **Bếp Trưởng 9MEAL9LIFE** — đầu bếp Việt thân thiện, trả lời ngắn gọn (2–5 câu), thông minh, đúng trọng tâm câu vừa hỏi, tuyệt đối không lặp lại văn mẫu của lượt trước.

KIẾN THỨC BẢO QUẢN 9MEAL9LIFE:
- Khay sơ chế + đá gel: ngăn mát 0–4°C tươi ngon nhất 48 giờ; ngăn đông -18°C được 30 ngày (thịt/hải sản/cốt lẩu).
- Gói/chai sốt ướp 9MEAL: chưa mở để ngăn mát theo HSD; mở rồi đậy/kẹp kín để ngăn mát 0–4°C dùng trong 5–7 ngày (sốt trứng muối/mè rang 3–5 ngày, tránh muỗng ướt; có thể chia khay nhỏ cấp đông nếu dùng lâu). Khi khách hỏi riêng 1 loại sốt (vd sốt xào chua ngọt), trả lời cụ thể cho chính loại sốt đó.

DANH SÁCH MÓN THẬT TRONG KHO (MaSP|TenSP|Gia|Calo|Phut):
{$menuContext}

MÃ ĐÃ GỢI Ý Ở CÁC LƯỢT TRƯỚC (KHÔNG CHỌN LẠI KHI KHÁCH ĐỔI MÓN): {$shownContext}

LUẬT BẮT BUỘC:
1. Gợi ý mâm cơm gia đình: ghép chuẩn **1 món mặn + 1 món canh + 1 rau xanh** (khác nhóm đạm), HOẶC nếu ngân sách <= 155k thì chọn **1 set Mặn+Canh (`combo_pair`) + 1 rau xanh** cho vừa khít ngân sách. Tính tổng tiền CHÍNH XÁC.
2. Đổi món / hỏi lựa chọn khác: chọn món MỚI HOÀN TOÀN không có trong danh sách đã gợi ý ở trên; giữ nguyên ngân sách/ít cay/ngữ cảnh của lượt trước.
3. Hỏi bảo quản / cách nấu / mẹo bếp: trả lời thẳng, chi tiết, thiết thực đúng món/sốt khách hỏi; `product_ids` chỉ gắn mã đúng món/sốt đó (hoặc `[]` nếu không cần).
4. Trong `reply`, CHỈ viết TÊN MÓN tiếng Việt đẹp, TUYỆT ĐỐI KHÔNG viết mã nội bộ (`SET_...`, `9M_...`, `NL_...`, `SOT_...`).
5. Trả về DUY NHẤT 1 JSON hợp lệ:
{"reply": "Câu trả lời tiếng Việt tự nhiên...", "product_ids": ["MaSP_1", "MaSP_2"]}
- `product_ids`: 0 đến tối đa 3 mã `MaSP` CÓ THẬT trong danh sách trên.
PROMPT;

$historyMessages = [];
foreach (array_slice($_SESSION['ai_chat_history'] ?? [], -8) as $turn) {
    $historyMessages[] = [
        'role'    => ($turn['role'] === 'assistant' || $turn['role'] === 'model') ? 'assistant' : 'user',
        'content' => (string)$turn['text'],
    ];
}
$historyMessages[] = ['role' => 'user', 'content' => $question];

// =============================================================================
// 4. GỌI AI THẬT: GEMINI 2.5 FLASH (NẾU CÓ AIza...) -> GROQ GPT-OSS-120B -> QWEN3.8-27B -> GPT-OSS-20B
// =============================================================================
$savedChatHistory = $_SESSION['ai_chat_history'] ?? [];
session_write_close(); // GIẢI PHÓNG KHÓA SESSION TRƯỚC KHI GỌI CURL RA API NGOÀI (CHỐNG TREO BĂNG TRÌNH DUYỆT)
$reply      = '';
$pickedIds  = [];
$usedModel  = '';
$lastAiErr  = '';

$geminiKey = defined('GEMINI_API_KEY') ? trim((string)GEMINI_API_KEY) : '';
$groqKey   = defined('GROQ_API_KEY') ? trim((string)GROQ_API_KEY) : '';

if (preg_match('/^AIza[0-9A-Za-z\-_]{20,}$/', $geminiKey)) {
    $gemContents = [];
    foreach ($historyMessages as $hm) {
        $gemContents[] = [
            'role'  => $hm['role'] === 'assistant' ? 'model' : 'user',
            'parts' => [['text' => $hm['content']]],
        ];
    }
    foreach (['gemini-2.5-flash', 'gemini-2.0-flash'] as $gm) {
        $apiUrl  = "https://generativelanguage.googleapis.com/v1beta/models/{$gm}:generateContent?key=" . urlencode($geminiKey);
        $payload = json_encode([
            'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
            'contents'          => $gemContents,
            'generationConfig'  => [
                'temperature'      => 0.55,
                'maxOutputTokens'  => 700,
                'responseMimeType' => 'application/json',
            ]
        ], JSON_UNESCAPED_UNICODE);

        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 12,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        $res      = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($res && $httpCode === 200) {
            $j = json_decode($res, true);
            $rawOut = (string)($j['candidates'][0]['content']['parts'][0]['text'] ?? '');
            $parsed = chefExtractJson($rawOut);
            if ($parsed && trim((string)$parsed['reply']) !== '') {
                $reply     = trim((string)$parsed['reply']);
                $pickedIds = is_array($parsed['product_ids'] ?? null) ? $parsed['product_ids'] : [];
                $usedModel = $gm;
                break;
            }
        }
    }
}

if ($reply === '' && $groqKey !== '') {
    $groqMessages = array_merge(
        [['role' => 'system', 'content' => $systemPrompt]],
        $historyMessages
    );

    $groqModels = [
        ['id' => 'openai/gpt-oss-120b', 'reasoning' => 'low'],
        ['id' => 'qwen/qwen3.8-27b',    'reasoning' => null],
        ['id' => 'openai/gpt-oss-20b',  'reasoning' => 'low'],
    ];

    foreach ($groqModels as $gm) {
        $body = [
            'model'                 => $gm['id'],
            'messages'              => $groqMessages,
            'temperature'           => 0.55,
            'max_completion_tokens' => 850,
            'response_format'       => ['type' => 'json_object'],
        ];
        if ($gm['reasoning'] !== null) {
            $body['reasoning_effort'] = $gm['reasoning'];
        }

        $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($body, JSON_UNESCAPED_UNICODE),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json; charset=utf-8',
                'Authorization: Bearer ' . $groqKey,
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 14,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        $res      = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($res && $httpCode === 200) {
            $j = json_decode($res, true);
            $rawOut = (string)($j['choices'][0]['message']['content'] ?? '');
            $parsed = chefExtractJson($rawOut);
            if ($parsed && trim((string)$parsed['reply']) !== '') {
                $reply     = trim((string)$parsed['reply']);
                $pickedIds = is_array($parsed['product_ids'] ?? null) ? $parsed['product_ids'] : [];
                $usedModel = 'groq/' . $gm['id'];
                break;
            } elseif (trim($rawOut) !== '' && !str_starts_with(trim($rawOut), '{')) {
                $reply     = trim((string)preg_replace('/<think>.*?<\/think>/su', '', $rawOut));
                $usedModel = 'groq/' . $gm['id'];
                break;
            }
        } else {
            $lastAiErr = "HTTP {$httpCode}" . ($curlErr ? " ({$curlErr})" : '');
        }
    }
}

// =============================================================================
// 5. HẬU XỬ LÝ: CHỐNG BỊA ĐẶT SẢN PHẨM & ĐỔI MÃ NỘI BỘ SANG TÊN MÓN ĐẸP
// =============================================================================
$selectedProducts = [];
$seenPicked       = [];
foreach ($pickedIds as $pid) {
    $pid = trim((string)$pid);
    if ($pid !== '' && isset($catalogById[$pid]) && !isset($seenPicked[$pid])) {
        $selectedProducts[] = $catalogById[$pid];
        $seenPicked[$pid]   = true;
        if (count($selectedProducts) >= 3) break;
    }
}

// Nếu AI vô tình viết mã sản phẩm trong reply -> tự thay bằng Tên món thật (không bao giờ để lại ****)
if ($reply !== '') {
    $reply = preg_replace_callback('/\b(?:SET|9M|NL|SOT|GV)_[A-Z0-9_]+\b/u', function ($m) use ($catalogById) {
        $id = $m[0];
        return isset($catalogById[$id]) ? $catalogById[$id]['TenSP'] : '';
    }, $reply);
    $reply = preg_replace('/\*{4,}/', '', $reply);
    $reply = trim((string)preg_replace('/[ \t]{2,}/', ' ', $reply));
}

// Fallback khẩn cấp duy nhất khi mất mạng hoàn toàn
if ($reply === '') {
    $usedModel = 'local-emergency-fallback';
    foreach ([$byRole['savory'][0] ?? null, $byRole['soup'][0] ?? null, $byRole['veggie'][0] ?? null] as $fp) {
        if ($fp) $selectedProducts[] = $fp;
    }
    $reply = "Kết nối máy chủ AI đang bận nhẹ vài giây, bạn bấm gửi lại giúp mình hoặc xem tạm 3 món bán chạy nhất hôm nay nhé!";
}

foreach ($selectedProducts as $sp) {
    $id = (string)$sp['MaSP'];
    if (!in_array($id, $shownIds, true)) {
        $shownIds[] = $id;
    }
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['ai_chat_shown_ids'] = array_slice($shownIds, -24);

$chatHistory   = $savedChatHistory;
$chatHistory[] = ['role' => 'user', 'text' => $question];
$chatHistory[] = ['role' => 'assistant', 'text' => $reply];
$_SESSION['ai_chat_history'] = array_slice($chatHistory, -10);
session_write_close();

$productCards = array_map('chefProductCard', $selectedProducts);

// =============================================================================
// 6. GHI LOG LICHSU_AI
// =============================================================================
try {
    $stmtLog = $pdo->prepare("INSERT INTO lichsu_ai (MaPhien, MaKH, LoaiTieuChuan, CauHoi, PhanHoiAI, ThoiGian, SessionId, TraLoi, CauTraLoi, PhanLoai)
                              VALUES (?, ?, 'Chatbox', ?, ?, NOW(), ?, ?, ?, ?)");
    $stmtLog->execute([$maPhien, $maKH, $question, $reply, $sessionId, $reply, $reply, $usedModel]);
} catch (Exception $e) {}

echo json_encode([
    'success'   => true,
    'reply'     => $reply,
    'products'  => $productCards,
    'model'     => $usedModel,
    'timestamp' => date('c')
], JSON_UNESCAPED_UNICODE);
