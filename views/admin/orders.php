<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab   = $activeTab ?? 'orders';
$allOrders   = $allOrders ?? [];
?>
<?php if ($activeTab === 'orders'): ?>
  <!-- 2. BENTO MAIN PANEL -->
  <div class="bento-panel" style="padding:24px">
    
    <!-- HEADER VÀ NÚT XUẤT CSV -->
    <div class="admin-orders-heading" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:14px">
      <div>
        <h3 style="margin:0;font-size:19px;color:#0F172A;font-weight:900;letter-spacing:-0.01em;display:flex;align-items:center;gap:8px">
          <span style="color:#E30B5C">📦</span> Danh Sách Điều Phối Đơn Hàng
        </h3>
        <p style="margin:4px 0 0;font-size:13px;color:#64748B">Tìm nhanh đơn hàng, cập nhật tiến độ bếp 1-chạm và in phiếu giao chuẩn vị.</p>
      </div>

      <a href="admin.php?action=export_revenue_csv" class="btn-bento-action" title="Xuất báo cáo chi tiết Excel/CSV">
        <span>📥</span> <span>Xuất Excel / CSV</span>
      </a>
    </div>

    <!-- BỘ TÌM KIẾM & LỌC ĐƠN HÀNG BENTO (ZERO LAG) -->
    <div class="bento-filter-bar">
      <div style="flex:2;min-width:240px;position:relative">
        <input type="text" id="orderSearchInput" class="bento-input" onkeyup="filterOrderTable()" placeholder="🔍 Tìm mã đơn, tên khách, số điện thoại, địa chỉ...">
        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;pointer-events:none">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </span>
      </div>

      <div style="flex:1;min-width:180px">
        <select id="orderStatusFilter" class="bento-select" onchange="filterOrderTable()">
          <option value="">Tất cả trạng thái đơn</option>
          <option value="bếp nhận đơn">Bếp nhận đơn</option>
          <option value="bếp đang sơ chế">Bếp đang sơ chế &amp; đóng gói</option>
          <option value="shipper đang giao">Shipper đang giao</option>
          <option value="giao thành công">Đã giao thành công</option>
          <option value="đã hủy">Đã hủy</option>
        </select>
      </div>

      <div style="flex:1;min-width:180px">
        <select id="orderSlotFilter" class="bento-select" onchange="filterOrderTable()">
          <option value="">Tất cả khung giờ giao</option>
          <option value="trưa">Bữa trưa (10:00 - 11:30)</option>
          <option value="tối">Bữa tối (16:30 - 18:30)</option>
        </select>
      </div>

      <button type="button" onclick="resetOrderFilter()" class="btn btn-outline" style="min-height:40px;padding:0 14px;border-radius:10px;font-size:13px;border-color:#CBD5E1;color:#64748B;background:#fff">
        Xóa Lọc
      </button>
    </div>

    <!-- BẢNG ĐƠN HÀNG BENTO RESPONSIVE -->
    <div class="bento-table-wrapper">
      <table class="data-table" id="ordersDataTable">
        <thead>
          <tr>
            <th style="min-width:130px">Mã Đơn / Ngày Đặt</th>
            <th style="min-width:190px">Khách Hàng &amp; Địa Chỉ</th>
            <th style="min-width:130px">Khung Giờ</th>
            <th style="min-width:120px">Tổng Tiền</th>
            <th style="min-width:150px">Trạng Thái</th>
            <th style="min-width:180px">Cập Nhật Tiến Độ</th>
            <th style="text-align:center;min-width:100px">Phiếu Bếp</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($allOrders)): ?>
            <tr>
              <td colspan="7" style="text-align:center;padding:36px;color:#94A3B8;font-size:14px">
                Chưa ghi nhận đơn hàng nào trong hệ thống.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($allOrders as $o): ?>
              <tr class="order-table-row bento-table-row" data-status="<?= mb_strtolower($o['TrangThai']) ?>" data-slot="<?= mb_strtolower($o['KhungGioGiao']) ?>">
                <td data-label="Mã đơn / ngày đặt">
                  <strong style="color:#0F172A;font-size:14px;letter-spacing:-0.2px">#<?= e($o['MaDonHang']) ?></strong><br>
                  <small style="color:#64748B"><?= date('d/m/Y H:i', strtotime($o['NgayDat'])) ?></small>
                </td>

                <td data-label="Khách hàng / địa chỉ">
                  <strong style="color:#1E293B"><?= e($o['HoTenNguoiNhan']) ?></strong> 
                  <span style="font-size:12px;color:#64748B">(<?= e($o['SoDienThoaiNhan']) ?>)</span><br>
                  <small style="color:#64748B;display:block;max-width:280px;line-height:1.4"><?= e($o['DiaChiGiao']) ?></small>
                </td>

                <td data-label="Khung giờ" style="white-space:nowrap">
                  <?= renderDeliverySlotBadge($o['KhungGioGiao']) ?>
                </td>

                <td data-label="Tổng tiền">
                  <strong style="color:#880737;font-size:15px;font-variant-numeric:tabular-nums"><?= formatMoney($o['ThanhTien']) ?></strong><br>
                  <small style="color:#64748B;font-size:11.5px"><?= e($o['PhuongThucThanhToan']) ?></small>
                </td>

                <td data-label="Trạng thái">
                  <?php
                    $stBg = '#ECFDF5'; $stColor = '#065F46'; $stDot = '#10B981';
                    if ($o['TrangThai'] === 'Bếp nhận đơn' || $o['TrangThai'] === 'Đang chờ xử lý') { 
                      $stBg = '#EFF6FF'; $stColor = '#1D4ED8'; $stDot = '#3B82F6';
                    } elseif ($o['TrangThai'] === 'Bếp đang sơ chế & đóng gói' || $o['TrangThai'] === 'Bếp đang sơ chế') { 
                      $stBg = '#FEF3C7'; $stColor = '#B45309'; $stDot = '#F59E0B';
                    } elseif ($o['TrangThai'] === 'Shipper đang giao') { 
                      $stBg = '#F3E8FF'; $stColor = '#6B21A8'; $stDot = '#A855F7';
                    } elseif ($o['TrangThai'] === 'Đã hủy') { 
                      $stBg = '#FEF2F2'; $stColor = '#991B1B'; $stDot = '#EF4444';
                    }
                  ?>
                  <span class="badge-status" style="background:<?= $stBg ?>;color:<?= $stColor ?>;display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:9999px;font-size:12px;font-weight:700">
                    <span style="width:6px;height:6px;border-radius:50%;background:<?= $stDot ?>"></span>
                    <?= e($o['TrangThai']) ?>
                  </span>
                </td>

                <td data-label="Cập nhật trạng thái">
                  <!-- CỤM NÚT THAO TÁC 1-CLICK THEO TRẠNG THÁI -->
                  <div style="display:flex;flex-direction:column;gap:6px">
                    <?php if ($o['TrangThai'] === 'Bếp nhận đơn' || $o['TrangThai'] === 'Đang chờ xử lý'): ?>
                      <form method="POST" action="admin.php?tab=orders" style="margin:0">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update_order_status">
                        <input type="hidden" name="order_id" value="<?= e($o['MaDonHang']) ?>">
                        <input type="hidden" name="status" value="Bếp đang sơ chế & đóng gói">
                        <button type="submit" style="background:#0D9488;color:#fff;border:none;padding:7px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;width:100%;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,0.08)">
                          🔪 Bếp Bắt Đầu Sơ Chế
                        </button>
                      </form>
                    <?php elseif ($o['TrangThai'] === 'Bếp đang sơ chế & đóng gói' || $o['TrangThai'] === 'Bếp đang sơ chế'): ?>
                      <form method="POST" action="admin.php?tab=orders" style="margin:0">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update_order_status">
                        <input type="hidden" name="order_id" value="<?= e($o['MaDonHang']) ?>">
                        <input type="hidden" name="status" value="Shipper đang giao">
                        <button type="submit" style="background:#2563EB;color:#fff;border:none;padding:7px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;width:100%;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,0.08)">
                          🚚 Giao Cho Shipper
                        </button>
                      </form>
                    <?php elseif ($o['TrangThai'] === 'Shipper đang giao'): ?>
                      <form method="POST" action="admin.php?tab=orders" style="margin:0">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update_order_status">
                        <input type="hidden" name="order_id" value="<?= e($o['MaDonHang']) ?>">
                        <input type="hidden" name="status" value="Đã giao thành công">
                        <button type="submit" style="background:#16A34A;color:#fff;border:none;padding:7px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;width:100%;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,0.08)">
                          ✅ Xác Nhận Đã Giao
                        </button>
                      </form>
                    <?php endif; ?>

                    <?php if ($o['TrangThai'] !== 'Đã giao thành công' && $o['TrangThai'] !== 'Đã hủy'): ?>
                      <form method="POST" action="admin.php?tab=orders" style="margin:0" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn #<?= e($o['MaDonHang']) ?> và hoàn lại số lượng tồn kho?')">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update_order_status">
                        <input type="hidden" name="order_id" value="<?= e($o['MaDonHang']) ?>">
                        <input type="hidden" name="status" value="Đã hủy">
                        <button type="submit" style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;padding:4px 8px;border-radius:6px;font-size:11.5px;font-weight:700;cursor:pointer;width:100%;text-align:center">
                          ❌ Hủy đơn
                        </button>
                      </form>
                    <?php endif; ?>

                    <!-- TÙY CHỌN KHÁC -->
                    <details style="font-size:11px;color:#64748B">
                      <summary style="cursor:pointer;user-select:none;padding:2px 0">Chọn trạng thái khác...</summary>
                      <form method="POST" action="admin.php?tab=orders" style="display:flex;gap:4px;margin-top:4px">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update_order_status">
                        <input type="hidden" name="order_id" value="<?= e($o['MaDonHang']) ?>">
                        <select name="status" onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()" style="padding:4px;border:1px solid #CBD5E1;border-radius:6px;font-size:11.5px;width:100%">
                          <option value="Bếp nhận đơn" <?= $o['TrangThai'] === 'Bếp nhận đơn' ? 'selected' : '' ?>>Bếp nhận đơn</option>
                          <option value="Bếp đang sơ chế & đóng gói" <?= ($o['TrangThai'] === 'Bếp đang sơ chế & đóng gói' || $o['TrangThai'] === 'Bếp đang sơ chế') ? 'selected' : '' ?>>Bếp đang sơ chế & đóng gói</option>
                          <option value="Shipper đang giao" <?= $o['TrangThai'] === 'Shipper đang giao' ? 'selected' : '' ?>>Shipper đang giao</option>
                          <option value="Đã giao thành công" <?= $o['TrangThai'] === 'Đã giao thành công' ? 'selected' : '' ?>>Đã giao thành công</option>
                          <option value="Đã hủy" <?= $o['TrangThai'] === 'Đã hủy' ? 'selected' : '' ?>>Đã hủy (Hoàn kho)</option>
                        </select>
                        <button type="submit" style="background:#0F172A;color:#fff;border:none;padding:4px 8px;border-radius:6px;font-size:11px;cursor:pointer">Lưu</button>
                      </form>
                    </details>
                  </div>
                </td>

                <td data-label="Phiếu bếp" style="text-align:center">
                  <a href="admin.php?action=print_ticket&order_id=<?= e($o['MaDonHang']) ?>" target="_blank" class="btn-print-ticket">
                    🖨️ In Phiếu
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

  <script>
    function filterOrderTable() {
      const q = (document.getElementById('orderSearchInput')?.value || '').toLowerCase().trim();
      const st = (document.getElementById('orderStatusFilter')?.value || '').toLowerCase().trim();
      const slot = (document.getElementById('orderSlotFilter')?.value || '').toLowerCase().trim();
      const rows = document.querySelectorAll('#ordersDataTable tbody tr.order-table-row');
      const matchFn = window.matchesSearch || ((t, query) => !query || t.toLowerCase().includes(query.toLowerCase()));

      rows.forEach(r => {
        const rowText = r.innerText;
        const rowStatus = (r.getAttribute('data-status') || '').toLowerCase();
        const rowSlot = (r.getAttribute('data-slot') || '').toLowerCase();

        const matchQ = matchFn(rowText, q);
        const matchSt = !st || rowStatus.includes(st);
        const matchSlot = !slot || rowSlot.includes(slot);

        r.style.display = (matchQ && matchSt && matchSlot) ? '' : 'none';
      });
    }

    function resetOrderFilter() {
      if (document.getElementById('orderSearchInput')) document.getElementById('orderSearchInput').value = '';
      if (document.getElementById('orderStatusFilter')) document.getElementById('orderStatusFilter').value = '';
      if (document.getElementById('orderSlotFilter')) document.getElementById('orderSlotFilter').value = '';
      filterOrderTable();
    }
  </script>
<?php endif; ?>
