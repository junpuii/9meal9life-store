<?php
/**
 * @var array $danhMucs
 * @var array $sanPhams
 * @var array $danhGias
 * @var array $mealDatabase
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

<?php
  // LỜI CHÀO NGỮ CẢNH THỜI GIAN THỰC (CONTEXT-AWARE DAYTIME ENGINE)
  $tzVN = new DateTimeZone('Asia/Ho_Chi_Minh');
  $nowVN = new DateTime('now', $tzVN);
  $currentHourVN = (int)$nowVN->format('H');

  if ($currentHourVN >= 5 && $currentHourVN < 11) {
    $timeGreetingIcon = '🌅';
    $timeGreetingPhase = 'Bữa Sáng Tươi Mới';
    $timeGreetingDesc = 'Chào buổi sáng! Bữa sáng nhẹ nhàng nạp năng lượng 7 phút';
  } elseif ($currentHourVN >= 11 && $currentHourVN < 14) {
    $timeGreetingIcon = '☀️';
    $timeGreetingPhase = 'Bữa Trưa Cấp Tốc';
    $timeGreetingDesc = 'Trưa nay ăn gì nhanh gọn? Mâm cơm văn phòng cấp tốc 9 phút';
  } elseif ($currentHourVN >= 14 && $currentHourVN < 18) {
    $timeGreetingIcon = '🌤️';
    $timeGreetingPhase = 'Bữa Xế & Bếp Chiều';
    $timeGreetingDesc = 'Bữa xế thanh mát & Chuẩn bị mâm cơm chiều gia đình';
  } elseif ($currentHourVN >= 18 && $currentHourVN < 22) {
    $timeGreetingIcon = '🌙';
    $timeGreetingPhase = 'Bữa Tối Sum Vầy';
    $timeGreetingDesc = 'Bữa tối ấm cúng cùng gia đình — Đậm đà cơm Mẹ nấu & Lẩu nướng';
  } else {
    $timeGreetingIcon = '✨';
    $timeGreetingPhase = 'Đêm Muộn Thanh Đạm';
    $timeGreetingDesc = 'Đêm muộn thanh đạm — Bếp Trưởng 9MEAL luôn sẵn sàng phục vụ';
  }
?>

<main>
  <?php if (!empty($showWelcomeGift)): ?>
  <!-- QUÀ CHÀO MỪNG THÀNH VIÊN MỚI (?welcome=1 từ register.php) -->
  <div id="welcomeGiftBanner" style="background:linear-gradient(135deg,#2D0212 0%,#880737 100%);color:#FFFFFF;padding:14px 0;border-bottom:1px solid rgba(255,255,255,0.12)">
    <div class="container" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
      <div style="display:flex;align-items:center;gap:10px;font-size:14px;line-height:1.5">
        <span style="background:rgba(255,255,255,0.16);padding:4px 10px;border-radius:999px;font-weight:800;font-size:12px">QUÀ TẶNG THÀNH VIÊN MỚI</span>
        <span>Chào mừng bạn gia nhập <strong>9MEAL9LIFE</strong>! Tặng ngay mã <strong style="color:#FDE68A;letter-spacing:0.5px">9MEAL20K</strong> giảm 20.000đ cho đơn từ 100.000đ.</span>
      </div>
      <div style="display:flex;align-items:center;gap:8px">
        <button type="button" onclick="copyVoucherCode('9MEAL20K', this)" style="background:#FFFFFF;color:#880737;border:none;border-radius:999px;padding:7px 14px;font-size:12.5px;font-weight:800;cursor:pointer">
          Sao chép mã 9MEAL20K
        </button>
        <button type="button" onclick="document.getElementById('welcomeGiftBanner')?.remove()" aria-label="Đóng thông báo" style="background:rgba(255,255,255,0.14);color:#FFFFFF;border:none;border-radius:999px;width:30px;height:30px;cursor:pointer;font-weight:700">✕</button>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- 1. HERO SPATIAL BENTO 2026 -->
  <section class="hero-spatial-section reveal-on-scroll">
    <div class="container">
      <div class="hero-spatial-grid">
        
        <!-- KHỐI TRÁI: HERO STATEMENT & METRICS -->
        <div>
          <!-- LỜI CHÀO NGỮ CẢNH THEO GIỜ THỰC TẾ TRONG NGÀY -->
          <div class="hero-capsule-tag context-daytime-pill" id="heroContextDaytimePill" title="Gợi ý theo khung giờ thực tế">
            <span class="daytime-icon-badge" id="heroDaytimeIcon"><?= $timeGreetingIcon ?></span>
            <span class="daytime-phase-badge" id="heroDaytimePhase"><?= $timeGreetingPhase ?></span>
            <span class="daytime-sep" style="opacity:0.5;margin:0 4px">•</span>
            <span class="daytime-desc" id="heroDaytimeDesc"><?= $timeGreetingDesc ?></span>
          </div>
          
          <h1 class="hero-main-title">
            Thực Phẩm Tươi Sạch — <br>
            Nấu Mâm Cơm Hoàn Chỉnh <span class="text-highlight">Chỉ Trong 9 Phút.</span>
          </h1>

          <p class="hero-description">
            Giải pháp thực phẩm tươi sống thái sẵn, ướp kèm nước sốt độc quyền 9MEAL, đóng khay tiệt trùng. Giao lạnh chuyên nghiệp đến tận cửa đúng khung giờ bữa ăn.
          </p>

          <!-- Nút hành động CTA -->
          <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:28px">
            <a href="products.php" class="btn btn-primary motion-btn-spring" style="font-size:15px;padding:12px 28px">
              Khám Phá Cửa Hàng
            </a>
            <a href="fridge.php" class="btn btn-outline motion-btn-spring" style="font-size:15px;padding:12px 24px">
              Tủ Lạnh Thông Minh AI
            </a>
          </div>

          <!-- INTERACTIVE QUICK SEARCH CHIPS -->
          <div class="hero-search-chips">
            <span style="font-size:12.5px;font-weight:800;color:var(--text-muted);margin-right:4px">Gợi ý tìm nhanh:</span>
            <a href="products.php?search=bò" class="chip-pill" onclick="playAudioClick()">Thịt Bò Mỹ</a>
            <a href="products.php?cat=sot" class="chip-pill" onclick="playAudioClick()">Sốt Tomyum</a>
            <a href="products.php?search=Eat+Clean" class="chip-pill" onclick="playAudioClick()">Set Eat Clean</a>
            <a href="products.php?search=cá" class="chip-pill" onclick="playAudioClick()">Canh Cá Bớp</a>
          </div>

          <!-- 3 BENTO METRICS CHÂN THỰC -->
          <div class="hero-metrics-row">
            <div class="hero-metric-item">
              <div class="hero-metric-icon" style="width:36px;height:36px;border-radius:10px;background:rgba(227,11,92,0.1);color:#E30B5C;display:flex;align-items:center;justify-content:center;font-size:18px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
              </div>
              <div>
                <strong class="hero-metric-num"><?= (int)($homeStats['total'] ?? 161) ?> Món</strong>
                <span class="hero-metric-desc">Nguyên liệu tươi &amp; sốt chuẩn</span>
              </div>
            </div>
            <div class="hero-metric-item">
              <div class="hero-metric-icon" style="width:36px;height:36px;border-radius:10px;background:rgba(245,158,11,0.12);color:#D97706;display:flex;align-items:center;justify-content:center;font-size:18px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              </div>
              <div>
                <strong class="hero-metric-num">9-12 Phút</strong>
                <span class="hero-metric-desc">Nấu chín trên bếp nhà</span>
              </div>
            </div>
            <div class="hero-metric-item">
              <div class="hero-metric-icon" style="width:36px;height:36px;border-radius:10px;background:rgba(11,227,146,0.14);color:#067A4E;display:flex;align-items:center;justify-content:center;font-size:18px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="m4.93 4.93 14.14 14.14"/><path d="M2 12h20"/><path d="m19.07 4.93-14.14 14.14"/></svg>
              </div>
              <div>
                <strong class="hero-metric-num">4°C Đá Gel</strong>
                <span class="hero-metric-desc">Bảo quản lạnh khép kín</span>
              </div>
            </div>
          </div>
        </div>

        <!-- KHỐI PHẢI: INTERACTIVE 3D BENTO SHOWCASE (LAYERED 2.5D MICRO-PARALLAX) -->
        <div class="hero-3d-showcase micro-parallax-container">
          <div class="parallax-layer-back" style="position:absolute;inset:-15px;background:radial-gradient(circle at 50% 50%, rgba(227,11,92,0.18) 0%, transparent 72%);border-radius:50%;pointer-events:none;z-index:0"></div>
          <img src="<?= e(productImage('images/hero_vietnamese_meal.webp')) ?>" alt="Mâm Cơm Ba Chỉ Kho Tiêu &amp; Canh Chua Cá Bớp 9MEAL9LIFE" class="hero-showcase-img parallax-layer-mid" style="position:relative;z-index:1" onerror="this.onerror=null;this.src='images/thumbs/baroi_khotieu.webp';">
          
          <!-- Floating Glass Badge 1: Thời gian nấu (Tầng Nổi Fore) -->
          <div class="floating-glass-badge badge-top-right parallax-layer-fore" style="position: absolute; top: 20px; right: 20px; left: auto; bottom: auto; z-index: 10;">
            9 Phút Nấu Ngay
          </div>

          <!-- Floating Glass Badge 2: Tỷ lệ vàng Macro (Tầng Nổi Fore) -->
          <div class="floating-glass-badge badge-bottom-left parallax-layer-fore" style="position: absolute; bottom: 20px; left: 20px; right: 20px; top: auto; z-index: 10;">
            <div>
              <div style="font-size:11.5px;color:#880737;font-weight:800;text-transform:uppercase">Mâm Cơm Đang Bán Chạy</div>
              <div style="font-size:14.5px;font-weight:900;color:#0F172A">Ba Chỉ Kho Tiêu &amp; Canh Chua Cá Bớp</div>
            </div>
            <div style="font-size:14px;font-weight:900;color:var(--accent)">
              480 Kcal • Chuẩn Macro
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- 2. VIRTUAL KITCHEN COCKPIT (TRỢ LÝ BẾP TRƯỞNG AI STUDIO) -->
  <section class="cockpit-section" id="ai-cockpit">
    <div class="container">
      <div class="cockpit-container border-beam-box">
        <div class="border-beam-runner" aria-hidden="true"></div>
        
        <div class="cockpit-header">
          <div class="cockpit-tag">
            VIRTUAL KITCHEN COCKPIT
          </div>
          <h2 class="cockpit-title">
            Trợ Lý Bếp Trưởng Thiết Kế Mâm Cơm <span style="white-space:nowrap">1-Chạm</span>
          </h2>
          <p class="cockpit-subtitle">
            Chọn số lượng người ăn và phong cách ẩm thực, Bếp Trưởng AI sẽ tự động kết hợp 3-4 món đồng điệu và cho phép thêm trọn bộ vào giỏ hàng chỉ trong 1 cú click.
          </p>
        </div>

        <!-- BỘ ĐIỀU KHIỂN KHẨU PHẦN & GU ẨM THỰC (BENTO 2X2 RESPONSIVE) -->
        <div class="cockpit-controls">
          <div>
            <label style="display:block;font-size:12.5px;font-weight:800;text-transform:uppercase;color:#F7B6CE;margin-bottom:8px;text-align:center">
              1. Chọn Khẩu Phần Bữa Ăn:
            </label>
            <div class="segmented-group">
              <button type="button" class="segmented-btn active" onclick="setPortion(1, this)">
                <span class="seg-title">1 Người Ăn</span>
                <span class="seg-sub">(x1.0)</span>
              </button>
              <button type="button" class="segmented-btn" onclick="setPortion(2, this)">
                <span class="seg-title">2 Người Ăn</span>
                <span class="seg-sub">(x1.8)</span>
              </button>
              <button type="button" class="segmented-btn" onclick="setPortion(4, this)">
                <span class="seg-title">Gia Đình 4 Người</span>
                <span class="seg-sub">(x2.8)</span>
              </button>
              <button type="button" class="segmented-btn" onclick="setPortion(6, this)">
                <span class="seg-title">Đại Gia Đình 6 Người</span>
                <span class="seg-sub">(x4.0)</span>
              </button>
            </div>
          </div>

          <div>
            <label style="display:block;font-size:12.5px;font-weight:800;text-transform:uppercase;color:#F7B6CE;margin-bottom:8px;text-align:center">
              2. Chọn Gu Ẩm Thực Hôm Nay:
            </label>
            <div class="segmented-group">
              <button type="button" class="segmented-btn active" onclick="setVibe('mom', this)">
                <span class="seg-title">Đậm Đà Cơm Mẹ</span>
              </button>
              <button type="button" class="segmented-btn" onclick="setVibe('healthy', this)">
                <span class="seg-title">Eat Clean Dáng Chuẩn</span>
              </button>
              <button type="button" class="segmented-btn" onclick="setVibe('hotpot', this)">
                <span class="seg-title">Lẩu Nướng Cuối Tuần</span>
              </button>
              <button type="button" class="segmented-btn" onclick="setVibe('express', this)">
                <span class="seg-title">Cấp Tốc Bận Rộn</span>
                <span class="seg-sub">(7 Phút)</span>
              </button>
            </div>
          </div>
        </div>

        <!-- KHAY MÂM CƠM TRỰC QUAN (4 MÓN ĐỒNG BỘ) -->
        <div class="interactive-tray" id="traySlotsContainer">
          <!-- Render động bằng Javascript -->
        </div>

        <!-- THANH CHỐT ĐƠN 1-CHẠM (ACTION STATION) -->
        <div class="cockpit-action-station">
          <div class="station-stats">
            <div class="station-stat-item">
              <span class="station-stat-label">Thời Gian Nấu</span>
              <span class="station-stat-val" id="trayTimeVal">9-12 Phút</span>
            </div>
            <div class="station-stat-item">
              <span class="station-stat-label">Tổng Năng Lượng</span>
              <span class="station-stat-val" id="trayCaloVal">580 Kcal</span>
            </div>
            <div class="station-stat-item">
              <span class="station-stat-label">Trọn Gói Mâm Cơm</span>
              <span class="station-stat-val" id="trayPriceVal" style="color:#F59E0B">175.000đ</span>
            </div>
          </div>

          <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center">
            <button type="button" class="btn btn-outline" onclick="randomizeMealKit()" style="background:rgba(255,255,255,0.12) !important;border:1px solid rgba(255,255,255,0.2) !important;color:#fff !important;border-radius:12px !important;font-weight:600 !important;display:inline-flex;align-items:center;gap:6px">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" id="iconRefreshMeal"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
              <span>Đổi Món</span>
            </button>
            <button type="button" class="btn btn-accent motion-btn-spring" id="btnBatchAddCockpit" onclick="addCurrentTrayToCart(this)" style="font-size:15px;padding:12px 28px;background:#F59E0B !important;color:#0F172A !important;font-weight:800 !important;border-radius:12px !important;box-shadow:0 4px 14px rgba(245,158,11,0.35) !important">
              Thêm Trọn Bộ Mâm Cơm
            </button>
          </div>
        </div>

      </div>
    </div>
  </section>

  
    <!-- ========================================================================= -->
  <!-- 2. QUY TRÌNH 3 BƯỚC NẤU 9 PHÚT (BENTO GRID 3 CỘT SIÊU NHẸ, KHÔNG KHỰNG)  -->
  <!-- ========================================================================= -->
  <section class="process-bento-section" id="process-steps-section">
    <div class="container">
      <div style="text-align:center;max-width:720px;margin:0 auto 40px">
        <div class="hero-capsule-tag" style="margin-bottom:12px;background:rgba(227,11,92,0.08);color:#880737;border-color:rgba(227,11,92,0.2)">
          TIÊU CHUẨN NẤU NHANH 2026
        </div>
        <h2 style="font-size:28px;font-weight:900;color:var(--text-title);margin-bottom:10px;line-height:1.25">
          Quy Trình 3 Bước · Nấu Mâm Cơm Hoàn Chỉnh Trong 9 Phút
        </h2>
        <p style="font-size:14.5px;color:var(--text-muted);line-height:1.5">
          Giải phóng 90 phút đi chợ và sơ chế mỗi ngày với khay nguyên liệu định lượng chuẩn bếp trưởng.
        </p>
      </div>

      <div class="process-3col-grid">
        <!-- BƯỚC 1 -->
        <div class="process-step-card">
          <div class="step-watermark">01</div>
          <div class="step-badge-pill" style="background:rgba(14,165,233,0.1);color:#0284C7;border-color:rgba(14,165,233,0.25)">
            BƯỚC 1 · 0 PHÚT CHUẨN BỊ
          </div>
          <div class="step-card-img-wrap">
            <img src="<?= e(productImage('images/step1_prepped_mealkit.webp')) ?>" alt="Khay nguyên liệu sơ chế sẵn 9MEAL9LIFE" loading="lazy">
          </div>
          <h3 class="step-card-title">Sơ Chế &amp; Đóng Khay Sẵn</h3>
          <p class="step-card-desc">
            Thịt cá lọc sạch xương, thái miếng vừa ăn. Rau củ được làm sạch, đóng khay gọn gàng, mở nắp là nấu ngay.
          </p>
          <div class="step-card-tags">
            <span class="step-tag">✓ Sơ chế sẵn</span>
            <span class="step-tag">✓ Khay Bio-PET</span>
          </div>
        </div>

        <!-- BƯỚC 2 -->
        <div class="process-step-card highlight">
          <div class="step-watermark">02</div>
          <div class="step-badge-pill" style="background:rgba(245,158,11,0.1);color:#D97706;border-color:rgba(245,158,11,0.25)">
            BƯỚC 2 · 6 PHÚT BẬT BẾP
          </div>
          <div class="step-card-img-wrap">
            <img src="<?= e(productImage('images/step2_wok_sauce_cooking.webp')) ?>" alt="Rưới sốt ướp độc quyền 9MEAL lên chảo nóng" loading="lazy">
          </div>
          <h3 class="step-card-title">Sốt Độc Quyền &amp; Đảo Lửa Lớn</h3>
          <p class="step-card-desc">
            Xé gói sốt công thức bếp trưởng đảo đều trên chảo lửa lớn 6 phút. Gia vị ngấm sâu, dậy mùi thơm ngào ngạt khắp gian bếp.
          </p>
          <div class="step-card-tags">
            <span class="step-tag">✓ Chuẩn Vị Bếp Trưởng</span>
            <span class="step-tag">✓ 0 Phẩm Màu</span>
          </div>
        </div>

        <!-- BƯỚC 3 -->
        <div class="process-step-card">
          <div class="step-watermark">03</div>
          <div class="step-badge-pill" style="background:rgba(16,185,129,0.1);color:#059669;border-color:rgba(16,185,129,0.25)">
            BƯỚC 3 · 3 PHÚT LÊN MÂM
          </div>
          <div class="step-card-img-wrap">
            <img src="<?= e(productImage('images/step3_vietnamese_3dish_feast.webp')) ?>" alt="Mâm cơm gia đình Việt 3 món hoàn chỉnh" loading="lazy">
          </div>
          <h3 class="step-card-title">Lên Mâm Nóng &amp; Thưởng Thức</h3>
          <p class="step-card-desc">
            Bày ra đĩa với đủ món mặn đậm đà, món xào xanh giòn và bát canh thanh mát. Bữa cơm gia đình ấm cúng tròn vị mà không tốn công dọn rửa.
          </p>
          <div class="step-card-tags">
            <span class="step-tag">✓ Đủ 3 Món Việt</span>
            <span class="step-tag">✓ < 600 Kcal</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. BENTO 3 KHỐI DANH MỤC TRỌNG TÂM -->
  <section style="padding:48px 0 32px">
    <div class="container">
      <div style="text-align:center;max-width:680px;margin:0 auto 36px">
        <h2 style="font-size:28px;font-weight:900;color:var(--text-title);margin-bottom:8px">
          Khám Phá Danh Mục Nổi Bật
        </h2>
        <p style="font-size:14.5px;color:var(--text-muted)">
          Từ mâm cơm thuần Việt, set ăn kiêng kiểm soát Calo đến các loại sốt ướp công thức độc quyền.
        </p>
      </div>

      <div class="bento-grid-3">
        <!-- Khối 1: Mâm Cơm Gia Đình -->
        <div class="bento-card" style="display:flex;flex-direction:column;justify-content:space-between">
          <div>
            <div style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;background:rgba(227,11,92,0.08);color:#880737;border-radius:9999px;font-size:12px;font-weight:800;margin-bottom:14px">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
              <span><?= (int)($homeStats['sets'] ?? 61) ?> Set Mâm Cơm</span>
            </div>
            <h3 style="font-size:20px;font-weight:900;color:var(--text-title);margin-bottom:8px">
              Mâm Cơm Gia Đình Chuẩn Vị
            </h3>
            <p style="font-size:13.5px;color:var(--text-muted);margin-bottom:20px">
              Thịt cá đã sơ chế rút xương, rau củ nhặt sẵn kèm gói sốt ướp kho, nấu canh đậm đà đúng khẩu vị mẹ nấu.
            </p>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid #F1F5F9;padding-top:16px">
            <span style="font-weight:800;color:var(--primary-dark)">Từ <?= formatMoney($homeStats['minSetPrice'] ?? 62000) ?></span>
            <button type="button" class="btn btn-sm btn-primary motion-btn-spring" onclick="openBentoCategoryModal('mam-com')">Khám Phá ➔</button>
          </div>
        </div>

        <!-- Khối 2: Set Healthy Eat Clean -->
        <div class="bento-card" style="display:flex;flex-direction:column;justify-content:space-between">
          <div>
            <div style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;background:#EFF6FF;color:#1D4ED8;border-radius:9999px;font-size:12px;font-weight:800;margin-bottom:14px">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
              <span>Tỷ Lệ Vàng Macro</span>
            </div>
            <h3 style="font-size:20px;font-weight:900;color:var(--text-title);margin-bottom:8px">
              Thực Đơn Healthy &amp; Eat Clean
            </h3>
            <p style="font-size:13.5px;color:var(--text-muted);margin-bottom:20px">
              Ức gà phi lê, cá hồi bơ tỏi, rau củ hữu cơ, khoai lang mật. Định lượng calo rõ ràng giúp giữ dáng lành mạnh.
            </p>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid #F1F5F9;padding-top:16px">
            <span style="font-weight:800;color:var(--primary-dark)">Từ <?= formatMoney($homeStats['minHealthyPrice'] ?? 62000) ?></span>
            <button type="button" class="btn btn-sm btn-primary motion-btn-spring" onclick="openBentoCategoryModal('healthy')">Khám Phá ➔</button>
          </div>
        </div>

        <!-- Khối 3: Sốt & Nước Cốt Độc Quyền -->
        <div class="bento-card" style="display:flex;flex-direction:column;justify-content:space-between">
          <div>
            <div style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;background:#FFF7ED;color:#C2410C;border-radius:9999px;font-size:12px;font-weight:800;margin-bottom:14px">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              <span><?= (int)($homeStats['sauces'] ?? 14) ?> Loại Sốt · 9 Phút</span>
            </div>
            <h3 style="font-size:20px;font-weight:900;color:var(--text-title);margin-bottom:8px">
              Sốt Ướp &amp; Nước Cốt Lẩu 9MEAL
            </h3>
            <p style="font-size:13.5px;color:var(--text-muted);margin-bottom:20px">
              Sốt tiêu đen, sốt kho tiêu, sốt xào chua ngọt, cốt lẩu Tomyum pha sẵn. Đảo trên chảo 3 phút là thơm lừng.
            </p>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid #F1F5F9;padding-top:16px">
            <span style="font-weight:800;color:var(--accent)">Từ <?= formatMoney($homeStats['minSaucePrice'] ?? 14000) ?></span>
            <button type="button" class="btn btn-sm btn-accent motion-btn-spring" onclick="openBentoCategoryModal('sot')">Khám Phá Sốt ➔</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. VOUCHER STRIP (BẤM COPY TỨC THÌ) -->
  <section style="padding:20px 0 32px">
    <div class="container">
      <div style="background:linear-gradient(135deg, #FFF7ED 0%, #FEF3C7 100%);border:1px solid #FDE68A;border-radius:var(--radius-lg);padding:24px 28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:18px">
        <div style="display:flex;align-items:center;gap:14px">
          <div style="width:42px;height:42px;border-radius:12px;background:#F59E0B;display:flex;align-items:center;justify-content:center;color:#FFFFFF;flex-shrink:0;box-shadow:0 4px 10px rgba(245,158,11,0.25)">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
          </div>
          <div>
            <strong style="font-size:16px;color:#92400E;display:block">Ưu Đãi Đặc Quyền Hôm Nay Cho Khách Mới</strong>
            <span style="font-size:13.5px;color:#B45309">Nhập mã giảm giá khi thanh toán để được trừ trực tiếp</span>
          </div>
        </div>
        
        <div style="display:flex;gap:10px;flex-wrap:wrap">
          <button type="button" class="btn btn-sm" onclick="copyVoucherCode('9MEALNEW', this)" style="background:#FFFFFF;border:1px dashed #F59E0B;color:#B45309;font-weight:800;border-radius:var(--radius-pill);display:inline-flex;align-items:center;gap:6px">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/><line x1="8.12" y1="8.12" x2="12" y2="12"/></svg>
            <span>9MEALNEW (Giảm 20% từ 100k)</span>
          </button>
          <button type="button" class="btn btn-sm" onclick="copyVoucherCode('9MEAL20K', this)" style="background:#FFFFFF;border:1px dashed #F59E0B;color:#B45309;font-weight:800;border-radius:var(--radius-pill);display:inline-flex;align-items:center;gap:6px">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/><line x1="8.12" y1="8.12" x2="12" y2="12"/></svg>
            <span>9MEAL20K (Giảm 20k từ 100k)</span>
          </button>
          <button type="button" class="btn btn-sm" onclick="copyVoucherCode('FREESHIP', this)" style="background:#FFFFFF;border:1px dashed #F59E0B;color:#B45309;font-weight:800;border-radius:var(--radius-pill);display:inline-flex;align-items:center;gap:6px">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="13" x="1" y="3" rx="2"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            <span>FREESHIP (Giảm 25k từ 80k)</span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. DANH SÁCH MÓN BÁN CHẠY NHẤT -->
  <section style="padding:32px 0 60px">
    <div class="container">
      <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:14px">
        <div>
          <h2 style="font-size:28px;font-weight:900;color:var(--text-title);margin-bottom:6px">
            Thực Đơn Đang Được Đặt Nhiều Nhất
          </h2>
          <p style="font-size:14px;color:var(--text-muted)">
            Các set mâm cơm và nguyên liệu tươi sạch được khách hàng tin chọn mỗi ngày.
          </p>
        </div>
        <a href="products.php" class="btn btn-outline btn-sm motion-btn-spring">Xem Toàn Bộ Món Ăn ➔</a>
      </div>

      <div class="products-grid" id="homeFeaturedGrid">
        <?php foreach ($sanPhams as $sp): ?>
          <?php 
            $isFav = isWishlisted($sp['MaSP']); 
            $spMaDM = (int)($sp['MaDM'] ?? 0);
            $spLoai = (string)($sp['LoaiSP'] ?? '');
            $isGiaVi = ($spMaDM === 8 || $spLoai === 'gia_vi')
                       || ($spLoai !== 'set_mon' && $spMaDM !== 1 && $spMaDM !== 7 && (int)($sp['ThoiGianNau'] ?? 0) <= 1);
          ?>
          <div class="product-bento-card" onclick="if(!event.target.closest('button, a') && !event.ctrlKey && !event.metaKey && !event.shiftKey) window.location.href='details.php?id=<?= urlencode($sp['MaSP']) ?>'" style="cursor:pointer">
            <div class="product-thumb-wrap">
              <a href="details.php?id=<?= urlencode($sp['MaSP']) ?>" style="display:block;width:100%;height:100%">
                <img src="<?= e(productImage($sp['HinhAnh'])) ?>" alt="<?= e($sp['TenSP']) ?>" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='<?= e(productImage('images/baroi_khotieu.jpg')) ?>';">
              </a>
              <span class="product-frosted-badge"><?= e($sp['TenDM']) ?></span>
              <button type="button" class="btn-wishlist-toggle <?= $isFav ? 'active' : '' ?>" onclick="event.stopPropagation(); toggleWishlist('<?= e($sp['MaSP']) ?>', this)" title="Lưu yêu thích" aria-label="Yêu thích" style="position:absolute;top:10px;right:10px;z-index:2;background:rgba(255,255,255,0.92);backdrop-filter:blur(8px);width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:none;box-shadow:0 2px 8px rgba(0,0,0,0.08);cursor:pointer">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="<?= $isFav ? '#E30B5C' : 'none' ?>" stroke="<?= $isFav ? '#E30B5C' : '#64748B' ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
              </button>
            </div>

            <div class="product-body-content">
              <a href="details.php?id=<?= urlencode($sp['MaSP']) ?>" class="product-title" title="<?= e($sp['TenSP']) ?>">
                <?= e($sp['TenSP']) ?>
              </a>

              <div class="product-pills-row">
                <span class="nutrition-pill" style="color:var(--c-green-on-white);background:rgba(11,227,146,0.12);font-weight:700"><?= $sp['Calo'] ?: 450 ?> Kcal</span>
                <?php if (!$isGiaVi && !empty($sp['ThoiGianNau']) && $sp['ThoiGianNau'] > 1): ?>
                  <span class="nutrition-pill" style="display:inline-flex;align-items:center;gap:4px">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span><?= (int)$sp['ThoiGianNau'] ?> Phút</span>
                  </span>
                <?php endif; ?>
              </div>

              <div class="product-footer-row" style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:nowrap">
                <span class="product-price-val"><?= formatMoney($sp['GiaBan']) ?></span>
                <button type="button" class="btn-quick-add motion-btn-spring" onclick="event.stopPropagation(); quickAddToCart(<?= e(json_encode((string)$sp['MaSP'], JSON_UNESCAPED_UNICODE)) ?>, <?= e(json_encode((string)$sp['TenSP'], JSON_UNESCAPED_UNICODE)) ?>, this)" style="position:relative;z-index:2;flex-shrink:0" title="Thêm vào giỏ">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <span>Thêm</span>
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  
    <!-- ========================================================================= -->
  <!-- 4. SHOWCASE 7 NGÀY ĐỔI VỊ (NATIVE SMOOTH SWIPER · CÓ NÚT NEXT/PREV)        -->
  <!-- ========================================================================= -->
  <section class="weekly-fluid-section" id="weekly-fluid-showcase">
    <div class="container" style="margin-bottom:24px">
      <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:16px">
        <div>
          <div class="hero-capsule-tag" style="margin-bottom:8px;background:rgba(227,11,92,0.08);color:#880737;border-color:rgba(227,11,92,0.2)">
            THỰC ĐƠN TUẦN LUÂN CHUYỂN
          </div>
          <h2 style="font-size:28px;font-weight:900;color:var(--text-title);margin:0;line-height:1.25">
            Showcase 7 Ngày Đổi Vị · Không Lo Hôm Nay Ăn Gì
          </h2>
        </div>
        
        <!-- NÚT ĐIỀU HƯỚNG PREV / NEXT SANG TRỌNG -->
        <div class="carousel-nav-btns" style="display:flex;align-items:center;gap:10px">
          <button type="button" class="btn-carousel-ctrl" onclick="scrollWeeklyTrack(-360)" aria-label="Xem món trước">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
          </button>
          <button type="button" class="btn-carousel-ctrl" onclick="scrollWeeklyTrack(360)" aria-label="Xem món tiếp theo">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          </button>
        </div>
      </div>
    </div>

    <div class="weekly-fluid-track" id="weeklyFluidTrack">
      <!-- THỨ 2 -->
      <div class="weekly-fluid-card">
        <div class="weekly-badge-day">THỨ HAI · NĂNG LƯỢNG</div>
        <img src="<?= e(productImage('images/set_gaubo_xaocantoi_real.jpg')) ?>" alt="Thứ Hai" class="weekly-card-img" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='<?= e(productImage('images/bo_my.jpg')) ?>'">
        <div class="weekly-card-body">
          <div class="weekly-card-name">Bò Mỹ Xào Cần Tỏi &amp; Canh Ngao</div>
          <p class="weekly-card-desc">Bò Mỹ cuộn nấm · Cần tây tỏi phi · Canh ngao chua thanh mát · Trứng hấp</p>
          <div class="weekly-card-bottom">
            <div>
              <span style="font-size:12px;color:var(--text-muted);display:block">580 Kcal</span>
              <strong style="font-size:16px;color:#880737">89.000đ</strong>
            </div>
            <button type="button" class="btn btn-sm btn-primary motion-btn-spring" onclick="orderWeeklyMeal(this, 'Thứ Hai', 'Bò Mỹ Xào Cần Tỏi &amp; Canh Ngao', 89000, '<?= e(productImage('images/set_gaubo_xaocantoi_real.jpg')) ?>')">Đặt Mâm ➔</button>
          </div>
        </div>
      </div>

      <!-- THỨ 3 -->
      <div class="weekly-fluid-card">
        <div class="weekly-badge-day" style="background:#FFF7ED;color:#C2410C">THỨ BA · THUẦN VIỆT</div>
        <img src="<?= e(productImage('images/baroi_khotieu.jpg')) ?>" alt="Thứ Ba" class="weekly-card-img" loading="lazy" decoding="async">
        <div class="weekly-card-body">
          <div class="weekly-card-name">Ba Rọi Kho Tiêu &amp; Rau Củ Luộc</div>
          <p class="weekly-card-desc">Ba chỉ heo giòn bì kho kẹo · Canh bí đao tôm tươi · Rau củ kho quẹt</p>
          <div class="weekly-card-bottom">
            <div>
              <span style="font-size:12px;color:var(--text-muted);display:block">620 Kcal</span>
              <strong style="font-size:16px;color:#880737">79.000đ</strong>
            </div>
            <button type="button" class="btn btn-sm btn-primary motion-btn-spring" onclick="orderWeeklyMeal(this, 'Thứ Ba', 'Ba Rọi Kho Tiêu &amp; Rau Củ Luộc', 79000, '<?= e(productImage('images/baroi_khotieu.jpg')) ?>')">Đặt Mâm ➔</button>
          </div>
        </div>
      </div>

      <!-- THỨ 4 -->
      <div class="weekly-fluid-card">
        <div class="weekly-badge-day" style="background:#EFF6FF;color:#1D4ED8">THỨ TƯ · EAT CLEAN</div>
        <img src="<?= e(productImage('images/set_cahoi_botonam_perfect.jpg')) ?>" alt="Thứ Tư" class="weekly-card-img" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='<?= e(productImage('images/ca_hoi.jpg')) ?>'">
        <div class="weekly-card-body">
          <div class="weekly-card-name">Cá Hồi Áp Chảo &amp; Salad Ức Gà</div>
          <p class="weekly-card-desc">Cá hồi Nauy bơ tỏi · Salad mè rang · Canh rong biển đậu hũ</p>
          <div class="weekly-card-bottom">
            <div>
              <span style="font-size:12px;color:var(--text-muted);display:block">480 Kcal</span>
              <strong style="font-size:16px;color:#880737">119.000đ</strong>
            </div>
            <button type="button" class="btn btn-sm btn-primary motion-btn-spring" onclick="orderWeeklyMeal(this, 'Thứ Tư', 'Cá Hồi Áp Chảo &amp; Salad Ức Gà', 119000, '<?= e(productImage('images/set_cahoi_botonam_perfect.jpg')) ?>')">Đặt Mâm ➔</button>
          </div>
        </div>
      </div>

      <!-- THỨ 5 -->
      <div class="weekly-fluid-card">
        <div class="weekly-badge-day" style="background:#FEF3C7;color:#B45309">THỨ NĂM · BÙ ĐẮP SỨC</div>
        <img src="<?= e(productImage('images/suon_xaochuangot.jpg')) ?>" alt="Thứ Năm" class="weekly-card-img" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='<?= e(productImage('images/baroi_khotieu.jpg')) ?>'">
        <div class="weekly-card-body">
          <div class="weekly-card-name">Sườn Non Xào Chua Ngọt &amp; Canh Cải</div>
          <p class="weekly-card-desc">Sườn sụn sốt dứa chua ngọt · Canh cải thịt băm · Đậu hũ chiên giòn</p>
          <div class="weekly-card-bottom">
            <div>
              <span style="font-size:12px;color:var(--text-muted);display:block">610 Kcal</span>
              <strong style="font-size:16px;color:#880737">85.000đ</strong>
            </div>
            <button type="button" class="btn btn-sm btn-primary motion-btn-spring" onclick="orderWeeklyMeal(this, 'Thứ Năm', 'Sườn Non Xào Chua Ngọt &amp; Canh Cải', 85000, '<?= e(productImage('images/suon_xaochuangot.jpg')) ?>')">Đặt Mâm ➔</button>
          </div>
        </div>
      </div>

      <!-- THỨ 6 -->
      <div class="weekly-fluid-card">
        <div class="weekly-badge-day" style="background:#ECFDF5;color:#059669">THỨ SÁU · HẢI SẢN TƯƠI</div>
        <img src="<?= e(productImage('images/tomrim_manngot.jpg')) ?>" alt="Thứ Sáu" class="weekly-card-img" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='<?= e(productImage('images/ca_hoi.jpg')) ?>'">
        <div class="weekly-card-body">
          <div class="weekly-card-name">Tôm Sú Rim &amp; Canh Cua Mồng Tơi</div>
          <p class="weekly-card-desc">Tôm sú bóc nõn rim mắm cốt · Canh cua mướp hương · Kèm cà pháo giòn</p>
          <div class="weekly-card-bottom">
            <div>
              <span style="font-size:12px;color:var(--text-muted);display:block">540 Kcal</span>
              <strong style="font-size:16px;color:#880737">95.000đ</strong>
            </div>
            <button type="button" class="btn btn-sm btn-primary motion-btn-spring" onclick="orderWeeklyMeal(this, 'Thứ Sáu', 'Tôm Sú Rim &amp; Canh Cua Mồng Tơi', 95000, '<?= e(productImage('images/tomrim_manngot.jpg')) ?>')">Đặt Mâm ➔</button>
          </div>
        </div>
      </div>

      <!-- THỨ 7 -->
      <div class="weekly-fluid-card">
        <div class="weekly-badge-day" style="background:#FDF2F8;color:#BE185D">THỨ BẢY · TIỆC NHẸ</div>
        <img src="<?= e(productImage('images/9m_ln_lauthai.jpg')) ?>" alt="Thứ Bảy" class="weekly-card-img" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='<?= e(productImage('images/bo_my.jpg')) ?>'">
        <div class="weekly-card-body">
          <div class="weekly-card-name">Set Lẩu Bò Mỹ Tomyum Mini 2 Người</div>
          <p class="weekly-card-desc">Ba chỉ bò Mỹ thái mỏng · Nấm tươi · Rau muống sơ chế · Cốt lẩu chua cay</p>
          <div class="weekly-card-bottom">
            <div>
              <span style="font-size:12px;color:var(--text-muted);display:block">590 Kcal</span>
              <strong style="font-size:16px;color:#880737">129.000đ</strong>
            </div>
            <button type="button" class="btn btn-sm btn-primary motion-btn-spring" onclick="orderWeeklyMeal(this, 'Thứ Bảy', 'Set Lẩu Bò Mỹ Tomyum Mini 2 Người', 129000, '<?= e(productImage('images/9m_ln_lauthai.jpg')) ?>')">Đặt Mâm ➔</button>
          </div>
        </div>
      </div>

      <!-- CHỦ NHẬT -->
      <div class="weekly-fluid-card">
        <div class="weekly-badge-day" style="background:#EDE9FE;color:#6D28D9">CHỦ NHẬT · SUM VẦY</div>
        <img src="<?= e(productImage('images/set_gata_lachanh_real.jpg')) ?>" alt="Chủ Nhật" class="weekly-card-img" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='<?= e(productImage('images/ga_ta.jpg')) ?>'">
        <div class="weekly-card-body">
          <div class="weekly-card-name">Gà Hấp Lá Chanh &amp; Canh Bóng</div>
          <p class="weekly-card-desc">Gà thả vườn chặt miếng hấp lá chanh · Canh bóng thập cẩm · Nộm ngó sen</p>
          <div class="weekly-card-bottom">
            <div>
              <span style="font-size:12px;color:var(--text-muted);display:block">720 Kcal</span>
              <strong style="font-size:16px;color:#880737">149.000đ</strong>
            </div>
            <button type="button" class="btn btn-sm btn-primary motion-btn-spring" onclick="orderWeeklyMeal(this, 'Chủ Nhật', 'Gà Hấp Lá Chanh &amp; Canh Bóng', 149000, '<?= e(productImage('images/set_gata_lachanh_real.jpg')) ?>')">Đặt Mâm ➔</button>
          </div>
        </div>
      </div>
    </div>
  </section>

    <!-- ========================================================================= -->
  <!-- 5. TUYÊN NGÔN THƯƠNG HIỆU                                      -->
  <!-- ========================================================================= -->
  <section class="brand-statement-section" id="brand-statement-section">
    <div class="container">
      <div class="statement-card">
        <div class="statement-capsule">CAM KẾT TỪ 9MEAL9LIFE</div>
        <blockquote class="statement-quote">
          &ldquo;Bữa cơm nhà không bao giờ nên là gánh nặng sau một ngày dài mệt mỏi. Chúng tôi trao tận tay bạn giải pháp nấu nhanh 9 phút với nguyên liệu được sơ chế sẵn mà vẫn vẹn nguyên vị ấm áp của tình thân.&rdquo;
        </blockquote>
        
        <div class="statement-metrics-grid">
          <div class="statement-metric-box">
            <span class="metric-num">100%</span>
            <span class="metric-lbl">Nguyên liệu được sơ chế sẵn</span>
          </div>
          <div class="statement-metric-box">
            <span class="metric-num">9 Phút</span>
            <span class="metric-lbl">Bật bếp hoàn thành mâm cơm</span>
          </div>
          <div class="statement-metric-box">
            <span class="metric-num">2 Khung Giờ</span>
            <span class="metric-lbl">Giao lạnh chuyên nghiệp tận cửa</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. ĐÁNH GIÁ THỰC TẾ TỪ KHÁCH HÀNG -->
  <section style="padding:40px 0 60px;background:var(--bg-subtle)">
    <div class="container">
      <div style="text-align:center;max-width:680px;margin:0 auto 36px">
        <h2 style="font-size:26px;font-weight:900;color:var(--text-title);margin-bottom:8px">
          Khách Hàng Nói Gì Về 9MEAL9LIFE?
        </h2>
        <p style="font-size:14px;color:var(--text-muted)">
          Hơn 5.000 bữa cơm gia đình được nấu ngon đúng vị và tiết kiệm hàng giờ đứng bếp.
        </p>
      </div>

      <div class="bento-grid-3">
        <?php if (!empty($danhGias)): ?>
          <?php foreach ($danhGias as $dg): ?>
            <div class="bento-card">
              <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <div style="color:#F59E0B;font-size:16px">
                  <?= str_repeat('⭐', (int)$dg['SoSao']) ?>
                </div>
                <small style="color:var(--text-muted);font-size:12px"><?= date('d/m/Y', strtotime($dg['NgayDanhGia'])) ?></small>
              </div>
              <p style="font-size:14px;color:var(--text-body);font-style:italic;line-height:1.6;margin-bottom:14px">
                "<?= e($dg['BinhLuan']) ?>"
              </p>
              <div style="border-top:1px solid #F1F5F9;padding-top:10px;font-size:12.5px;color:var(--text-muted);display:flex;flex-direction:column;gap:2px">
                <div>Khách hàng: <strong style="color:#0F172A"><?= e($dg['TenNguoiDanhGia'] ?: 'Khách hàng 9MEAL9LIFE') ?></strong></div>
                <div>Món ăn: <strong style="color:var(--primary-dark)"><?= e($dg['TenSP']) ?></strong></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="bento-card">
            <div style="color:#F59E0B;font-size:16px;margin-bottom:10px">⭐⭐⭐⭐⭐</div>
            <p style="font-size:14px;color:var(--text-body);font-style:italic;line-height:1.6;margin-bottom:14px">
              "Gói sốt kho tiêu của 9MEAL quá đỉnh, thịt ba chỉ tươi rói thái dày vừa phải. Nấu đúng 9 phút là thơm nức cả nhà!"
            </p>
            <div style="border-top:1px solid #F1F5F9;padding-top:10px;font-size:12.5px;color:var(--text-muted)">
              Khách hàng: <strong>Chị Mai Hương (Cầu Giấy)</strong>
            </div>
          </div>
          <div class="bento-card">
            <div style="color:#F59E0B;font-size:16px;margin-bottom:10px">⭐⭐⭐⭐⭐</div>
            <p style="font-size:14px;color:var(--text-body);font-style:italic;line-height:1.6;margin-bottom:14px">
              "Đi làm về mệt không phải nhặt rau rửa cá, bật bếp nấu cái ăn ngay. Tiết kiệm khối thời gian mà cơm nước vẫn ấm cúng."
            </p>
            <div style="border-top:1px solid #F1F5F9;padding-top:10px;font-size:12.5px;color:var(--text-muted)">
              Khách hàng: <strong>Anh Minh Tuấn (Quận 3, TP.HCM)</strong>
            </div>
          </div>
          <div class="bento-card">
            <div style="color:#F59E0B;font-size:16px;margin-bottom:10px">⭐⭐⭐⭐⭐</div>
            <p style="font-size:14px;color:var(--text-body);font-style:italic;line-height:1.6;margin-bottom:14px">
              "Tính năng tủ lạnh AI thông minh rất tiện, còn thừa bò với nấm bấm cái gợi ý mua thêm sốt tiêu đen nấu cực ngon!"
            </p>
            <div style="border-top:1px solid #F1F5F9;padding-top:10px;font-size:12.5px;color:var(--text-muted)">
              Khách hàng: <strong>Bạn Phương Thảo (Văn Phòng)</strong>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ========================================================================= -->
  <!-- DESIGNBOOKMARK SPRINGY INPUT SHOWCASE: NHẬN VOUCHER 20.000Đ BẠN MỚI       -->
  <!-- ========================================================================= -->
  <section class="section" style="padding:48px 0;background:linear-gradient(180deg, #FFFFFF 0%, #FAF0F4 100%);border-top:1px solid #F1E5E9">
    <div class="container" style="max-width:580px;text-align:center;margin:0 auto">
      <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(227,11,92,0.08);color:#880737;border:1px solid rgba(227,11,92,0.18);padding:5px 14px;border-radius:999px;font-size:12px;font-weight:800;letter-spacing:0.8px;margin-bottom:12px;text-transform:uppercase">
        <span>🎁 Quà Tặng Bạn Mới</span>
      </div>
      <h2 style="font-size:26px;font-weight:900;color:#2D0212;margin:0 0 8px;line-height:1.3">
        Nhận Voucher 20.000đ Cho Mâm Cơm Đầu Tiên
      </h2>
      <p style="font-size:14px;color:#64748B;margin:0 0 24px;line-height:1.6">
        Nhập Gmail của bạn để nhận mã giảm giá và cẩm nang nấu nhanh 9 phút từ Bếp Trưởng 9MEAL9LIFE.
      </p>

      <!-- FORM NHẬN VOUCHER 20.000Đ BẠN MỚI -->
      <div style="display:flex;flex-direction:column;align-items:center;gap:8px;width:min(440px,100%);margin:0 auto">
        <form id="voucherHomeForm" style="position:relative;width:100%;height:54px;min-height:54px;box-sizing:border-box;background:#FFFFFF;border:1.5px solid #CBD5E1;border-radius:999px;padding:4px 5px 4px 22px;display:flex;align-items:center;box-shadow:0 8px 24px -6px rgba(136,7,55,0.12);transition:border-color .2s,box-shadow .2s">
          <input type="email" id="voucherEmail" required placeholder="Nhập địa chỉ Gmail nhận mã giảm giá..."
                 style="flex:1;height:100%;min-height:0;border:none;outline:none;background:transparent;font-size:14.5px;color:#0F172A;font-weight:600;min-width:0;padding:0;margin:0;line-height:normal;box-shadow:none !important">
          <button type="submit" id="voucherGoBtn" aria-label="Nhận Voucher 20K"
                  style="width:44px;height:44px;border-radius:50%;background:#880737;color:#FFFFFF;border:none;cursor:pointer;display:grid;place-items:center;flex-shrink:0;box-shadow:0 4px 10px rgba(136,7,55,0.25);transition:transform .2s,background .2s">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width:20px;height:20px"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </button>
        </form>
        <p id="voucherHelp" aria-live="polite" style="min-height:18px;font-size:12.5px;margin:4px 0 0;color:#64748B;text-align:center"></p>
      </div>
    </div>
  </section>
</main>

<script>
// ---------- DỮ LIỆU VIRTUAL KITCHEN COCKPIT TRỰC QUAN ----------
const MEAL_DATABASE = <?= json_encode($mealDatabase, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

let currentPortion = 1;
let currentVibe = 'mom';
let currentTrayItems = [];

// Khởi tạo mâm ban đầu
if (MEAL_DATABASE[currentVibe] && MEAL_DATABASE[currentVibe].slots) {
  currentTrayItems = MEAL_DATABASE[currentVibe].slots.map(s => ({ ...s[0] }));
}

function setPortion(p, btn) {
  playAudioClick();
  currentPortion = p;
  btn.parentElement.querySelectorAll('.segmented-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  updateCockpitTrayUI();
}

function setVibe(v, btn) {
  playAudioClick();
  currentVibe = v;
  btn.parentElement.querySelectorAll('.segmented-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const pool = MEAL_DATABASE[v];
  if (pool && pool.slots) {
    currentTrayItems = pool.slots.map(slotItems => ({ ...slotItems[0] }));
  }
  if (typeof window.setAmbientVibe === 'function') {
    window.setAmbientVibe(v);
  }
  updateCockpitTrayUI();
  if (typeof window.shuffleCockpitTray === 'function') {
    window.shuffleCockpitTray();
  }
}

function randomizeMealKit() {
  playAudioPop();
  const icon = document.getElementById('iconRefreshMeal');
  if (icon) {
    icon.style.transform = 'rotate(360deg)';
    setTimeout(() => { icon.style.transform = 'rotate(0deg)'; }, 400);
  }
  
  // GIỮ NGUYÊN currentVibe! Chỉ random tráo đổi món ăn trong từng slot của chính currentVibe:
  const currentPool = MEAL_DATABASE[currentVibe];
  if (!currentPool || !currentPool.slots) return;

  currentTrayItems = currentPool.slots.map((slotItems, slotIdx) => {
    const currentItemId = currentTrayItems[slotIdx]?.id;
    const availableItems = slotItems.filter(item => item.id !== currentItemId);
    const poolToPick = availableItems.length > 0 ? availableItems : slotItems;
    return { ...poolToPick[Math.floor(Math.random() * poolToPick.length)] };
  });

  updateCockpitTrayUI();
  if (typeof window.shuffleCockpitTray === 'function') {
    window.shuffleCockpitTray();
  }
}

function swapSlotDish(idx) {
  playAudioClick();
  const slots = document.querySelectorAll('.cockpit-tray-card, .dish-slot-card');
  if (slots[idx]) {
    slots[idx].style.transition = 'opacity 0.15s ease, transform 0.15s ease';
    slots[idx].style.opacity = '0.3';
    slots[idx].style.transform = 'scale(0.96)';
  }

  setTimeout(() => {
    const currentPool = MEAL_DATABASE[currentVibe];
    if (currentPool && currentPool.slots && currentPool.slots[idx]) {
      const slotItems = currentPool.slots[idx];
      const currentItemId = currentTrayItems[idx]?.id;
      const otherItems = slotItems.filter(item => item.id !== currentItemId);
      const chosenItem = (otherItems.length > 0) 
        ? otherItems[Math.floor(Math.random() * otherItems.length)] 
        : slotItems[0];
      currentTrayItems[idx] = { ...chosenItem };
    }
    updateCockpitTrayUI();
    const updatedSlots = document.querySelectorAll('.cockpit-tray-card, .dish-slot-card');
    if (updatedSlots[idx]) {
      updatedSlots[idx].style.transition = 'opacity 0.25s ease, transform 0.25s ease';
      updatedSlots[idx].style.opacity = '1';
      updatedSlots[idx].style.transform = 'scale(1)';
    }
  }, 120);
}

function escapeCockpitHtml(value) {
  return String(value ?? '').replace(/[&<>"']/g, character => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;'
  })[character]);
}

function updateCockpitTrayUI() {
  const container = document.getElementById('traySlotsContainer');
  if (!container) return;
  // CROSSFADE NỘI DUNG MÓN ĂN THAY VÌ GIẬT CẢ KHỐI
  container.style.transition = 'opacity 140ms cubic-bezier(0.2, 0, 0, 1)';
  container.style.opacity = '0.35';

  const mult = (currentPortion === 1) ? 1.0 : ((currentPortion === 2) ? 1.8 : ((currentPortion === 4) ? 2.8 : 4.0));
  let totalCalo = 0;
  let totalPrice = 0;

  let html = '';
  currentTrayItems.forEach((item, idx) => {
    const itemPrice = Math.round((item.price * mult) / 1000) * 1000;
    const itemCalo = Math.round(item.calo * mult);
    const itemName = escapeCockpitHtml(item.name);
    const itemImage = escapeCockpitHtml(item.img || 'images/thumbs/baroi_khotieu.webp');
    const itemDescription = escapeCockpitHtml(item.description || '');
    const itemType = escapeCockpitHtml(item.type || 'Món ăn');
    const itemUrl = item.id ? ('details.php?id=' + encodeURIComponent(item.id)) : ('products.php?search=' + encodeURIComponent(item.name || ''));
    totalPrice += itemPrice;
    totalCalo += itemCalo;

    html += `
      <div class="dish-slot-card">
        <div>
          <a class="dish-slot-view-link" href="${itemUrl}" aria-label="Xem chi tiết món ${itemName}">
            <img src="${itemImage}" alt="${itemName}" class="dish-slot-thumb" onerror="this.onerror=null;this.src='images/thumbs/baroi_khotieu.webp';">
          </a>
          <span class="dish-slot-type">${itemType}</span>
          <a class="dish-slot-name dish-slot-name-link" href="${itemUrl}">${itemName}</a>
          <p class="dish-slot-description">${itemDescription}</p>
          <a class="dish-slot-details-link" href="${itemUrl}">Xem món →</a>
        </div>
        <div>
          <div class="dish-slot-meta">
            <span>${itemCalo} kcal</span>
            <strong style="color:#2D0212">${new Intl.NumberFormat('vi-VN').format(itemPrice)}đ</strong>
          </div>
          <button type="button" class="btn-slot-swap" onclick="swapSlotDish(${idx})">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:4px"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg> Đổi Món
          </button>
        </div>
      </div>
    `;
  });

  container.innerHTML = html;
  // Trả độ sáng khay về bình thường sau khi render; trước đây bị kẹt ở opacity 0.35.
  requestAnimationFrame(() => {
    container.style.opacity = '1';
  });

  const caloEl = document.getElementById('trayCaloVal');
  const priceEl = document.getElementById('trayPriceVal');
  if (typeof window.animateOdometer === 'function') {
    window.animateOdometer(caloEl, totalCalo, { suffix: ' kcal' });
    window.animateOdometer(priceEl, totalPrice, { suffix: 'đ', formatVN: true });
  } else {
    if (caloEl) caloEl.textContent = totalCalo + ' kcal';
    if (priceEl) priceEl.textContent = new Intl.NumberFormat('vi-VN').format(totalPrice) + 'đ';
  }
}

function addCurrentTrayToCart(btn) {
  if (!window.IS_LOGGED_IN) {
    if (typeof window.openAuthPromptModal === 'function') {
      window.openAuthPromptModal('thêm trọn bộ mâm cơm vào giỏ hàng');
    } else {
      window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
    }
    return false;
  }
  playAudioPop();
  btn.disabled = true;
  const oldText = btn.innerHTML;
  btn.innerHTML = '<span style="font-size:13px;font-weight:700">Đang thêm cả mâm...</span>';

  const ids = currentTrayItems.map(i => i.id).join(',');
  const params = new URLSearchParams();
  params.set('ids', ids);
  const portionStr = (currentPortion === 2) ? '2 Người' : ((currentPortion === 4) ? '3-4 Người' : ((currentPortion === 6) ? 'Gia đình 5-6 Người' : '1 Người'));
  params.set('portion', portionStr);

  fetch('cart.php?action=add_multiple', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: params
  })
  .then(r => r.json())
  .then(data => {
    btn.innerHTML = '<span style="display:inline-flex;align-items:center;gap:6px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Đã Thêm Cả Mâm!</span>';
    if (btn && typeof window.flyToCart === 'function') {
      window.flyToCart(btn);
    }
    if (btn && typeof window.celebrateGoldDust === 'function') {
      const bRect = btn.getBoundingClientRect();
      window.celebrateGoldDust(bRect.left + bRect.width / 2, bRect.top);
    }
    if (data.cartCount !== undefined && typeof window.syncCartBadges === 'function') {
      window.syncCartBadges(data.cartCount);
    } else if (data.cartCount !== undefined) {
      const badge = document.getElementById('headerCartCount');
      if (badge) badge.textContent = data.cartCount;
    }
    showAddToCartToast('Trọn bộ mâm cơm ' + currentPortion + ' người', data.cartCount);
    setTimeout(() => {
      btn.innerHTML = oldText;
      btn.disabled = false;
    }, 1800);
  })
  .catch(() => {
    btn.innerHTML = oldText;
    btn.disabled = false;
    alert('Không thể kết nối máy chủ');
  });
}

function copyVoucherCode(code, btn) {
  playAudioClick();
  const markCopied = () => {
    if (!btn) return;
    const oldText = btn.innerHTML;
    const oldBorder = btn.style.borderColor;
    const oldColor = btn.style.color;
    btn.innerHTML = 'Đã Lưu Mã!';
    btn.style.borderColor = '#E30B5C';
    btn.style.color = '#880737';
    setTimeout(() => {
      btn.innerHTML = oldText;
      btn.style.borderColor = oldBorder || '#F59E0B';
      btn.style.color = oldColor || '#B45309';
    }, 2000);
  };
  const fallbackCopyText = () => {
    const ta = document.createElement('textarea');
    ta.value = code;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); markCopied(); } catch (e) {}
    document.body.removeChild(ta);
  };
  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(code).then(markCopied).catch(fallbackCopyText);
  } else {
    fallbackCopyText();
  }
}

// Khởi chạy ban đầu
document.addEventListener('DOMContentLoaded', function() {
  if (MEAL_DATABASE[currentVibe] && MEAL_DATABASE[currentVibe].slots) {
    currentTrayItems = MEAL_DATABASE[currentVibe].slots.map(s => ({ ...s[0] }));
  }
  updateCockpitTrayUI();
});
</script>


<script>
// NATIVE SMOOTH CAROUSEL CONTROLLER (ZERO LAG · 120 FPS NATIVE SCROLL)
function scrollWeeklyTrack(distance) {
  playAudioClick();
  const track = document.getElementById('weeklyFluidTrack');
  if (track) {
    track.scrollBy({ left: distance, behavior: 'smooth' });
  }
}
</script>

<!-- BENTO QUICK MODAL (KHÁM PHÁ DANH MỤC NỔI BẬT) -->
<div class="bento-modal-backdrop" id="bentoCategoryModal" onclick="if(event.target===this) closeBentoCategoryModal()" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.65);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);z-index:99999;align-items:center;justify-content:center;padding:16px;opacity:0;transition:opacity 0.25s cubic-bezier(0.16, 1, 0.3, 1)">
  <div class="bento-modal-dialog" style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:24px;max-width:680px;width:100%;box-shadow:0 25px 60px -15px rgba(0,0,0,0.25);overflow:hidden;transform:scale(0.94);transition:transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);max-height:90vh;display:flex;flex-direction:column">
    
    <!-- HEADER -->
    <div style="padding:20px 24px 16px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;background:linear-gradient(180deg, #FFFFFF 0%, #FAFAFA 100%)">
      <div style="display:flex;align-items:center;gap:12px">
        <div id="bentoModalIconWrap" style="width:42px;height:42px;border-radius:12px;background:rgba(227,11,92,0.1);display:flex;align-items:center;justify-content:center;color:#E30B5C;flex-shrink:0">
        </div>
        <div>
          <h3 id="bentoModalTitle" style="font-size:20px;font-weight:900;color:#0F172A;margin:0 0 2px;line-height:1.2">
            Mâm Cơm Gia Đình Chuẩn Vị
          </h3>
          <p id="bentoModalSubtitle" style="font-size:13px;color:var(--text-muted);margin:0">
            Top 4 Món Bán Chạy Nhất · Nấu Nhanh 9 Phút
          </p>
        </div>
      </div>
      <button type="button" onclick="closeBentoCategoryModal()" aria-label="Đóng" style="width:36px;height:36px;border-radius:50%;border:1px solid #E2E8F0;background:#F8FAFC;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#64748B;font-size:18px;font-weight:700;transition:all 0.15s ease">
        ✕
      </button>
    </div>

    <!-- BODY: TOP 4 FEATURED ITEMS (2X2 RESPONSIVE BENTO) -->
    <div style="padding:20px 24px;overflow-y:auto;flex:1">
      <div id="bentoModalGrid" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px">
        <!-- Rendered items -->
      </div>
    </div>

    <!-- FOOTER: SECONDARY ACTION LINK -->
    <div style="padding:16px 24px;border-top:1px solid #F1F5F9;background:#F8FAFC;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
      <span style="font-size:13px;color:var(--text-muted);display:inline-flex;align-items:center;gap:6px">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <span>Nguyên liệu sơ chế sạch · Khay tiệt trùng</span>
      </span>
      <a id="bentoModalCatLink" href="products.php?cat=1" class="btn btn-outline btn-sm" onclick="playAudioClick()" style="font-weight:800;border-radius:9999px;padding:8px 18px">
        Xem tất cả món ➔
      </a>
    </div>

  </div>
</div>

<script>
// ---------- BENTO QUICK MODAL CONTROLLER & LIVE DB DATA ----------
const BENTO_CATEGORY_DATA = <?= json_encode($bentoModalCatalog ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

function openBentoCategoryModal(catKey) {
  playAudioClick();
  const data = BENTO_CATEGORY_DATA[catKey];
  if (!data) return;

  const modal = document.getElementById('bentoCategoryModal');
  const dialog = modal.querySelector('.bento-modal-dialog');
  const iconWrap = document.getElementById('bentoModalIconWrap');
  const title = document.getElementById('bentoModalTitle');
  const subtitle = document.getElementById('bentoModalSubtitle');
  const grid = document.getElementById('bentoModalGrid');
  const catLink = document.getElementById('bentoModalCatLink');

  iconWrap.style.background = data.iconBg;
  iconWrap.style.color = data.iconColor;
  iconWrap.innerHTML = data.iconSvg;
  title.textContent = data.title;
  subtitle.textContent = data.subtitle;
  catLink.href = data.catUrl;
  catLink.textContent = data.catBtnText;

  let itemsHtml = '';
  data.items.forEach(item => {
    const itemNameEsc = escapeCockpitHtml(item.name);
    const itemTagEsc = escapeCockpitHtml(item.tag);
    const itemIdAttr = escapeCockpitHtml(JSON.stringify(String(item.id || '')));
    const itemNameAttr = escapeCockpitHtml(JSON.stringify(String(item.name || '')));
    itemsHtml += `
      <div class="bento-modal-item" style="display:flex;align-items:center;gap:14px;padding:12px 14px;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;box-shadow:0 2px 6px rgba(0,0,0,0.03);transition:all 0.2s ease">
        <img src="${item.img}" alt="${itemNameEsc}" style="width:64px;height:64px;border-radius:12px;object-fit:cover;flex-shrink:0" onerror="this.onerror=null;this.src='images/thumbs/baroi_khotieu.webp';">
        <div style="flex:1;min-width:0">
          <div style="font-size:14px;font-weight:800;color:#0F172A;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:3px" title="${itemNameEsc}">
            ${itemNameEsc}
          </div>
          <div style="display:flex;align-items:center;gap:6px;margin-bottom:6px">
            <span style="font-size:11.5px;color:#067A4E;background:rgba(11,227,146,0.12);padding:2px 6px;border-radius:6px;font-weight:700">${itemTagEsc}</span>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between">
            <strong style="font-size:14.5px;color:#880737">${item.priceFormatted}</strong>
            <button type="button" class="btn btn-sm btn-primary" onclick="quickAddToCart(${itemIdAttr}, ${itemNameAttr}, this)" style="padding:4px 14px;font-size:12px;font-weight:800;border-radius:8px;min-height:32px">
              + Thêm
            </button>
          </div>
        </div>
      </div>
    `;
  });
  grid.innerHTML = itemsHtml;

  modal.style.display = 'flex';
  requestAnimationFrame(() => {
    modal.style.opacity = '1';
    dialog.style.transform = 'scale(1)';
  });
  document.body.style.overflow = 'hidden';
}

function closeBentoCategoryModal() {
  playAudioClick();
  const modal = document.getElementById('bentoCategoryModal');
  if (!modal) return;
  const dialog = modal.querySelector('.bento-modal-dialog');
  modal.style.opacity = '0';
  if (dialog) dialog.style.transform = 'scale(0.94)';
  setTimeout(() => {
    modal.style.display = 'none';
    document.body.style.overflow = '';
  }, 220);
}

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    const modal = document.getElementById('bentoCategoryModal');
    if (modal && modal.style.display && modal.style.display !== 'none') {
      closeBentoCategoryModal();
    }
  }
});

// ---------- CHIME ÂM THANH THÀNH CÔNG (WEB AUDIO API TỰ ĐỘNG) ----------
function playSuccessChime() {
  try {
    const ctx = (typeof getAudioContext === 'function') ? getAudioContext() : (new (window.AudioContext || window.webkitAudioContext)());
    if (!ctx) return;
    if (ctx.state === 'suspended') ctx.resume();
    const now = ctx.currentTime;
    
    // Nốt D5 (587.33 Hz)
    const osc1 = ctx.createOscillator();
    const gain1 = ctx.createGain();
    osc1.type = 'sine';
    osc1.frequency.setValueAtTime(587.33, now);
    gain1.gain.setValueAtTime(0.12, now);
    gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.16);
    osc1.connect(gain1);
    gain1.connect(ctx.destination);
    osc1.start(now);
    osc1.stop(now + 0.16);

    // Nốt A5 (880 Hz) harmonic chime
    const osc2 = ctx.createOscillator();
    const gain2 = ctx.createGain();
    osc2.type = 'sine';
    osc2.frequency.setValueAtTime(880, now + 0.08);
    gain2.gain.setValueAtTime(0.16, now + 0.08);
    gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.36);
    osc2.connect(gain2);
    gain2.connect(ctx.destination);
    osc2.start(now + 0.08);
    osc2.stop(now + 0.36);
  } catch (e) {
    if (typeof playAudioPop === 'function') playAudioPop();
  }
}

// ---------- ĐẶT MÂM COMBO TUẦN 7 NGÀY (AJAX FLUID INTERACTIVE) ----------
function orderWeeklyMeal(btn, day, name, price, image) {
  playAudioClick();
  if (btn) {
    if (typeof flyParticleToCart === 'function') {
      flyParticleToCart(btn, image);
    }
    btn.disabled = true;
    btn.dataset.oldHtml = btn.innerHTML;
    btn.style.transition = 'all 0.2s ease';
    btn.innerHTML = '<span style="font-size:12px;font-weight:700">Đang đặt...</span>';
  }

  const params = new URLSearchParams();
  params.set('action', 'add_weekly_combo');
  params.set('day', day);
  params.set('name', name);
  params.set('price', price);
  params.set('image', image);
  params.set('portion', '1 Mâm (2-3 Người)');
  params.set('qty', 1);

  fetch('cart.php?action=add_weekly_combo', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: params
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      if (btn) {
        btn.style.background = '#059669';
        btn.style.borderColor = '#059669';
        btn.style.color = '#FFFFFF';
        btn.innerHTML = '<span style="font-weight:800;display:inline-flex;align-items:center;gap:4px">✓ Đã thêm!</span>';
      }

      playSuccessChime();

      if (data.cartCount !== undefined && typeof window.syncCartBadges === 'function') {
        window.syncCartBadges(data.cartCount);
      } else if (data.cartCount !== undefined) {
        const badge = document.getElementById('headerCartCount');
        if (badge) badge.textContent = data.cartCount;
        const dockBadge = document.getElementById('dockCartCount');
        if (dockBadge) {
          dockBadge.textContent = data.cartCount;
          dockBadge.classList.toggle('is-empty', data.cartCount <= 0);
          dockBadge.style.display = data.cartCount > 0 ? 'inline-flex' : 'none';
        }
      }

      if (typeof showAddToCartToast === 'function') {
        showAddToCartToast(name + ' (' + day + ')', data.cartCount);
      }

      setTimeout(() => {
        if (btn) {
          btn.innerHTML = btn.dataset.oldHtml || 'Đặt Mâm ➔';
          btn.style.background = '';
          btn.style.borderColor = '';
          btn.style.color = '';
          btn.disabled = false;
        }
      }, 1600);
    } else {
      if (btn) {
        btn.innerHTML = btn.dataset.oldHtml || 'Đặt Mâm ➔';
        btn.disabled = false;
      }
      alert(data.message || 'Không thể đặt mâm');
    }
  })
  .catch(err => {
    if (btn) {
      btn.innerHTML = btn.dataset.oldHtml || 'Đặt Mâm ➔';
      btn.disabled = false;
    }
    console.error(err);
  });
}

// Xử lý Nhận Voucher 20.000đ Trang Chủ
document.addEventListener('DOMContentLoaded', function () {
  const voucherForm = document.getElementById('voucherHomeForm');
  if (!voucherForm) return;

  const emailInput = document.getElementById('voucherEmail');
  if (emailInput) {
    emailInput.addEventListener('focus', function () {
      voucherForm.style.borderColor = '#880737';
      voucherForm.style.boxShadow = '0 0 0 3.5px rgba(136,7,55,0.12)';
    });
    emailInput.addEventListener('blur', function () {
      voucherForm.style.borderColor = '#CBD5E1';
      voucherForm.style.boxShadow = '0 8px 24px -6px rgba(136,7,55,0.12)';
    });
  }

  voucherForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const emailInput = document.getElementById('voucherEmail');
    const email = (emailInput ? emailInput.value : '').trim();
    const help = document.getElementById('voucherHelp');

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    if (!email || !emailPattern.test(email)) {
      voucherForm.style.borderColor = '#DC2626';
      voucherForm.style.boxShadow = '0 0 0 3px rgba(220,38,38,0.12)';
      if (help) {
        help.style.color = '#DC2626';
        help.textContent = 'Vui lòng nhập đúng định dạng Gmail của bạn!';
      }
      return;
    }

    // Hiệu ứng nhận thành công
    voucherForm.style.borderColor = '#059669';
    voucherForm.style.boxShadow = '0 0 0 3px rgba(5,150,105,0.14)';
    const btn = document.getElementById('voucherGoBtn');
    if (btn) {
      btn.style.background = '#059669';
      btn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" style="width:20px;height:20px"><polyline points="20 6 9 17 4 12"/></svg>';
    }
    if (help) {
      help.style.color = '#059669';
      help.textContent = '✓ Bạn đã nhận thành công voucher 20.000đ cho đơn đầu tiên!';
    }
    try {
      localStorage.setItem('9meal_voucher_20k', email);
      sessionStorage.setItem('9meal_voucher_20k', email);
    } catch (err) {}
  });
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
