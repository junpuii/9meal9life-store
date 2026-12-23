<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab                  = $activeTab ?? 'products';
$allProducts                = $allProducts ?? [];
$categories                 = $categories ?? [];
$mealRecommendationGroups   = $mealRecommendationGroups ?? [];
?>
<?php if ($activeTab === 'products'): ?>
  <?php
    $totalProdsCount = count($allProducts);
  ?>

  <div class="admin-grid-layout admin-responsive-grid" style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start">
    
    <!-- CỘT TRÁI: BẢNG DANH SÁCH MÓN ĂN -->
    <div class="bento-panel" style="padding:24px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px">
        <div>
          <h3 style="margin:0;font-size:19px;color:#0F172A;font-weight:900;letter-spacing:-0.01em">
            🥗 Kho Thực Phẩm &amp; Mâm Cơm Sơ Chế Sẵn
          </h3>
          <p style="margin:4px 0 0;font-size:13px;color:#64748B">Quản lý định lượng, giá bán, calo và số lượng khay nguyên liệu sẵn sàng bật bếp.</p>
        </div>
        <span style="font-size:13px;font-weight:700;color:#880737;background:rgba(227,11,92,0.08);padding:6px 14px;border-radius:9999px">
          <?= $totalProdsCount ?> Mặt Hàng
        </span>
      </div>

      <!-- BỘ TÌM KIẾM & LỌC MÓN ĂN THÔNG MINH (0 LAG) -->
      <div class="bento-filter-bar">
        <div style="flex:2;min-width:240px;position:relative">
          <input type="text" id="productSearchInput" onkeyup="filterProductTable()" placeholder="🔍 Tìm tên món ăn, mã nguyên liệu (NL_, SOT_, SET_)..." style="width:100%;min-height:42px;padding:8px 14px 8px 36px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff;box-sizing:border-box">
          <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;pointer-events:none">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </span>
        </div>

        <div style="flex:1;min-width:180px">
          <select id="productCatFilter" onchange="filterProductTable()" style="width:100%;min-height:42px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff">
            <option value="">Tất cả danh mục thực phẩm</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= e(mb_strtolower($cat['TenDM'])) ?>"><?= e($cat['TenDM']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div style="flex:1;min-width:160px">
          <select id="productStockFilter" onchange="filterProductTable()" style="width:100%;min-height:42px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff">
            <option value="">Tất cả tình trạng kho</option>
            <option value="low">🚨 Sắp hết (&lt; 10 suất)</option>
            <option value="plenty">✓ Còn dồi dào (≥ 10 suất)</option>
          </select>
        </div>

        <button type="button" onclick="resetProductFilter()" class="btn btn-outline" style="min-height:42px;padding:0 14px;border-radius:10px;font-size:13px;border-color:#CBD5E1;color:#64748B;background:#fff">
          Xóa Lọc
        </button>
      </div>

      <div class="bento-table-wrapper">
        <table class="data-table" id="productsDataTable">
          <thead>
            <tr>
              <th style="min-width:240px">Mã &amp; Tên Món Ăn</th>
              <th style="min-width:140px">Nhóm Thực Đơn</th>
              <th style="min-width:110px">Giá Bán</th>
              <th style="min-width:120px">Tồn Kho</th>
              <th style="text-align:center;min-width:100px">Sửa Món</th>
              <th style="min-width:150px">Chỉnh Nhanh</th>
              <th style="text-align:center;min-width:60px">Xóa</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $productsCatalogMap = [];
              $initialPageLimit = 25;
              foreach ($allProducts as $rowIndex => $p):
                $stock = (int)$p['TonKho'];
                $isLow = ($stock < 10);
                $catName = mb_strtolower($p['TenDM'] ?? '');
                $productsCatalogMap[$p['MaSP']] = $p;
                $isHiddenInitially = ($rowIndex >= $initialPageLimit);
            ?>
              <tr class="product-table-row bento-table-row" data-cat="<?= e($catName) ?>" data-stock="<?= $isLow ? 'low' : 'plenty' ?>"<?= $isHiddenInitially ? ' style="display:none"' : '' ?>>
                <td>
                  <div style="display:flex;align-items:center;gap:12px">
                    <img src="<?= e(productAdminThumb($p['HinhAnh'])) ?>" alt="" width="48" height="48" loading="lazy" decoding="async" style="width:48px;height:48px;object-fit:cover;border-radius:10px;border:1px solid #E2E8F0;flex-shrink:0;background:#F8FAFC" onerror="this.onerror=null;this.src='images/thumbs_sm/baroi_khotieu.webp';">
                    <div>
                      <strong style="color:#0F172A;font-size:14px;display:block;line-height:1.35"><?= e($p['TenSP']) ?></strong>
                      <small style="color:#64748B;font-size:11.5px">
                        <code><?= e($p['MaSP']) ?></code> • <?= (int)$p['ThoiGianNau'] ?> phút • <?= (int)$p['Calo'] ?> kcal
                      </small>
                    </div>
                  </div>
                </td>

                <td>
                  <span style="display:inline-block;padding:3px 8px;background:#F1F5F9;color:#334155;border-radius:6px;font-size:12px;font-weight:700">
                    <?= e($p['TenDM']) ?>
                  </span>
                </td>

                <td>
                  <strong style="color:#880737;font-size:14px;font-variant-numeric:tabular-nums"><?= formatMoney($p['GiaBan']) ?></strong>
                  <?php if (!empty($p['GiaGoc']) && $p['GiaGoc'] > $p['GiaBan']): ?>
                    <br><small style="color:#94A3B8;text-decoration:line-through;font-size:11px"><?= formatMoney($p['GiaGoc']) ?></small>
                  <?php endif; ?>
                </td>

                <td>
                  <?php if ($isLow): ?>
                    <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 8px;background:#FEE2E2;color:#DC2626;border-radius:6px;font-size:12px;font-weight:800">
                      🚨 <?= $stock ?> suất
                    </span>
                  <?php else: ?>
                    <span style="color:#059669;font-weight:700;font-size:13px">
                      <?= $stock ?> suất
                    </span>
                  <?php endif; ?>
                </td>

                <td style="text-align:center">
                  <button type="button" class="btn-edit-product" onclick="openEditProductByCode('<?= e($p['MaSP']) ?>')" style="background:#880737;color:#fff;border:none;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;box-shadow:0 2px 6px rgba(136,7,55,0.2)">
                    ✏️ Sửa Món
                  </button>
                </td>

                <td>
                  <form method="POST" action="admin.php?tab=products" style="display:flex;gap:4px;align-items:center;margin:0">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="update_product">
                    <input type="hidden" name="ma_sp" value="<?= e($p['MaSP']) ?>">
                    <input type="hidden" name="ten_sp" value="<?= e($p['TenSP']) ?>">
                    <input type="hidden" name="ma_dm" value="<?= (int)$p['MaDM'] ?>">
                    <input type="number" name="gia_ban" value="<?= (int)$p['GiaBan'] ?>" style="width:72px;padding:4px 6px;border:1px solid #CBD5E1;border-radius:6px;font-size:11.5px" title="Giá bán">
                    <input type="number" name="ton_kho" value="<?= (int)$p['TonKho'] ?>" style="width:48px;padding:4px 6px;border:1px solid #CBD5E1;border-radius:6px;font-size:11.5px" title="Tồn kho">
                    <button type="submit" style="background:#0F172A;color:#fff;border:none;padding:4px 8px;border-radius:6px;font-size:11px;cursor:pointer;font-weight:700">Lưu</button>
                  </form>
                </td>

                <td style="text-align:center">
                  <form method="POST" action="admin.php?tab=products" onsubmit="return confirm('Xóa sản phẩm này khỏi kho? Nếu đã có đơn hàng, giỏ hàng, đánh giá hoặc yêu thích liên quan, hệ thống sẽ giữ lại để bảo toàn lịch sử.');" style="margin:0">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="delete_product">
                    <input type="hidden" name="ma_sp" value="<?= e($p['MaSP']) ?>">
                    <button type="submit" style="background:#FEE2E2;color:#DC2626;border:none;padding:6px 9px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer">
                      🗑️
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- THANH PHÂN TRANG SIÊU NHẸ (GIỮ 120FPS TRÊN 157 MẶT HÀNG, TÌM KIẾM TỨC THÌ TOÀN BỘ KHO) -->
      <div id="productsPaginationBar" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-top:16px;padding-top:14px;border-top:1px solid #F1F5F9;font-size:13px;color:#64748B">
        <div id="productsPageSummary" style="font-weight:600">
          Hiển thị 1–<?= min($initialPageLimit, $totalProdsCount) ?> / <?= $totalProdsCount ?> mặt hàng
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
          <label for="productsPageSize" style="font-size:12px;font-weight:700;color:#64748B">Hiển thị:</label>
          <select id="productsPageSize" onchange="changeProductPageSize(this.value)" style="padding:5px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:12.5px;background:#fff;color:#0F172A;font-weight:700">
            <option value="25" selected>25 / trang</option>
            <option value="50">50 / trang</option>
            <option value="9999">Tất cả (<?= $totalProdsCount ?>)</option>
          </select>
          <div id="productsPageControls" style="display:flex;align-items:center;gap:6px"></div>
        </div>
      </div>
    </div>

    <!-- CỘT PHẢI: FORM THÊM MẶT HÀNG MỚI -->
    <div style="background:#fff;border-radius:18px;padding:24px;border:1px solid #E2E8F0;box-shadow:0 4px 16px rgba(0,0,0,0.03);position:sticky;top:90px">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
        <div style="width:36px;height:36px;border-radius:10px;background:#FFF0F5;display:flex;align-items:center;justify-content:center;color:#E30B5C">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        </div>
        <h4 style="margin:0;font-size:17px;color:#0F172A;font-weight:900">
          Thêm Mặt Hàng Vào Kho
        </h4>
      </div>

      <form method="POST" action="admin.php?tab=products" enctype="multipart/form-data">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="create_product">

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Phân Loại Mặt Hàng</label>
          <select name="loai_sp" id="select_loai_sp" onchange="autoUpdatePrefix(this.value)" style="width:100%;padding:8px 10px;border:1.5px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box;font-weight:700">
            <option value="nguyen_lieu">🥬 Nguyên Liệu Tươi Sống (Rau, Nấm, Thịt...)</option>
            <option value="sot">🍯 Sốt Ướp &amp; Nước Cốt Độc Quyền</option>
            <option value="gia_vi">🧂 Gia Vị Chuẩn Vị &amp; Thảo Mộc</option>
            <option value="set_mon">🍲 Combo Mâm Cơm &amp; Lẩu Nướng</option>
          </select>
        </div>

        <div style="margin-bottom:12px">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
            <label style="font-size:12px;font-weight:700;color:#0F172A">Mã Mặt Hàng (Mã Duy Nhất) *</label>
            <div style="display:flex;gap:4px">
              <button type="button" onclick="setProductPrefix('NL_')" style="padding:1px 6px;font-size:10.5px;border-radius:4px;border:1px solid #CBD5E1;background:#F1F5F9;cursor:pointer;font-weight:700">NL_</button>
              <button type="button" onclick="setProductPrefix('SOT_')" style="padding:1px 6px;font-size:10.5px;border-radius:4px;border:1px solid #CBD5E1;background:#F1F5F9;cursor:pointer;font-weight:700">SOT_</button>
              <button type="button" onclick="setProductPrefix('GV_')" style="padding:1px 6px;font-size:10.5px;border-radius:4px;border:1px solid #CBD5E1;background:#F1F5F9;cursor:pointer;font-weight:700">GV_</button>
              <button type="button" onclick="setProductPrefix('SET_')" style="padding:1px 6px;font-size:10.5px;border-radius:4px;border:1px solid #CBD5E1;background:#F1F5F9;cursor:pointer;font-weight:700">SET_</button>
            </div>
          </div>
          <input type="text" name="ma_sp" id="input_ma_sp" required placeholder="VD: NL_THIT_HEO, SOT_BBQ..." style="width:100%;padding:8px 10px;border:1.5px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box;font-weight:700;text-transform:uppercase">
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Tên Mặt Hàng *</label>
          <input type="text" name="ten_sp" required placeholder="Ví dụ: Ba Chỉ Bò Mỹ Hút Chân Không" style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px">
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Danh Mục *</label>
            <select name="ma_dm" style="width:100%;padding:8px;border:1px solid #CBD5E1;border-radius:8px;font-size:12.5px;box-sizing:border-box">
              <?php foreach ($categories as $c): ?>
                <option value="<?= $c['MaDM'] ?>"><?= e($c['TenDM']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Đơn Vị Tính</label>
            <input type="text" name="don_vi_tinh" value="Khay 300g" style="width:100%;padding:8px;border:1px solid #CBD5E1;border-radius:8px;font-size:12.5px;box-sizing:border-box">
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px">
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Giá Bán (đ) *</label>
            <input type="number" name="gia_ban" required value="45000" style="width:100%;padding:8px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
          </div>
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Giá Gốc (đ)</label>
            <input type="number" name="gia_goc" value="55000" style="width:100%;padding:8px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px">
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Tồn Kho *</label>
            <input type="number" name="ton_kho" value="50" style="width:100%;padding:8px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
          </div>
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Thời Gian (phút)</label>
            <input type="number" name="thoi_gian_nau" value="9" style="width:100%;padding:8px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
          </div>
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Calo (kcal)</label>
          <input type="number" name="calo" value="280" style="width:100%;padding:8px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
        </div>

        <details style="margin-bottom:14px;border:1px solid #E2E8F0;border-radius:10px;padding:10px">
          <summary style="font-size:12px;font-weight:700;color:#1E293B;cursor:pointer">Nhóm gợi ý trên trang chủ (không bắt buộc)</summary>
          <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:7px;margin-top:10px">
            <?php foreach ($mealRecommendationGroups as $groupKey => $group): ?>
              <label style="display:flex;align-items:flex-start;gap:6px;font-size:11px;line-height:1.35;color:#475569">
                <input type="checkbox" name="nhom_goi_y[]" value="<?= e($groupKey) ?>" style="margin:1px 0 0">
                <span><?= e($group['label']) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
          <p style="font-size:11px;color:#64748B;margin:8px 0 0">Mặt hàng loại sốt không hiển thị như món gợi ý.</p>
        </details>

        <div style="margin-bottom:12px">
          <label for="createProductImage" style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:6px">Ảnh sản phẩm (JPG, PNG, WEBP · tối đa 5 MB)</label>
          <input type="file" name="hinh_anh_file" id="createProductImage" accept=".jpg,.jpeg,.png,.webp" onchange="previewCreateProductImage(this)" style="width:100%;font-size:12px">
          <img id="createProductImagePreview" alt="Ảnh xem trước sản phẩm" hidden style="width:96px;height:96px;object-fit:cover;border-radius:10px;margin-top:8px">
        </div>

        <div style="margin-bottom:16px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Mô Tả Tóm Tắt</label>
          <textarea name="mota" rows="2" style="width:100%;padding:8px;border:1px solid #CBD5E1;border-radius:8px;font-size:12px;box-sizing:border-box;line-height:1.4" placeholder="Sản phẩm tươi chuẩn vị bếp trưởng..."></textarea>
        </div>
        <div style="margin-bottom:16px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Thành phần</label>
          <textarea name="thanhphan" rows="2" style="width:100%;padding:8px;border:1px solid #CBD5E1;border-radius:8px;font-size:12px;box-sizing:border-box;line-height:1.4" placeholder="Nguyên liệu chính, sốt hoặc gia vị đi kèm..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;min-height:44px;border-radius:10px;font-size:13.5px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;gap:6px">
          <span>➕</span> <span>Thêm Mặt Hàng Vào Kho</span>
        </button>
      </form>
    </div>

  </div>

  <script id="adminProductsCatalogData" type="application/json"><?= json_encode($productsCatalogMap ?? [], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <script>
    (function () {
      let productsMap = null;
      function getProductsMap() {
        if (productsMap) return productsMap;
        const el = document.getElementById('adminProductsCatalogData');
        if (!el) return {};
        try { productsMap = JSON.parse(el.textContent || '{}'); } catch (e) { productsMap = {}; }
        return productsMap;
      }

      window.openEditProductByCode = function (maSp) {
        const p = getProductsMap()[maSp];
        if (p && typeof window.openEditProductModal === 'function') {
          window.openEditProductModal(p);
        }
      };

      window.previewCreateProductImage = function (input) {
        const preview = document.getElementById('createProductImagePreview');
        const file = input.files && input.files[0];
        if (!preview) return;
        if (!file) {
          preview.removeAttribute('src');
          preview.hidden = true;
          return;
        }
        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
      };

      let currentPage = 1;
      let pageSize = 25;

      function renderProductPagination(matchedRows) {
        const total = matchedRows.length;
        const totalPages = Math.max(1, Math.ceil(total / pageSize));
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIdx = (currentPage - 1) * pageSize;
        const endIdx = startIdx + pageSize;

        for (let i = 0; i < total; i++) {
          matchedRows[i].style.display = (i >= startIdx && i < endIdx) ? '' : 'none';
        }

        const summary = document.getElementById('productsPageSummary');
        if (summary) {
          if (total === 0) {
            summary.textContent = 'Không tìm thấy mặt hàng phù hợp';
          } else {
            summary.textContent = `Hiển thị ${startIdx + 1}–${Math.min(endIdx, total)} / ${total} mặt hàng`;
          }
        }

        const controls = document.getElementById('productsPageControls');
        if (!controls) return;
        if (totalPages <= 1) {
          controls.innerHTML = '';
          return;
        }

        const btnStyle = (active, disabled) =>
          `min-width:32px;height:32px;padding:0 10px;border-radius:8px;font-size:12.5px;font-weight:700;cursor:${disabled ? 'not-allowed' : 'pointer'};border:1px solid ${active ? '#880737' : '#CBD5E1'};background:${active ? '#880737' : '#FFFFFF'};color:${active ? '#FFFFFF' : (disabled ? '#94A3B8' : '#0F172A')};opacity:${disabled ? '0.55' : '1'}`;

        let html = `<button type="button" ${currentPage <= 1 ? 'disabled' : ''} onclick="goToProductPage(${currentPage - 1})" style="${btnStyle(false, currentPage <= 1)}">‹</button>`;
        const maxButtons = 5;
        let pStart = Math.max(1, currentPage - 2);
        let pEnd = Math.min(totalPages, pStart + maxButtons - 1);
        if (pEnd - pStart + 1 < maxButtons) pStart = Math.max(1, pEnd - maxButtons + 1);
        for (let p = pStart; p <= pEnd; p++) {
          html += `<button type="button" onclick="goToProductPage(${p})" style="${btnStyle(p === currentPage, false)}">${p}</button>`;
        }
        html += `<button type="button" ${currentPage >= totalPages ? 'disabled' : ''} onclick="goToProductPage(${currentPage + 1})" style="${btnStyle(false, currentPage >= totalPages)}">›</button>`;
        controls.innerHTML = html;
      }

      window.filterProductTable = function (resetPage = true) {
        if (resetPage) currentPage = 1;
        const q = (document.getElementById('productSearchInput')?.value || '').toLowerCase().trim();
        const cat = (document.getElementById('productCatFilter')?.value || '').toLowerCase().trim();
        const stock = document.getElementById('productStockFilter')?.value || '';
        const rows = document.querySelectorAll('#productsDataTable tbody tr.product-table-row');
        const matchFn = window.matchesSearch || ((t, query) => !query || t.toLowerCase().includes(query.toLowerCase()));
        const matched = [];

        rows.forEach((r) => {
          const text = r.textContent || '';
          const rowCat = (r.getAttribute('data-cat') || '').toLowerCase();
          const rowStock = r.getAttribute('data-stock') || '';

          const matchQ = matchFn(text, q);
          const matchCat = !cat || rowCat.includes(cat);
          let matchStock = true;
          if (stock === 'low') matchStock = (rowStock === 'low');
          else if (stock === 'plenty') matchStock = (rowStock === 'plenty');

          if (matchQ && matchCat && matchStock) {
            matched.push(r);
          } else {
            r.style.display = 'none';
          }
        });

        renderProductPagination(matched);
      };

      window.goToProductPage = function (page) {
        currentPage = page;
        window.filterProductTable(false);
        const tbl = document.getElementById('productsDataTable');
        if (tbl) tbl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      };

      window.changeProductPageSize = function (val) {
        pageSize = Math.max(1, parseInt(val, 10) || 25);
        currentPage = 1;
        window.filterProductTable(false);
      };

      window.resetProductFilter = function () {
        if (document.getElementById('productSearchInput')) document.getElementById('productSearchInput').value = '';
        if (document.getElementById('productCatFilter')) document.getElementById('productCatFilter').value = '';
        if (document.getElementById('productStockFilter')) document.getElementById('productStockFilter').value = '';
        currentPage = 1;
        window.filterProductTable(false);
      };

      window.filterProductTable(false);
    })();
  </script>
<?php endif; ?>
