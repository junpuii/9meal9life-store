<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab     = $activeTab ?? 'categories';
$categories    = $categories ?? [];
$statProducts  = $statProducts ?? 0;
?>
<?php if ($activeTab === 'categories'): ?>

  <div class="admin-grid-layout admin-responsive-grid" style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start">
    
    <!-- KHỐI BẢNG DANH MỤC (BÊN TRÁI) -->
    <div class="bento-panel" style="padding:24px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px">
        <div>
          <h3 style="margin:0;font-size:19px;color:#0F172A;font-weight:900;letter-spacing:-0.01em">
            📂 Danh Mục Nhóm Thực Phẩm
          </h3>
          <p style="margin:4px 0 0;font-size:13px;color:#64748B">Cấu trúc các nhóm mâm cơm, thịt cá, sốt ướp hiển thị trên trang chủ và cửa hàng.</p>
        </div>
      </div>

      <!-- TÌM KIẾM NHANH DANH MỤC -->
      <div class="bento-filter-bar">
        <div style="flex:1;position:relative">
          <input type="text" id="categorySearchInput" onkeyup="filterCategoryTable()" placeholder="🔍 Tìm kiếm tên nhóm thực đơn hoặc mô tả..." style="width:100%;min-height:40px;padding:8px 14px 8px 36px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff;box-sizing:border-box">
          <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;pointer-events:none">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </span>
        </div>
      </div>

      <div class="bento-table-wrapper">
        <table class="data-table" id="categoryDataTable">
          <thead>
            <tr>
              <th style="min-width:60px">ID</th>
              <th style="min-width:180px">Tên Nhóm Thực Đơn</th>
              <th style="min-width:100px">Số Món</th>
              <th style="min-width:240px">Mô Tả Định Hướng</th>
              <th style="text-align:center;min-width:80px">Thao Tác</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($categories as $c): ?>
              <?php
                $soMon = (int)($c['TongSoMon'] ?? 0);
              ?>
              <tr class="category-table-row bento-table-row">
                <td><strong style="color:#64748B">#<?= $c['MaDM'] ?></strong></td>
                <td>
                  <strong style="color:#0F172A;font-size:14px"><?= e($c['TenDM']) ?></strong>
                </td>
                <td>
                  <span style="display:inline-flex;padding:3px 10px;background:rgba(227,11,92,0.08);color:#880737;font-weight:800;border-radius:9999px;font-size:12px">
                    <?= $soMon ?> món
                  </span>
                </td>
                <td style="color:#64748B;font-size:13px;line-height:1.45">
                  <?= e($c['MoTa'] ?: '—') ?>
                </td>
                <td style="text-align:center;white-space:nowrap">
                  <div style="display:inline-flex;gap:6px;align-items:center;justify-content:center">
                    <button type="button" onclick="openEditCategoryModal(<?= (int)$c['MaDM'] ?>, <?= htmlspecialchars(json_encode($c['TenDM']), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($c['MoTa'] ?? ''), ENT_QUOTES, 'UTF-8') ?>)" style="background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;transition:transform 0.16s ease">
                      ✏️ Sửa
                    </button>
                    <form method="POST" action="admin.php?tab=categories" onsubmit="return confirm('Chỉ xóa được danh mục nếu không có món ăn nào thuộc danh mục này. Bạn muốn xóa?');" style="margin:0">
                      <?= csrfField() ?>
                      <input type="hidden" name="action" value="delete_category">
                      <input type="hidden" name="ma_dm" value="<?= (int)$c['MaDM'] ?>">
                      <button type="submit" style="background:#FEE2E2;color:#DC2626;border:none;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;transition:transform 0.16s ease">
                        Xóa
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- KHỐI TẠO DANH MỤC MỚI (BÊN PHẢI) -->
    <div style="background:#fff;border-radius:18px;padding:24px;border:1px solid #E2E8F0;box-shadow:0 4px 16px rgba(0,0,0,0.03);position:sticky;top:90px">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
        <div style="width:36px;height:36px;border-radius:10px;background:#FFF0F5;display:flex;align-items:center;justify-content:center;color:#E30B5C">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        </div>
        <h4 style="margin:0;font-size:17px;color:#0F172A;font-weight:900">
          Thêm Danh Mục Mới
        </h4>
      </div>

      <form method="POST" action="admin.php?tab=categories">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="create_category">
        
        <div style="margin-bottom:14px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
            Tên nhóm thực đơn *
          </label>
          <input type="text" name="ten_dm" required placeholder="Ví dụ: Set Lẩu Nướng Cuối Tuần" style="width:100%;min-height:42px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;box-sizing:border-box">
        </div>

        <div style="margin-bottom:18px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
            Mô tả định hướng ẩm thực
          </label>
          <textarea name="mo_ta" rows="4" placeholder="Đặc điểm nguyên liệu, phong cách nấu, thời gian bảo quản..." style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:10px;font-size:13px;box-sizing:border-box;line-height:1.5"></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;min-height:44px;border-radius:10px;font-size:13.5px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;gap:6px">
          <span>➕</span> <span>Lưu Danh Mục Mới</span>
        </button>
      </form>
    </div>

  </div>

  <!-- MODAL SỬA DANH MỤC -->
  <div id="editCategoryModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(45,2,18,0.6);z-index:9999;backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:16px">
    <div style="background:#fff;border-radius:18px;max-width:480px;width:100%;padding:26px;box-shadow:0 20px 40px rgba(0,0,0,0.25);position:relative">
      <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #F1F5F9;padding-bottom:14px;margin-bottom:18px">
        <h3 style="margin:0;font-size:18px;font-weight:900;color:#2D0212">✏️ Chỉnh Sửa Danh Mục <span id="editCategoryTitle" style="color:#880737"></span></h3>
        <button type="button" onclick="closeEditCategoryModal()" style="background:none;border:none;font-size:22px;cursor:pointer;color:#94A3B8">✕</button>
      </div>
      <form method="POST" action="admin.php?tab=categories">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="edit_category">
        <input type="hidden" name="ma_dm" id="editCategoryMaDM" value="0">
        
        <div style="margin-bottom:14px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:6px">Tên nhóm thực đơn *</label>
          <input type="text" name="ten_dm" id="editCategoryTenDM" required style="width:100%;min-height:42px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;box-sizing:border-box">
        </div>

        <div style="margin-bottom:18px">
          <label style="display:block;font-size:12.5px;font-weight:700;color:#1E293B;margin-bottom:6px">Mô tả định hướng ẩm thực</label>
          <textarea name="mo_ta" id="editCategoryMoTa" rows="4" style="width:100%;padding:10px 12px;border:1px solid #CBD5E1;border-radius:10px;font-size:13px;box-sizing:border-box;line-height:1.5"></textarea>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px">
          <button type="button" onclick="closeEditCategoryModal()" style="background:#F1F5F9;color:#475569;border:none;padding:10px 18px;border-radius:8px;font-weight:700;cursor:pointer">Hủy</button>
          <button type="submit" class="btn btn-primary" style="padding:10px 22px;border-radius:8px;font-weight:700;cursor:pointer">Lưu Thay Đổi</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openEditCategoryModal(maDM, tenDM, moTa) {
      document.getElementById('editCategoryMaDM').value = maDM;
      document.getElementById('editCategoryTitle').textContent = '#' + maDM;
      document.getElementById('editCategoryTenDM').value = tenDM || '';
      document.getElementById('editCategoryMoTa').value = moTa || '';
      document.getElementById('editCategoryModal').style.display = 'flex';
    }
    function closeEditCategoryModal() {
      document.getElementById('editCategoryModal').style.display = 'none';
    }

    function filterCategoryTable() {
      const q = (document.getElementById('categorySearchInput')?.value || '').toLowerCase().trim();
      const rows = document.querySelectorAll('#categoryDataTable tbody tr.category-table-row');
      const matchFn = window.matchesSearch || ((t, query) => !query || t.toLowerCase().includes(query.toLowerCase()));
      rows.forEach(r => {
        const text = r.innerText;
        r.style.display = matchFn(text, q) ? '' : 'none';
      });
    }
  </script>
<?php endif; ?>
