<?php
/**
 * @var array $order
 * @var array $items
 * @var string $phone
 */
$backUrl = 'orders.php?order_id=' . urlencode($order['MaDonHang']);
if (empty($order['MaKH']) && !empty($phone)) {
    $backUrl .= '&phone=' . urlencode($phone);
}
$isInvCancelled = (($order['TrangThai'] ?? '') === 'Đã hủy');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hóa Đơn Bán Lẻ 9MEAL9LIFE - <?= e($order['MaDonHang']) ?></title>
  <link rel="stylesheet" href="css/motion.css">
  <style>
    @media print {
      .no-print { display: none !important; }
      body { padding: 0 !important; background: #fff !important; }
      .invoice-box { border: none !important; box-shadow: none !important; padding: 12px !important; }
    }
    * { box-sizing: border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; padding: 20px 16px; color: #1e293b; max-width: 820px; margin: 0 auto; background: #f8fafc; }
    .invoice-box { background: #fff; padding: 32px; border-radius: 16px; border: 1px solid #cbd5e1; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
    .inv-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; border-bottom: 2px solid #880737; padding-bottom: 16px; margin-bottom: 20px; flex-wrap: wrap; }
    .inv-brand { font-size: 24px; font-weight: 900; color: #2D0212; }
    .inv-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px 16px; background: #f8fafc; padding: 16px; border-radius: 10px; margin-bottom: 24px; font-size: 14px; }
    .inv-grid-full { grid-column: span 2; }
    .inv-table-wrap { width: 100%; overflow-x: auto; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; min-width: 520px; }
    th, td { border: 1px solid #e2e8f0; padding: 10px 12px; }
    th { background: #FAF0F4; color: #880737; font-weight: 700; text-align: left; }
    .total-row { display: flex; justify-content: flex-end; align-items: baseline; gap: 12px; font-size: 14px; margin-bottom: 6px; }
    .total-row strong { min-width: 140px; text-align: right; }
    .btn-print { background: #880737; color: #fff; padding: 10px 20px; border: none; border-radius: 10px; cursor: pointer; font-weight: 700; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; }
    .inv-sign-grid { display: flex; justify-content: space-between; gap: 20px; text-align: center; font-size: 13px; color: #475569; margin-top: 20px; }
    @media (max-width: 640px) {
      body { padding: 12px; }
      .invoice-box { padding: 18px 16px; border-radius: 12px; }
      .inv-header { flex-direction: column; }
      .inv-header-right { text-align: left !important; }
      .inv-grid { grid-template-columns: 1fr; font-size: 13.5px; }
      .inv-grid-full { grid-column: span 1; }
      .total-row { justify-content: space-between; }
      .total-row strong { min-width: auto; }
      .inv-sign-grid { flex-direction: column; gap: 28px; }
    }
  </style>
</head>
<body>
  <div class="no-print" style="margin-bottom: 18px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <a href="<?= e($backUrl) ?>" style="color: #880737; font-weight: 700; text-decoration: none; font-size: 14px;">← Quay lại tra cứu đơn hàng</a>
    <button type="button" onclick="window.print()" class="btn-print">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
      In Hóa Đơn Ngay
    </button>
  </div>

  <div class="invoice-box thermal-receipt-wrap">
    <div class="inv-header">
      <div>
        <div class="inv-brand">9MEAL<span style="color:#E30B5C">9LIFE</span></div>
        <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">Siêu Thị Thực Phẩm Tươi Sống &amp; Mâm Cơm Sơ Chế 9 Phút</p>
        <p style="margin: 2px 0 0; color: #64748b; font-size: 12.5px;">Hotline: 0123 456 789 • Website: 9meal9life.vn</p>
      </div>
      <div class="inv-header-right" style="text-align: right;">
        <h2 style="margin: 0; color: #2D0212; font-size: 20px; text-transform: uppercase;">HÓA ĐƠN BÁN LẺ</h2>
        <p style="margin: 4px 0 0; font-weight: 800; color: #E30B5C; font-size: 15px;">MÃ ĐƠN: <?= e($order['MaDonHang']) ?></p>
        <p style="margin: 2px 0 0; font-size: 13px; color: #64748b;">Ngày đặt: <?= date('d/m/Y H:i', strtotime($order['NgayDat'])) ?></p>
      </div>
    </div>

    <div class="inv-grid">
      <div><span style="color:#64748b">Khách hàng:</span> <strong><?= e($order['HoTenNguoiNhan']) ?></strong></div>
      <div><span style="color:#64748b">Số điện thoại:</span> <strong><?= e($order['SoDienThoaiNhan']) ?></strong></div>
      <div class="inv-grid-full"><span style="color:#64748b">Địa chỉ giao:</span> <strong><?= e($order['DiaChiGiao']) ?></strong></div>
      <div><span style="color:#64748b">Khung giờ giao:</span> <strong style="color:#880737"><?= e($order['KhungGioGiao']) ?></strong></div>
      <div><span style="color:#64748b">Phương thức TT:</span> <strong><?= e($order['PhuongThucThanhToan']) ?></strong></div>
      <div><span style="color:#64748b">Trạng thái:</span> <strong style="color:<?= $isInvCancelled ? '#B91C1C' : '#880737' ?>"><?= e($order['TrangThai']) ?></strong></div>
      <div><span style="color:#64748b">Đơn vị vận chuyển:</span> <strong><?= e($order['Shipper'] ?: '9MEAL Express') ?></strong></div>
    </div>

    <div class="inv-table-wrap">
      <table>
        <thead>
          <tr>
            <th style="width:44px;text-align:center">STT</th>
            <th>Tên Món Ăn / Thực Phẩm</th>
            <th style="width:120px">Khẩu Phần</th>
            <th style="width:68px;text-align:center">SL</th>
            <th style="width:108px;text-align:right">Đơn Giá</th>
            <th style="width:118px;text-align:right">Thành Tiền</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $idx => $it): ?>
            <tr>
              <td style="text-align:center"><?= $idx + 1 ?></td>
              <td><strong><?= e($it['TenSP']) ?></strong></td>
              <td><?= e($it['KhauPhan']) ?></td>
              <td style="text-align:center;font-weight:700"><?= (int)$it['SoLuong'] ?></td>
              <td style="text-align:right"><?= formatMoney($it['DonGia']) ?></td>
              <td style="text-align:right;font-weight:800;color:#880737"><?= formatMoney($it['ThanhTien']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div style="border-top: 1px solid #e2e8f0; padding-top: 14px; margin-bottom: 24px;">
      <div class="total-row"><span>Tiền hàng:</span> <strong><?= formatMoney($order['TongTien']) ?></strong></div>
      <?php if ($order['GiamGia'] > 0): ?>
        <div class="total-row" style="color:#dc2626"><span>Giảm giá voucher:</span> <strong>-<?= formatMoney($order['GiamGia']) ?></strong></div>
      <?php endif; ?>
      <div class="total-row"><span>Phí giao hàng giữ nhiệt 4°C:</span> <strong><?= ($order['PhiVanChuyen'] > 0) ? formatMoney($order['PhiVanChuyen']) : 'Miễn phí (0đ)' ?></strong></div>
      <div class="total-row" style="font-size:17px;font-weight:900;color:#880737;margin-top:8px">
        <span>TỔNG CỘNG THANH TOÁN:</span> <strong><?= formatMoney($order['ThanhTien']) ?></strong>
      </div>
    </div>

    <div style="background:#FAF0F4;border:1px solid rgba(136,7,55,0.2);padding:12px 16px;border-radius:10px;font-size:13px;color:#2D0212;margin-bottom:28px;line-height:1.6">
       <strong style="color:#880737">Cam kết chất lượng 9MEAL9LIFE:</strong> 100% nguyên liệu đạt Chuẩn Vị Bếp Trưởng, bảo quản chuỗi lạnh 4°C đá gel. Quý khách vui lòng kiểm tra bao bì niêm phong trước khi nhận hàng.
    </div>

    <div class="inv-sign-grid">
      <div>
        <p><strong>Khách hàng</strong></p>
        <p style="margin-top:36px;color:#94a3b8">(Ký và ghi rõ họ tên)</p>
      </div>
      <div>
        <p><strong>Người lập hóa đơn &amp; Bếp trưởng</strong></p>
        <p style="margin-top:36px;color:#880737;font-weight:700">9MEAL9LIFE — Bếp Trưởng &amp; Sơ Chế</p>
      </div>
    </div>
    <div class="thermal-receipt-tear" aria-hidden="true" style="margin-top:24px"></div>
  </div>
</body>
</html>
