<?php
// =============================================================================
// config/schema_maintenance.php
// Bảo trì & nâng cấp schema 9MEAL9LIFE chạy 1 lần duy nhất (tạo file stamp)
// Tách khỏi config/database.php để triệt tiêu ~20 câu lệnh DDL mỗi request
// =============================================================================

function runNineMealSchemaMaintenanceOnce(PDO $pdo): void {
    $stampFile = __DIR__ . '/.schema_migrated_v2026_perf';
    $secStampFile = __DIR__ . '/.schema_migrated_v2026_sec';
    if (file_exists($stampFile) && file_exists($secStampFile)) {
        return;
    }

    // 0. Nâng cấp cột bảo mật cho bảng khachhang (OTP hash 128 ký tự + PasswordVersion vô hiệu hóa phiên đa thiết bị)
    if (!file_exists($secStampFile)) {
        try {
            $colOtp = $pdo->query("SHOW COLUMNS FROM khachhang LIKE 'ResetOTP'")->fetch(PDO::FETCH_ASSOC);
            if ($colOtp && stripos((string)($colOtp['Type'] ?? ''), 'varchar(128)') === false) {
                $pdo->exec("ALTER TABLE khachhang MODIFY COLUMN ResetOTP VARCHAR(128) NULL");
            }
        } catch (Exception $e) {}
        try {
            $colPwVer = $pdo->query("SHOW COLUMNS FROM khachhang LIKE 'PasswordVersion'")->fetchAll();
            if (empty($colPwVer)) {
                $pdo->exec("ALTER TABLE khachhang ADD COLUMN PasswordVersion INT NOT NULL DEFAULT 1 AFTER MatKhau");
            }
        } catch (Exception $e) {}
        @file_put_contents($secStampFile, 'migrated_at=' . date('c') . "\n");
    }

    if (file_exists($stampFile)) {
        return;
    }

    // 1. Nâng cấp cột OTP Quên mật khẩu trên bảng khachhang
    try {
        $colsOTP = $pdo->query("SHOW COLUMNS FROM khachhang LIKE 'ResetOTP'")->fetchAll();
        if (empty($colsOTP)) {
            $pdo->exec("ALTER TABLE khachhang 
                ADD COLUMN ResetOTP VARCHAR(10) NULL AFTER MatKhau,
                ADD COLUMN ResetExpires DATETIME NULL AFTER ResetOTP,
                ADD COLUMN ResetAttempts INT DEFAULT 0 AFTER ResetExpires");
        }
    } catch (Exception $e) {}

    // 2. Dọn sạch dữ liệu rác & xử lý SĐT trùng lặp
    try {
        $pdo->exec("DELETE FROM khachhang WHERE MaKH = 21");
        $pdo->exec("UPDATE khachhang SET SoDienThoai = '0987654323' WHERE MaKH = 3 AND SoDienThoai = '0987654321'");
        $pdo->exec("DELETE FROM magiamgia WHERE MaCode LIKE '%LLLL%' OR GiaTri <= 0 OR PhanTramGiam < 0 OR PhanTramGiam > 100");
    } catch (Exception $e) {}

    // 3. Unique Key SoDienThoai trên khachhang
    try {
        $uqSdt = $pdo->query("SHOW INDEX FROM khachhang WHERE Key_name = 'uq_khachhang_sdt'")->fetchAll();
        if (empty($uqSdt)) {
            $pdo->exec("ALTER TABLE khachhang ADD UNIQUE KEY uq_khachhang_sdt (SoDienThoai)");
        }
    } catch (Exception $e) {}

    // 4. Foreign Key và Unique Key trên yeuthich
    try {
        $pdo->exec("DELETE FROM yeuthich WHERE MaKH IS NOT NULL AND MaKH NOT IN (SELECT MaKH FROM khachhang)");

        $fkYt = $pdo->query("SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'yeuthich' AND CONSTRAINT_NAME = 'fk_yeuthich_khachhang'")->fetchAll();
        if (empty($fkYt)) {
            $pdo->exec("ALTER TABLE yeuthich ADD CONSTRAINT fk_yeuthich_khachhang FOREIGN KEY (MaKH) REFERENCES khachhang(MaKH) ON DELETE CASCADE");
        }

        $pdo->exec("DELETE y1 FROM yeuthich y1 INNER JOIN yeuthich y2 WHERE y1.MaYT > y2.MaYT AND y1.MaKH IS NOT NULL AND y1.MaKH = y2.MaKH AND y1.MaSP = y2.MaSP");

        $uqYt = $pdo->query("SHOW INDEX FROM yeuthich WHERE Key_name = 'uq_yeuthich_user_sp'")->fetchAll();
        if (empty($uqYt)) {
            $pdo->exec("ALTER TABLE yeuthich ADD UNIQUE KEY uq_yeuthich_user_sp (MaKH, MaSP)");
        }
    } catch (Exception $e) {}

    // 5. Đổi ON DELETE CASCADE sang RESTRICT trên chitietdonhang.MaSP và sanpham.MaDM
    try {
        $fkCtdh = $pdo->query("
            SELECT k.CONSTRAINT_NAME, r.DELETE_RULE 
            FROM information_schema.KEY_COLUMN_USAGE k
            JOIN information_schema.REFERENTIAL_CONSTRAINTS r 
              ON k.CONSTRAINT_NAME = r.CONSTRAINT_NAME AND k.CONSTRAINT_SCHEMA = r.CONSTRAINT_SCHEMA
            WHERE k.TABLE_SCHEMA = DATABASE() 
              AND k.TABLE_NAME = 'chitietdonhang' 
              AND k.COLUMN_NAME = 'MaSP'
            LIMIT 1
        ")->fetch();
        if ($fkCtdh && $fkCtdh['DELETE_RULE'] === 'CASCADE') {
            $cName = $fkCtdh['CONSTRAINT_NAME'];
            $pdo->exec("ALTER TABLE chitietdonhang DROP FOREIGN KEY `$cName`");
            $pdo->exec("ALTER TABLE chitietdonhang ADD CONSTRAINT chitietdonhang_ibfk_2 FOREIGN KEY (MaSP) REFERENCES sanpham (MaSP) ON DELETE RESTRICT");
        }

        $fkSp = $pdo->query("
            SELECT k.CONSTRAINT_NAME, r.DELETE_RULE 
            FROM information_schema.KEY_COLUMN_USAGE k
            JOIN information_schema.REFERENTIAL_CONSTRAINTS r 
              ON k.CONSTRAINT_NAME = r.CONSTRAINT_NAME AND k.CONSTRAINT_SCHEMA = r.CONSTRAINT_SCHEMA
            WHERE k.TABLE_SCHEMA = DATABASE() 
              AND k.TABLE_NAME = 'sanpham' 
              AND k.COLUMN_NAME = 'MaDM'
            LIMIT 1
        ")->fetch();
        if ($fkSp && $fkSp['DELETE_RULE'] === 'CASCADE') {
            $cName = $fkSp['CONSTRAINT_NAME'];
            $pdo->exec("ALTER TABLE sanpham DROP FOREIGN KEY `$cName`");
            $pdo->exec("ALTER TABLE sanpham ADD CONSTRAINT sanpham_ibfk_1 FOREIGN KEY (MaDM) REFERENCES danhmuc (MaDM) ON DELETE RESTRICT");
        }
    } catch (Exception $e) {}

    // 6. CHECK constraints bảo toàn dữ liệu
    $checks = [
        "ALTER TABLE sanpham ADD CONSTRAINT chk_sanpham_giaban CHECK (GiaBan > 0)",
        "ALTER TABLE sanpham ADD CONSTRAINT chk_sanpham_tonkho CHECK (TonKho >= 0)",
        "ALTER TABLE sanpham ADD CONSTRAINT chk_sanpham_luotban CHECK (LuotBan >= 0)",
        "ALTER TABLE chitietdonhang ADD CONSTRAINT chk_ctdh_soluong CHECK (SoLuong > 0)",
        "ALTER TABLE chitietdonhang ADD CONSTRAINT chk_ctdh_dongia CHECK (DonGia >= 0)",
        "ALTER TABLE chitietdonhang ADD CONSTRAINT chk_ctdh_thanhtien CHECK (ThanhTien >= 0)",
        "ALTER TABLE donhang ADD CONSTRAINT chk_donhang_tongtien CHECK (TongTien >= 0)",
        "ALTER TABLE donhang ADD CONSTRAINT chk_donhang_thanhtien CHECK (ThanhTien >= 0)",
        "ALTER TABLE donhang ADD CONSTRAINT chk_donhang_giamgia CHECK (GiamGia >= 0)",
        "ALTER TABLE magiamgia ADD CONSTRAINT chk_magiamgia_giatri CHECK (GiaTri > 0)",
        "ALTER TABLE magiamgia ADD CONSTRAINT chk_magiamgia_phantram CHECK (PhanTramGiam BETWEEN 0 AND 100)",
    ];
    foreach ($checks as $chkSql) {
        try { $pdo->exec($chkSql); } catch (Exception $e) {}
    }

    // 7. BỔ SUNG CHỈ MỤC (INDEX) TỐI ƯU HÓA HIỆU NĂNG TRUY VẤN (R3 INDEXES)
    $indexes = [
        ['sanpham', 'idx_sanpham_loai_tonkho_luotban', 'ALTER TABLE sanpham ADD INDEX idx_sanpham_loai_tonkho_luotban (LoaiSP, TonKho, LuotBan)'],
        ['sanpham', 'idx_sanpham_madm_tonkho', 'ALTER TABLE sanpham ADD INDEX idx_sanpham_madm_tonkho (MaDM, TonKho)'],
        ['sanpham', 'idx_sanpham_giaban', 'ALTER TABLE sanpham ADD INDEX idx_sanpham_giaban (GiaBan)'],
        ['donhang', 'idx_donhang_trangthai_ngaydat', 'ALTER TABLE donhang ADD INDEX idx_donhang_trangthai_ngaydat (TrangThai, NgayDat)'],
        ['donhang', 'idx_donhang_sdt', 'ALTER TABLE donhang ADD INDEX idx_donhang_sdt (SoDienThoaiNhan)'],
        ['danhgia', 'idx_danhgia_masp_sosao', 'ALTER TABLE danhgia ADD INDEX idx_danhgia_masp_sosao (MaSP, SoSao)'],
        ['goiymon', 'idx_goiymon_vibe_slot', 'ALTER TABLE goiymon ADD INDEX idx_goiymon_vibe_slot (Vibe, SlotKey, ThuTu)']
    ];

    foreach ($indexes as [$table, $indexName, $sql]) {
        try {
            $existing = $pdo->query("SHOW INDEX FROM `$table` WHERE Key_name = '$indexName'")->fetchAll();
            if (empty($existing)) {
                $pdo->exec($sql);
            }
        } catch (Exception $e) {}
    }

    @file_put_contents($stampFile, 'migrated_at=' . date('c') . "\n");
}
