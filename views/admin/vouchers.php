<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab     = $activeTab ?? 'vouchers';
$allVouchers   = $allVouchers ?? [];
$voucherCount  = $voucherCount ?? count($allVouchers);
?>
<?php if ($activeTab === 'vouchers'): ?>
  <?php
    $totalVouchers = count($allVouchers);
  ?>

  <div class="admin-grid-layout admin-responsive-grid" style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start">
    
    <!-- BẢNG DANH SÁCH VOUCHER (BÊN TRÁI) -->
    <div class="bento-panel" style="padding:24px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px">
        <div>
          <h3 style="margin:0;font-size:19px;color:#0F172A;font-weight:900;letter-spacing:-0.01em">
            🎟️ Quản Lý Mã Giảm Giá &amp; Ưu Đãi Khách Hàng
          </h3>
          <p style="margin:4px 0 0;font-size:13px;color:#64748B">Danh sách các mã khuyến mãi áp dụng khi khách hàng đặt mâm cơm 9MEAL.</p>
        </div>
        <span style="font-size:13px;font-weight:700;color:#880737;background:rgba(227,11,92,0.08);padding:6px 14px;border-radius:9999px">
          <?= $totalVouchers ?> Mã
        </span>
      </div>

      <!-- TÌM KIẾM NHANH VOUCHER (CHUYÊN BIỆT, 0 LAG) -->
      <div class="bento-filter-bar">
        <div style="flex:1;position:relative">
          <input type="text" id="voucherSearchInput" onkeyup="filterVoucherTable()" placeholder="🔍 Tìm mã code voucher, loại giảm, mô tả..." style="width:100%;min-height:40px;padding:8px 14px 8px 36px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff;box-sizing:border-box">
          <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;pointer-events:none">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </span>
        </div>
      </div>

      <div class="bento-table-wrapper">
        <table class="data-table" id="vouchersDataTable">
          <thead>
            <tr>
              <th style="min-width:140px">Mã Voucher</th>
              <th style="min-width:140px">Mức Giảm</th>
              <th style="min-width:120px">Đơn Tối Thiểu</th>
              <th style="min-width:140px">Hạn Dùng / Lượt Dùng</th>
              <th style="min-width:110px">Trạng Thái</th>
              <th style="text-align:center;min-width:130px">Thao Tác</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($allVouchers)): ?>
              <tr>
                <td colspan="6" style="text-align:center;padding:36px;color:#94A3B8;font-size:14px">
                  Chưa có mã giảm giá nào. Hãy tạo mã mới ở khung bên phải!
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($allVouchers as $v): 
                $code = !empty($v['MaCode']) ? $v['MaCode'] : $v['MaVoucher'];
                $isPercent = ($v['LoaiGiam'] ?? '') === 'percent' || (!empty($v['PhanTramGiam']) && (int)$v['PhanTramGiam'] > 0);
                $discountVal = $isPercent ? (($v['PhanTramGiam'] ?: (int)$v['GiaTri']) . '%') : formatMoney($v['GiaTri'] ?: $v['GiamToiDa']);
                $isActive = (int)$v['TrangThai'] === 1;
              ?>
                <tr class="voucher-table-row bento-table-row">
                  <td>
                    <span style="display:inline-block;background:#FFF5F8;color:#880737;border:1.5px dashed #E30B5C;padding:4px 10px;border-radius:8px;font-weight:900;font-family:monospace;font-size:13.5px;letter-spacing:0.5px">
                      <?= e($code) ?>
                    </span>
                    <?php if (!empty($v['MoTa'])): ?>
                      <br><small style="color:#64748B;font-size:11.5px;display:block;margin-top:2px"><?= e($v['MoTa']) ?></small>
                    <?php endif; ?>
                  </td>

                  <td>
                    <strong style="color:#880737;font-size:14.5px"><?= $discountVal ?></strong>
                    <br><small style="color:#64748B;font-size:11.5px"><?= $isPercent ? 'Giảm %' : 'Giảm tiền mặt' ?></small>
                  </td>

                  <td>
                    <strong style="color:#0F172A;font-size:13px"><?= formatMoney($v['DonToiThieu']) ?></strong>
                  </td>

                  <td>
                    <span style="font-size:12.5px;color:#1E293B;font-weight:600">
                      <?= !empty($v['NgayHetHan']) ? date('d/m/Y', strtotime($v['NgayHetHan'])) : 'Vĩnh viễn' ?>
                    </span>
                    <br><small style="color:#64748B;font-size:11.5px">Đã dùng: <strong><?= (int)($v['DaDung'] ?? 0) ?></strong> lượt</small>
                  </td>

                  <td>
                    <?php if ($isActive): ?>
                      <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;background:#ECFDF5;color:#059669;border:1px solid #A7F3D0;border-radius:9999px;font-size:12px;font-weight:700">
                        <span style="width:6px;height:6px;border-radius:50%;background:#10B981"></span>
                        Đang bật
                      </span>
                    <?php else: ?>
                      <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;border-radius:9999px;font-size:12px;font-weight:700">
                        <span style="width:6px;height:6px;border-radius:50%;background:#EF4444"></span>
                        Đã tắt
                      </span>
                    <?php endif; ?>
                  </td>

                  <td style="text-align:center">
                    <div style="display:inline-flex;gap:6px;align-items:center">
                      <!-- Nút Bật/Tắt -->
                      <form method="POST" action="admin.php?tab=vouchers" style="margin:0">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="toggle_voucher">
                        <input type="hidden" name="ma_code" value="<?= e($code) ?>">
                        <button type="submit" style="background:<?= $isActive ? '#FEF3C7' : '#DCFCE7' ?>;color:<?= $isActive ? '#92400E' : '#166534' ?>;border:1px solid <?= $isActive ? '#FCD34D' : '#86EFAC' ?>;padding:6px 10px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer">
                          <?= $isActive ? '⏸ Tắt' : '▶ Bật' ?>
                        </button>
                      </form>

                      <!-- Nút Xóa -->
                      <form method="POST" action="admin.php?tab=vouchers" style="margin:0" onsubmit="return confirm('Sếp có chắc chắn muốn xóa mã voucher <?= e($code) ?> không?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="delete_voucher">
                        <input type="hidden" name="ma_code" value="<?= e($code) ?>">
                        <button type="submit" style="background:#FEE2E2;color:#991B1B;border:1px solid #FCA5A5;padding:6px 9px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer">
                          🗑️
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- FORM TẠO VOUCHER MỚI (BÊN PHẢI) -->
    <div style="background:#fff;border-radius:18px;padding:24px;border:1px solid #E2E8F0;box-shadow:0 4px 16px rgba(0,0,0,0.03);position:sticky;top:90px">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
        <div style="width:36px;height:36px;border-radius:10px;background:#FFF0F5;display:flex;align-items:center;justify-content:center;color:#E30B5C">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        </div>
        <h4 style="margin:0;font-size:17px;color:#0F172A;font-weight:900">
          Tạo Mã Voucher Mới
        </h4>
      </div>

      <form method="POST" action="admin.php?tab=vouchers" onsubmit="return validateVoucherForm(this)">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="create_voucher">
        
        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:4px">Mã Voucher (Code) *</label>
          <input type="text" name="ma_code" required placeholder="VD: 9MEALTET, FREESHIP" style="width:100%;box-sizing:border-box;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13.5px;font-weight:800;text-transform:uppercase;min-height:40px">
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:4px">Loại Giảm Giá *</label>
          <select name="loai_giam" id="voucherLoaiGiam" onchange="updateVoucherPlaceholder()" style="width:100%;box-sizing:border-box;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;min-height:40px">
            <option value="percent">Giảm theo phần trăm (%)</option>
            <option value="fixed">Giảm số tiền cố định (đ)</option>
          </select>
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:4px">Giá Trị Giảm *</label>
          <input type="number" step="any" min="1" name="gia_tri" id="voucherGiaTri" required placeholder="VD: 20 (nếu %) hoặc 25000 (nếu đ)" style="width:100%;box-sizing:border-box;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13.5px;min-height:40px">
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:4px">Đơn Hàng Tối Thiểu (đ)</label>
          <input type="number" name="don_toi_thieu" value="100000" style="width:100%;box-sizing:border-box;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13.5px;min-height:40px">
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:4px">Số Lượng Phát Hành *</label>
          <input type="number" name="so_luong" value="100" min="1" max="10000" style="width:100%;box-sizing:border-box;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13.5px;min-height:40px">
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:4px">Ngày Hết Hạn</label>
          <input type="date" name="ngay_het_han" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" style="width:100%;box-sizing:border-box;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;min-height:40px">
        </div>

        <div style="margin-bottom:16px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:4px">Mô Tả Chương Trình</label>
          <input type="text" name="mo_ta" placeholder="VD: Khuyến mãi mừng khai trương" style="width:100%;box-sizing:border-box;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;min-height:40px">
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;min-height:44px;border-radius:10px;font-weight:800;font-size:13.5px;display:inline-flex;align-items:center;justify-content:center;gap:6px">
          <span>🚀</span> <span>Phát Hành Voucher</span>
        </button>
      </form>
    </div>

  </div>

  <script>
    function updateVoucherPlaceholder() {
      const type = document.getElementById('voucherLoaiGiam')?.value;
      const input = document.getElementById('voucherGiaTri');
      if (!input) return;
      if (type === 'percent') {
        input.placeholder = 'VD: 20 (tối đa 100%)';
        input.max = '100';
      } else {
        input.placeholder = 'VD: 25000 (đ)';
        input.removeAttribute('max');
      }
    }

    function validateVoucherForm(form) {
      const type = form.loai_giam?.value;
      const val = parseFloat(form.gia_tri?.value || 0);
      if (val <= 0) {
        alert('Giá trị voucher phải lớn hơn 0!');
        return false;
      }
      if (type === 'percent' && val > 100) {
        alert('Mức giảm theo phần trăm không được vượt quá 100%!');
        return false;
      }
      return true;
    }

    function filterVoucherTable() {
      const q = (document.getElementById('voucherSearchInput')?.value || '').toLowerCase().trim();
      const rows = document.querySelectorAll('#vouchersDataTable tbody tr.voucher-table-row');
      const matchFn = window.matchesSearch || ((t, query) => !query || t.toLowerCase().includes(query.toLowerCase()));
      rows.forEach(r => {
        const text = r.innerText;
        r.style.display = matchFn(text, q) ? '' : 'none';
      });
    }
  </script>
<?php endif; ?>
