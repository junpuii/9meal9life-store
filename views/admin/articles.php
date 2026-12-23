<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab     = $activeTab ?? 'camnang';
$allArticles   = $allArticles ?? [];
$articleCount  = $articleCount ?? count($allArticles);
?>
<?php if (in_array($activeTab, ['articles', 'camnang'])): ?>
  <?php
    $totalArtsCount = count($allArticles);
  ?>

  <div class="admin-grid-layout admin-responsive-grid" style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start">
    
    <!-- CỘT TRÁI: DANH SÁCH BÀI VIẾT -->
    <div class="bento-panel" style="padding:24px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px">
        <div>
          <h3 style="margin:0;font-size:19px;color:#0F172A;font-weight:900;letter-spacing:-0.01em">
            📖 Danh Sách Bài Viết Cẩm Nang Ẩm Thực
          </h3>
          <p style="margin:4px 0 0;font-size:13px;color:#64748B">Công thức nấu nhanh 9 phút kèm tính năng thêm trọn bộ nguyên liệu vào giỏ hàng.</p>
        </div>
        <span style="font-size:13px;font-weight:700;color:#880737;background:rgba(227,11,92,0.08);padding:6px 14px;border-radius:9999px">
          <?= $totalArtsCount ?> Bài Viết
        </span>
      </div>

      <!-- TÌM KIẾM NHANH BÀI VIẾT (CHUYÊN BIỆT, 0 LAG) -->
      <div class="bento-filter-bar">
        <div style="flex:1;position:relative">
          <input type="text" id="articleSearchInput" onkeyup="filterArticleTable()" placeholder="🔍 Tìm kiếm tiêu đề bài viết, tác giả, nguyên liệu..." style="width:100%;min-height:40px;padding:8px 14px 8px 36px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff;box-sizing:border-box">
          <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;pointer-events:none">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </span>
        </div>
      </div>

      <div class="bento-table-wrapper">
        <table class="data-table" id="articlesDataTable">
          <thead>
            <tr>
              <th style="min-width:70px">Ảnh</th>
              <th style="min-width:220px">Tiêu Đề &amp; Tác Giả</th>
              <th style="min-width:140px">Thông Số Nấu</th>
              <th style="min-width:160px">Nguyên Liệu 1-Click</th>
              <th style="text-align:center;min-width:80px">Thao Tác</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($allArticles)): ?>
              <tr>
                <td colspan="5" style="text-align:center;padding:36px;color:#94A3B8;font-size:14px">
                  Chưa có bài viết nào. Hãy thêm bài mới ở form bên phải!
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($allArticles as $art): ?>
                <tr class="article-table-row bento-table-row">
                  <td>
                    <img src="<?= e(productAdminThumb($art['HinhAnh'])) ?>" alt="" width="52" height="52" loading="lazy" decoding="async" style="width:52px;height:52px;border-radius:10px;object-fit:cover;border:1px solid #E2E8F0;background:#F8FAFC" onerror="this.onerror=null;this.src='images/thumbs_sm/baroi_khotieu.webp';">
                  </td>
                  <td>
                    <strong style="color:#0F172A;font-size:14px;display:block;line-height:1.4"><?= e($art['TieuDe']) ?></strong>
                    <small style="color:#64748B;font-size:12px">✍️ <?= e($art['TacGia'] ?: 'Bếp Trưởng 9MEAL') ?></small>
                  </td>
                  <td>
                    <span style="display:inline-block;padding:2px 8px;background:#FFF7ED;color:#C2410C;border-radius:6px;font-size:11.5px;font-weight:700">
                      ⏱️ <?= e($art['ThoiGianNau'] ?: '9 Phút') ?>
                    </span>
                    <div style="font-size:12px;color:#64748B;margin-top:4px">
                      <?= e($art['KhauPhan'] ?: '2-4 Người') ?> • <?= (int)($art['Calo'] ?: 500) ?> kcal
                    </div>
                  </td>
                  <td>
                    <code style="background:#F1F5F9;padding:3px 6px;border-radius:6px;font-size:11.5px;color:#880737;max-width:160px;display:inline-block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                      <?= e($art['NguyenLieuIds'] ?: 'Chưa gắn mã món') ?>
                    </code>
                  </td>
                  <td style="text-align:center">
                    <form method="POST" action="admin.php?tab=articles" style="margin:0" onsubmit="return confirm('Sếp có chắc chắn muốn xóa bài viết này không?');">
                      <?= csrfField() ?>
                      <input type="hidden" name="action" value="delete_article">
                      <input type="hidden" name="id" value="<?= (int)$art['MaBaiViet'] ?>">
                      <button type="submit" style="background:#FEE2E2;color:#991B1B;border:1px solid #FCA5A5;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer">
                        🗑️ Xóa
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- CỘT PHẢI: FORM ĐĂNG BÀI CẨM NANG MỚI -->
    <div style="background:#fff;border-radius:18px;padding:24px;border:1px solid #E2E8F0;box-shadow:0 4px 16px rgba(0,0,0,0.03);position:sticky;top:90px">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
        <div style="width:36px;height:36px;border-radius:10px;background:#FFF0F5;display:flex;align-items:center;justify-content:center;color:#E30B5C">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
        </div>
        <h4 style="margin:0;font-size:17px;color:#0F172A;font-weight:900">
          Đăng Bài Cẩm Nang Mới
        </h4>
      </div>

      <form method="POST" action="admin.php?tab=articles">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="create_article">

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Tiêu Đề Bài Viết *</label>
          <input type="text" name="tieu_de" required placeholder="VD: Bí Quyết Nấu Ba Chỉ Kho Tiêu 9 Phút..." style="width:100%;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13.5px;box-sizing:border-box">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px">
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Tác Giả</label>
            <input type="text" name="tac_gia" value="Bếp Trưởng 9MEAL" style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
          </div>
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Thời Gian Nấu</label>
            <input type="text" name="thoi_gian_nau" value="9 Phút" style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px">
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Khẩu Phần</label>
            <input type="text" name="khau_phan" value="2-4 Người" style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
          </div>
          <div>
            <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Năng Lượng (Calo)</label>
            <input type="number" name="calo" value="550" style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
          </div>
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Tóm Tắt Ngắn</label>
          <textarea name="mo_ta_ngan" rows="2" placeholder="Tóm tắt công thức nấu hấp dẫn..." style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box;line-height:1.4"></textarea>
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Quy Trình Nấu (Các Bước)</label>
          <textarea name="noi_dung" rows="3" placeholder="Bước 1: Bật bếp đảo đều...&#10;Bước 2: Rưới sốt kho...&#10;Bước 3: Lên mâm..." style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box;line-height:1.4"></textarea>
        </div>

        <div style="margin-bottom:12px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Đường Dẫn Ảnh (images/...)</label>
          <input type="text" name="hinh_anh" value="images/baroi_khotieu.jpg" style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
        </div>

        <div style="margin-bottom:16px">
          <label style="display:block;font-size:12px;font-weight:700;color:#1E293B;margin-bottom:4px">Mã Nguyên Liệu Cho 1-Click Recipe-to-Cart</label>
          <input type="text" name="nguyen_lieu_ids" value="9M_GD_BAROI,SOT_KHOTIEU" placeholder="VD: 9M_GD_BAROI,SOT_KHOTIEU..." style="width:100%;padding:8px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;min-height:44px;border-radius:10px;font-weight:800;font-size:13.5px;display:inline-flex;align-items:center;justify-content:center;gap:6px">
          <span>✍️</span> <span>Đăng Bài Cẩm Nang Ngay</span>
        </button>
      </form>
    </div>

  </div>

  <script>
    function filterArticleTable() {
      const q = (document.getElementById('articleSearchInput')?.value || '').toLowerCase().trim();
      const rows = document.querySelectorAll('#articlesDataTable tbody tr.article-table-row');
      const matchFn = window.matchesSearch || ((t, query) => !query || t.toLowerCase().includes(query.toLowerCase()));
      rows.forEach(r => {
        const text = r.innerText;
        r.style.display = matchFn(text, q) ? '' : 'none';
      });
    }
  </script>
<?php endif; ?>
