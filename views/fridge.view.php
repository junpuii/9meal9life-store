<?php
/**
 * @var array $nguyenLieus
 * @var array $sots
 * @var array $sets
 * @var array $productMap
 * @var int $initialPage
 * @var int $fridgePerPage
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

<main class="container fridge-page" style="margin-top:30px;margin-bottom:60px">
  
  <!-- HERO BANNER TỦ LẠNH THÔNG MINH -->
  <section class="fridge-hero" style="background:linear-gradient(135deg, #2D0212 0%, #880737 100%);color:#fff;border-radius:24px;padding:clamp(24px, 4vw, 40px);margin-bottom:32px;box-shadow:0 12px 32px rgba(45,2,18,0.22);border:1px solid rgba(136,7,55,0.3)">
    <div style="max-width:820px;position:relative;z-index:2">
      <div style="display:inline-flex;align-items:center;gap:8px;padding:5px 14px;background:rgba(255,255,255,0.18);border-radius:9999px;font-size:12.5px;font-weight:700;margin-bottom:12px;border:1px solid rgba(255,255,255,0.25)">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
        TỦ LẠNH THÔNG MINH 9MEAL
      </div>
      <h1 style="font-size:clamp(24px, 4vw, 36px);font-weight:900;margin:0 0 10px;letter-spacing:-0.5px">
        Bạn Đang Có Gì Trong Tủ Lạnh?
      </h1>
      <p style="font-size:15px;color:#FCE7F0;line-height:1.6;margin:0 0 20px">
        Chọn nguyên liệu đang có trong tủ. Bếp Trưởng 9MEAL9LIFE sẽ gợi ý mâm cơm, lẩu hoặc nướng phù hợp, phân biệt phần <strong style="color:#0BE392;background:rgba(11,227,146,0.18);padding:2px 8px;border-radius:6px;font-weight:800">đã có</strong> và <strong style="color:#FFB800;background:rgba(255,184,0,0.18);padding:2px 8px;border-radius:6px;font-weight:800">còn thiếu</strong> để bạn mua bù chỉ bằng <span style="white-space:nowrap;font-weight:700;color:#FFF">một chạm</span>!
      </p>
      
      <!-- PHÍM CHỌN NHANH THEO COMBO ĐỀ BÀI (QUICK COMBO PILLS - CHUẨN DESIGN SYSTEM LINEAR) -->
      <div id="fridgeQuickCombos" class="fridge-quick-combos" style="display:flex;gap:8px;flex-wrap:wrap">
        <button type="button" class="btn btn-sm chip" onclick="selectQuickCombo(['NL_BO_MY', 'NL_NAM_KIMCHAM'], this)" style="background:rgba(255,255,255,0.95);color:#880737;font-weight:700;border:1px solid rgba(136,7,55,0.18);min-height:44px;border-radius:10px;padding:8px 14px;display:inline-flex;align-items:center;gap:6px">
          <span style="width:7px;height:7px;border-radius:50%;background:#E30B5C;display:inline-block"></span>
          Bò Mỹ + Kim Châm
        </button>
        <button type="button" class="btn btn-sm chip" onclick="selectQuickCombo(['NL_BO_THAN', 'NL_BAP_BO'], this)" style="background:rgba(255,255,255,0.95);color:#880737;font-weight:700;border:1px solid rgba(136,7,55,0.18);min-height:44px;border-radius:10px;padding:8px 14px;display:inline-flex;align-items:center;gap:6px">
          <span style="width:7px;height:7px;border-radius:50%;background:#E30B5C;display:inline-block"></span>
          Thăn Bò / Bắp Bò
        </button>
        <button type="button" class="btn btn-sm chip" onclick="selectQuickCombo(['NL_HEO_BACHI', 'NL_SUON_NON'], this)" style="background:rgba(255,255,255,0.95);color:#880737;font-weight:700;border:1px solid rgba(136,7,55,0.18);min-height:44px;border-radius:10px;padding:8px 14px;display:inline-flex;align-items:center;gap:6px">
          <span style="width:7px;height:7px;border-radius:50%;background:#880737;display:inline-block"></span>
          Ba Chỉ Heo / Sườn Non
        </button>
        <button type="button" class="btn btn-sm chip" onclick="selectQuickCombo(['NL_GA_TA', 'NL_UC_GA'], this)" style="background:rgba(255,255,255,0.95);color:#880737;font-weight:700;border:1px solid rgba(136,7,55,0.18);min-height:44px;border-radius:10px;padding:8px 14px;display:inline-flex;align-items:center;gap:6px">
          <span style="width:7px;height:7px;border-radius:50%;background:#D97706;display:inline-block"></span>
          Gà Ta / Ức Gà
        </button>
        <button type="button" class="btn btn-sm chip" onclick="selectQuickCombo(['NL_VIT_XIEM', 'NL_BO_CAU'], this)" style="background:rgba(255,255,255,0.95);color:#880737;font-weight:700;border:1px solid rgba(136,7,55,0.18);min-height:44px;border-radius:10px;padding:8px 14px;display:inline-flex;align-items:center;gap:6px">
          <span style="width:7px;height:7px;border-radius:50%;background:#D97706;display:inline-block"></span>
          Vịt Xiêm / Bồ Câu
        </button>
        <button type="button" class="btn btn-sm chip" onclick="selectQuickCombo(['NL_TOM_SU', 'NL_MUC_ONG'], this)" style="background:rgba(255,255,255,0.95);color:#880737;font-weight:700;border:1px solid rgba(136,7,55,0.18);min-height:44px;border-radius:10px;padding:8px 14px;display:inline-flex;align-items:center;gap:6px">
          <span style="width:7px;height:7px;border-radius:50%;background:#0284C7;display:inline-block"></span>
          Tôm Sú + Hải Sản
        </button>
        <button type="button" class="btn btn-sm chip" onclick="selectQuickCombo(['NL_UC_GA', 'NL_BONG_CAI', 'NL_CA_CHUA'], this)" style="background:rgba(255,255,255,0.95);color:#880737;font-weight:700;border:1px solid rgba(136,7,55,0.18);min-height:44px;border-radius:10px;padding:8px 14px;display:inline-flex;align-items:center;gap:6px">
          <span style="width:7px;height:7px;border-radius:50%;background:#059669;display:inline-block"></span>
          Rau Củ Eat Clean
        </button>
        <button type="button" class="btn btn-sm chip fridge-btn-clear" onclick="clearAllFridgeSelection()" style="background:rgba(255,255,255,0.15) !important;color:#FFFFFF !important;border:1px solid rgba(255,255,255,0.45) !important;min-height:44px;border-radius:10px;padding:8px 16px;font-weight:700;display:inline-flex;align-items:center;gap:6px;cursor:pointer;transition:background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
          <span>Bỏ chọn tất cả</span>
        </button>
        <button type="button" class="fridge-combos-toggle chip" aria-expanded="false" onclick="toggleFridgeQuickCombos(this)">
          Xem thêm 5 combo
        </button>
      </div>
    </div>
  </section>

  <!-- GIAO DIỆN 2 CỘT TƯƠNG TÁC -->
  <div id="fridgeLayoutGrid" style="display:grid;grid-template-columns:minmax(280px, 360px) minmax(0, 1fr);gap:28px">
    
    <!-- CỘT 1: BẢNG CHỌN NGUYÊN LIỆU ĐANG CÓ (100% KHO) -->
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:20px;padding:24px;box-shadow:var(--shadow-sm);align-self:start">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;border-bottom:1px solid #F1F5F9;padding-bottom:12px">
        <h2 style="font-size:17px;font-weight:800;color:#0F172A;margin:0;display:flex;align-items:center;gap:8px;min-width:0">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#880737" stroke-width="2.5" style="flex-shrink:0"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
          <span>Chọn Nguyên Liệu</span>
        </h2>
        <span id="selectedCountBadge" style="background:#FAF0F4;color:#880737;font-weight:800;font-size:12.5px;padding:5px 11px;border-radius:9999px;border:1px solid rgba(136,7,55,0.25);white-space:nowrap;flex-shrink:0">
          Đã chọn: 0
        </span>
      </div>

      <button type="button" id="fridgeMobileJumpBtn" class="fridge-mobile-jump" onclick="document.getElementById('fridgeResultsSection')?.scrollIntoView({behavior:'smooth',block:'start'})">
        <span id="fridgeMobileJumpText">Xem mâm cơm gợi ý bên dưới</span>
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
      </button>

      <div class="fridge-ingredient-list" style="display:flex;flex-direction:column;gap:18px;max-height:85vh;overflow-y:auto;padding-right:4px">
        
        <!-- NHÓM 1: THỊT TƯƠI SỐNG (100% KHO THỊT MaDM = 2) -->
        <details class="fridge-ingredient-group" open>
          <summary class="fridge-ingredient-group-title">
            <strong style="display:inline-flex;align-items:center;gap:6px">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#E30B5C" stroke-width="2.2"><path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"/></svg>
              Thịt Tươi Sống (Đầy Đủ <?= (int)($meatCount ?? 20) ?> Nhóm Thịt)
            </strong>
          </summary>
          <div style="display:grid;grid-template-columns:1fr;gap:6px">
            <?php foreach ($nguyenLieus as $nl): ?>
              <?php if ((int)$nl['MaDM'] === 2): ?>
                <label class="fridge-item-label chip" style="display:flex;align-items:center;gap:10px;padding:8px 12px;border:1.5px solid #E2E8F0;border-radius:10px;cursor:pointer;min-height:48px;transition:transform 0.18s cubic-bezier(0.34, 1.35, 0.64, 1), border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;background:#FAFAFA">
                  <input type="checkbox" class="fridge-checkbox" value="<?= e($nl['MaSP']) ?>" onchange="onFridgeSelectionChange()" style="width:20px;height:20px;accent-color:#10B981">
                  <img src="<?= e(productImage($nl['HinhAnh'])) ?>" alt="" style="width:36px;height:36px;border-radius:6px;object-fit:cover" onerror="this.onerror=null;this.src='images/baroi_khotieu.jpg';">
                  <div style="flex:1">
                    <span style="font-size:13.5px;font-weight:700;color:#1E293B;display:block"><?= e($nl['TenSP']) ?></span>
                    <small style="color:#64748B"><?= formatMoney($nl['GiaBan']) ?> • <?= e($nl['DonViTinh']) ?></small>
                  </div>
                </label>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </details>

        <!-- NHÓM 2: THỦY HẢI SẢN (MaDM = 3) -->
        <details class="fridge-ingredient-group">
          <summary class="fridge-ingredient-group-title">
            <strong style="display:inline-flex;align-items:center;gap:6px">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0284C7" stroke-width="2.2"><path d="M2 16s9-15 20-4c-5-2-9 0-12 3-3 3-5 3-8 1Z"/></svg>
              Thủy Hải Sản Tươi Sạch
            </strong>
          </summary>
          <div style="display:grid;grid-template-columns:1fr;gap:6px">
            <?php foreach ($nguyenLieus as $nl): ?>
              <?php if ((int)$nl['MaDM'] === 3): ?>
                <label class="fridge-item-label chip" style="display:flex;align-items:center;gap:10px;padding:8px 12px;border:1.5px solid #E2E8F0;border-radius:10px;cursor:pointer;min-height:48px;transition:transform 0.18s cubic-bezier(0.34, 1.35, 0.64, 1), border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;background:#FAFAFA">
                  <input type="checkbox" class="fridge-checkbox" value="<?= e($nl['MaSP']) ?>" onchange="onFridgeSelectionChange()" style="width:20px;height:20px;accent-color:#10B981">
                  <img src="<?= e(productImage($nl['HinhAnh'])) ?>" alt="" style="width:36px;height:36px;border-radius:6px;object-fit:cover" onerror="this.onerror=null;this.src='images/tom_su.jpg';">
                  <div style="flex:1">
                    <span style="font-size:13.5px;font-weight:700;color:#1E293B;display:block"><?= e($nl['TenSP']) ?></span>
                    <small style="color:#64748B"><?= formatMoney($nl['GiaBan']) ?> • <?= e($nl['DonViTinh']) ?></small>
                  </div>
                </label>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </details>

        <!-- NHÓM 3: RAU CỦ & NẤM TƯƠI (MaDM = 4, 5) -->
        <details class="fridge-ingredient-group">
          <summary class="fridge-ingredient-group-title">
            <strong style="display:inline-flex;align-items:center;gap:6px">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
              Rau Củ Tươi Sạch &amp; Nấm Tươi
            </strong>
          </summary>
          <div style="display:grid;grid-template-columns:1fr;gap:6px">
            <?php foreach ($nguyenLieus as $nl): ?>
              <?php if (in_array((int)$nl['MaDM'], [4, 5])): ?>
                <label class="fridge-item-label chip" style="display:flex;align-items:center;gap:10px;padding:8px 12px;border:1.5px solid #E2E8F0;border-radius:10px;cursor:pointer;min-height:48px;transition:transform 0.18s cubic-bezier(0.34, 1.35, 0.64, 1), border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;background:#FAFAFA">
                  <input type="checkbox" class="fridge-checkbox" value="<?= e($nl['MaSP']) ?>" onchange="onFridgeSelectionChange()" style="width:20px;height:20px;accent-color:#10B981">
                  <img src="<?= e(productImage($nl['HinhAnh'])) ?>" alt="" style="width:36px;height:36px;border-radius:6px;object-fit:cover" onerror="this.onerror=null;this.src='images/rau_muong.jpg';">
                  <div style="flex:1">
                    <span style="font-size:13.5px;font-weight:700;color:#1E293B;display:block"><?= e($nl['TenSP']) ?></span>
                    <small style="color:#64748B"><?= formatMoney($nl['GiaBan']) ?> • <?= e($nl['DonViTinh']) ?></small>
                  </div>
                </label>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </details>

        <!-- NHÓM 4: TRỨNG, ĐẬU HŨ & NGUYÊN LIỆU KHÁC -->
        <details class="fridge-ingredient-group">
          <summary class="fridge-ingredient-group-title">
            <strong style="display:inline-flex;align-items:center;gap:6px">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2.2"><circle cx="12" cy="12" r="9"/></svg>
              Trứng, Đậu Hũ &amp; Nguyên Liệu Khác
            </strong>
          </summary>
          <div style="display:grid;grid-template-columns:1fr;gap:6px">
            <?php foreach ($nguyenLieus as $nl): ?>
              <?php if (!in_array((int)$nl['MaDM'], [2, 3, 4, 5])): ?>
                <label class="fridge-item-label chip" style="display:flex;align-items:center;gap:10px;padding:8px 12px;border:1.5px solid #E2E8F0;border-radius:10px;cursor:pointer;min-height:48px;transition:transform 0.18s cubic-bezier(0.34, 1.35, 0.64, 1), border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;background:#FAFAFA">
                  <input type="checkbox" class="fridge-checkbox" value="<?= e($nl['MaSP']) ?>" onchange="onFridgeSelectionChange()" style="width:20px;height:20px;accent-color:#10B981">
                  <img src="<?= e(productImage($nl['HinhAnh'])) ?>" alt="" style="width:36px;height:36px;border-radius:6px;object-fit:cover" onerror="this.onerror=null;this.src='images/dau_hu.jpg';">
                  <div style="flex:1">
                    <span style="font-size:13.5px;font-weight:700;color:#1E293B;display:block"><?= e($nl['TenSP']) ?></span>
                    <small style="color:#64748B"><?= formatMoney($nl['GiaBan']) ?> • <?= e($nl['DonViTinh']) ?></small>
                  </div>
                </label>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </details>

      </div>
    </div>

    <!-- CỘT 2: KẾT QUẢ MÓN ĂN GỢI Ý BỞI BẾP TRƯỞNG -->
    <div id="fridgeResultsSection" style="scroll-margin-top:90px">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px">
        <div>
          <h2 style="font-size:20px;font-weight:900;color:#0F172A;margin:0;display:flex;align-items:center;gap:8px">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E30B5C" stroke-width="2.5"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
            <span>Gợi Ý Mâm Cơm &amp; Set Ăn 9 Phút</span>
          </h2>
          <span style="color:#64748B;font-size:13.5px" id="matchSummaryText">
            Chọn nguyên liệu bên trái để Bếp Trưởng tính toán mâm cơm.
          </span>
        </div>
      </div>

      <!-- DANH SÁCH MÓN PHÙ HỢP (DYNAMIC CONTAINER) -->
      <div id="fridgeMatchResults" style="display:flex;flex-direction:column;gap:18px">
        <!-- Render bằng Javascript -->
      </div>

      <!-- THANH PHÂN TRANG GỢI Ý MÂM CƠM (PAGINATION BENTO LUXURY) -->
      <div id="fridgePaginationWrapper">
        <!-- Render bằng Javascript -->
      </div>
    </div>

  </div>

</main>

<!-- MODAL CÔNG THỨC NẤU NHANH 9 PHÚT -->
<div id="recipeModal" onclick="if(event.target === this) closeRecipeModal()" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(15,23,42,0.6);z-index:9999;backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:16px">
  <div style="background:#fff;border-radius:20px;max-width:620px;width:100%;max-height:90vh;overflow-y:auto;padding:28px;box-shadow:0 20px 40px rgba(0,0,0,0.2);position:relative">
    <button type="button" onclick="closeRecipeModal()" style="position:absolute;top:18px;right:18px;background:#F1F5F9;border:none;border-radius:9999px;width:36px;height:36px;font-size:18px;cursor:pointer;color:#64748B;display:flex;align-items:center;justify-content:center">✕</button>
    <div id="recipeModalContent">
      <!-- Nội dung nạp động -->
    </div>
  </div>
</div>

<style>
:root {
  --brand: #e0115f;
  --wine: #6d0a30;
}

/* Hero: ánh sáng loang chuyển động phía sau chữ */
.fridge-hero {
  position: relative;
  overflow: hidden;
  isolation: isolate;
}
.fridge-hero::before,
.fridge-hero::after {
  content: "";
  position: absolute;
  z-index: 1;
  border-radius: 50%;
  width: 420px;
  height: 420px;
  filter: blur(80px);
  opacity: .45;
  animation: drift 14s ease-in-out infinite alternate;
  pointer-events: none;
}
.fridge-hero::before {
  background: #ff2d70;
  top: -160px;
  right: -80px;
}
.fridge-hero::after {
  background: #a3124f;
  bottom: -200px;
  left: 20%;
  animation-delay: -7s;
}
@keyframes drift {
  to {
    transform: translate(-90px, 70px) scale(1.25);
  }
}

