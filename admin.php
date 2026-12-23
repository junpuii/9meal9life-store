<?php

// =============================================================================

// admin.php - Cổng Quản Trị Hệ Thống 9MEAL9LIFE

// Chuẩn Dark Emerald (#064E3B) · 100% Khớp CSDL 11 Bảng · Đầy đủ CRUD & In Phiếu Bếp

// =============================================================================

require_once __DIR__ . '/config/database.php';

// Tự động nâng cấp bảng lienhe & danhgia 1 lần mỗi session (tránh chạy 2 câu lệnh DDL SHOW COLUMNS trên mọi lần chuyển tab)
if (empty($_SESSION['_admin_schema_checked'])) {
    try {
        $colsLH = $pdo->query("SHOW COLUMNS FROM lienhe LIKE 'PhanHoi'")->fetchAll();
        if (empty($colsLH)) {
            $pdo->exec("ALTER TABLE lienhe ADD COLUMN PhanHoi TEXT NULL AFTER NoiDung, ADD COLUMN NgayPhanHoi DATETIME NULL AFTER PhanHoi");
        }
    } catch (Exception $e) {}
    try {
        $colsDG = $pdo->query("SHOW COLUMNS FROM danhgia LIKE 'PhanHoi'")->fetchAll();
        if (empty($colsDG)) {
            $pdo->exec("ALTER TABLE danhgia ADD COLUMN PhanHoi TEXT NULL AFTER BinhLuan, ADD COLUMN NgayPhanHoi DATETIME NULL AFTER PhanHoi");
        }
    } catch (Exception $e) {}
    $_SESSION['_admin_schema_checked'] = 1;
}



if (!function_exists('renderDeliverySlotBadge')) {
    function renderDeliverySlotBadge($slot): string {
        $slotStr = trim((string)$slot);
        // Remove any legacy emojis
        $slotStr = str_replace(['', '', '', '  '], ['', '', '', ' '], $slotStr);
        $slotStr = trim($slotStr);
        if ($slotStr === '') {
            $slotStr = 'Bữa trưa (10:00 - 11:30)';
        }

        if (mb_stripos($slotStr, 'Trưa') !== false) {
            $cleanText = (mb_stripos($slotStr, '10:00') !== false) ? 'Bữa trưa (10:00 - 11:30)' : $slotStr;
            return '<span class="badge-slot slot-lunch" title="Khung giờ giao trưa">' . e($cleanText) . '</span>';
        } elseif (mb_stripos($slotStr, 'Tối') !== false) {
            $cleanText = (mb_stripos($slotStr, '16:30') !== false) ? 'Bữa tối (16:30 - 18:30)' : $slotStr;
            return '<span class="badge-slot slot-dinner" title="Khung giờ giao tối">' . e($cleanText) . '</span>';
        }
        return '<span class="badge-slot" style="background:#F1F5F9;color:#475569">' . e($slotStr) . '</span>';
    }
}



if (!isAdmin()) {
    header('Location: login.php?error=access_denied');
    exit;
}

$currentUser = getCurrentUser();
$adminName = $_SESSION['user']['name'] ?? $_SESSION['admin_user']['HoTen'] ?? ($currentUser['name'] ?? 'Ban Quản Trị Hệ Thống');
$adminMssv = 'Admin';



$msg = '';

$msgType = 'success';
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$mealRecommendationGroups = require __DIR__ . '/includes/meal_recommendation_groups.php';

if (!function_exists('saveProductMealRecommendations')) {
    function saveProductMealRecommendations(PDO $pdo, string $productCode, array $selectedGroups, array $availableGroups): void
    {
        $typeStmt = $pdo->prepare("SELECT LoaiSP FROM sanpham WHERE MaSP = :masp");
        $typeStmt->execute([':masp' => $productCode]);
        $productType = $typeStmt->fetchColumn();
        if ($productType === false) {
            throw new RuntimeException("Không tìm thấy sản phẩm {$productCode} để cập nhật gợi ý.");
        }

        $deleteStmt = $pdo->prepare("DELETE FROM goiymon WHERE MaSP = :masp");
        $deleteStmt->execute([':masp' => $productCode]);
        if ($productType === 'sot') {
            return;
        }

        $insertStmt = $pdo->prepare("INSERT INTO goiymon (MaSP, Vibe, SlotKey) VALUES (:masp, :vibe, :slot)");
        $selectedGroups = array_unique(array_filter($selectedGroups, 'is_string'));
        foreach ($selectedGroups as $groupKey) {
            if (!isset($availableGroups[$groupKey])) {
                continue;
            }
            $group = $availableGroups[$groupKey];
            $insertStmt->execute([
                ':masp' => $productCode,
                ':vibe' => $group['vibe'],
                ':slot' => $group['slot'],
            ]);
        }
    }
}

if (!function_exists('saveProductImageUpload')) {
    function saveProductImageUpload(array $upload, string $productCode): ?string
    {
        $error = (int)($upload['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Không tải được ảnh lên. Vui lòng chọn lại tệp ảnh.');
        }
        if (($upload['size'] ?? 0) > 5 * 1024 * 1024) {
            throw new RuntimeException('Ảnh sản phẩm không được vượt quá 5 MB.');
        }

        $tmpPath = $upload['tmp_name'] ?? '';
        $imageInfo = $tmpPath !== '' ? @getimagesize($tmpPath) : false;
        $finfo = $tmpPath !== '' ? finfo_open(FILEINFO_MIME_TYPE) : false;
        $mime = $finfo ? finfo_file($finfo, $tmpPath) : false;
        if ($finfo) {
            finfo_close($finfo);
        }
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!$imageInfo || !isset($extensions[$mime])) {
            throw new RuntimeException('Ảnh phải là tệp JPG, PNG hoặc WEBP hợp lệ.');
        }

        $safeCode = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $productCode));
        $fileName = 'sp_' . $safeCode . '_' . bin2hex(random_bytes(5)) . '.' . $extensions[$mime];
        $imageDir = __DIR__ . DIRECTORY_SEPARATOR . 'images';
        if (!is_dir($imageDir) && !mkdir($imageDir, 0755, true) && !is_dir($imageDir)) {
            throw new RuntimeException('Không tạo được thư mục lưu ảnh sản phẩm.');
        }
        if (!is_writable($imageDir) || !move_uploaded_file($tmpPath, $imageDir . DIRECTORY_SEPARATOR . $fileName)) {
            throw new RuntimeException('Không lưu được ảnh sản phẩm. Vui lòng kiểm tra quyền ghi thư mục images.');
        }

        return 'images/' . $fileName;
    }
}


// Xử lý Xuất Báo Cáo Doanh Thu ra Excel/CSV (UTF-8 with BOM - Feature 3)
if ($action === 'export_revenue_csv' || $action === 'export_csv') {

    $stmtOrders = $pdo->query("SELECT MaDonHang, HoTenNguoiNhan, SoDienThoaiNhan, NgayDat, PhuongThucThanhToan, ThanhTien, TrangThai FROM donhang ORDER BY NgayDat DESC");

    $ordersToExport = $stmtOrders->fetchAll();



    $filename = "BaoCaoDoanhThu_9MEAL9LIFE_" . date('Ymd_His') . ".csv";

    header('Content-Type: text/csv; charset=UTF-8');

    header('Content-Disposition: attachment; filename="' . $filename . '"');

    header('Pragma: no-cache');

    header('Expires: 0');



    // Xuất UTF-8 BOM để Excel hiển thị tiếng Việt có dấu chuẩn 100%

    echo "\xEF\xBB\xBF";



    $output = fopen('php://output', 'w');

    fputcsv($output, ['Mã Đơn Hàng', 'Khách Hàng', 'Số Điện Thoại', 'Ngày Đặt', 'Phương Thức TT', 'Tổng Tiền (VNĐ)', 'Trạng Thái']);



    foreach ($ordersToExport as $row) {

        fputcsv($output, [

            sanitizeCsvCell($row['MaDonHang']),

            sanitizeCsvCell($row['HoTenNguoiNhan']),

            sanitizeCsvCell($row['SoDienThoaiNhan']),

            date('d/m/Y H:i', strtotime($row['NgayDat'])),

            sanitizeCsvCell($row['PhuongThucThanhToan']),

            number_format((float)$row['ThanhTien'], 0, ',', '.') . ' đ',

            sanitizeCsvCell($row['TrangThai'])

        ]);

    }

    fclose($output);

    exit;

}



