<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab      = $activeTab ?? 'customers';
$allCustomers   = $allCustomers ?? [];
?>
<?php if ($activeTab === 'customers'): ?>
  <?php
    $totalCustCount = count($allCustomers);
  ?>

  <div class="bento-panel" style="padding:24px">
    
    <!-- HEADER -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px">
      <div>
        <h3 style="margin:0;font-size:19px;color:#0F172A;font-weight:900;letter-spacing:-0.01em">
          👥 Danh Sách Khách Hàng Thành Viên 9MEAL9LIFE
        </h3>
        <p style="margin:4px 0 0;font-size:13px;color:#64748B">Tra cứu thông tin liên hệ, lịch sử đặt mâm cơm và tổng chi tiêu của từng khách hàng.</p>
      </div>
      <span style="font-size:13px;font-weight:700;color:#880737;background:rgba(227,11,92,0.08);padding:6px 14px;border-radius:9999px">
        <?= $totalCustCount ?> Thành Viên
      </span>
    </div>

    <!-- BỘ TÌM KIẾM & PHÂN LOẠI KHÁCH HÀNG (0 LAG) -->
    <div class="bento-filter-bar">
      <div style="flex:2;min-width:240px;position:relative">
        <input type="text" id="customerSearchInput" onkeyup="filterCustomerTable()" placeholder="🔍 Tìm tên khách hàng, email, số điện thoại, địa chỉ..." style="width:100%;min-height:42px;padding:8px 14px 8px 36px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff;box-sizing:border-box">
        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;pointer-events:none">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </span>
      </div>

      <div style="flex:1;min-width:180px">
        <select id="customerTierFilter" onchange="filterCustomerTable()" style="width:100%;min-height:42px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff">
          <option value="">Tất cả thành viên</option>
          <option value="vip">Khách hàng VIP</option>
          <option value="has_orders">Đã có đơn hàng</option>
          <option value="no_orders">Chưa đặt đơn</option>
        </select>
      </div>

      <button type="button" onclick="resetCustomerFilter()" class="btn btn-outline" style="min-height:42px;padding:0 14px;border-radius:10px;font-size:13px;border-color:#CBD5E1;color:#64748B;background:#fff">
        Xóa Lọc
      </button>
    </div>

    <!-- BẢNG KHÁCH HÀNG RESPONSIVE -->
    <div class="bento-table-wrapper">
      <table class="data-table" id="customersDataTable">
        <thead>
          <tr>
            <th style="min-width:60px">Mã</th>
            <th style="min-width:200px">Khách Hàng</th>
            <th style="min-width:180px">Email & Số Điện Thoại</th>
            <th style="min-width:200px">Địa Chỉ Nhận Hàng</th>
            <th style="min-width:110px">Tổng Đơn</th>
            <th style="min-width:130px">Tổng Chi Tiêu</th>
            <th style="min-width:120px">Ngày Tham Gia</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($allCustomers)): ?>
            <tr>
              <td colspan="7" style="text-align:center;padding:36px;color:#94A3B8;font-size:14px">
                Chưa có khách hàng thành viên nào.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($allCustomers as $c): ?>
              <?php
                $orderCount = (int)($c['TongDon'] ?? 0);
                $spent = (float)($c['TongChiTieu'] ?? 0);
                $isVIP = ($spent >= 200000 || $orderCount >= 2);
                $initial = mb_strtoupper(mb_substr(trim($c['HoTen']), 0, 1, 'UTF-8'), 'UTF-8') ?: 'K';
              ?>
              <tr class="customer-table-row bento-table-row" data-vip="<?= $isVIP ? 'vip' : 'normal' ?>" data-hasorders="<?= $orderCount > 0 ? 'yes' : 'no' ?>">
                <td>
                  <strong style="color:#64748B;font-size:13px">#<?= (int)$c['MaKH'] ?></strong>
                </td>

                <td>
                  <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg, #880737, #E30B5C);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:14px;flex-shrink:0;box-shadow:0 2px 6px rgba(136,7,55,0.25)">
                      <?= $initial ?>
                    </div>
                    <div>
                      <strong style="color:#0F172A;font-size:14px;display:block"><?= e($c['HoTen']) ?></strong>
                      <?php if ($isVIP): ?>
                        <span style="display:inline-flex;align-items:center;gap:3px;font-size:10.5px;font-weight:800;background:#FFF0F5;color:#E30B5C;padding:1px 8px;border-radius:9999px;border:1px solid rgba(227,11,92,0.2)">
                          ★ VIP Gold
                        </span>
                      <?php else: ?>
                        <span style="font-size:11px;color:#64748B">Thành viên mới</span>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>

                <td>
                  <div style="font-size:13px;color:#1E293B">✉️ <?= e($c['Email']) ?></div>
                  <div style="font-size:12.5px;color:#64748B;margin-top:2px">📞 <?= e($c['SoDienThoai'] ?: 'Chưa cập nhật') ?></div>
                </td>

                <td>
                  <small style="color:#475569;font-size:12.5px;display:block;max-width:260px;line-height:1.4">
                    <?= e($c['DiaChi'] ?: 'Chưa lưu địa chỉ mặc định') ?>
                  </small>
                </td>

                <td>
                  <span style="display:inline-block;padding:3px 10px;background:#F1F5F9;color:#0F172A;font-weight:800;border-radius:8px;font-size:13px">
                    <?= $orderCount ?> đơn
                  </span>
                </td>

                <td>
                  <strong style="color:<?= $spent > 0 ? '#059669' : '#94A3B8' ?>;font-size:14px;font-variant-numeric:tabular-nums">
                    <?= formatMoney($spent) ?>
                  </strong>
                </td>

                <td style="color:#64748B;font-size:12px;white-space:nowrap">
                  <?= !empty($c['NgayTao']) ? date('d/m/Y', strtotime($c['NgayTao'])) : '—' ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

  <script>
    function filterCustomerTable() {
      const q = (document.getElementById('customerSearchInput')?.value || '').toLowerCase().trim();
      const tier = (document.getElementById('customerTierFilter')?.value || '').toLowerCase().trim();
      const rows = document.querySelectorAll('#customersDataTable tbody tr.customer-table-row');
      const matchFn = window.matchesSearch || ((t, query) => !query || t.toLowerCase().includes(query.toLowerCase()));

      rows.forEach(r => {
        const rowText = r.innerText;
        const isVip = r.getAttribute('data-vip') === 'vip';
        const hasOrders = r.getAttribute('data-hasorders') === 'yes';

        const matchQ = matchFn(rowText, q);
        let matchTier = true;
        if (tier === 'vip') matchTier = isVip;
        else if (tier === 'has_orders') matchTier = hasOrders;
        else if (tier === 'no_orders') matchTier = !hasOrders;

        r.style.display = (matchQ && matchTier) ? '' : 'none';
      });
    }

    function resetCustomerFilter() {
      if (document.getElementById('customerSearchInput')) document.getElementById('customerSearchInput').value = '';
      if (document.getElementById('customerTierFilter')) document.getElementById('customerTierFilter').value = '';
      filterCustomerTable();
    }
  </script>
<?php endif; ?>