/* Hạt sáng nhỏ bay lên (tạo bằng JS bên dưới) */
.spark {
  position: absolute;
  bottom: -10px;
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: rgba(255, 255, 255, .55);
  pointer-events: none;
  z-index: 1;
  animation: floatUp linear forwards;
}
@keyframes floatUp {
  to {
    transform: translateY(-520px) translateX(var(--x));
    opacity: 0;
  }
}

/* Chip nguyên liệu: nảy nhẹ khi hover, "bật" khi chọn */
.chip {
  transition: transform .25s cubic-bezier(.3, 1.6, .5, 1), box-shadow .25s, background .25s;
}
.chip:hover {
  transform: translateY(-4px) rotate(-1deg);
  box-shadow: 0 10px 20px rgba(0,0,0,.08);
}
.chip:active,
.fridge-item-label.chip:active,
#fridgeQuickCombos .chip:active {
  transform: scale(.93) !important;
}
.chip.active,
.chip.chip-pop,
.fridge-item-label.is-checked {
  animation: chipPop .45s cubic-bezier(.3, 1.6, .5, 1);
}
@keyframes chipPop {
  0% { transform: scale(.9); }
  60% { transform: scale(1.12); }
  100% { transform: scale(1); }
}

/* Hiệu ứng nảy số Badge đã chọn */
.badge-pop {
  animation: badgePop 0.32s cubic-bezier(0.34, 1.56, 0.64, 1);
}
@keyframes badgePop {
  0% { transform: scale(0.9); }
  50% { transform: scale(1.18); }
  100% { transform: scale(1); }
}