// Xử lý In Phiếu Bếp (Kitchen Packing Ticket Print View)

if ($action === 'print_ticket') {
    $orderId = trim($_GET['order_id'] ?? '');
    $stmtO = $pdo->prepare("SELECT * FROM donhang WHERE MaDonHang = :id LIMIT 1");
    $stmtO->execute([':id' => $orderId]);
    $order = $stmtO->fetch();
    if (!$order) {
        die('Không tìm thấy đơn hàng!');
    }
    $stmtItems = $pdo->prepare("SELECT * FROM chitietdonhang WHERE MaDonHang = :id");
    $stmtItems->execute([':id' => $orderId]);
    $items = $stmtItems->fetchAll();

    if (file_exists(__DIR__ . '/views/admin/ticket.view.php')) {
        require_once __DIR__ . '/views/admin/ticket.view.php';
    } else {
        require_once __DIR__ . '/admin_views/ticket.view.php';
    }
    exit;
}



// Xử lý các tác vụ POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $msg = 'Phiên làm việc đã hết hạn hoặc mã bảo mật không hợp lệ (CSRF). Vui lòng thử lại.';
        $msgType = 'danger';
    } else {
        try {
            // 0. CẤP MỚI QUẢN TRỊ VIÊN (Action: create_admin)
            if ($action === 'create_admin') {
                $hoten    = strip_tags(trim($_POST['hoten'] ?? ''));
                $email    = strtolower(trim($_POST['email'] ?? ''));
                $sdt      = trim($_POST['sdt'] ?? '');
                $diachi   = strip_tags(trim($_POST['diachi'] ?? 'Văn Phòng Quản Trị 9MEAL9LIFE'));
                $password = (string)($_POST['password'] ?? '');
                $confirm  = (string)($_POST['confirm_password'] ?? '');
                $pwErr    = '';

                if ($hoten === '' || $email === '' || $sdt === '' || $password === '') {
                    throw new RuntimeException('Vui lòng điền đầy đủ Họ tên, Email, Số điện thoại và Mật khẩu quản trị.');
                } elseif (!isValidFullName($hoten)) {
                    throw new RuntimeException('Họ tên Quản trị viên phải gồm ít nhất 2 từ và chỉ chứa chữ cái.');
                } elseif (!isValidEmail($email)) {
                    throw new RuntimeException('Địa chỉ Email không đúng định dạng chuẩn.');
                } elseif (!isValidPhone($sdt)) {
                    throw new RuntimeException('Số điện thoại không hợp lệ hoặc là số rác. Vui lòng nhập đúng SĐT di động 10 số Việt Nam.');
                } elseif (!validateStrongPassword($password, $pwErr, true)) {
                    throw new RuntimeException($pwErr);
                } elseif ($password !== $confirm) {
                    throw new RuntimeException('Xác nhận mật khẩu không trùng khớp.');
                } else {
                    $checkStmt = $pdo->prepare("SELECT MaKH FROM khachhang WHERE LOWER(TRIM(Email)) = LOWER(:email) OR SoDienThoai = :sdt LIMIT 1");
                    $checkStmt->execute([':email' => $email, ':sdt' => $sdt]);
                    if ($checkStmt->fetch()) {
                        throw new RuntimeException('Email hoặc Số điện thoại này đã tồn tại trong hệ thống (trùng lặp).');
                    } else {
                        $hash = password_hash($password, PASSWORD_BCRYPT);
                        $insStmt = $pdo->prepare("
                            INSERT INTO khachhang (HoTen, Email, MatKhau, PasswordVersion, SoDienThoai, DiaChi, VaiTro)
                            VALUES (:hoten, :email, :matkhau, 1, :sdt, :diachi, 'admin')
                        ");
                        $insStmt->execute([
                            ':hoten'   => $hoten,
                            ':email'   => $email,
                            ':matkhau' => $hash,
                            ':sdt'     => $sdt,
                            ':diachi'  => $diachi
                        ]);
                        $msg = 'Cấp mới tài khoản Quản Trị Viên thành công!';
                        $msgType = 'success';
                    }
                }
            }

            // 0b. THU HỒI QUYỀN QUẢN TRỊ VIÊN (Action: revoke_admin)
            if ($action === 'revoke_admin') {
                $targetId = (int)($_POST['admin_id'] ?? 0);
                $myId = (int)($currentUser['id'] ?? 0);
                if ($targetId <= 0) {
                    throw new RuntimeException('ID tài khoản quản trị không hợp lệ.');
                }
                if ($targetId === $myId) {
                    throw new RuntimeException('Bạn không thể tự thu hồi quyền Quản trị của chính mình.');
                }
                $totalAdmins = (int)$pdo->query("SELECT COUNT(*) FROM khachhang WHERE VaiTro = 'admin'")->fetchColumn();
                if ($totalAdmins <= 1) {
                    throw new RuntimeException('Hệ thống phải duy trì tối thiểu 1 Quản trị viên hoạt động.');
                }
                $revStmt = $pdo->prepare("UPDATE khachhang SET VaiTro = 'khachhang', PasswordVersion = PasswordVersion + 1 WHERE MaKH = :id AND VaiTro = 'admin'");
                $revStmt->execute([':id' => $targetId]);
                if ($revStmt->rowCount() !== 1) {
                    throw new RuntimeException('Không tìm thấy tài khoản Quản trị viên để thu hồi quyền.');
                }
                $msg = "Đã thu hồi quyền Quản trị viên của tài khoản #{$targetId} và đăng xuất các phiên cũ thành công!";
                $msgType = 'success';
            }

            // 1. CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG & HỦY HOÀN KHO (UC21)

    if ($action === 'update_order_status') {

        $orderId = trim($_POST['order_id'] ?? '');

        $newStatus = trim($_POST['status'] ?? '');

        $allowedStatuses = ['Bếp nhận đơn', 'Bếp đang sơ chế', 'Bếp đang sơ chế & đóng gói', 'Shipper đang giao', 'Đã giao thành công', 'Đã hủy'];

        

        if (in_array($newStatus, $allowedStatuses, true) && $orderId !== '') {

            // Lấy trạng thái hiện tại

            $check = $pdo->prepare("SELECT TrangThai FROM donhang WHERE MaDonHang = :id");

            $check->execute([':id' => $orderId]);

            $currentStatus = $check->fetchColumn();



            // Nếu chuyển sang Đã hủy và trước đó chưa hủy -> Hoàn tồn kho & trừ lại LuotBan đồng bộ (UC21)
            if ($newStatus === 'Đã hủy' && $currentStatus !== 'Đã hủy') {
                $itemsStmt = $pdo->prepare("SELECT MaSP, SoLuong FROM chitietdonhang WHERE MaDonHang = :id");
                $itemsStmt->execute([':id' => $orderId]);
                $items = $itemsStmt->fetchAll();
                $upStock = $pdo->prepare("UPDATE sanpham SET TonKho = TonKho + :qty, LuotBan = GREATEST(0, LuotBan - :qty2) WHERE MaSP = :masp");
                foreach ($items as $item) {
                    $qty = (int)$item['SoLuong'];
                    $upStock->execute([':qty' => $qty, ':qty2' => $qty, ':masp' => $item['MaSP']]);
                }
            } elseif ($currentStatus === 'Đã hủy' && $newStatus !== 'Đã hủy') {
                // Nếu phục hồi từ Đã hủy sang trạng thái hoạt động -> Trừ lại tồn kho & cộng lại LuotBan tương ứng
                $itemsStmt = $pdo->prepare("SELECT MaSP, SoLuong FROM chitietdonhang WHERE MaDonHang = :id");
                $itemsStmt->execute([':id' => $orderId]);
                $items = $itemsStmt->fetchAll();
                $upStock = $pdo->prepare("UPDATE sanpham SET TonKho = GREATEST(0, TonKho - :qty), LuotBan = LuotBan + :qty2 WHERE MaSP = :masp");
                foreach ($items as $item) {
                    $qty = (int)$item['SoLuong'];
                    $upStock->execute([':qty' => $qty, ':qty2' => $qty, ':masp' => $item['MaSP']]);
                }
            }



            $stmt = $pdo->prepare("UPDATE donhang SET TrangThai = :st WHERE MaDonHang = :id");

            $stmt->execute([':st' => $newStatus, ':id' => $orderId]);

            $msg = "Đã cập nhật trạng thái đơn hàng {$orderId} thành “{$newStatus}”.";

            $_SESSION['_admin_sync_broadcast'] = [
                'type' => 'ORDER_STATUS_CHANGED',
                'orderId' => $orderId,
                'status' => $newStatus
            ];

        }

    }



    // 2. NHẬP THÊM TỒN KHO NHANH (Restock)

    if ($action === 'restock_product') {

        $maSP = trim($_POST['ma_sp'] ?? '');

        $addQty = (int)($_POST['add_qty'] ?? 0);

        if ($maSP !== '' && $addQty > 0) {

            $stmt = $pdo->prepare("UPDATE sanpham SET TonKho = TonKho + :qty WHERE MaSP = :masp");

            $stmt->execute([':qty' => $addQty, ':masp' => $maSP]);

            $msg = "Đã bổ sung thêm +{$addQty} suất vào tồn kho món {$maSP}.";

        }

    }



    // 3. THÊM SẢN PHẨM MỚI (Product Create - Hỗ trợ cả 3 loại: nguyen_lieu, sot, set_mon)

    if ($action === 'create_product') {

        $maSP      = strtoupper(trim($_POST['ma_sp'] ?? ''));

        $tenSP     = trim($_POST['ten_sp'] ?? '');

        $maDM      = (int)($_POST['ma_dm'] ?? 1);

        $loaiSP    = trim($_POST['loai_sp'] ?? 'nguyen_lieu');

        if (!in_array($loaiSP, ['set_mon', 'nguyen_lieu', 'sot', 'gia_vi'], true)) {
            $loaiSP = 'nguyen_lieu';
        }

        $giaBan    = (float)($_POST['gia_ban'] ?? 0);

        $giaGoc    = (float)($_POST['gia_goc'] ?? 0);

        $donViTinh = trim($_POST['don_vi_tinh'] ?? 'Khay 300g');

        $tonKho    = max(0, (int)($_POST['ton_kho'] ?? 50));

        $calo      = (int)($_POST['calo'] ?? 250);

        $thoiGian  = (int)($_POST['thoi_gian_nau'] ?? 9);

        $hinhAnh   = trim($_POST['hinh_anh'] ?? 'images/baroi_khotieu.jpg');

        $mota      = trim($_POST['mota'] ?? '');

        $thanhPhan = trim($_POST['thanhphan'] ?? '');

        $huongDan  = trim($_POST['huongdan'] ?? '');
        if ($maSP === '' || $tenSP === '' || $giaBan <= 0) {

            throw new RuntimeException('Vui lòng nhập đầy đủ Mã sản phẩm, Tên món và Giá bán hợp lệ.');

        }

        $uploadedImage = saveProductImageUpload($_FILES['hinh_anh_file'] ?? [], $maSP);
        if ($uploadedImage !== null) {
            $hinhAnh = $uploadedImage;
        }


        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("
                INSERT INTO sanpham (MaSP, TenSP, MaDM, LoaiSP, GiaBan, GiaGoc, DonViTinh, HinhAnh, MoTa, ThanhPhan, Calo, ThoiGianNau, TonKho, HuongDanNau)
                VALUES (:masp, :tensp, :madm, :loaisp, :giaban, :giagoc, :donvitinh, :hinhanh, :mota, :thanhphan, :calo, :thoigian, :tonkho, :huongdan)
            ");
            $stmt->execute([
                ':masp'      => $maSP,
                ':tensp'     => $tenSP,
                ':madm'      => $maDM,
                ':loaisp'    => $loaiSP,
                ':giaban'    => $giaBan,
                ':giagoc'    => $giaGoc > 0 ? $giaGoc : null,
                ':donvitinh' => $donViTinh,
                ':hinhanh'   => $hinhAnh,
                ':mota'      => $mota,
                ':thanhphan' => $thanhPhan,
                ':calo'      => $calo,
                ':thoigian'  => $thoiGian,
                ':tonkho'    => $tonKho,
                ':huongdan'  => $huongDan,
            ]);
            saveProductMealRecommendations(
                $pdo,
                $maSP,
                is_array($_POST['nhom_goi_y'] ?? null) ? $_POST['nhom_goi_y'] : [],
                $mealRecommendationGroups
            );
            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        $msg = "Đã thêm thành công sản phẩm “{$tenSP}” ({$maSP}) thuộc loại [{$loaiSP}].";

    }



    // 4. CẬP NHẬT TOÀN DIỆN MÓN ĂN & TẢI ẢNH (Update Product Full & Image Upload)
    if ($action === 'update_product_full') {
        $maSP        = trim($_POST['ma_sp'] ?? '');
        $tenSP       = trim($_POST['ten_sp'] ?? '');
        $maDM        = (int)($_POST['ma_dm'] ?? 1);
        $giaBan      = (float)($_POST['gia_ban'] ?? 0);
        $giaGoc      = (float)($_POST['gia_goc'] ?? 0);
        $tonKho      = max(0, (int)($_POST['ton_kho'] ?? 0));
        $donViTinh   = trim($_POST['don_vi_tinh'] ?? 'Suất');
        $calo        = max(0, (int)($_POST['calo'] ?? 0));
        $thoiGianNau = max(0, (int)($_POST['thoi_gian_nau'] ?? 9));
        $moTa        = trim($_POST['mo_ta'] ?? '');
        $thanhPhan   = trim($_POST['thanh_phan'] ?? '');
        $hinhAnh     = trim($_POST['hinh_anh_path'] ?? '');

        if ($maSP === '' || $tenSP === '' || $giaBan <= 0) {
            throw new RuntimeException('Vui lòng nhập tên món và giá bán hợp lệ.');
        }
        if ($hinhAnh === '') {
            $imageStmt = $pdo->prepare("SELECT HinhAnh FROM sanpham WHERE MaSP = :masp");
            $imageStmt->execute([':masp' => $maSP]);
            $hinhAnh = (string)$imageStmt->fetchColumn();
        }
        $uploadedImage = saveProductImageUpload($_FILES['hinh_anh_file'] ?? [], $maSP);
        if ($uploadedImage !== null) {
            $hinhAnh = $uploadedImage;
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("
                UPDATE sanpham 
                SET TenSP = :ten, MaDM = :madm, GiaBan = :giaban, GiaGoc = :giagoc, TonKho = :ton, 
                    DonViTinh = :dvt, Calo = :calo, ThoiGianNau = :thoigian, MoTa = :mota, 
                    ThanhPhan = :thanhphan, HinhAnh = :hinhanh
                WHERE MaSP = :masp
            ");
            $stmt->execute([
                ':ten'       => $tenSP,
                ':madm'      => $maDM,
                ':giaban'    => $giaBan,
                ':giagoc'    => $giaGoc > 0 ? $giaGoc : null,
                ':ton'       => $tonKho,
                ':dvt'       => $donViTinh,
                ':calo'      => $calo,
                ':thoigian'  => $thoiGianNau,
                ':mota'      => $moTa,
                ':thanhphan' => $thanhPhan,
                ':hinhanh'   => $hinhAnh,
                ':masp'      => $maSP
            ]);
            if ($stmt->rowCount() === 0) {
                $existsStmt = $pdo->prepare("SELECT COUNT(*) FROM sanpham WHERE MaSP = :masp");
                $existsStmt->execute([':masp' => $maSP]);
                if ((int)$existsStmt->fetchColumn() === 0) {
                    throw new RuntimeException("Không tìm thấy sản phẩm {$maSP} để cập nhật.");
                }
            }
            saveProductMealRecommendations(
                $pdo,
                $maSP,
                is_array($_POST['nhom_goi_y'] ?? null) ? $_POST['nhom_goi_y'] : [],
                $mealRecommendationGroups
            );
            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
        $msg = "Đã cập nhật toàn diện thông tin & hình ảnh món ăn: {$tenSP} ({$maSP}) thành công!";
        $msgType = "success";
    }

    if ($action === 'update_product') {

        $maSP   = trim($_POST['ma_sp'] ?? '');

        $tenSP  = trim($_POST['ten_sp'] ?? '');

        $giaBan = (float)($_POST['gia_ban'] ?? 0);

        $tonKho = max(0, (int)($_POST['ton_kho'] ?? 0));

        $maDM   = (int)($_POST['ma_dm'] ?? 1);



        if ($maSP !== '' && $tenSP !== '' && $giaBan > 0) {

            $stmt = $pdo->prepare("

                UPDATE sanpham

                SET TenSP = :tensp, GiaBan = :giaban, TonKho = :tonkho, MaDM = :madm

                WHERE MaSP = :masp

            ");

            $stmt->execute([

                ':tensp'  => $tenSP,

                ':giaban' => $giaBan,

                ':tonkho' => $tonKho,

                ':madm'   => $maDM,

                ':masp'   => $maSP

            ]);

            $msg = "Đã cập nhật thông tin sản phẩm {$maSP}.";

        }

    }



    // 5. XÓA MÂM CƠM

    if ($action === 'delete_product') {

        $maSP = trim($_POST['ma_sp'] ?? '');

        if ($maSP !== '') {

            $referenceCounts = [];
            foreach (['chitietdonhang', 'chitietgiohang', 'danhgia', 'yeuthich'] as $table) {
                $referenceStmt = $pdo->prepare("SELECT COUNT(*) FROM `{$table}` WHERE MaSP = :masp");
                $referenceStmt->execute([':masp' => $maSP]);
                $referenceCounts[$table] = (int)$referenceStmt->fetchColumn();
            }
            if (array_sum($referenceCounts) > 0) {
                throw new RuntimeException('Không thể xóa sản phẩm này vì đã có đơn hàng, giỏ hàng hoặc đánh giá liên quan. Hãy đặt tồn kho về 0 để ngừng bán mà vẫn giữ lịch sử.');
            }

            $stmt = $pdo->prepare("DELETE FROM sanpham WHERE MaSP = :masp");

            $stmt->execute([':masp' => $maSP]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException("Không tìm thấy sản phẩm {$maSP} để xóa.");
            }
            $msg = "Đã xóa sản phẩm {$maSP}.";

        }

    }



    // 6. THÊM / SỬA DANH MỤC (Category CRUD)

    if ($action === 'create_category') {

        $tenDM = trim($_POST['ten_dm'] ?? '');

        $moTa  = trim($_POST['mo_ta'] ?? '');

        if ($tenDM !== '') {

            $stmt = $pdo->prepare("INSERT INTO danhmuc (TenDM, MoTa) VALUES (:ten, :mota)");

            $stmt->execute([':ten' => $tenDM, ':mota' => $moTa]);

            $msg = "Đã tạo nhóm danh mục “{$tenDM}”.";

        }

    }

    if ($action === 'edit_category') {
        $maDM  = (int)($_POST['ma_dm'] ?? 0);
        $tenDM = trim($_POST['ten_dm'] ?? '');
        $moTa  = trim($_POST['mo_ta'] ?? '');
        if ($maDM <= 0 || $tenDM === '') {
            throw new RuntimeException("Tên danh mục không được để trống và ID danh mục phải hợp lệ!");
        }
        $stmt = $pdo->prepare("UPDATE danhmuc SET TenDM = :ten, MoTa = :mota WHERE MaDM = :madm");
        $stmt->execute([':ten' => $tenDM, ':mota' => $moTa, ':madm' => $maDM]);
        $msg = "Đã cập nhật danh mục #{$maDM} ({$tenDM}) thành công!";
        $msgType = 'success';
    }

    if ($action === 'delete_category') {

        $maDM = (int)($_POST['ma_dm'] ?? 0);

        $chk = $pdo->prepare("SELECT COUNT(*) FROM sanpham WHERE MaDM = :madm");

        $chk->execute([':madm' => $maDM]);

        if ($chk->fetchColumn() > 0) {

            throw new RuntimeException("Không thể xóa danh mục này vì đang có sản phẩm thuộc danh mục. Hãy chuyển hoặc xóa sản phẩm trước!");

        } else {

            $del = $pdo->prepare("DELETE FROM danhmuc WHERE MaDM = :madm");

            $del->execute([':madm' => $maDM]);

            $msg = "Đã xóa danh mục #{$maDM}.";

        }

    }



        // 7. XỬ LÝ TRẢ LỜI & ĐÁNH DẤU GÓP Ý KHÁCH HÀNG (REAL FEEDBACK REPLY & RESOLVE)
    if ($action === 'reply_feedback' || $action === 'resolve_feedback') {
        $maLH = (int)($_POST['ma_lh'] ?? $_POST['id'] ?? 0);
        $replyText = trim($_POST['noi_dung_phan_hoi'] ?? '');
        if ($maLH > 0) {
            if ($replyText !== '') {
                $stmt = $pdo->prepare("UPDATE lienhe SET TrangThai = 'Đã phản hồi', PhanHoi = :reply, NgayPhanHoi = NOW() WHERE MaLH = :id");
                $stmt->execute([':reply' => $replyText, ':id' => $maLH]);
                $msg = "Đã gửi phản hồi thành công cho khách hàng tại thư góp ý #{$maLH}!";
                $msgType = 'success';
            } else {
                $stmt = $pdo->prepare("UPDATE lienhe SET TrangThai = 'Đã phản hồi', PhanHoi = COALESCE(NULLIF(PhanHoi, ''), 'Đã xử lý & giải quyết yêu cầu'), NgayPhanHoi = COALESCE(NgayPhanHoi, NOW()) WHERE MaLH = :id");
                $stmt->execute([':id' => $maLH]);
                $msg = "Đã đánh dấu đã xử lý góp ý #{$maLH} thành công!";
                $msgType = 'success';
            }
        }
    }

    // 7b. XỬ LÝ PHẢN HỒI ĐÁNH GIÁ MÓN ĂN (REVIEW REPLY)
    if ($action === 'reply_review') {
        $maDG = (int)($_POST['ma_dg'] ?? $_POST['id'] ?? 0);
        $replyText = trim($_POST['noi_dung_phan_hoi'] ?? '');
        if ($maDG <= 0 || $replyText === '') {
            throw new RuntimeException("Vui lòng nhập nội dung phản hồi cho đánh giá của khách hàng!");
        }
        $stmt = $pdo->prepare("UPDATE danhgia SET PhanHoi = :reply, NgayPhanHoi = NOW() WHERE MaDanhGia = :id");
        $stmt->execute([':reply' => $replyText, ':id' => $maDG]);
        $msg = "Đã lưu phản hồi đánh giá món ăn #{$maDG} thành công!";
        $msgType = 'success';
    }

    // 8. QUẢN LÝ MÃ GIẢM GIÁ (Voucher Management - Feature 4)

    if ($action === 'create_voucher') {

        $maCode = strtoupper(trim($_POST['ma_code'] ?? ''));

        $loaiGiam = trim($_POST['loai_giam'] ?? 'percent');

        $giaTri = (float)($_POST['gia_tri'] ?? 0);

        $donToiThieu = (float)($_POST['don_toi_thieu'] ?? 0);

        $ngayHetHan = !empty($_POST['ngay_het_han']) ? trim($_POST['ngay_het_han']) : null;

        $moTa = trim($_POST['mo_ta'] ?? '');

        $soLuong = max(1, (int)($_POST['so_luong'] ?? 100));

        if (empty($maCode)) {
            throw new RuntimeException("Mã voucher không được để trống!");
        }
        if ($giaTri <= 0) {
            throw new RuntimeException("Giá trị giảm giá phải lớn hơn 0!");
        }
        if ($loaiGiam === 'percent' && $giaTri > 100) {
            throw new RuntimeException("Mức giảm phần trăm không được vượt quá 100%!");
        }
        if ($donToiThieu < 0) {
            throw new RuntimeException("Đơn hàng tối thiểu không được âm!");
        }

        $chk = $pdo->prepare("SELECT COUNT(*) FROM magiamgia WHERE MaCode = :code1 OR MaVoucher = :code2");

        $chk->execute([':code1' => $maCode, ':code2' => $maCode]);

        if ($chk->fetchColumn() > 0) {

            throw new RuntimeException("Mã voucher {$maCode} đã tồn tại trong hệ thống!");

        }



        $phanTramGiam = ($loaiGiam === 'percent') ? (int)$giaTri : 0;

        $giamToiDa = ($loaiGiam === 'fixed') ? $giaTri : 0;



        $stmt = $pdo->prepare("INSERT INTO magiamgia (MaCode, MaVoucher, LoaiGiam, GiaTri, DonToiThieu, NgayHetHan, TrangThai, MoTa, PhanTramGiam, GiamToiDa, SoLuong, ConLai, DaDung) VALUES (:code, :vcode, :loai, :giatri, :mintoithieu, :hethan, 1, :mota, :pt, :maxgiam, :sl1, :sl2, 0)");

        $stmt->execute([

            ':code' => $maCode,

            ':loai' => $loaiGiam,

            ':giatri' => $giaTri,

            ':mintoithieu' => $donToiThieu,

            ':hethan' => $ngayHetHan,

            ':mota' => $moTa,

            ':pt' => $phanTramGiam,

            ':maxgiam' => $giamToiDa,

            ':vcode' => $maCode,

            ':sl1' => $soLuong,

            ':sl2' => $soLuong

        ]);

        $msg = "Đã tạo mới mã giảm giá {$maCode} thành công.";

    }



    if ($action === 'toggle_voucher') {

        $maCode = trim($_POST['ma_code'] ?? '');

        if ($maCode !== '') {

            $stmt = $pdo->prepare("UPDATE magiamgia SET TrangThai = IF(TrangThai = 1, 0, 1) WHERE MaCode = :code1 OR MaVoucher = :code2");

            $stmt->execute([':code1' => $maCode, ':code2' => $maCode]);

            $msg = "Đã thay đổi trạng thái hoạt động của mã {$maCode}.";

        }

    }



        if ($action === 'create_article') {

        $tieuDe = trim($_POST['tieu_de'] ?? '');

        $moTaNgan = trim($_POST['mo_ta_ngan'] ?? '');

        $noiDung = trim($_POST['noi_dung'] ?? '');

        $hinhAnh = trim($_POST['hinh_anh'] ?? 'images/9m_gd_baroi.jpg');

        $tacGia = trim($_POST['tac_gia'] ?? 'Bếp Trưởng 9MEAL9LIFE');

        $thoiGian = trim($_POST['thoi_gian_nau'] ?? '9 Phút');

        $khauPhan = trim($_POST['khau_phan'] ?? '2-4 Người');

        $calo = max(100, (int)($_POST['calo'] ?? 550));

        $rawIds = $_POST['nguyen_lieu_ids'] ?? [];

        $nguyenLieuIds = is_array($rawIds) ? implode(',', array_filter(array_map('trim', $rawIds))) : trim($rawIds);



        if (empty($tieuDe)) {

            throw new RuntimeException("Tiêu đề bài viết không được để trống!");

        }



        $stmt = $pdo->prepare("INSERT INTO camnang (TieuDe, MoTaNgan, NoiDung, HinhAnh, TacGia, ThoiGianNau, KhauPhan, Calo, NguyenLieuIds) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([$tieuDe, $moTaNgan, $noiDung, $hinhAnh, $tacGia, $thoiGian, $khauPhan, $calo, $nguyenLieuIds]);

        $msg = "Đã đăng bài viết cẩm nang '{$tieuDe}' thành công!";

    }



    if ($action === 'delete_article') {

        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {

            $stmt = $pdo->prepare("DELETE FROM camnang WHERE MaBaiViet = ?");

            $stmt->execute([$id]);

            $msg = "Đã xóa bài viết cẩm nang mã #{$id}.";

        }

    }



    if ($action === 'delete_voucher') {

        $maCode = trim($_POST['ma_code'] ?? '');

        if ($maCode !== '') {

            $stmt = $pdo->prepare("DELETE FROM magiamgia WHERE MaCode = :code1 OR MaVoucher = :code2");

            $stmt->execute([':code1' => $maCode, ':code2' => $maCode]);

            $msg = "Đã xóa mã voucher {$maCode}.";

        }

    }



        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($e->getCode() == 23000 || strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $msg = 'Dữ liệu bị trùng lặp trong hệ thống (Email, Số điện thoại hoặc Mã đã tồn tại). Vui lòng kiểm tra lại!';
            } else {
                error_log('[9MEAL9LIFE Admin DB Error] ' . $e->getMessage());
                $msg = 'Đã xảy ra lỗi cơ sở dữ liệu khi xử lý yêu cầu. Vui lòng thử lại sau.';
            }
            $msgType = 'danger';
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $msg = $e->getMessage();
            $msgType = 'danger';
        }
    }
}

// Chọn tab trước để tránh chạy truy vấn biểu đồ ở các màn quản trị khác.
$validTabs = [
    'dashboard',
    'orders',
    'products',
    'categories',
    'vouchers',
    'customers',
    'reviews',
    'feedback',
    'articles',
    'camnang',
    'ai_logs',
    'admins'
];
$activeTab = $_GET['tab'] ?? 'dashboard';
if (!in_array($activeTab, $validTabs, true)) {
    $activeTab = 'dashboard';
}
if ($activeTab === 'camnang') {
    $activeTab = 'articles';
}

// LẤY DỮ LIỆU BÁO CÁO & THỐNG KÊ DASHBOARD

$statOrders = (int)$pdo->query("SELECT COUNT(*) FROM donhang")->fetchColumn();

$statRevenue = (float)$pdo->query("SELECT COALESCE(SUM(ThanhTien), 0) FROM donhang WHERE TrangThai != 'Đã hủy'")->fetchColumn();

$statCustomers = (int)$pdo->query("SELECT COUNT(*) FROM khachhang WHERE VaiTro = 'khachhang'")->fetchColumn();

$statProducts = (int)$pdo->query("SELECT COUNT(*) FROM sanpham")->fetchColumn();

$statLowStock = (int)$pdo->query("SELECT COUNT(*) FROM sanpham WHERE TonKho < 10")->fetchColumn();

$statNewOrders = (int)$pdo->query("SELECT COUNT(*) FROM donhang WHERE TrangThai IN ('Bếp nhận đơn', 'Đang chờ xử lý')")->fetchColumn();

$statUnreadFeedback = (int)$pdo->query("SELECT COUNT(*) FROM lienhe WHERE TrangThai = 'Chưa phản hồi' OR TrangThai IS NULL")->fetchColumn();



// Lấy danh sách sản phẩm sắp hết hàng (< 10)


// =============================================================================
// BACKEND DATA AGGREGATION PIPELINE: ADVANCED SAAS ANALYTICS (CHART.JS V4)
// =============================================================================
$aiTotalCalls = 0;
if (in_array($activeTab, ['dashboard', 'ai_logs'], true)) {
    $aiTotalCalls = (int)$pdo->query("SELECT COUNT(*) FROM lichsu_ai")->fetchColumn();
}

if ($activeTab === 'dashboard') {
// Lấy ngày hiện tại chuẩn từ MySQL để luôn đồng bộ tuyệt đối 100%
$todayStr = $pdo->query("SELECT CURDATE()")->fetchColumn() ?: date('Y-m-d');
$todayTs = strtotime($todayStr);

$chartOrdersRaw = $pdo->query("
    SELECT DATE(NgayDat) as Ngay, 
           SUM(ThanhTien) as DoanhThu, 
           COUNT(*) as SoDon
    FROM donhang 
    WHERE TrangThai NOT IN ('Đã hủy') 
      AND NgayDat >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY DATE(NgayDat)
    ORDER BY Ngay ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Tổng số lượng món đã bán toàn thời gian (không tính đơn hủy)
$totalSoldItems = (int)$pdo->query("
    SELECT COALESCE(SUM(ct.SoLuong), 0)
    FROM chitietdonhang ct
    JOIN donhang dh ON ct.MaDonHang = dh.MaDonHang
    WHERE dh.TrangThai NOT IN ('Đã hủy')
")->fetchColumn();

// Timeline 30 ngày đầy đủ liên tục, kết thúc đúng ngày hiện tại của hệ thống (kể cả hôm nay 14/11/2026)
$revenueTimeline = [];
for ($i = 29; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days", $todayTs));
    $revenueTimeline[$d] = [
        'date' => date('d/m', strtotime($d)), 
        'fullDate' => $d, 
        'revenue' => 0, 
        'orders' => 0
    ];
}
foreach ($chartOrdersRaw as $row) {
    if (isset($revenueTimeline[$row['Ngay']])) {
        $revenueTimeline[$row['Ngay']]['revenue'] = (float)$row['DoanhThu'];
        $revenueTimeline[$row['Ngay']]['orders'] = (int)$row['SoDon'];
    }
}
$revenueTimelineData = array_values($revenueTimeline);

// Query 2: Thống kê số lượng món bán & cơ cấu món theo danh mục theo từng khung thời gian 7, 14, 30 ngày
$soldByTimeframe = [];
$categoryByTimeframe = [];
foreach ([7, 14, 30] as $days) {
    // Tổng số lượng món bán trong khung ngày (không tính đơn hủy)
    $stmtSold = $pdo->prepare("
        SELECT COALESCE(SUM(ct.SoLuong), 0)
        FROM chitietdonhang ct
        JOIN donhang dh ON ct.MaDonHang = dh.MaDonHang
        WHERE dh.TrangThai NOT IN ('Đã hủy')
          AND dh.NgayDat >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
    ");
    $stmtSold->execute([':days' => $days]);
    $soldByTimeframe[$days] = (int)$stmtSold->fetchColumn();

    $catStmt = $pdo->prepare("
        SELECT COALESCE(dm.TenDM, 'Khác') as TenDM,
               COALESCE(dm.MaDM, 0) as MaDM,
               SUM(ct.SoLuong) as TongSoLuong,
               SUM(ct.ThanhTien) as TongDoanhThu
        FROM chitietdonhang ct
        JOIN sanpham sp ON ct.MaSP = sp.MaSP
        LEFT JOIN danhmuc dm ON sp.MaDM = dm.MaDM
        JOIN donhang dh ON ct.MaDonHang = dh.MaDonHang
        WHERE dh.TrangThai NOT IN ('Đã hủy')
          AND dh.NgayDat >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
        GROUP BY dm.MaDM, dm.TenDM
        ORDER BY TongSoLuong DESC
        LIMIT 5
    ");
    $catStmt->execute([':days' => $days]);
    $catRows = $catStmt->fetchAll(PDO::FETCH_ASSOC);
    $categoryByTimeframe[$days] = $catRows;
}

// Smart Date Range Fallback: Tự động chọn mốc có dữ liệu (14 hoặc 30 ngày) nếu 7 ngày không có đơn
$defaultDays = 7;
if (($soldByTimeframe[7] ?? 0) === 0) {
    if (($soldByTimeframe[14] ?? 0) > 0) {
        $defaultDays = 14;
    } elseif (($soldByTimeframe[30] ?? 0) > 0) {
        $defaultDays = 30;
    }
}

// Khởi tạo danh mục ban đầu theo dải ngày thông minh
$categoryShareRaw = !empty($categoryByTimeframe[$defaultDays]) ? $categoryByTimeframe[$defaultDays] : (!empty($categoryByTimeframe[30]) ? $categoryByTimeframe[30] : []);

if (empty($categoryShareRaw)) {
    $categoryShareRaw = $pdo->query("
        SELECT dm.TenDM, COUNT(sp.MaSP) as TongSoLuong, 0 as TongDoanhThu
        FROM danhmuc dm
        LEFT JOIN sanpham sp ON dm.MaDM = sp.MaDM
        GROUP BY dm.MaDM, dm.TenDM
        ORDER BY TongSoLuong DESC
        LIMIT 5
    ")->fetchAll(PDO::FETCH_ASSOC);
    $categoryByTimeframe[7] = $categoryByTimeframe[14] = $categoryByTimeframe[30] = $categoryShareRaw;
}

// Query 3: Phân bổ 2 Khung giờ giao hàng & Tương tác Bếp Trưởng AI
$slotStatsRaw = $pdo->query("
    SELECT 
        SUM(CASE WHEN KhungGioGiao LIKE '%Trưa%' OR KhungGioGiao LIKE '%10:00%' THEN 1 ELSE 0 END) as DonTrua,
        SUM(CASE WHEN KhungGioGiao LIKE '%Tối%' OR KhungGioGiao LIKE '%16:30%' THEN 1 ELSE 0 END) as DonToi
    FROM donhang 
    WHERE TrangThai NOT IN ('Đã hủy')
")->fetch(PDO::FETCH_ASSOC);

$analyticsJson = json_encode([
    'defaultDays'       => $defaultDays,
    'timeline'          => $revenueTimelineData,
    'categories'        => $categoryShareRaw,
    'categoriesByRange' => $categoryByTimeframe,
    'soldByRange'       => $soldByTimeframe,
    'totalSoldItems'    => $soldByTimeframe[$defaultDays] ?? $totalSoldItems,
    'totalSoldAllTime'  => $totalSoldItems,
    'deliverySlots' => [
        'lunch'  => (int)($slotStatsRaw['DonTrua'] ?? 0),
        'dinner' => (int)($slotStatsRaw['DonToi'] ?? 0)
    ],
    'aiInteractions' => $aiTotalCalls
], JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);

$lowStockItems = $pdo->query("SELECT MaSP, TenSP, TonKho, GiaBan FROM sanpham WHERE TonKho < 10 ORDER BY TonKho ASC")->fetchAll();
} else {
    $defaultDays = 7;
    $analyticsJson = '{}';
    $lowStockItems = [];
    $totalSoldItems = 0;
}



// Dữ liệu cho các tab
$categories = $pdo->query("
    SELECT dm.*, COUNT(sp.MaSP) as TongSoMon, COALESCE(SUM(sp.TonKho), 0) as TongTonKho 
    FROM danhmuc dm 
    LEFT JOIN sanpham sp ON dm.MaDM = sp.MaDM 
    GROUP BY dm.MaDM, dm.TenDM, dm.MoTa, dm.ThuTu 
    ORDER BY dm.ThuTu ASC, dm.MaDM ASC
")->fetchAll();

$allProducts = $activeTab === 'products'
    ? $pdo->query("SELECT s.*, d.TenDM FROM sanpham s JOIN danhmuc d ON s.MaDM = d.MaDM ORDER BY s.TonKho ASC, s.NgayTao DESC")->fetchAll()
    : [];
if ($allProducts) {
    $mealGroupsByProduct = [];
    foreach ($pdo->query("SELECT MaSP, Vibe, SlotKey FROM goiymon ORDER BY ThuTu, MaSP")->fetchAll() as $mealGroupRow) {
        $groupKey = $mealGroupRow['Vibe'] . ':' . $mealGroupRow['SlotKey'];
        if (isset($mealRecommendationGroups[$groupKey])) {
            $mealGroupsByProduct[$mealGroupRow['MaSP']][] = $groupKey;
        }
    }
    foreach ($allProducts as &$product) {
        $product['NhomGoiY'] = $mealGroupsByProduct[$product['MaSP']] ?? [];
    }
    unset($product);
}
$totalStock = (int)$pdo->query("SELECT SUM(TonKho) FROM sanpham")->fetchColumn();

$allOrders = in_array($activeTab, ['dashboard', 'orders'], true)
    ? $pdo->query("SELECT * FROM donhang ORDER BY NgayDat DESC, MaDonHang DESC LIMIT " . ($activeTab === 'dashboard' ? '6' : '100'))->fetchAll()
    : [];

$topExpandDishes = $activeTab === 'dashboard'
    ? $pdo->query("SELECT s.MaSP, s.TenSP, s.HinhAnh, s.GiaBan, s.TonKho, s.LuotBan, s.Calo, s.ThoiGianNau, s.MoTa, d.TenDM FROM sanpham s JOIN danhmuc d ON s.MaDM = d.MaDM ORDER BY (s.GiaBan >= 30000 AND s.MaSP NOT LIKE 'GV_%') DESC, s.LuotBan DESC, s.TonKho ASC LIMIT 3")->fetchAll()
    : [];

$feedbackCount = (int)$pdo->query("SELECT COUNT(*) FROM lienhe")->fetchColumn();
$allFeedbacks = $activeTab === 'feedback'
    ? $pdo->query("SELECT * FROM lienhe ORDER BY NgayGui DESC LIMIT 60")->fetchAll()
    : [];

$recentReviews = $activeTab === 'reviews'
    ? $pdo->query("SELECT d.*, s.TenSP FROM danhgia d JOIN sanpham s ON d.MaSP = s.MaSP ORDER BY d.NgayDanhGia DESC LIMIT 50")->fetchAll()
    : [];
$reviewCount = (int)$pdo->query("SELECT COUNT(*) FROM danhgia")->fetchColumn();
$avgRating = $pdo->query("SELECT ROUND(AVG(SoSao), 1) FROM danhgia")->fetchColumn() ?: '5.0';
$fiveStarCount = (int)$pdo->query("SELECT COUNT(*) FROM danhgia WHERE SoSao = 5")->fetchColumn();

$recentAILogs = $activeTab === 'ai_logs'
    ? $pdo->query("SELECT * FROM lichsu_ai ORDER BY ThoiGian DESC LIMIT 50")->fetchAll()
    : [];

$articleCount = (int)$pdo->query("SELECT COUNT(*) FROM camnang")->fetchColumn();
$allArticles = in_array($activeTab, ['articles', 'camnang'], true)
    ? $pdo->query("SELECT * FROM camnang ORDER BY NgayTao DESC")->fetchAll()
    : [];

$voucherCount = (int)$pdo->query("SELECT COUNT(*) FROM magiamgia")->fetchColumn();
$allVouchers = $activeTab === 'vouchers'
    ? $pdo->query("SELECT * FROM magiamgia ORDER BY TrangThai DESC, MaCode ASC")->fetchAll()
    : [];

$adminCount = (int)$pdo->query("SELECT COUNT(*) FROM khachhang WHERE VaiTro = 'admin'")->fetchColumn();
$allAdmins = $activeTab === 'admins'
    ? $pdo->query("SELECT * FROM khachhang WHERE VaiTro = 'admin' ORDER BY MaKH ASC")->fetchAll()
    : [];

$allCustomers = [];
if ($activeTab === 'customers') {
    $allCustomers = $pdo->query("
        SELECT kh.MaKH, kh.HoTen, kh.Email, kh.SoDienThoai, kh.DiaChi, kh.NgayTao,
               COUNT(dh.MaDonHang) as TongDon,
               COALESCE(SUM(CASE WHEN dh.TrangThai NOT IN ('Đã hủy') THEN dh.ThanhTien ELSE 0 END), 0) as TongChiTieu,
               MAX(dh.NgayDat) as DonGanNhat
        FROM khachhang kh
        LEFT JOIN donhang dh ON kh.MaKH = dh.MaKH
        WHERE kh.VaiTro = 'khachhang'
        GROUP BY kh.MaKH, kh.HoTen, kh.Email, kh.SoDienThoai, kh.DiaChi, kh.NgayTao
        ORDER BY TongChiTieu DESC, kh.NgayTao DESC
    ")->fetchAll();
}



$page_title = 'Hệ Thống Quản Trị - 9MEAL9LIFE';

// Danh sách tiêu đề tab cho Breadcrumb và Topbar
$activeTabNames = [
    'dashboard'  => 'Bảng Tổng Quan Điều Hành',
    'orders'     => 'Quản Lý Đơn Hàng & Bếp Sơ Chế',
    'customers'  => 'Khách Hàng Thành Viên',
    'products'   => 'Kho Thực Phẩm & Nguyên Liệu',
    'vouchers'   => 'Mã Khuyến Mãi Voucher',
    'articles'   => 'Cẩm Nang Ẩm Thực',
    'camnang'    => 'Cẩm Nang Ẩm Thực',
    'feedback'   => 'Góp Ý & Phản Hồi Khách Hàng',
    'categories' => 'Danh Mục Thực Phẩm',
    'reviews'    => 'Đánh Giá & Nhận Xét Món',
    'ai_logs'    => 'Nhật Ký Bếp Trưởng AI',
    'admins'     => 'Tài Khoản Quản Trị Viên'
];

$adminTabIntros = [
    'orders' => ['eyebrow' => 'VẬN HÀNH', 'title' => 'Đơn hàng & điều phối bếp', 'description' => 'Theo dõi tiến độ xử lý, chuẩn bị và giao đơn trên cùng một màn hình.', 'metric' => $statNewOrders . ' đơn cần xử lý'],
    'customers' => ['eyebrow' => 'KHÁCH HÀNG', 'title' => 'Hồ sơ khách hàng', 'description' => 'Tra cứu thông tin và lịch sử thành viên của 9MEAL9LIFE.', 'metric' => $statCustomers . ' thành viên'],
    'products' => ['eyebrow' => 'KHO & THỰC ĐƠN', 'title' => 'Kho thực phẩm', 'description' => 'Quản lý món ăn, giá bán và tình trạng nguyên liệu sẵn sàng.', 'metric' => $statProducts . ' sản phẩm'],
    'vouchers' => ['eyebrow' => 'ƯU ĐÃI', 'title' => 'Voucher & khuyến mãi', 'description' => 'Tạo và quản lý mã ưu đãi dành cho khách hàng.', 'metric' => $voucherCount . ' voucher'],
    'feedback' => ['eyebrow' => 'CHĂM SÓC KHÁCH HÀNG', 'title' => 'Góp ý & liên hệ', 'description' => 'Đọc phản hồi, theo dõi yêu cầu mới và chăm sóc khách hàng kịp thời.', 'metric' => $statUnreadFeedback . ' phản hồi chưa đọc'],
    'categories' => ['eyebrow' => 'CẤU TRÚC THỰC ĐƠN', 'title' => 'Danh mục món ăn', 'description' => 'Sắp xếp các nhóm món để khách dễ tìm và lựa chọn.', 'metric' => count($categories) . ' danh mục'],
    'reviews' => ['eyebrow' => 'TRẢI NGHIỆM KHÁCH HÀNG', 'title' => 'Đánh giá món ăn', 'description' => 'Theo dõi nhận xét của khách và chất lượng từng món.', 'metric' => $reviewCount . ' đánh giá thực tế'],
    'ai_logs' => ['eyebrow' => 'TRỢ LÝ BẾP TRƯỞNG', 'title' => 'Nhật ký AI', 'description' => 'Xem lại các yêu cầu và phản hồi được ghi nhận từ trợ lý.', 'metric' => count($recentAILogs) . ' bản ghi gần đây'],
    'articles' => ['eyebrow' => 'NỘI DUNG', 'title' => 'Cẩm nang ẩm thực', 'description' => 'Biên tập và cập nhật nội dung hữu ích cho thực khách.', 'metric' => $articleCount . ' bài viết'],
    'camnang' => ['eyebrow' => 'NỘI DUNG', 'title' => 'Cẩm nang ẩm thực', 'description' => 'Biên tập và cập nhật nội dung hữu ích cho thực khách.', 'metric' => $articleCount . ' bài viết'],
    'admins' => ['eyebrow' => 'BẢO MẬT HỆ THỐNG', 'title' => 'Tài khoản quản trị', 'description' => 'Quản lý quyền truy cập vào khu vực điều hành.', 'metric' => $adminCount . ' tài khoản'],
];

$statShipping = (int)$pdo->query("SELECT COUNT(*) FROM donhang WHERE TrangThai LIKE '%giao%' AND TrangThai NOT LIKE '%thành công%' AND TrangThai NOT LIKE '%hủy%'")->fetchColumn();
$activeVouchersCount = (int)$pdo->query("SELECT COUNT(*) FROM magiamgia WHERE TrangThai = 1")->fetchColumn();
$pausedVouchersCount = max(0, $voucherCount - $activeVouchersCount);
$resolvedFeedback = max(0, $feedbackCount - $statUnreadFeedback);

$vipCustCount = 0;
$totalCustSpent = 0;
if (!empty($allCustomers)) {
    foreach ($allCustomers as $c) {
        $spent = (float)($c['TongChiTieu'] ?? 0);
        $orders = (int)($c['TongDon'] ?? 0);
        $totalCustSpent += $spent;
        if ($spent >= 200000 || $orders >= 2) {
            $vipCustCount++;
        }
    }
}

$adminTabMetrics = [
    'orders' => [
        ['label' => 'Tổng đơn hàng', 'value' => number_format($statOrders), 'hint' => 'Toàn bộ đơn đặt trong hệ thống', 'tone' => 'pink', 'icon' => '↗'],
        ['label' => 'Bếp chờ sơ chế', 'value' => number_format($statNewOrders), 'hint' => 'Cần sơ chế & chia khay sạch', 'tone' => 'amber', 'icon' => '▷'],
        ['label' => 'Shipper đang giao', 'value' => number_format($statShipping), 'hint' => 'Đang giao theo 2 khung giờ', 'tone' => 'blue', 'icon' => '⚡'],
        ['label' => 'Doanh số đơn hàng', 'value' => formatMoney($statRevenue), 'hint' => 'Đối soát chuẩn thời gian thực', 'tone' => 'green', 'icon' => '₫'],
    ],
    'customers' => [
        ['label' => 'Thành viên đăng ký', 'value' => number_format($statCustomers), 'hint' => 'Tài khoản khách hàng', 'tone' => 'pink', 'icon' => '♟'],
        ['label' => 'Khách hàng thân thiết', 'value' => number_format($vipCustCount), 'hint' => 'Đặt từ 2 đơn hoặc >200k', 'tone' => 'amber', 'icon' => '★'],
        ['label' => 'Doanh thu tích lũy', 'value' => formatMoney($totalCustSpent ?: $statRevenue), 'hint' => 'Tổng chi tiêu thành viên', 'tone' => 'green', 'icon' => '₫'],
    ],
    'ai_logs' => [
        ['label' => 'Lượt tư vấn AI', 'value' => number_format($aiTotalCalls), 'hint' => 'Tổng tương tác Bếp Trưởng AI', 'tone' => 'pink', 'icon' => '✦'],
        ['label' => 'Hội thoại gần đây', 'value' => number_format(count($recentAILogs)), 'hint' => 'Ghi nhận trong lịch sử hệ thống', 'tone' => 'blue', 'icon' => '💬'],
        ['label' => 'Mô hình cốt lõi', 'value' => 'Gemini 2.5 Flash', 'hint' => 'Tự động đề xuất mâm cơm 9 phút', 'tone' => 'green', 'icon' => '⚡'],
    ],
    'products' => [
        ['label' => 'Tổng món trong kho', 'value' => number_format($statProducts), 'hint' => 'Nguyên liệu & combo thực đơn', 'tone' => 'pink', 'icon' => '🍱'],
        ['label' => 'Cảnh báo sắp hết', 'value' => number_format($statLowStock), 'hint' => 'Tồn kho dưới 10 suất', 'tone' => 'amber', 'icon' => '⚠'],
        ['label' => 'Tổng suất tồn sẵn', 'value' => number_format($totalStock), 'hint' => 'Khay bảo quản lạnh 4°C', 'tone' => 'green', 'icon' => '📦'],
    ],
    'feedback' => [
        ['label' => 'Tổng thư góp ý', 'value' => number_format($feedbackCount), 'hint' => 'Tiếp nhận từ kênh liên hệ', 'tone' => 'blue', 'icon' => '✉'],
        ['label' => 'Cần trả lời gấp', 'value' => number_format($statUnreadFeedback), 'hint' => 'Thư mới chưa phản hồi', 'tone' => 'amber', 'icon' => '⏱'],
        ['label' => 'Đã giải đáp xong', 'value' => number_format($resolvedFeedback), 'hint' => 'Khách hàng đã nhận hỗ trợ', 'tone' => 'green', 'icon' => '✓'],
    ],
    'reviews' => [
        ['label' => 'Điểm trung bình', 'value' => $avgRating . ' ★ / 5.0', 'hint' => 'Chất lượng thực phẩm tươi sống', 'tone' => 'amber', 'icon' => '★'],
        ['label' => 'Tổng lượt nhận xét', 'value' => number_format($reviewCount), 'hint' => 'Đánh giá đã được ghi nhận', 'tone' => 'blue', 'icon' => '💬'],
        ['label' => 'Đánh giá 5★ tuyệt đối', 'value' => number_format($fiveStarCount), 'hint' => 'Phản hồi hài lòng từ thực khách', 'tone' => 'green', 'icon' => '✓'],
    ],
    'categories' => [
        ['label' => 'Nhóm thực đơn', 'value' => number_format(count($categories)), 'hint' => 'Phân tầng món ăn gia đình & healthy', 'tone' => 'pink', 'icon' => '📑'],
        ['label' => 'Món ăn phân bổ', 'value' => number_format($statProducts), 'hint' => 'Tổng số món trong danh mục', 'tone' => 'blue', 'icon' => '🍽'],
        ['label' => 'Suất ăn sẵn sàng', 'value' => number_format($totalStock), 'hint' => 'Khay thực phẩm bảo quản lạnh', 'tone' => 'green', 'icon' => '📦'],
    ],
    'vouchers' => [
        ['label' => 'Mã khuyến mãi', 'value' => number_format($voucherCount), 'hint' => 'Tổng số chiến dịch đã tạo', 'tone' => 'pink', 'icon' => '%'],
        ['label' => 'Đang kích hoạt', 'value' => number_format($activeVouchersCount), 'hint' => 'Khả dụng tại giỏ hàng', 'tone' => 'green', 'icon' => '✓'],
        ['label' => 'Tạm dừng / hết hạn', 'value' => number_format($pausedVouchersCount), 'hint' => 'Đang khóa hoặc tạm ngưng', 'tone' => 'amber', 'icon' => '⏸'],
    ],
    'articles' => [
        ['label' => 'Bài viết cẩm nang', 'value' => number_format($articleCount), 'hint' => 'Nội dung hướng dẫn nấu ăn', 'tone' => 'pink', 'icon' => '📖'],
        ['label' => 'Recipe-To-Cart', 'value' => 'Tự động 1-chạm', 'hint' => 'Map nguyên liệu vào giỏ hàng', 'tone' => 'blue', 'icon' => '🛒'],
        ['label' => 'Chuẩn bật bếp', 'value' => '9 - 12 Phút', 'hint' => 'Mâm cơm hoàn chỉnh chuẩn vị', 'tone' => 'green', 'icon' => '⏱'],
    ],
    'camnang' => [
        ['label' => 'Bài viết cẩm nang', 'value' => number_format($articleCount), 'hint' => 'Nội dung hướng dẫn nấu ăn', 'tone' => 'pink', 'icon' => '📖'],
        ['label' => 'Recipe-To-Cart', 'value' => 'Tự động 1-chạm', 'hint' => 'Map nguyên liệu vào giỏ hàng', 'tone' => 'blue', 'icon' => '🛒'],
        ['label' => 'Chuẩn bật bếp', 'value' => '9 - 12 Phút', 'hint' => 'Mâm cơm hoàn chỉnh chuẩn vị', 'tone' => 'green', 'icon' => '⏱'],
    ],
    'admins' => [
        ['label' => 'Quản trị viên', 'value' => number_format($adminCount), 'hint' => 'Nhân sự có quyền điều hành', 'tone' => 'pink', 'icon' => '♟'],
        ['label' => 'Cấp quyền & bảo mật', 'value' => 'Mã Hóa BCRYPT', 'hint' => 'Phiên đăng nhập an toàn đa thiết bị', 'tone' => 'green', 'icon' => '🔒'],
    ],
];

if (file_exists(__DIR__ . '/views/admin/layout.view.php')) {
    require __DIR__ . '/views/admin/layout.view.php';
} else {
    require __DIR__ . '/admin_views/layout.view.php';
}
