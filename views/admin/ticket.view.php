<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$order = $order ?? [
    'MaDonHang' => 0,
    'NgayDat' => date('Y-m-d H:i:s'),
    'HoTenNguoiNhan' => 'Khách Hàng',
    'SoDienThoaiNhan' => '0900000000',
    'KhungGioGiao' => 'Bữa trưa (10:00 - 11:30)',
    'Shipper' => '9MEAL Express',
    'DiaChiGiao' => 'Văn phòng 9MEAL9LIFE',
    'NguoiSoChe' => 'Bếp Nhà 9MEAL9LIFE',
    'TongTien' => 0,
    'GhiChu' => ''
];
$items = $items ?? [];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Phiếu Sơ Chế & Đóng Gói 9MEAL9LIFE - <?= e($order['MaDonHang']) ?></title>
  <style>
    @media print {
      .no-print { display: none !important; }
      body { padding: 0 !important; background: #fff !important; }
    }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      padding: 24px;
      color: #1e293b;
      max-width: 780px;
      margin: 0 auto;
      background: #fff;
    }
    .ticket-header {
      border-bottom: 2px dashed #880737;
      padding-bottom: 16px;
      margin-bottom: 20px;
      text-align: center;
    }
    .ticket-header h1 {
      margin: 0;
      color: #880737;
      font-size: 24px;
    }
    .meta-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-bottom: 20px;
      font-size: 14px;
      background: #f8fafc;
      padding: 14px;
      border-radius: 8px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
      font-size: 14px;
    }
    th, td {
      border: 1px solid #cbd5e1;
      padding: 10px;
      text-align: left;
    }
    th {
      background: #2D0212;
      color: #FFFFFF;
      font-weight: 700;
    }
    .checklist {
      margin-top: 24px;
      border-top: 1px solid #e2e8f0;
      padding-top: 16px;
      display: flex;
      justify-content: space-between;
      font-size: 13px;
    }
    .btn-print {
      background: #880737;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 700;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
  </style>
</head>
<body>
  <div class="no-print" style="margin-bottom: 20px; display: flex; justify-content: space-between;">
    <a href="admin.php?tab=orders" style="color: #880737; font-weight: 700; text-decoration: none;">← Quay lại Quản Trị</a>
    <button onclick="window.print()" class="btn-print">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
      <span>In Phiếu Sơ Chế Ngay</span>
    </button>
  </div>

  <div class="ticket-header">
    <h1>9MEAL<span style="color:#E30B5C">9LIFE</span> — PHIẾU SƠ CHẾ &amp; ĐÓNG GÓI BẾP TRƯỞNG</h1>
    <p style="margin: 4px 0 0; color: #64748b; font-size: 13.5px;">Mã Đơn: <strong><?= e($order['MaDonHang']) ?></strong> · Giờ đặt: <?= date('d/m/Y H:i', strtotime($order['NgayDat'])) ?></p>
  </div>

  <div class="meta-grid">
    <div><span style="color:#64748b">Khách hàng / Người nhận:</span> <span style="font-size:15px;font-weight:800;color:#2D0212"><?= e($order['HoTenNguoiNhan']) ?></span></div>
    <div><span style="color:#64748b">Số điện thoại khách hàng:</span> <span style="font-size:16px;font-weight:900;color:#880737;letter-spacing:0.5px"><?= e($order['SoDienThoaiNhan'] ?: ($order['SoDienThoai'] ?? 'Chưa cập nhật')) ?></span></div>
    <div><span style="color:#64748b">Khung giờ giao mâm cơm:</span> <span style="color:#B45309;font-weight:800"><?= e($order['KhungGioGiao']) ?></span></div>
    <div><span style="color:#64748b">Shipper chuỗi lạnh 4°C:</span> <span style="font-weight:700"><?= e($order['Shipper'] ?: '9MEAL Express') ?></span></div>
    <div style="grid-column: span 2;"><span style="color:#64748b">Địa chỉ nhận hàng:</span> <span style="font-weight:600"><?= e($order['DiaChiGiao']) ?></span></div>
    <div style="grid-column: span 2;"><span style="color:#64748b">Bếp trưởng sơ chế &amp; đóng gói:</span> <span style="font-weight:700;color:#880737"><?= e($order['NguoiSoChe'] ?: 'Bếp Nhà 9MEAL9LIFE') ?></span></div>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width:40px">STT</th>
        <th>Tên Mâm Cơm / Set Món</th>
        <th style="width:120px">Khẩu Phần</th>
        <th style="width:80px;text-align:center">Số Lượng</th>
        <th style="width:120px;text-align:center">Quy Cách Túi Hút</th>
        <th style="width:80px;text-align:center">Kiểm Tra</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $idx => $it): ?>
        <tr>
          <td style="text-align:center"><?= $idx + 1 ?></td>
          <td><strong><?= e($it['TenSP']) ?></strong><br><small style="color:#64748b">Mã SP: <?= e($it['MaSP']) ?></small></td>
          <td><span style="background:#e0e7ff;color:#3730a3;padding:3px 8px;border-radius:6px;font-size:12px;font-weight:700"><?= e($it['KhauPhan'] ?? 'Tiêu chuẩn') ?></span></td>
          <td style="text-align:center;font-size:16px;font-weight:800;color:#059669"><?= (int)$it['SoLuong'] ?></td>
          <td style="text-align:center;font-size:12.5px;color:#475569"><?= e($it['QuyCachDongGoi'] ?? 'Túi PA tiệt trùng') ?></td>
          <td style="text-align:center;font-size:18px">▢</td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div style="background:#fefce8;border:1px solid #fef08a;padding:12px 16px;border-radius:8px;font-size:13px;color:#854d0e;margin-bottom:24px;display:flex;align-items:center;gap:8px">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2.5"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
    <span><strong>Ghi chú sơ chế từ khách:</strong> <?= e($order['GhiChu'] ?: 'Không có ghi chú đặc biệt. Đảm bảo đúng chuẩn độ lạnh túi sơ chế!') ?></span>
  </div>

  <div class="checklist">
    <div>
      <p><strong>Người đóng gói &amp; niêm phong</strong></p>
      <br><br>
      <p>...........................................</p>
    </div>
    <div>
      <p><strong>Bếp trưởng kiểm định vệ sinh ATTP</strong></p>
      <br><br>
      <p><strong>Ban Quản Trị 9MEAL9LIFE</strong></p>
    </div>
    <div>
      <p><strong>Shipper nhận bàn giao</strong></p>
      <br><br>
      <p>...........................................</p>
    </div>
  </div>
</body>
</html>