/* Hiệu ứng danh sách món ăn gợi ý xuất hiện mượt mà */
.fridge-result-card {
  animation: fridgeCardReveal 0.35s cubic-bezier(0.16, 1, 0.3, 1) both;
}
@keyframes fridgeCardReveal {
  from {
    opacity: 0;
    transform: translateY(12px) scale(0.985);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.fridge-result-card.is-perfect-match {
  box-shadow: 0 4px 22px rgba(16, 185, 129, 0.22) !important;
}

@media (max-width: 900px) {
  #fridgeLayoutGrid {
    grid-template-columns: minmax(0, 1fr) !important;
  }
}
.fridge-item-label:hover {
  border-color: #880737 !important;
  background: #FAF0F4 !important;
}
.fridge-item-label.is-checked {
  border-color: #880737 !important;
  background: #FAF0F4 !important;
}
/* HARDWARE ACCELERATION & ZERO-LAG 120FPS RENDERING */
.fridge-ingredient-list {
  contain: content;
  content-visibility: auto;
  contain-intrinsic-size: 50px 700px;
}
.fridge-item-label {
  will-change: transform, border-color;
  transform: translateZ(0);
}
.fridge-result-card {
  will-change: transform, opacity;
  transform: translateZ(0);
}
/* PHÂN TRANG BENTO LUXURY CHO TỦ LẠNH AI (MATCH PRODUCTS.PHP) */
.fridge-pagination .pagination-link {
  text-decoration: none !important;
  user-select: none;
  font-family: inherit;
  box-sizing: border-box;
}
.fridge-pagination .pagination-link:not(.is-active):hover {
  background: #FAF0F4 !important;
  border-color: #E30B5C !important;
  color: #E30B5C !important;
  box-shadow: 0 4px 14px rgba(227, 11, 92, 0.18) !important;
  transform: translateY(-2px);
}
.fridge-pagination .pagination-link:active {
  transform: scale(0.96);
}
@media (max-width: 480px) {
  .fridge-pagination {
    gap: 4px !important;
  }
  .fridge-pagination .pagination-link {
    min-width: 38px !important;
    min-height: 38px !important;
    padding: 0 10px !important;
    font-size: 13px !important;
  }
  .fridge-pagination .pagination-prev,
  .fridge-pagination .pagination-next {
    padding: 0 12px !important;
  }
}
</style>

<script>
// DỮ LIỆU TỪ SERVER SANG CLIENT
const MEAL_SETS = <?= json_encode($sets, JSON_UNESCAPED_UNICODE) ?>;
const PRODUCT_MAP = <?= json_encode($productMap, JSON_UNESCAPED_UNICODE) ?>;
const fridgeCompactViewport = window.matchMedia('(max-width: 768px)');
const FRIDGE_ITEMS_PER_PAGE = <?= (int)($fridgePerPage ?? 4) ?>;
const initialUrlPage = parseInt(new URLSearchParams(window.location.search).get('page') || '<?= (int)($initialPage ?? 1) ?>', 10);
let currentFridgePage = (!isNaN(initialUrlPage) && initialUrlPage > 0) ? initialUrlPage : 1;
let currentFilteredSets = [];
let isInitialFridgeLoad = true;

function getImgSrc(src) {
  if (!src) return 'images/thumbs/baroi_khotieu.webp';
  var clean = src.replace(/^images\//, '');
  var stem = clean.replace(/\.[^/.]+$/, '');
  return 'images/thumbs/' + stem + '.webp';
}

function getSelectedFridgeIngredients() {
  const checked = [];
  document.querySelectorAll('.fridge-checkbox:checked').forEach(function(cb) {
    checked.push(cb.value);
  });
  return checked;
}

function updateFridgeHighlights() {
  document.querySelectorAll('.fridge-item-label').forEach(function(lbl) {
    const cb = lbl.querySelector('.fridge-checkbox');
    if (cb && cb.checked) {
      lbl.classList.add('is-checked');
    } else {
      lbl.classList.remove('is-checked');
    }
  });
}

function selectQuickCombo(ids, btn) {
  document.querySelectorAll('#fridgeQuickCombos .chip').forEach(function(b) {
    b.classList.remove('active', 'chip-pop');
  });
  if (btn) {
    btn.classList.add('active', 'chip-pop');
  }
  document.querySelectorAll('.fridge-checkbox').forEach(function(cb) {
    cb.checked = ids.includes(cb.value);
    if (cb.checked) {
      const group = cb.closest('.fridge-ingredient-group');
      if (group) group.open = true;
    }
  });
  updateFridgeHighlights();
  onFridgeSelectionChange();
}

function clearAllFridgeSelection() {
  document.querySelectorAll('#fridgeQuickCombos .chip').forEach(function(b) {
    b.classList.remove('active', 'chip-pop');
  });
  document.querySelectorAll('.fridge-checkbox').forEach(function(cb) {
    cb.checked = false;
  });
  updateFridgeHighlights();
  onFridgeSelectionChange();
}

function toggleFridgeQuickCombos(button) {
  const expanded = button.getAttribute('aria-expanded') === 'true';
  const nextExpanded = !expanded;
  button.setAttribute('aria-expanded', String(nextExpanded));
  document.getElementById('fridgeQuickCombos').classList.toggle('is-expanded', nextExpanded);
  button.textContent = nextExpanded ? 'Thu gọn combo' : 'Xem thêm 5 combo';
}

function syncFridgeIngredientGroups() {
  const groups = document.querySelectorAll('.fridge-ingredient-group');
  groups.forEach(function(group, index) {
    group.open = !fridgeCompactViewport.matches || index === 0 || Boolean(group.querySelector('.fridge-checkbox:checked'));
  });
}

function onFridgeSelectionChange() {
  updateFridgeHighlights();
  const selected = getSelectedFridgeIngredients();
  const badge = document.getElementById('selectedCountBadge');
  if (badge) {
    badge.textContent = 'Đã chọn: ' + selected.length;
    badge.classList.remove('badge-pop');
    void badge.offsetWidth;
    badge.classList.add('badge-pop');
  }
  
  if (isInitialFridgeLoad) {
    isInitialFridgeLoad = false;
  } else {
    currentFridgePage = 1;
    try {
      const url = new URL(window.location.href);
      url.searchParams.delete('page');
      window.history.replaceState({}, '', url.toString());
    } catch(e) {}
  }

  renderMatchingMeals(selected);
}

// THUẬT TOÁN MATCH ENGINE ĐA TẦNG ĐÁP ỨNG MỌI MÓN THỊT RA ĐỦ 2-3 SET
function renderMatchingMeals(selected) {
  const scoredSets = [];

  MEAL_SETS.forEach(function(set) {
    let ingList = [];
    try {
      ingList = JSON.parse(set.NguyenLieuIds || '[]');
    } catch(e) {
      ingList = [];
    }

    // Tách thành nguyên liệu đã có và còn thiếu
    const haveList = [];
    const missingList = [];
    let missingCost = 0;

    ingList.forEach(function(ingId) {
      const p = PRODUCT_MAP[ingId];
      if (selected.includes(ingId)) {
        haveList.push(p ? p.TenSP : ingId);
      } else {
        missingList.push(p ? { id: ingId, name: p.TenSP, price: parseFloat(p.GiaBan || 0), type: p.LoaiSP } : { id: ingId, name: ingId, price: 0, type: 'nguyen_lieu' });
        if (p) missingCost += parseFloat(p.GiaBan || 0);
      }
    });

    const matchRate = ingList.length > 0 ? (haveList.length / ingList.length) : 0;
    
    // NGUYÊN TẮC CỐT LÕI (BƯỚC 3):
    // Bất kỳ Set nào mà trong NguyenLieuIds có chứa món thịt đang tick ĐỀU ĐƯỢC CHẤP NHẬN VÀ HIỂN THỊ
    // (Bảo đảm xuất hiện đủ 2 đến 3 set ăn cho món thịt đó).
    let isEligible = false;
    if (selected.length === 0) {
      isEligible = true;
    } else {
      isEligible = (haveList.length > 0);
    }

    if (isEligible) {
      scoredSets.push({
        set: set,
        ingList: ingList,
        haveList: haveList,
        missingList: missingList,
        missingCost: missingCost,
        matchRate: matchRate
      });
    }
  });

  // Sắp xếp ưu tiên: Khớp nhiều món đã chọn nhất -> Tỷ lệ khớp cao nhất -> Lượt bán
  scoredSets.sort(function(a, b) {
    if (selected.length === 0) {
      return (b.set.LuotBan || 0) - (a.set.LuotBan || 0);
    }
    if (b.haveList.length !== a.haveList.length) {
      return b.haveList.length - a.haveList.length;
    }
    if (b.matchRate !== a.matchRate) {
      return b.matchRate - a.matchRate;
    }
    return a.missingList.length - b.missingList.length;
  });

  currentFilteredSets = scoredSets;

  const summary = document.getElementById('matchSummaryText');
  if (summary) {
    if (selected.length === 0) {
      summary.textContent = 'Gợi ý các mâm cơm bán chạy nhất tại 9MEAL9LIFE. Hãy tick chọn các nguyên liệu bạn đang có sẵn bên trái để Bếp Trưởng lọc món phù hợp nhất!';
    } else {
      summary.textContent = 'Tìm thấy ' + scoredSets.length + ' Set ăn thơm ngon tận dụng nguyên liệu trong tủ của bạn!';
    }
  }

  renderCurrentFridgePage();
}

function createResultCard(item) {
  const set = item.set;
  const isPerfect = (item.missingList.length === 0 && item.haveList.length > 0);
  const missingIds = item.missingList.map(function(m) { return m.id; }).join(',');
  const safeTenSPAttr = escapeFridgeHtml(JSON.stringify(String(set.TenSP || '')));
  const safeMaSPAttr = escapeFridgeHtml(JSON.stringify(String(set.MaSP || '')));
  const safeMissingIdsAttr = escapeFridgeHtml(JSON.stringify(missingIds));
  const safeTenSPHtml = escapeFridgeHtml(set.TenSP);
  const safeTenDMHtml = escapeFridgeHtml(set.TenDM);
  const safeDonViHtml = escapeFridgeHtml(set.DonViTinh || 'Set 2-3 người');

  const card = document.createElement('div');
  card.className = 'fridge-result-card' + (isPerfect ? ' is-perfect-match' : '');
  card.style.background = '#FFFFFF';
  card.style.border = isPerfect ? '2px solid #10B981' : '1px solid #E2E8F0';
  card.style.borderRadius = '18px';
  card.style.padding = '20px';
  card.style.boxShadow = 'var(--shadow-sm)';
  card.style.display = 'flex';
  card.style.flexDirection = 'column';
  card.style.gap = '14px';

  // Thẻ ĐÃ CÓ TRONG TỦ: Màu hồng nhung #FAF0F4, chữ đỏ rượu #880737
  let haveTagsHtml = '';
  if (item.haveList.length > 0) {
    haveTagsHtml = item.haveList.map(function(h) {
      return `<span style="background:#FAF0F4;color:#880737;padding:5px 12px;border-radius:8px;font-size:12.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px;border:1px solid rgba(136,7,55,0.25)"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>${escapeFridgeHtml(h)}</span>`;
    }).join(' ');
  }

  // Thẻ CÒN THIẾU CẦN BỔ SUNG: Màu cam #FFF7ED, viền cam #FDBA74, chữ cam #C2410C
  let missingTagsHtml = '';
  if (item.missingList.length > 0) {
    missingTagsHtml = item.missingList.map(function(m) {
      return `<span style="background:#FFF7ED;color:#C2410C;padding:5px 12px;border-radius:8px;font-size:12.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px;border:1px solid #FDBA74"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>${escapeFridgeHtml(m.name)} (${new Intl.NumberFormat('vi-VN').format(m.price)}đ)</span>`;
    }).join(' ');
  }

  card.innerHTML = `
    <div style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap">
      <img src="${getImgSrc(set.HinhAnh)}" alt="${safeTenSPHtml}" style="width:110px;height:110px;border-radius:12px;object-fit:cover;border:1px solid #E2E8F0" onerror="this.onerror=null;this.src='images/baroi_khotieu.jpg';">
      
      <div style="flex:1;min-width:220px">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
          <span style="font-size:11.5px;font-weight:800;color:#880737;text-transform:uppercase;background:#FAF0F4;padding:2px 8px;border-radius:9999px">
            ${safeTenDMHtml}
          </span>
          <span style="font-size:12px;color:#64748B;font-weight:600">
            Khớp: <strong style="color:#880737">${item.haveList.length}/${item.ingList.length} món</strong>
          </span>
        </div>
        
        <h3 style="font-size:17px;font-weight:800;color:#0F172A;margin:4px 0 2px">
          <a href="details.php?id=${encodeURIComponent(set.MaSP)}" style="color:inherit;text-decoration:none">
            ${safeTenSPHtml}
          </a>
        </h3>
        
        <div style="font-size:12.5px;color:#64748B;display:flex;gap:12px;margin-bottom:8px;flex-wrap:wrap">
          <span style="display:inline-flex;align-items:center;gap:4px">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            5p chuẩn bị • ${set.ThoiGianNau || 9}p nấu
          </span>
          <span style="display:inline-flex;align-items:center;gap:4px">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#E30B5C" stroke-width="2"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
            ${set.Calo || 550} Kcal
          </span>
          <span style="display:inline-flex;align-items:center;gap:4px">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7.5 4.27 9 5.15M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>
            ${safeDonViHtml}
          </span>
        </div>

        <div style="font-size:15px;font-weight:800;color:var(--primary-dark)">
          Trọn set: ${new Intl.NumberFormat('vi-VN').format(set.GiaBan)}đ
        </div>
      </div>
    </div>

    <!-- KHỐI ĐỐI SOÁT NGUYÊN LIỆU ĐÃ CÓ VÀ CÒN THIẾU -->
    <div style="background:#F8FAFC;border-radius:12px;padding:12px 14px;border:1px solid #E2E8F0;font-size:13px;display:flex;flex-direction:column;gap:8px">
      ${haveTagsHtml ? `<div><strong style="color:#880737;display:block;margin-bottom:5px">ĐÃ CÓ TRONG TỦ:</strong> <div style="display:flex;flex-wrap:wrap;gap:6px">${haveTagsHtml}</div></div>` : ''}
      ${missingTagsHtml ? `<div><strong style="color:#C2410C;display:block;margin-bottom:5px">CÒN THIẾU CẦN BỔ SUNG (Tổng bù: ${new Intl.NumberFormat('vi-VN').format(item.missingCost)}đ):</strong> <div style="display:flex;flex-wrap:wrap;gap:6px">${missingTagsHtml}</div></div>` : ''}
      ${isPerfect ? `<div style="color:#880737;font-weight:800;display:flex;align-items:center;gap:6px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>Tuyệt vời! Bạn đã có đầy đủ nguyên liệu, có thể nấu ngay món này!</div>` : ''}
    </div>

    <!-- HÀNG NÚT BẤM HÀNH ĐỘNG 1-CLICK -->
    ${(() => {
      const setPrice = Number(set.GiaBan) || 0;
      const buyMissingIsCheaper = item.missingList.length > 0 && item.missingCost > 0 && item.missingCost < setPrice;
      const saveAmount = item.missingCost > setPrice ? (item.missingCost - setPrice) : 0;
      return `
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;border-top:1px solid #F1F5F9;padding-top:12px" class="fridge-card-actions">
          ${buyMissingIsCheaper ? `
            <button type="button" class="btn btn-accent" onclick="addToCartBatch(${safeMissingIdsAttr}, ${safeTenSPAttr}, ${item.missingCost}, this)" style="flex:1;min-width:210px;min-height:44px;padding:8px 14px;font-size:13.5px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
              Mua phần còn thiếu (Chỉ bù ${new Intl.NumberFormat('vi-VN').format(item.missingCost)}đ)
            </button>
          ` : ''}

          <button type="button" class="btn btn-primary" onclick="quickAddToCart(${safeMaSPAttr}, ${safeTenSPAttr}, this)" style="${buyMissingIsCheaper ? '' : 'flex:1;min-width:200px;'}min-height:44px;padding:8px 16px;font-size:13.5px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            ${!buyMissingIsCheaper && saveAmount > 0 ? `Mua Trọn Set (${new Intl.NumberFormat('vi-VN').format(setPrice)}đ · Rẻ hơn ${new Intl.NumberFormat('vi-VN').format(saveAmount)}đ)` : `Mua Trọn Set (${new Intl.NumberFormat('vi-VN').format(setPrice)}đ)`}
          </button>

          <button type="button" class="btn btn-outline" onclick="openRecipeModal(${safeMaSPAttr})" style="min-height:44px;padding:8px 14px;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10M6 10h10"/></svg>
            Công Thức 9 Phút
          </button>
        </div>
      `;
    })()}
  `;

  const resultImage = card.querySelector('img');
  if (resultImage) resultImage.loading = 'lazy';
  return card;
}

function renderCurrentFridgePage() {
  const container = document.getElementById('fridgeMatchResults');
  const paginationWrapper = document.getElementById('fridgePaginationWrapper');
  if (!container) return;

  container.innerHTML = '';

  const totalItems = currentFilteredSets.length;
  const mobileJumpText = document.getElementById('fridgeMobileJumpText');
  if (mobileJumpText) {
    mobileJumpText.textContent = totalItems > 0
      ? `Xem ${totalItems} mâm cơm gợi ý bên dưới`
      : 'Xem kết quả gợi ý bên dưới';
  }
  if (totalItems === 0) {
    if (paginationWrapper) paginationWrapper.innerHTML = '';
    container.innerHTML = `
      <div style="background:#FFF;border:1px dashed #CBD5E1;border-radius:16px;padding:36px;text-align:center">
        <div style="width:48px;height:48px;border-radius:50%;background:#F8FAFC;border:1px solid #E2E8F0;display:inline-flex;align-items:center;justify-content:center;color:#880737;margin-bottom:12px">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </div>
        <h3 style="font-size:16px;font-weight:700;color:#1E293B">Chưa tìm thấy món khớp hoàn hảo</h3>
        <p style="font-size:13.5px;color:#64748B">Hãy thử chọn thêm nguyên liệu phụ (như hành ngò, cà chua) hoặc tham khảo toàn bộ thực đơn mâm cơm!</p>
        <button type="button" class="btn btn-primary" onclick="clearAllFridgeSelection()" style="min-height:48px;padding:10px 20px;margin-top:10px">
          Xem Toàn Bộ Thực Đơn
        </button>
      </div>
    `;
    return;
  }

  const totalPages = Math.ceil(totalItems / FRIDGE_ITEMS_PER_PAGE);
  if (currentFridgePage > totalPages) {
    currentFridgePage = 1;
  }

  const startIndex = (currentFridgePage - 1) * FRIDGE_ITEMS_PER_PAGE;
  const endIndex = Math.min(startIndex + FRIDGE_ITEMS_PER_PAGE, totalItems);

  for (let index = startIndex; index < endIndex; index += 1) {
    container.appendChild(createResultCard(currentFilteredSets[index]));
  }

  renderFridgePagination(totalPages, currentFridgePage);
}

function goToFridgePage(page) {
  const totalPages = Math.ceil(currentFilteredSets.length / FRIDGE_ITEMS_PER_PAGE) || 1;
  if (page < 1 || page > totalPages) return;
  currentFridgePage = page;

  try {
    const url = new URL(window.location.href);
    if (page > 1) {
      url.searchParams.set('page', page);
    } else {
      url.searchParams.delete('page');
    }
    window.history.replaceState({}, '', url.toString());
  } catch(e) {}

  renderCurrentFridgePage();

  const target = document.getElementById('fridgeResultsSection');
  if (target) {
    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}

function renderFridgePagination(totalPages, currentPage) {
  const paginationWrapper = document.getElementById('fridgePaginationWrapper');
  if (!paginationWrapper) return;

  if (totalPages <= 1) {
    paginationWrapper.innerHTML = '';
    return;
  }

  let html = `<nav class="pagination-container fridge-pagination" aria-label="Phân trang danh sách mâm cơm gợi ý" style="display:flex;justify-content:center;align-items:center;gap:8px;margin-top:32px;flex-wrap:wrap">`;

  // Nút Trước (khi currentPage > 1)
  if (currentPage > 1) {
    html += `
      <a href="#fridgeResultsSection" class="pagination-link pagination-prev" onclick="goToFridgePage(${currentPage - 1});return false;" style="display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:44px;padding:0 18px;border-radius:9999px;background:#FFFFFF;border:1px solid rgba(136,7,55,0.15);color:var(--c-midnight-wine,#2D0212);font-weight:700;font-size:14px;box-shadow:var(--shadow-xs,0 1px 2px rgba(0,0,0,0.05));transition:var(--transition,all 0.2s cubic-bezier(0.16, 1, 0.3, 1));cursor:pointer;text-decoration:none" aria-label="Trang trước">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        <span>Trước</span>
      </a>
    `;
  }

  // Danh sách nút số trang (chuẩn sản phẩm products.php)
  for (let p = 1; p <= totalPages; p++) {
    if (p === 1 || p === totalPages || (p >= currentPage - 2 && p <= currentPage + 2)) {
      if (p === currentPage) {
        html += `
          <span class="pagination-link is-active" style="display:inline-flex;align-items:center;justify-content:center;min-width:44px;min-height:44px;padding:0 14px;border-radius:9999px;background:var(--c-raspberry-cta,#E30B5C);color:#FFFFFF;font-weight:800;font-size:14px;box-shadow:0 4px 14px rgba(227,11,92,0.35);border:none;text-decoration:none" aria-current="page">${p}</span>
        `;
      } else {
        html += `
          <a href="#fridgeResultsSection" class="pagination-link" onclick="goToFridgePage(${p});return false;" style="display:inline-flex;align-items:center;justify-content:center;min-width:44px;min-height:44px;padding:0 14px;border-radius:9999px;background:#FFFFFF;border:1px solid rgba(136,7,55,0.15);color:var(--c-midnight-wine,#2D0212);font-weight:700;font-size:14px;box-shadow:var(--shadow-xs,0 1px 2px rgba(0,0,0,0.05));transition:var(--transition,all 0.2s cubic-bezier(0.16, 1, 0.3, 1));cursor:pointer;text-decoration:none">${p}</a>
        `;
      }
    } else if (p === 2 || p === totalPages - 1) {
      html += `
        <span class="pagination-dots" style="display:inline-flex;align-items:center;justify-content:center;min-width:36px;color:var(--text-muted,#64748B);font-weight:800">…</span>
      `;
    }
  }

  // Nút Tiếp (khi currentPage < totalPages)
  if (currentPage < totalPages) {
    html += `
      <a href="#fridgeResultsSection" class="pagination-link pagination-next" onclick="goToFridgePage(${currentPage + 1});return false;" style="display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:44px;padding:0 18px;border-radius:9999px;background:#FFFFFF;border:1px solid rgba(136,7,55,0.15);color:var(--c-midnight-wine,#2D0212);font-weight:700;font-size:14px;box-shadow:var(--shadow-xs,0 1px 2px rgba(0,0,0,0.05));transition:var(--transition,all 0.2s cubic-bezier(0.16, 1, 0.3, 1));cursor:pointer;text-decoration:none" aria-label="Trang tiếp">
        <span>Tiếp</span>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
      </a>
    `;
  }

  html += `</nav>`;
  paginationWrapper.innerHTML = html;
}

// Mua hàng loạt nguyên liệu còn thiếu bằng 1-Click qua AJAX (Hỗ trợ khách vãng lai & thành viên)
function addToCartBatch(ids, setName, cost, btn) {
  if (!window.IS_LOGGED_IN) {
    if (typeof window.openAuthPromptModal === 'function') {
      window.openAuthPromptModal('thêm nguyên liệu món ăn vào giỏ hàng');
    } else {
      window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
    }
    return false;
  }
  if (!ids) return;
  const originalHtml = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<span style="font-size:12px;font-weight:700">Đang thêm...</span>';

  const body = new URLSearchParams();
  body.set('ids', ids);

  fetch('cart.php?action=add_multiple', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: body
  })
  .then(function(res) { return res.json(); })
  .then(function(data) {
    if (data.success) {
      if (data.cartCount !== undefined && typeof window.syncCartBadges === 'function') {
        window.syncCartBadges(data.cartCount);
      } else if (data.cartCount !== undefined) {
        const badge = document.getElementById('headerCartCount');
        if (badge) badge.textContent = data.cartCount;
      }
      showAddToCartToast('Nguyên liệu còn thiếu cho ' + setName, data.cartCount);
      btn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-1px;margin-right:3px"><polyline points="20 6 9 17 4 12"/></svg><span style="font-size:12px;font-weight:700">Đã Thêm</span>';
      setTimeout(function() {
        btn.innerHTML = originalHtml;
        btn.disabled = false;
      }, 1600);
    } else {
      alert(data.message || 'Lỗi thêm nguyên liệu');
      btn.innerHTML = originalHtml;
      btn.disabled = false;
    }
  })
  .catch(function() {
    alert('Không thể kết nối máy chủ');
    btn.innerHTML = originalHtml;
    btn.disabled = false;
  });
}
const buyMissingIngredients = addToCartBatch;

function escapeFridgeHtml(str) {
  return String(str || '').replace(/[&<>"']/g, function(ch) {
    return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
  });
}

function parseRecipeSteps(set) {
  const raw = String(set.HuongDanNau || '').trim();
  if (raw) {
    const normalized = raw
      .replace(/\r\n?/g, '\n')
      .replace(/(?<!^)(?<!\n)\s+(?=(?:Bước\s*)?[2-9][\.:]\s)/gi, '\n');
    const lines = normalized.split('\n').map(function(s) {
      return s.trim().replace(/^(?:Bước\s*)?\d+[\.:]\s*/i, '').trim();
    }).filter(Boolean);
    if (lines.length > 0) return lines;
  }
  const lower = String(set.TenSP || '').toLowerCase();
  if (/lẩu|canh|súp|bún|bánh canh|bánh đa/i.test(lower)) {
    return [
      'Đun sôi 800ml – 1.2L nước cùng gói cốt nước dùng/sốt nêm đi kèm trong set cho thơm bùng.',
      'Thả thịt, hải sản hoặc nguyên liệu chính đã sơ chế sạch vào nấu chín vừa tầm 4 – 5 phút.',
      'Cho rau củ, nấm tươi và hành ngò vào nấu thêm 1 – 2 phút rồi tắt bếp dùng nóng.'
    ];
  }
  if (/salad|gỏi|nộm|eat clean/i.test(lower)) {
    return [
      'Áp chảo hoặc làm chín nguyên liệu đạm (ức gà, cá hồi, đậu hũ...) 3 – 4 phút mỗi mặt cho mọng nước.',
      'Rửa nhẹ hoặc bày rau củ tươi sạch đã sơ chế sẵn ra đĩa/tô lớn.',
      'Rưới đều gói sốt trộn định lượng 9MEAL lên trên, đảo nhẹ tay và thưởng thức ngay.'
    ];
  }
  return [
    'Mở túi nguyên liệu đã sơ chế sạch, để ráo 1 phút rồi làm nóng chảo với 1 thìa dầu ăn.',
    'Đảo săn nguyên liệu chính cùng gói sốt ướp độc quyền đi kèm trong ' + Math.max(3, (Number(set.ThoiGianNau) || 9) - 3) + ' phút ở lửa vừa.',
    'Thêm rau củ/gia vị thơm vào đảo thêm 2 phút cho tròn vị rồi tắt bếp dọn ra đĩa nóng.'
  ];
}

// POPUP CÔNG THỨC NẤU THỰC TẾ THEO TỪNG MÓN (DỮ LIỆU CSDL)
function openRecipeModal(setId) {
  const modal = document.getElementById('recipeModal');
  const content = document.getElementById('recipeModalContent');
  const set = MEAL_SETS.find(s => s.MaSP === setId);
  if (!set) return;

  const steps = parseRecipeSteps(set);
  const cookMinutes = Number(set.ThoiGianNau) || 9;
  const safeName = escapeFridgeHtml(set.TenSP);
  const safeIdAttr = escapeFridgeHtml(JSON.stringify(String(set.MaSP || '')));
  const safeNameAttr = escapeFridgeHtml(JSON.stringify(String(set.TenSP || '')));
  let linkedSauces = [];
  try {
    const ingIds = JSON.parse(set.NguyenLieuIds || '[]');
    if (Array.isArray(ingIds)) {
      linkedSauces = ingIds
        .map(function(id) { return PRODUCT_MAP[id]; })
        .filter(function(p) { return p && p.LoaiSP === 'sot'; })
        .map(function(p) { return p.TenSP; });
    }
  } catch (e) {}
  const sauceLabel = linkedSauces.length > 0 ? linkedSauces.join(', ') : '';
  const stepsHtml = steps.map(function(st, i) {
    return `
      <div style="display:flex;gap:10px;align-items:flex-start">
        <span style="background:#880737;color:#fff;width:24px;height:24px;border-radius:9999px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;flex-shrink:0">${i + 1}</span>
        <div><strong>Bước ${i + 1}:</strong> ${escapeFridgeHtml(st)}</div>
      </div>
    `;
  }).join('');

  content.innerHTML = `
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px">
      <img src="${getImgSrc(set.HinhAnh)}" alt="${safeName}" style="width:70px;height:70px;border-radius:12px;object-fit:cover;flex-shrink:0" onerror="this.onerror=null;this.src='images/baroi_khotieu.jpg';">
      <div>
        <span style="font-size:12px;color:#880737;font-weight:800;background:#FAF0F4;padding:2px 8px;border-radius:9999px">CÔNG THỨC BẾP TRƯỞNG · ${cookMinutes} PHÚT</span>
        <h3 style="font-size:18px;font-weight:900;color:#0F172A;margin:4px 0 0">${safeName}</h3>
      </div>
    </div>

    ${set.ThanhPhan ? `
    <div style="background:#FAF0F4;border:1px solid rgba(136,7,55,0.18);padding:12px 14px;border-radius:10px;font-size:13px;color:#2D0212;line-height:1.55;margin-bottom:14px">
      <strong style="color:#880737">Thành phần định lượng:</strong> ${escapeFridgeHtml(set.ThanhPhan)}
      ${sauceLabel ? `<div style="margin-top:4px;font-weight:700;color:#880737">Gói sốt đi kèm: ${escapeFridgeHtml(sauceLabel)}</div>` : ''}
    </div>` : ''}

    <div style="display:flex;flex-direction:column;gap:12px;font-size:13.5px;color:#334155;line-height:1.6">
      ${stepsHtml}
    </div>

    <div style="margin-top:24px;padding-top:16px;border-top:1px solid #E2E8F0;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
      <span style="font-size:14px;font-weight:800;color:#2D0212">Giá Trọn Set: ${new Intl.NumberFormat('vi-VN').format(set.GiaBan)}đ</span>
      <div style="display:flex;gap:8px;align-items:center">
        <a href="details.php?id=${encodeURIComponent(set.MaSP)}" class="btn btn-outline" style="min-height:42px;padding:8px 14px;font-size:13px">Xem chi tiết</a>
        <button type="button" class="btn btn-primary" onclick="quickAddToCart(${safeIdAttr}, ${safeNameAttr}, this);closeRecipeModal();" style="min-height:42px;padding:8px 16px;display:inline-flex;align-items:center;gap:6px">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          <span>Thêm Vào Giỏ</span>
        </button>
      </div>
    </div>
  `;

  modal.style.display = 'flex';
  modal.classList.add('is-open');
}

function closeRecipeModal() {
  const modal = document.getElementById('recipeModal');
  modal.classList.remove('is-open');
  modal.style.display = 'none';
}

// HIỆU ỨNG HẠT SÁNG BAY LÊN TRONG HERO BANNER TỦ LẠNH
function initFridgeHeroSparks() {
  const hero = document.querySelector('.fridge-hero');
  if (!hero) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  function spawnSpark() {
    if (!document.body.contains(hero)) return;
    const spark = document.createElement('span');
    spark.className = 'spark';
    const size = Math.random() * 4 + 3;
    const left = Math.random() * 96 + 2;
    const duration = Math.random() * 3 + 4;
    const driftX = (Math.random() - 0.5) * 80;

    spark.style.width = size + 'px';
    spark.style.height = size + 'px';
    spark.style.left = left + '%';
    spark.style.setProperty('--x', driftX + 'px');
    spark.style.animationDuration = duration + 's';
    spark.style.opacity = (Math.random() * 0.45 + 0.35).toString();

    hero.appendChild(spark);
    setTimeout(function() {
      if (spark.parentNode) spark.remove();
    }, duration * 1000);
  }

  for (let i = 0; i < 5; i++) {
    setTimeout(spawnSpark, i * 400);
  }
  setInterval(spawnSpark, 1400);
}

// Khởi chạy mặc định ban đầu
document.addEventListener('DOMContentLoaded', function() {
  initFridgeHeroSparks();
  syncFridgeIngredientGroups();
  onFridgeSelectionChange();
});
fridgeCompactViewport.addEventListener?.('change', function() {
  syncFridgeIngredientGroups();
  renderCurrentFridgePage();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
