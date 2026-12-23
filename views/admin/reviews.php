<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab       = $activeTab ?? 'reviews';
$recentReviews   = $recentReviews ?? [];
$avgRating       = $avgRating ?? '5.0';
?>
<?php if ($activeTab === 'reviews'): ?>

  <div class="bento-panel" style="padding:24px">
    
    <!-- HEADER -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px">
      <div>
        <h3 style="margin:0;font-size:19px;color:#0F172A;font-weight:900;letter-spacing:-0.01em">
          ⭐ Đánh Giá & Nhận Xét Món Ăn Thực Tế
        </h3>
        <p style="margin:4px 0 0;font-size:13px;color:#64748B">Theo dõi cảm nhận của khách hàng sau khi nhận và thưởng thức mâm cơm 9MEAL.</p>
      </div>
      <span style="font-size:13px;font-weight:700;color:#B45309;background:#FEF3C7;padding:6px 14px;border-radius:9999px">
        <?= $avgRating ?> ★ / 5.0
      </span>
    </div>

    <!-- BỘ TÌM KIẾM & LỌC ĐÁNH GIÁ (CHUYÊN BIỆT, 0 LAG) -->
    <div class="bento-filter-bar">
      <div style="flex:2;min-width:240px;position:relative">
        <input type="text" id="reviewSearchInput" onkeyup="filterReviewTable()" placeholder="🔍 Tìm tên khách hàng, tên món ăn, nội dung bình luận..." style="width:100%;min-height:42px;padding:8px 14px 8px 36px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff;box-sizing:border-box">
        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;pointer-events:none">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </span>
      </div>

      <div style="flex:0 0 auto">
        <div class="db-star-rate is-filter-bar" id="adminReviewStarWidget" data-star-rating data-filter-mode="1" data-initial="0">
          <input type="hidden" id="reviewStarFilter" value="" onchange="filterReviewTable()">
          <button type="button" class="db-star-all-btn is-active" aria-label="Hiển thị tất cả mức sao">Tất cả</button>
          <div class="db-stars" role="radiogroup" aria-label="Lọc theo số sao">
            <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="Lọc 1 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
            <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="Lọc 2 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
            <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="Lọc 3 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
            <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="Lọc 4 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
            <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="Lọc 5 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
          </div>
          <div class="db-star-word">
            <span class="db-star-col">
              <b>Tất cả sao</b>
              <b>Chỉ 1 sao</b>
              <b>Chỉ 2 sao</b>
              <b>Chỉ 3 sao</b>
              <b>Chỉ 4 sao</b>
              <b>Chỉ 5 sao</b>
            </span>
          </div>
        </div>
      </div>

      <button type="button" onclick="resetReviewFilter()" class="btn btn-outline" style="min-height:42px;padding:0 14px;border-radius:10px;font-size:13px;border-color:#CBD5E1;color:#64748B;background:#fff">
        Xóa Lọc
      </button>
    </div>

    <!-- BẢNG ĐÁNH GIÁ RESPONSIVE -->
    <div class="bento-table-wrapper">
      <table class="data-table" id="reviewsDataTable">
        <thead>
          <tr>
            <th style="min-width:180px">Khách Hàng</th>
            <th style="min-width:200px">Món Ăn Đánh Giá</th>
            <th style="min-width:120px">Mức Độ Hài Lòng</th>
            <th style="min-width:320px">Nội Dung Nhận Xét</th>
            <th style="min-width:130px">Thời Gian</th>
            <th style="text-align:center;min-width:110px">Thao Tác</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentReviews)): ?>
            <tr>
              <td colspan="6" style="text-align:center;padding:36px;color:#94A3B8;font-size:14px">
                Chưa có đánh giá nào từ khách hàng.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($recentReviews as $r): ?>
              <?php
                $initial = mb_strtoupper(mb_substr(trim($r['TenNguoiDanhGia']), 0, 1, 'UTF-8'), 'UTF-8') ?: 'K';
                $stars = (int)$r['SoSao'];
              ?>
              <tr class="review-table-row bento-table-row" data-stars="<?= $stars ?>">
                <td>
                  <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:34px;height:34px;border-radius:50%;background:#F1F5F9;color:#0F172A;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;flex-shrink:0">
                      <?= $initial ?>
                    </div>
                    <div>
                      <strong style="color:#0F172A;font-size:13.5px"><?= e($r['TenNguoiDanhGia']) ?></strong>
                    </div>
                  </div>
                </td>

                <td>
                  <strong style="color:#880737;font-size:13.5px"><?= e($r['TenSP']) ?></strong>
                </td>

                <td>
                  <span style="color:#F59E0B;font-weight:900;font-size:15px;letter-spacing:1px">
                    <?= str_repeat('★', $stars) ?>
                  </span>
                  <span style="color:#CBD5E1;font-size:13px">
                    <?= str_repeat('★', max(0, 5 - $stars)) ?>
                  </span>
                </td>

                <td>
                  <div style="color:#334155;font-size:13px;line-height:1.5;max-width:380px">
                    <?= e($r['BinhLuan']) ?>
                  </div>
                  <?php if (!empty($r['PhanHoi'])): ?>
                    <div style="margin-top:6px;padding:6px 10px;background:#F0FDF4;border-left:3px solid #10B981;border-radius:4px;font-size:12px;color:#065F46">
                      <strong>Phản hồi từ Admin:</strong> <?= e($r['PhanHoi']) ?>
                    </div>
                  <?php endif; ?>
                </td>

                <td style="color:#64748B;font-size:12.5px;white-space:nowrap">
                  <?= date('d/m/Y H:i', strtotime($r['NgayDanhGia'])) ?>
                </td>

                <td style="text-align:center;white-space:nowrap">
                  <button type="button" onclick="openReplyReviewModal(<?= (int)$r['MaDanhGia'] ?>, <?= htmlspecialchars(json_encode($r['TenNguoiDanhGia']), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($r['TenSP']), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($r['PhanHoi'] ?? ''), ENT_QUOTES, 'UTF-8') ?>)" style="background:rgba(227,11,92,0.08);color:#880737;border:1px solid rgba(227,11,92,0.2);padding:6px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;transition:all 0.16s ease">
                    <?= !empty($r['PhanHoi']) ? '✏️ Sửa Lại' : '💬 Phản Hồi' ?>
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

  <!-- MODAL TRẢ LỜI ĐÁNH GIÁ KHÁCH HÀNG -->
  <div id="replyReviewModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(45,2,18,0.6);z-index:9999;backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:16px">
    <div style="background:#fff;border-radius:18px;max-width:540px;width:100%;padding:26px;box-shadow:0 20px 40px rgba(0,0,0,0.25);position:relative">
      <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #F1F5F9;padding-bottom:14px;margin-bottom:18px">
        <h3 style="margin:0;font-size:18px;font-weight:900;color:#2D0212">⭐ Phản Hồi Đánh Giá: <span id="replyReviewCustomer" style="color:#880737"></span></h3>
        <button type="button" onclick="closeReplyReviewModal()" style="background:none;border:none;font-size:22px;cursor:pointer;color:#94A3B8">✕</button>
      </div>
      <form method="POST" action="admin.php?tab=reviews">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="reply_review">
        <input type="hidden" name="ma_dg" id="replyReviewMaDG" value="0">
        <div style="margin-bottom:16px">
          <label for="replyReviewContent" style="display:block;font-size:13px;font-weight:700;color:#2D0212;margin-bottom:6px">Nội Dung Phản Hồi Của 9MEAL9LIFE * <span style="font-weight:500;color:#7A4B5C">(tối đa 300 ký tự)</span></label>
          <div class="ll-stage" data-letter-limit="300" data-letter-near="35">
            <div class="ll-card">
              <div class="ll-area">
                <textarea name="noi_dung_phan_hoi" id="replyReviewContent" rows="4" class="ll-ta" aria-describedby="llCountAdminReview" spellcheck="false" autocomplete="off" required placeholder="Dạ 9MEAL9LIFE cảm ơn anh/chị đã tin tưởng và thưởng thức mâm cơm..."></textarea>
                <div class="ll-mirror" aria-hidden="true"></div>
              </div>
              <div class="ll-foot">
                <svg class="ll-meter" viewBox="0 0 24 24" aria-hidden="true"><circle class="ll-track" cx="12" cy="12" r="9"/><circle class="ll-fill" cx="12" cy="12" r="9" pathLength="1"/></svg>
                <span class="ll-count" id="llCountAdminReview" aria-live="polite">300</span>
                <span class="ll-hint">ký tự còn lại</span>
                <div style="margin-left:auto;display:flex;gap:8px">
                  <button type="button" onclick="closeReplyReviewModal()" style="background:#F1F5F9;color:#475569;border:none;padding:9px 14px;border-radius:10px;font-weight:700;cursor:pointer">Hủy Bỏ</button>
                  <button type="submit" class="ll-post" style="background:#880737;color:#fff;border:none;padding:9px 18px;border-radius:10px;font-weight:700;cursor:pointer">Gửi Phản Hồi</button>
                </div>
              </div>
            </div>
            <div class="ll-pile" aria-hidden="true"></div>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openReplyReviewModal(maDG, tenKH, tenSP, phanHoiCu) {
      document.getElementById('replyReviewMaDG').value = maDG;
      document.getElementById('replyReviewCustomer').textContent = tenKH + ' (' + tenSP + ')';
      const ta = document.getElementById('replyReviewContent');
      ta.value = phanHoiCu || '';
      document.getElementById('replyReviewModal').style.display = 'flex';
      ta.dispatchEvent(new Event('input', { bubbles: true }));
    }
    function closeReplyReviewModal() {
      document.getElementById('replyReviewModal').style.display = 'none';
    }

    function filterReviewTable() {
      const q = (document.getElementById('reviewSearchInput')?.value || '').toLowerCase().trim();
      const starsFilter = document.getElementById('reviewStarFilter')?.value || '';
      const rows = document.querySelectorAll('#reviewsDataTable tbody tr.review-table-row');
      const matchFn = window.matchesSearch || ((t, query) => !query || t.toLowerCase().includes(query.toLowerCase()));

      rows.forEach(r => {
        const text = r.innerText;
        const rowStars = parseInt(r.getAttribute('data-stars') || '0', 10);

        const matchQ = matchFn(text, q);
        let matchStar = true;
        if (starsFilter !== '') {
          matchStar = (rowStars === parseInt(starsFilter, 10));
        }

        r.style.display = (matchQ && matchStar) ? '' : 'none';
      });
    }

    function resetReviewFilter() {
      if (document.getElementById('reviewSearchInput')) document.getElementById('reviewSearchInput').value = '';
      const starWidget = document.getElementById('adminReviewStarWidget');
      if (starWidget && typeof starWidget._dbStarSet === 'function') {
        starWidget._dbStarSet(0);
      } else if (document.getElementById('reviewStarFilter')) {
        document.getElementById('reviewStarFilter').value = '';
      }
      filterReviewTable();
    }
  </script>
<?php endif; ?>
