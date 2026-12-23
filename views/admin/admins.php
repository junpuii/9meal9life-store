<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab   = $activeTab ?? 'admins';
$allAdmins   = $allAdmins ?? [];
$adminCount  = $adminCount ?? count($allAdmins);
?>
<?php if ($activeTab === 'admins'): ?>
  <div class="admin-grid-layout admin-responsive-grid" style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start">
    
    <!-- CỘT TRÁI: DANH SÁCH ADMIN -->
    <div class="bento-panel" style="padding:24px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px">
        <div>
          <h3 style="margin:0;font-size:19px;color:#0F172A;font-weight:900;letter-spacing:-0.01em">
            👑 Danh Sách Quản Trị Viên Hoạt Động
          </h3>
          <p style="margin:4px 0 0;font-size:13px;color:#64748B">Danh sách tài khoản được ủy quyền vận hành hệ thống 9MEAL9LIFE.</p>
        </div>
        <span style="font-size:12.5px;font-weight:700;color:#059669;background:#ECFDF5;padding:6px 14px;border-radius:9999px">
          <?= $adminCount ?> Quản Trị
        </span>
      </div>

      <!-- TÌM KIẾM ADMIN (CHUYÊN BIỆT, 0 LAG) -->
      <div class="bento-filter-bar">
        <div style="flex:1;position:relative">
          <input type="text" id="adminSearchInput" onkeyup="filterAdminTable()" placeholder="🔍 Tìm kiếm họ tên, email đăng nhập, số điện thoại admin..." style="width:100%;min-height:40px;padding:8px 14px 8px 36px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff;box-sizing:border-box">
          <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;pointer-events:none">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </span>
        </div>
      </div>

      <div class="bento-table-wrapper">
        <table class="data-table" id="adminsDataTable">
          <thead>
            <tr>
              <th style="min-width:60px">Mã</th>
              <th style="min-width:180px">Quản Trị Viên</th>
              <th style="min-width:180px">Email &amp; SĐT</th>
              <th style="min-width:160px">Vai Trò &amp; Đơn Vị</th>
              <th style="min-width:120px">Ngày Cấp</th>
              <th style="min-width:110px;text-align:right">Thao Tác</th>
            </tr>
          </thead>
          <tbody>
            <?php $myAdminId = (int)(getCurrentUser()['id'] ?? 0); ?>
            <?php foreach ($allAdmins as $adm): ?>
              <?php
                $initial = mb_strtoupper(mb_substr(trim($adm['HoTen']), 0, 1, 'UTF-8'), 'UTF-8') ?: 'A';
                $isMe = ((int)$adm['MaKH'] === $myAdminId);
              ?>
              <tr class="admin-table-row bento-table-row">
                <td><strong style="color:#64748B">#<?= (int)$adm['MaKH'] ?></strong></td>
                <td>
                  <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg, #1F020D, #880737);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:13px;flex-shrink:0">
                      <?= e($initial) ?>
                    </div>
                    <div>
                      <strong style="color:#0F172A;font-size:14px"><?= e($adm['HoTen']) ?></strong>
                      <?php if ($isMe): ?>
                        <span style="display:inline-flex;padding:1px 6px;border-radius:9999px;font-size:10.5px;font-weight:700;background:#ECFDF5;color:#065F46;margin-left:4px">
                          ● Bạn
                        </span>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>
                <td>
                  <div style="font-size:13px;color:#1E293B">✉️ <?= e($adm['Email']) ?></div>
                  <div style="font-size:12px;color:#64748B;margin-top:2px">📞 <?= e($adm['SoDienThoai'] ?: 'Chưa cập nhật') ?></div>
                </td>
                <td>
                  <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 8px;border-radius:6px;background:#FFF0F5;color:#880737;font-size:11.5px;font-weight:800">
                    👑 Quản Trị Hệ Thống
                  </span>
                  <div style="font-size:11.5px;color:#64748B;margin-top:4px"><?= e($adm['DiaChi'] ?: 'Văn Phòng Quản Trị') ?></div>
                </td>
                <td style="color:#64748B;font-size:12px;white-space:nowrap">
                  <?= !empty($adm['NgayTao']) ? date('d/m/Y', strtotime($adm['NgayTao'])) : 'Mặc định' ?>
                </td>
                <td style="text-align:right;white-space:nowrap">
                  <?php if (!$isMe && $adminCount > 1): ?>
                    <form method="POST" action="admin.php?tab=admins" style="display:inline" onsubmit="return confirm('Thu hồi quyền Quản trị của tài khoản #<?= (int)$adm['MaKH'] ?>? Phiên đăng nhập của tài khoản này sẽ bị đăng xuất ngay.');">
                      <?= csrfField() ?>
                      <input type="hidden" name="action" value="revoke_admin">
                      <input type="hidden" name="admin_id" value="<?= (int)$adm['MaKH'] ?>">
                      <button type="submit" style="padding:5px 10px;border-radius:8px;border:1px solid #FECACA;background:#FEF2F2;color:#991B1B;font-size:11.5px;font-weight:700;cursor:pointer">
                        Thu hồi
                      </button>
                    </form>
                  <?php else: ?>
                    <span style="font-size:11.5px;color:#94A3B8">—</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- CỘT PHẢI: FORM CẤP MỚI ADMIN -->
    <div style="background:#fff;border-radius:18px;padding:24px;border:1px solid #E2E8F0;box-shadow:0 4px 16px rgba(0,0,0,0.03);position:sticky;top:90px">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
        <div style="width:36px;height:36px;border-radius:10px;background:#FFF0F5;display:flex;align-items:center;justify-content:center;color:#E30B5C">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
        </div>
        <div>
          <h4 style="margin:0;font-size:17px;color:#0F172A;font-weight:900">Cấp Mới Quản Trị Viên</h4>
          <span style="font-size:12px;color:#64748B">Quyền vận hành kho &amp; đơn hàng</span>
        </div>
      </div>

      <form method="POST" action="admin.php?tab=admins">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="create_admin">

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Họ &amp; Tên Quản Trị Viên *</label>
          <input type="text" name="hoten" required placeholder="VD: Nguyễn Văn A (Quản kho)" style="width:100%;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Email Đăng Nhập *</label>
          <input type="email" name="email" required placeholder="admin_sub@9meal9life.vn" style="width:100%;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Số Điện Thoại (10 số) *</label>
          <input type="tel" name="sdt" required pattern="0[0-9]{9}" placeholder="0987654321" style="width:100%;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Văn Phòng / Bộ Phận</label>
          <input type="text" name="diachi" value="Văn Phòng Quản Trị 9MEAL9LIFE" style="width:100%;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px">
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Mật Khẩu *</label>
            <input type="password" name="password" required minlength="8" placeholder="≥ 8 ký tự (Hoa, số, đặc biệt)" style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:12.5px;box-sizing:border-box">
          </div>
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Xác Nhận MK *</label>
            <input type="password" name="confirm_password" required minlength="8" placeholder="Khớp với MK" style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:12.5px;box-sizing:border-box">
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;min-height:44px;border-radius:10px;font-weight:800;font-size:13.5px;display:flex;align-items:center;justify-content:center;gap:6px">
          <span>👑</span> <span>Cấp Quyền Quản Trị Viên</span>
        </button>
      </form>
    </div>

  </div>

  <script>
    function filterAdminTable() {
      const q = (document.getElementById('adminSearchInput')?.value || '').toLowerCase().trim();
      const rows = document.querySelectorAll('#adminsDataTable tbody tr.admin-table-row');
      const matchFn = window.matchesSearch || ((t, query) => !query || t.toLowerCase().includes(query.toLowerCase()));
      rows.forEach(r => {
        const text = r.innerText;
        r.style.display = matchFn(text, q) ? '' : 'none';
      });
    }
  </script>
<?php endif; ?>
