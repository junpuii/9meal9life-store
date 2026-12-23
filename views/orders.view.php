<?php
/**
 * @var array|null $currentUser
 * @var string $orderId
 * @var string $phone
 * @var string $msg
 * @var string $msgType
 * @var array|null $selectedOrder
 * @var array $orderItems
 * @var array $userOrders
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

  <main class="container orders-main-container" style="padding-top:max(88px, calc(var(--header-height, 68px) + 24px)) !important;padding-bottom:60px">
    <nav aria-label="Breadcrumb" style="font-size:13.5px;color:var(--text-muted);display:flex;align-items:center;gap:6px;margin-bottom:24px">
      <a href="index.php" class="breadcrumb-link" style="color:#475569">Trang Chủ</a> /
      <strong style="color:var(--primary-dark)">Tra Cứu &amp; Quản Lý Đơn Hàng</strong>
    </nav>

    <h1 style="font-size:28px;font-weight:900;color:#0F172A;margin-bottom:24px">
      Tra Cứu Tiến Độ Sơ Chế &amp; Lịch Sử Đơn Hàng
    </h1>

    <?php if ($currentUser): ?>
      <!-- THẺ THÔNG TIN TÀI KHOẢN & ĐỔI MẬT KHẨU -->
      <div style="background:linear-gradient(135deg, #FFF1F5 0%, #FFFFFF 100%);border:1.5px solid #FBCFE8;border-radius:16px;padding:16px 20px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;box-shadow:var(--shadow-sm)">
        <div style="display:flex;align-items:center;gap:12px">
          <div style="width:44px;height:44px;border-radius:50%;background:#880737;color:#FFFFFF;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:17px;box-shadow:0 3px 10px rgba(136,7,55,0.25)">
            <?= strtoupper(mb_substr($currentUser['name'] ?? 'K', 0, 1, 'UTF-8')) ?>
          </div>
          <div>
            <div style="font-size:15px;font-weight:900;color:#2D0212;line-height:1.2">
              <?= e($currentUser['name'] ?? 'Khách Hàng') ?>
              <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                <span style="font-size:11px;font-weight:800;background:#880737;color:#fff;padding:2px 8px;border-radius:999px;margin-left:4px;vertical-align:middle">Admin</span>
              <?php endif; ?>
            </div>
            <div style="font-size:13px;color:#64748B;margin-top:2px">
              <?= e($currentUser['email'] ?? '') ?><?= !empty($currentUser['sdt']) ? ' • ' . e($currentUser['sdt']) : '' ?>
            </div>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
          <a href="change_password.php" class="btn btn-outline" style="min-height:40px;padding:6px 16px;font-size:13px;font-weight:700;display:inline-flex;align-items:center;gap:6px;border-color:#CBD5E1;background:#FFFFFF;color:#1E293B">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color:#880737"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>
            <span>Đổi Mật Khẩu</span>
          </a>
          <a href="logout.php" class="btn btn-outline" style="min-height:40px;padding:6px 14px;font-size:12.5px;color:#991B1B;border-color:#FCA5A5;background:#FEF2F2">
            Đăng Xuất
          </a>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($msg)): ?>
      <div style="padding:14px 20px;border-radius:12px;margin-bottom:24px;font-weight:700;<?= ($msgType === 'success') ? 'background:#ECFDF5;color:#047857' : 'background:#FEF2F2;color:#B91C1C' ?>">
        <?= e($msg) ?>
      </div>
    <?php endif; ?>

    <!-- KHUNG TÌM KIẾM ĐƠN HÀNG NHANH -->
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;padding:24px;margin-bottom:32px;box-shadow:var(--shadow-sm)">
      <form method="GET" action="orders.php" style="display:flex;gap:12px;flex-wrap:wrap">
        <input type="text" name="order_id" value="<?= e($orderId) ?>" placeholder="Nhập Mã đơn hàng (VD: 9M2611...)" style="flex:1;min-width:240px;min-height:48px;border:1px solid #CBD5E1;border-radius:10px;padding:10px 16px;font-size:14px">
        <input type="text" name="phone" value="<?= e($phone) ?>" placeholder="Số điện thoại đặt hàng" style="flex:1;min-width:200px;min-height:48px;border:1px solid #CBD5E1;border-radius:10px;padding:10px 16px;font-size:14px">
        <button type="submit" class="btn btn-primary" style="min-height:48px;padding:12px 28px;display:inline-flex;align-items:center;gap:8px">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <span>Tra Cứu Đơn</span>
        </button>
      </form>
    </div>

    <?php if ($selectedOrder): ?>
      <!-- CHI TIẾT ĐƠN HÀNG ĐANG CHỌN -->
      <div data-selected-order-id="<?= e($selectedOrder['MaDonHang']) ?>" data-selected-order-phone="<?= e($phone !== '' ? $phone : (string)($selectedOrder['SoDienThoaiNhan'] ?? '')) ?>" style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:18px;padding:32px;margin-bottom:40px;box-shadow:var(--shadow-md)">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;border-bottom:1px solid #F1F5F9;padding-bottom:18px;flex-wrap:wrap;gap:14px">
          <div>
            <span style="font-size:12.5px;color:var(--text-muted)">Mã đơn hàng:</span>
            <h2 style="font-size:24px;font-weight:900;color:var(--primary-dark);margin:2px 0 0">
              <?= e($selectedOrder['MaDonHang']) ?>
            </h2>
            <small style="color:var(--text-muted)">Đặt lúc: <?= date('d/m/Y H:i', strtotime($selectedOrder['NgayDat'])) ?></small>
          </div>

          <!-- NÚT IN HÓA ĐƠN VÀ TRẠNG THÁI -->
          <?php
            $currStatus = trim((string)($selectedOrder['TrangThai'] ?? ''));
            $isCancelled = ($currStatus === 'Đã hủy');
            $isDelivered = in_array($currStatus, ['Đã giao thành công', 'Hoàn tất', 'Đã giao'], true) || mb_stripos($currStatus, 'thành công') !== false || mb_stripos($currStatus, 'hoàn tất') !== false;
            $invoicePhoneParam = '';
            $guestPhone = $phone !== '' ? $phone : (string)($selectedOrder['SoDienThoaiNhan'] ?? '');
            if ($guestPhone !== '') {
                $invoicePhoneParam = '&phone=' . urlencode($guestPhone);
            }
            $pillBg = $isCancelled ? '#FEF2F2' : ($isDelivered ? '#ECFDF5' : '#FAF0F4');
            $pillColor = $isCancelled ? '#B91C1C' : ($isDelivered ? '#047857' : '#880737');
            $pillBorder = $isCancelled ? '#FECACA' : ($isDelivered ? '#A7F3D0' : 'rgba(136,7,55,0.22)');
            $dotColor = $isCancelled ? '#DC2626' : ($isDelivered ? '#059669' : '#E30B5C');
          ?>
          <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
            <span class="status-morphing-pill <?= $isDelivered ? 'is-delivered' : ($isCancelled ? 'is-cancelled' : '') ?>" style="font-size:14px;font-weight:800;padding:6px 16px;border-radius:9999px;background:<?= $pillBg ?>;color:<?= $pillColor ?>;border:1px solid <?= $pillBorder ?>;display:inline-flex;align-items:center;gap:6px">
              <?php if ($isCancelled || $isDelivered): ?>
                <span class="status-solid-dot" style="width:8px;height:8px;border-radius:50%;background:<?= $dotColor ?>;display:inline-block;flex-shrink:0"></span>
              <?php else: ?>
                <span class="radar-dot-organic" style="background:<?= $dotColor ?>;color:<?= $dotColor ?>;margin-right:2px"></span>
              <?php endif; ?>
              <span><?= e($selectedOrder['TrangThai']) ?></span>
            </span>
            <a href="orders.php?action=print_invoice&order_id=<?= urlencode($selectedOrder['MaDonHang']) . $invoicePhoneParam ?>" target="_blank" class="btn btn-outline" style="min-height:44px;padding:8px 16px;font-size:13px;display:inline-flex;align-items:center;gap:6px">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
              <span>In Hóa Đơn / Biên Lai</span>
            </a>
            <?php if (!$isCancelled): ?>
              <button type="button" class="btn btn-outline" onclick="openReviewModal()" style="min-height:44px;padding:8px 16px;font-size:13px;display:inline-flex;align-items:center;gap:6px;background:#FFFBEB;color:#B45309;border-color:#FDE68A;font-weight:700">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="#D97706" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <span>Đánh Giá Món Ăn</span>
              </button>
            <?php endif; ?>
          </div>
        </div>

        <!-- 4 BƯỚC TIẾN ĐỘ SƠ CHẾ & GIAO HÀNG (STEPPER) -->
        <div style="margin-bottom:32px">
          <h4 style="font-size:15px;font-weight:800;color:var(--text-title);margin-bottom:14px">Tiến Độ Thực Hiện:</h4>
          <?php
            $status = $selectedOrder['TrangThai'];
            $stepMap = [
                'Bếp nhận đơn' => 1, 'Chờ xử lý' => 1, 'Đã đặt hàng' => 1, 'Đã nhận đơn' => 1,
                'Bếp đang sơ chế & đóng gói' => 2, 'Đang sơ chế' => 2, 'Bếp đang sơ chế' => 2,
                'Shipper đang giao' => 3, 'Đang giao hàng lạnh' => 3, 'Đang giao hàng' => 3,
                'Đã giao thành công' => 4, 'Hoàn tất' => 4, 'Đã giao' => 4
            ];
            $currIndex = $stepMap[$status] ?? 1;
            if ($status === 'Đã hủy') $currIndex = -1;

            $stepperSteps = [
                ['num' => 1, 'title' => '1. Đã Nhận Đơn', 'desc' => 'Đã tiếp nhận yêu cầu'],
                ['num' => 2, 'title' => '2. Bếp Sơ Chế', 'desc' => $currIndex >= 2 ? e($selectedOrder['NguoiSoChe'] ?: 'Bếp Nhà 9MEAL9LIFE') : 'Chờ bếp xác nhận sơ chế'],
                ['num' => 3, 'title' => '3. Giao Hàng Lạnh 4°C', 'desc' => $currIndex >= 3 ? e($selectedOrder['Shipper'] ?: '9MEAL Express 4°C') : 'Chờ bàn giao shipper'],
                ['num' => 4, 'title' => '4. Giao Thành Công', 'desc' => $currIndex >= 4 ? 'Đã giao tận tay khách hàng' : 'Khách nhận mâm cơm']
            ];
          ?>

          <?php if ($status === 'Đã hủy'): ?>
            <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:12px;padding:14px 18px;color:#991B1B;font-size:13.5px;font-weight:700;display:flex;align-items:center;gap:10px">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
              <span>Đơn hàng này đã được hủy và nguyên liệu đã được hoàn trả lại kho bếp.</span>
            </div>
          <?php else: ?>
          <div style="display:grid;grid-template-columns:repeat(4, 1fr);gap:12px;text-align:center" class="progress-grid">
            <?php foreach ($stepperSteps as $step): 
              $isPassed = ($currIndex >= $step['num'] && $status !== 'Đã hủy');
            ?>
              <div class="circuit-step-item <?= $isPassed ? 'is-passed' : '' ?>" style="background:<?= $isPassed ? '#ECFDF5' : '#F8FAFC' ?>;border:2px solid <?= $isPassed ? '#059669' : '#E2E8F0' ?>;border-radius:12px;padding:14px 10px;box-shadow:<?= $isPassed ? '0 2px 8px rgba(5,150,105,0.15)' : 'none' ?>;transition:all 0.2s ease">
                <div style="width:28px;height:28px;border-radius:50%;margin:0 auto 6px;display:flex;align-items:center;justify-content:center;background:<?= $isPassed ? '#059669' : '#E2E8F0' ?>;color:#fff">
                  <?php if ($isPassed): ?>
                    <span class="stroke-dash-checkmark" style="width:16px;height:16px;display:inline-flex;align-items:center;justify-content:center">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2"><polyline class="checkmark-check" points="20 6 9 17 4 12"/></svg>
                    </span>
                  <?php else: ?>
                    <span style="font-size:11px;font-weight:800;color:#64748B"><?= $step['num'] ?></span>
                  <?php endif; ?>
                </div>
                <strong style="font-size:13.5px;color:<?= $isPassed ? '#065F46' : '#64748B' ?>;display:block">
                  <?= $step['title'] ?>
                </strong>
                <small style="color:#64748B;font-size:11.5px">
                  <?= $step['desc'] ?>
                </small>
              </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>

        <!-- THÔNG TIN GIAO HÀNG & BẢNG MÓN ĂN -->
        <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:30px;align-items:start" class="order-detail-layout">
          
          <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:14px;padding:20px">
            <h4 style="font-size:15px;font-weight:800;color:var(--primary-dark);margin-bottom:12px">Thông Tin Nhận Hàng</h4>
            <div style="font-size:13.5px;line-height:1.8;color:#334155">
              <div>Người nhận: <strong><?= e($selectedOrder['HoTenNguoiNhan']) ?></strong></div>
              <div>Số điện thoại: <strong><?= e($selectedOrder['SoDienThoaiNhan']) ?></strong></div>
              <div>Địa chỉ: <strong><?= e($selectedOrder['DiaChiGiao']) ?></strong></div>
              <div style="margin-top:8px;padding:8px 12px;background:#fff;border-radius:8px;border:1px solid #CBD5E1;display:flex;align-items:center;gap:6px">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>Khung giờ giao: <strong style="color:var(--accent)"><?= e($selectedOrder['KhungGioGiao']) ?></strong></span>
              </div>
              <?php if (!empty($selectedOrder['GhiChu'])): ?>
                <div style="margin-top:6px;color:var(--text-muted)">Ghi chú: <em>"<?= e($selectedOrder['GhiChu']) ?>"</em></div>
              <?php endif; ?>
            </div>

            <?php
              $canCancelSelected = ($selectedOrder['TrangThai'] === 'Bếp nhận đơn') && (
                  isAdmin()
                  || ($currentUser && !empty($currentUser['id']) && !empty($selectedOrder['MaKH']) && (int)$selectedOrder['MaKH'] === (int)$currentUser['id'])
                  || (empty($selectedOrder['MaKH']) && $phone !== '' && trim((string)$selectedOrder['SoDienThoaiNhan']) === $phone)
              );
            ?>
            <?php if ($canCancelSelected): ?>
              <form method="POST" action="orders.php?order_id=<?= urlencode($selectedOrder['MaDonHang']) . ($phone !== '' ? '&phone=' . urlencode($phone) : '') ?>" style="margin-top:20px" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không? Tồn kho sẽ được hoàn lại cho bếp.')">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="cancel_order">
                <input type="hidden" name="cancel_order_id" value="<?= e($selectedOrder['MaDonHang']) ?>">
                <input type="hidden" name="cancel_phone" value="<?= e($phone) ?>">
                <button type="submit" class="btn btn-outline" style="width:100%;color:#EF4444;border-color:#FCA5A5;min-height:48px;display:inline-flex;align-items:center;justify-content:center;gap:6px">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                  <span>Hủy Đơn Hàng Này</span>
                </button>
              </form>
            <?php endif; ?>
          </div>

          <!-- BẢNG MÓN ĂN TRONG ĐƠN -->
          <div style="border:1px solid #E2E8F0;border-radius:14px;overflow:hidden">
            <div style="padding:14px 18px;background:#F8FAFC;border-bottom:1px solid #E2E8F0;font-weight:800;font-size:14px">
              Thực Đơn Đã Đặt (<?= count($orderItems) ?> món)
            </div>

            <div style="padding:10px 18px">
              <?php foreach ($orderItems as $it): ?>
                <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid #F1F5F9">
                  <div>
                    <strong style="font-size:14.5px;color:#0F172A"><?= e($it['TenSP']) ?></strong>
                    <div style="font-size:12.5px;color:var(--text-muted)">
                      Khẩu phần: <?= e($it['KhauPhan']) ?> • SL: x<?= $it['SoLuong'] ?>
                    </div>
                  </div>
                  <strong style="color:var(--primary-dark);font-size:15px"><?= formatMoney($it['ThanhTien']) ?></strong>
                </div>
              <?php endforeach; ?>
            </div>

            <div style="padding:14px 18px;background:#F8FAFC;border-top:1px solid #E2E8F0;font-size:14px;line-height:1.7">
              <div style="display:flex;justify-content:space-between">
                <span>Tiền hàng:</span>
                <strong><?= formatMoney($selectedOrder['TongTien']) ?></strong>
              </div>
              <?php if ($selectedOrder['GiamGia'] > 0): ?>
                <div style="display:flex;justify-content:space-between;color:#DC2626">
                  <span>Giảm giá:</span>
                  <strong>-<?= formatMoney($selectedOrder['GiamGia']) ?></strong>
                </div>
              <?php endif; ?>
              <div style="display:flex;justify-content:space-between">
                <span>Phí ship đá gel 4°C:</span>
                <strong><?= ($selectedOrder['PhiVanChuyen'] > 0) ? formatMoney($selectedOrder['PhiVanChuyen']) : 'Miễn phí' ?></strong>
              </div>
              <div style="display:flex;justify-content:space-between;border-top:1px dashed #CBD5E1;padding-top:8px;margin-top:8px;font-size:16px;font-weight:900;color:var(--primary-dark)">
                <span>Tổng thanh toán:</span>
                <span style="color:var(--accent)"><?= formatMoney($selectedOrder['ThanhTien']) ?></span>
              </div>
            </div>

          </div>

        </div>
      </div>
    <?php endif; ?>

    <!-- DANH SÁCH ĐƠN HÀNG GẦN ĐÂY NẾU ĐÃ ĐĂNG NHẬP -->
    <?php if (!empty($userOrders)): ?>
      <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:18px;padding:28px">
        <h3 style="font-size:18px;font-weight:900;color:#0F172A;margin-bottom:16px">
          Lịch Sử Đơn Hàng Của Bạn (<?= count($userOrders) ?> đơn)
        </h3>

        <div style="overflow-x:auto">
          <table style="width:100%;border-collapse:collapse;font-size:13.5px">
            <thead>
              <tr style="background:#F8FAFC;border-bottom:2px solid #E2E8F0">
                <th style="padding:12px 14px;text-align:left">Mã Đơn</th>
                <th style="padding:12px 14px;text-align:left">Ngày Đặt</th>
                <th style="padding:12px 14px;text-align:left">Người Nhận</th>
                <th style="padding:12px 14px;text-align:right">Tổng Tiền</th>
                <th style="padding:12px 14px;text-align:center">Trạng Thái</th>
                <th style="padding:12px 14px;text-align:center">Thao Tác</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($userOrders as $uo): ?>
                <tr style="border-bottom:1px solid #F1F5F9;vertical-align:middle">
                  <td style="padding:12px 14px;text-align:left;font-weight:800;color:#880737"><?= e($uo['MaDonHang']) ?></td>
                  <td style="padding:12px 14px;text-align:left;color:var(--text-muted)"><?= date('d/m/Y H:i', strtotime($uo['NgayDat'])) ?></td>
                  <td style="padding:12px 14px;text-align:left"><?= e($uo['HoTenNguoiNhan']) ?></td>
                  <td style="padding:12px 14px;text-align:right;font-weight:800"><?= formatMoney($uo['ThanhTien']) ?></td>
                  <td style="padding:12px 14px;text-align:center">
                    <?php
                      $uoCancelled = ($uo['TrangThai'] === 'Đã hủy');
                      $uoDone = in_array($uo['TrangThai'], ['Đã giao thành công', 'Hoàn tất', 'Đã giao'], true);
                      $uoBg = $uoCancelled ? '#FEF2F2' : ($uoDone ? '#ECFDF5' : 'rgba(227,11,92,0.10)');
                      $uoColor = $uoCancelled ? '#B91C1C' : ($uoDone ? '#047857' : '#880737');
                      $uoBorder = $uoCancelled ? '#FECACA' : ($uoDone ? '#A7F3D0' : 'rgba(136,7,55,0.2)');
                    ?>
                    <span style="display:inline-block;padding:4px 10px;border-radius:9999px;font-size:12px;font-weight:700;background:<?= $uoBg ?>;color:<?= $uoColor ?>;border:1px solid <?= $uoBorder ?>">
                      <?= e($uo['TrangThai']) ?>
                    </span>
                  </td>
                  <td style="padding:12px 14px;text-align:center">
                    <a href="orders.php?order_id=<?= urlencode($uo['MaDonHang']) ?>" class="btn btn-sm btn-outline" style="padding:6px 14px;min-height:36px;font-size:12.5px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px">
                      Xem Chi Tiết ➔
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>


    <?php if ($selectedOrder && ($selectedOrder['TrangThai'] ?? '') !== 'Đã hủy'): ?>
    <!-- MODAL ĐÁNH GIÁ MÓN ĂN (REVIEW MODAL - Step 5 & 6) -->
    <div id="reviewModal" onclick="if(event.target === this) closeReviewModal()" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(15,23,42,0.6);z-index:9999;backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:16px">
      <div style="background:#fff;border-radius:20px;max-width:500px;width:100%;padding:28px;box-shadow:0 20px 40px rgba(0,0,0,0.2);position:relative">
        <button type="button" onclick="closeReviewModal()" style="position:absolute;top:18px;right:18px;background:#F1F5F9;border:none;border-radius:9999px;width:36px;height:36px;font-size:18px;cursor:pointer;color:#64748B;display:flex;align-items:center;justify-content:center">✕</button>
        <h3 style="margin:0 0 8px;font-size:18px;font-weight:900;color:#0F172A">⭐ Đánh Giá Món Ăn Trong Đơn Hàng</h3>
        <p style="font-size:13px;color:#64748B;margin:0 0 16px">Cảm nhận của bạn giúp Bếp Trưởng 9MEAL9LIFE giữ vững hương vị tươi ngon mỗi ngày.</p>
        
        <form method="POST" action="orders.php<?= !empty($selectedOrder['MaDonHang']) ? ('?order_id=' . urlencode($selectedOrder['MaDonHang']) . ($phone !== '' ? '&phone=' . urlencode($phone) : '')) : '' ?>">
          <?= csrfField() ?>
          <input type="hidden" name="action" value="submit_review">
          <input type="hidden" name="order_id" value="<?= e($selectedOrder['MaDonHang'] ?? $orderId) ?>">
          <input type="hidden" name="phone" value="<?= e($phone) ?>">
          
          <div style="margin-bottom:14px">
            <label style="display:block;font-size:12.5px;font-weight:700;color:#334155;margin-bottom:4px">Chọn món ăn cần đánh giá *</label>
            <select name="ma_sp" required style="width:100%;padding:10px;border:1px solid #CBD5E1;border-radius:8px;font-size:13.5px">
              <?php foreach ($orderItems as $oi): ?>
                <option value="<?= e($oi['MaSP']) ?>"><?= e($oi['TenSP']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div style="margin-bottom:14px">
            <div class="db-star-rate" data-star-rating data-initial="5">
              <input type="hidden" name="so_sao" value="5">
              <p class="db-star-q">Mức độ hài lòng với món ăn?</p>
              <div class="db-stars" role="radiogroup" aria-label="Mức độ hài lòng theo số sao">
                <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="1 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
                <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="2 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
                <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="3 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
                <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="4 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
                <button type="button" class="db-star-btn" role="radio" aria-checked="true" aria-label="5 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
              </div>
              <div class="db-star-word">
                <span class="db-star-col">
                  <b>Chạm để chấm sao</b>
                  <b>Không hài lòng (1 sao)</b>
                  <b>Cần cải thiện (2 sao)</b>
                  <b>Khá ổn (3 sao)</b>
                  <b>Rất ngon &amp; tươi sạch (4 sao)</b>
                  <b>Tuyệt vời chuẩn 9 phút! (5 sao)</b>
                </span>
              </div>
            </div>
          </div>

          <div>
            <label for="ordersReviewText" style="display:block;font-size:12.5px;font-weight:700;color:#2D0212;margin-bottom:6px">Nhận xét &amp; Cảm nhận chi tiết <span style="font-weight:500;color:#7A4B5C">(tối đa 200 ký tự)</span></label>
            <div class="ll-stage" data-letter-limit="200" data-letter-near="25">
              <div class="ll-card">
                <div class="ll-area">
                  <textarea id="ordersReviewText" name="binh_luan" rows="3" class="ll-ta" aria-describedby="llCountOrders" spellcheck="false" autocomplete="off" required placeholder="Thực phẩm tươi sạch, đóng gói đá gel 4°C rất kỹ, sốt ướp chuẩn vị..."></textarea>
                  <div class="ll-mirror" aria-hidden="true"></div>
                </div>
                <div class="ll-foot">
                  <svg class="ll-meter" viewBox="0 0 24 24" aria-hidden="true"><circle class="ll-track" cx="12" cy="12" r="9"/><circle class="ll-fill" cx="12" cy="12" r="9" pathLength="1"/></svg>
                  <span class="ll-count" id="llCountOrders" aria-live="polite">200</span>
                  <span class="ll-hint">ký tự còn lại</span>
                  <button type="submit" class="btn btn-primary ll-post">⭐ Gửi Đánh Giá Ngay</button>
                </div>
              </div>
              <div class="ll-pile" aria-hidden="true"></div>
            </div>
          </div>
        </form>
      </div>
    </div>

    <script>
    function openReviewModal() {
      const m = document.getElementById('reviewModal');
      if (m) m.style.display = 'flex';
    }
    function closeReviewModal() {
      const m = document.getElementById('reviewModal');
      if (m) m.style.display = 'none';
    }
    </script>
    <?php endif; ?>

    <?php if (!empty($_GET['created'])): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
      if (typeof window.celebrateGoldDust === 'function') {
        window.celebrateGoldDust(window.innerWidth / 2, window.innerHeight * 0.35, 42);
      }
      if (typeof window.showDynamicCapsule === 'function') {
        window.showDynamicCapsule({
          title: 'CHỐT ĐƠN THÀNH CÔNG',
          text: 'Mã đơn <?= e($selectedOrder['MaDonHang'] ?? $_GET['order_id']) ?> · Đã tiếp nhận đơn, chờ bếp xác nhận sơ chế',
          icon: '✨',
          duration: 4200
        });
      }
    });
    </script>
    <?php endif; ?>

  </main>

  <style>
  @media (max-width: 860px) {
    .progress-grid {
      grid-template-columns: repeat(2, 1fr) !important;
    }
    .order-detail-layout {
      grid-template-columns: 1fr !important;
    }
  }
  @media (max-width: 580px) {
    .progress-grid {
      grid-template-columns: 1fr !important;
    }
  }
  </style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
