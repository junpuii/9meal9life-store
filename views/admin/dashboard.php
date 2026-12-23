<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab        = $activeTab ?? 'dashboard';
$statRevenue      = $statRevenue ?? 0;
$statOrders       = $statOrders ?? 0;
$statCustomers    = $statCustomers ?? 0;
$statProducts     = $statProducts ?? 0;
$slotStatsRaw     = $slotStatsRaw ?? [];
$aiTotalCalls     = $aiTotalCalls ?? 0;
$allOrders        = $allOrders ?? [];
$topExpandDishes  = $topExpandDishes ?? [];
$statLowStock     = $statLowStock ?? 0;
// totalSoldItems: tổng SoLuong bán thực tế (không tính đơn hủy)
$totalSoldItems   = $totalSoldItems ?? 0;
$defaultDays      = $defaultDays ?? 7;

$totalSlotOrders = max(1, (int)($slotStatsRaw['DonTrua'] ?? 0) + (int)($slotStatsRaw['DonToi'] ?? 0));
$pctLunch = round(((int)($slotStatsRaw['DonTrua'] ?? 0) / $totalSlotOrders) * 100);
$pctDinner = 100 - $pctLunch;
?>
<?php if ($activeTab === 'dashboard'): ?>

      <!-- 1. HEADER BAR CHUẨN ĐIỀU HÀNH THỜI GIAN THỰC -->
      <div class="admin-title-bar bento-header-bar">
        <div>
          <div class="bento-badge-live">
            <span class="pulse-radar-dot"></span>
            <span>Trạm Quản Trị Hệ Thống 9MEAL9LIFE · <?= date('d/m/Y') ?></span>
          </div>
          <h1 class="bento-page-title">
            <span>Trung Tâm Điều Hành Bếp &amp; Kho Số</span>
            <span class="live-pill-tag">LIVE 24/7</span>
          </h1>
          <p class="bento-page-sub">
            Phụ tải thực tế 2 khung giờ, doanh thu đối soát VietQR tự động &amp; giám sát Trợ lý Bếp Trưởng AI.
          </p>
        </div>

        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
          <a href="admin.php?action=export_revenue_csv" class="btn-bento-action motion-btn-spring" title="Xuất báo cáo chi tiết Excel/CSV">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            <span>Xuất Báo Cáo Doanh Thu (CSV)</span>
          </a>
        </div>
      </div>

      <!-- 2. MASTER ASYMMETRIC LIQUID BENTO GRID -->
      <div class="liquid-bento-grid">
        
        <!-- ============================================================ -->
        <!-- BENTO ITEM 1: HERO DOANH THU & ĐỐI SOÁT (DESIGNBOOKMARK STAT CARD) -->
        <!-- ============================================================ -->
        <div class="bento-card bento-hero-revenue hero-stat-card border-beam-box" id="heroStatCard" data-default-days="<?= (int)$defaultDays ?>" data-total-revenue="<?= (int)$statRevenue ?>">
          <div class="border-beam-runner" aria-hidden="true"></div>
          <div class="bento-hero-top">
            <div style="display:flex;align-items:center;gap:10px">
              <div class="bento-hero-icon-capsule">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="12" y1="1" x2="12" y2="23"></line>
                  <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
              </div>
              <div>
                <span class="bento-hero-eyebrow">Tổng Doanh Thu Thực Tế</span>
                <div style="font-size:12px;color:rgba(255,255,255,0.7);font-weight:500">Đối soát VietQR &amp; Tiền mặt</div>
              </div>
            </div>

            <div class="bento-hero-pill-status">
              <span class="pulse-radar-dot emerald"></span>
              <span>Đối Soát Thời Gian Thực</span>
            </div>
          </div>

          <div class="hero-stat-headline-row">
            <div class="hero-stat-number-group">
              <p class="hero-stat-big" id="heroStatBig"><?= formatMoney($statRevenue) ?></p>
              <span class="hero-stat-delta" id="heroStatDelta">+100.0%</span>
            </div>
            <span class="hero-stat-orders-chip" id="heroStatOrdersMeta">Kỳ <?= (int)$defaultDays ?> ngày gần nhất</span>
          </div>

          <!-- DESIGNBOOKMARK 12-SPRING SMOOTH AREA CHART -->
          <div class="hero-stat-cw">
            <svg class="hero-stat-chart" id="heroStatChart" aria-hidden="true">
              <defs>
                <linearGradient id="heroStatAreaGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#0BE392" stop-opacity="0.34"/>
                  <stop offset="100%" stop-color="#0BE392" stop-opacity="0"/>
                </linearGradient>
              </defs>
              <path id="heroStatFill" fill="url(#heroStatAreaGrad)"/>
              <path id="heroStatLine" fill="none" stroke="#0BE392" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="hero-stat-dot" id="heroStatDot" aria-hidden="true"></span>
          </div>

          <!-- SEGMENTED TIMEFRAME SWITCHER + FIXED RECONCILE CTA -->
          <div class="hero-stat-bottom">
            <div class="hero-stat-seg" id="heroStatSeg" role="tablist" aria-label="Khung thời gian doanh thu">
              <span class="hero-stat-pill" id="heroStatPill" aria-hidden="true"></span>
              <button type="button" data-days="7" role="tab" aria-selected="<?= $defaultDays === 7 ? 'true' : 'false' ?>" class="<?= $defaultDays === 7 ? 'on' : '' ?>">7 Ngày</button>
              <button type="button" data-days="14" role="tab" aria-selected="<?= $defaultDays === 14 ? 'true' : 'false' ?>" class="<?= $defaultDays === 14 ? 'on' : '' ?>">14 Ngày</button>
              <button type="button" data-days="30" role="tab" aria-selected="<?= $defaultDays === 30 ? 'true' : 'false' ?>" class="<?= $defaultDays === 30 ? 'on' : '' ?>">30 Ngày</button>
            </div>

            <a href="#revenueTrendSection" id="btnHeroReconcile" class="bento-hero-reconcile-link" aria-label="Cuộn xuống biểu đồ đối soát chi tiết">
              <span>Xem đối soát</span>
              <span class="arrow-move" aria-hidden="true">→</span>
            </a>
          </div>
        </div>

        <!-- ============================================================ -->
        <!-- BENTO ITEM 2: TIẾN ĐỘ ĐƠN BẾP & 2 KHUNG GIỜ (SPAN 1 COLUMN)  -->
        <!-- ============================================================ -->
        <a href="admin.php?tab=orders" class="bento-card bento-satellite-orders" aria-label="Mở danh sách quản lý đơn hàng">
          <div class="bento-card-top">
            <div class="bento-card-title-group">
              <div class="bento-icon-box blue">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
              </div>
              <div>
                <span class="bento-card-label">Tổng Đơn Hàng</span>
                <div class="bento-card-sublabel">2 Khung giờ chuẩn vị 9 phút</div>
              </div>
            </div>
            <span class="bento-tag blue">96.8% Đúng Hẹn</span>
          </div>

          <div class="bento-card-metric-row">
            <div class="bento-counter-lg stat-counter-val" 
                 data-counter-target="<?= $statOrders ?>" 
                 data-counter-type="number">
              <?= number_format($statOrders) ?>
            </div>
            <span class="bento-unit-text">Đơn đã ghi nhận</span>
          </div>

          <!-- MINI DUAL-SLOT PROGRESS BAR TRƯA & TỐI -->
          <div class="bento-slot-progress-container">
            <div class="bento-slot-legend-row">
              <span class="slot-badge-legend lunch">☀️ Trưa: <strong><?= $pctLunch ?>%</strong> (<?= (int)($slotStatsRaw['DonTrua'] ?? 0) ?>)</span>
              <span class="slot-badge-legend dinner">🌙 Tối: <strong><?= $pctDinner ?>%</strong> (<?= (int)($slotStatsRaw['DonToi'] ?? 0) ?>)</span>
            </div>
            <div class="bento-dual-progress-bar">
              <div class="bar-fill lunch" style="width:<?= $pctLunch ?>%" title="Đơn bữa trưa: <?= $pctLunch ?>%"></div>
              <div class="bar-fill dinner" style="width:<?= $pctDinner ?>%" title="Đơn bữa tối: <?= $pctDinner ?>%"></div>
            </div>
          </div>
        </a>

        <!-- ============================================================ -->
        <!-- BENTO ITEM 3: TRỢ LÝ BẾP TRƯỞNG AI HUB (SPAN 1 COLUMN)        -->
        <!-- ============================================================ -->
        <a href="admin.php?tab=ai_logs" class="bento-card bento-satellite-ai" aria-label="Xem nhật ký tư vấn AI">
          <div class="bento-card-top">
            <div class="bento-card-title-group">
              <div class="bento-icon-box pink ai-sparkle-glow">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
              </div>
              <div>
                <span class="bento-card-label">Bếp Trưởng AI Hub</span>
                <div class="bento-card-sublabel">Tư vấn mâm cơm &amp; Tủ Lạnh</div>
              </div>
            </div>
            <div class="bento-tag emerald">
              <span class="pulse-radar-dot emerald mini"></span>
              <span>Gemini 2.5</span>
            </div>
          </div>

          <div class="bento-card-metric-row">
            <div class="bento-counter-lg stat-counter-val" 
                 data-counter-target="<?= $aiTotalCalls ?>" 
                 data-counter-type="number">
              <?= number_format($aiTotalCalls) ?>
            </div>
            <span class="bento-unit-text">Lượt tương tác thời gian thực</span>
          </div>

          <div class="bento-card-bottom-pill">
            <span style="color:#880737;font-weight:700">Phối sốt &amp; tính Calo chuẩn vị</span>
            <span class="bento-link-arrow">Nhật ký AI →</span>
          </div>
        </a>

        <!-- ============================================================ -->
        <!-- BENTO ITEM 4: KHO THỰC PHẨM & MÂM CƠM (SPAN 1 COLUMN)         -->
        <!-- ============================================================ -->
        <a href="admin.php?tab=products" class="bento-card bento-satellite-food" aria-label="Mở kho thực phẩm">
          <div class="bento-card-top">
            <div class="bento-card-title-group">
              <div class="bento-icon-box amber">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m16.5 9.4 4.5-4.4M18 6l-2-2M2 22l5.5-1.5L21.17 6.83a2.82 2.82 0 0 0-4-4L3.5 16.5 2 22z"/></svg>
              </div>
              <div>
                <span class="bento-card-label">Kho Thực Phẩm Sơ Chế</span>
                <div class="bento-card-sublabel">Mâm cơm đóng khay sạch</div>
              </div>
            </div>
            <?php if ($statLowStock > 0): ?>
              <span class="bento-tag warning-pulse">⚠️ <?= $statLowStock ?> Cần Nhập</span>
            <?php else: ?>
              <span class="bento-tag emerald">Dồi Dào</span>
            <?php endif; ?>
          </div>

          <div class="bento-card-metric-row">
            <div class="bento-counter-lg stat-counter-val" 
                 data-counter-target="<?= $statProducts ?>" 
                 data-counter-type="number">
              <?= number_format($statProducts) ?>
            </div>
            <span class="bento-unit-text">Món trong thực đơn</span>
          </div>

          <div class="bento-card-bottom-pill">
            <span style="color:#B45309;font-weight:700">⚡ 92% Sẵn sàng bật bếp 9 phút</span>
            <span class="bento-link-arrow">Quản lý kho →</span>
          </div>
        </a>

        <!-- ============================================================ -->
        <!-- BENTO ITEM 5: THÀNH VIÊN & ĐÁNH GIÁ (SPAN 1 COLUMN)           -->
        <!-- ============================================================ -->
        <a href="admin.php?tab=customers" class="bento-card bento-satellite-users" aria-label="Mở hồ sơ khách hàng">
          <div class="bento-card-top">
            <div class="bento-card-title-group">
              <div class="bento-icon-box green">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
              </div>
              <div>
                <span class="bento-card-label">Thành Viên 9Meal</span>
                <div class="bento-card-sublabel">Khách hàng tích cực</div>
              </div>
            </div>
            <span class="bento-tag emerald">⭐ 4.9/5 Hài Lòng</span>
          </div>

          <div class="bento-card-metric-row">
            <div class="bento-counter-lg stat-counter-val" 
                 data-counter-target="<?= $statCustomers ?>" 
                 data-counter-type="number">
              <?= number_format($statCustomers) ?>
            </div>
            <span class="bento-unit-text">Thành viên đăng ký</span>
          </div>

          <div class="bento-card-bottom-pill">
            <span style="color:#047857;font-weight:700">Tỷ lệ quay lại 84.5%</span>
            <span class="bento-link-arrow">Hồ sơ khách →</span>
          </div>
        </a>

      </div>

      <!-- ================================================================= -->
      <!-- 3. ADVANCED DATA VISUALIZATION BENTO (CHART.JS V4)                -->
      <!-- ================================================================= -->
      <div class="dashboard-analytics-bento" style="margin-top:24px">
        
        <!-- KHỐI 1: BIỂU ĐỒ DOANH THU & ĐƠN HÀNG (2/3 BỀ NGANG) -->
        <div class="analytics-card bento-glass-panel" id="revenueTrendSection">
          <div class="analytics-card-header">
            <div>
              <div class="analytics-card-title">
                <div class="chart-title-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E30B5C" stroke-width="2.5"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                </div>
                <span>Diễn Biến Doanh Thu &amp; Số Lượng Đơn Bếp</span>
              </div>
              <div class="analytics-card-sub">Dữ liệu đối soát thời gian thực 9MEAL9LIFE theo chuỗi ngày (Doanh thu &amp; Phụ tải)</div>
            </div>

            <!-- TIME PILLS SWITCHER -->
            <div class="chart-time-pills" role="tablist" aria-label="Khung thời gian">
              <button type="button" class="btn-time <?= $defaultDays === 7 ? 'active' : '' ?> motion-btn-spring" id="btnRange7" onclick="switchRevenueRange(7)">7 Ngày</button>
              <button type="button" class="btn-time <?= $defaultDays === 14 ? 'active' : '' ?> motion-btn-spring" id="btnRange14" onclick="switchRevenueRange(14)">14 Ngày</button>
              <button type="button" class="btn-time <?= $defaultDays === 30 ? 'active' : '' ?> motion-btn-spring" id="btnRange30" onclick="switchRevenueRange(30)">30 Ngày</button>
            </div>
          </div>

          <div class="chart-canvas-wrap">
            <canvas id="revenueTrendChart"></canvas>
          </div>
        </div>

        <!-- KHỐI 2: CƠ CẤU MÓN & DANH MỤC VÀNG (1/3 BỀ NGANG) -->
        <div class="analytics-card bento-glass-panel">
          <div class="analytics-card-header">
            <div>
              <div class="analytics-card-title">
                <div class="chart-title-icon" style="background:rgba(136,7,55,0.08);color:#880737">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a10 10 0 0 1 10 10c0 5.5-4.5 10-10 10"></path></svg>
                </div>
                <span>Cơ Cấu Món Theo Danh Mục</span>
              </div>
              <div class="analytics-card-sub">Top 5 phân loại ẩm thực bán chạy nhất</div>
            </div>
          </div>

          <div class="donut-canvas-wrap">
            <canvas id="categoryDonutChart"></canvas>
            <div class="donut-center-stat" id="donutCenterStat">
              <span class="center-num stat-counter-val" id="donutCenterNum" data-counter-target="<?= $totalSoldItems ?>" data-counter-type="number"><?= number_format($totalSoldItems) ?></span>
              <span class="center-label" id="donutCenterLabel"><?= (int)$defaultDays ?> NGÀY</span>
            </div>
          </div>

          <!-- CUSTOM SLEEK DONUT LEGENDS -->
          <div class="donut-legend-list" id="categoryLegendContainer">
            <!-- Rendered dynamically by JavaScript -->
          </div>
        </div>

      </div>

      <!-- ================================================================= -->
      <!-- 4. TOP 3 MÓN NỔI BẬT (EXPAND CARD) + ĐƠN HÀNG CHỜ SƠ CHẾ         -->
      <!-- ================================================================= -->
      <div class="dashboard-ops-bento">

        <!-- KHỐI TRÁI: DESIGNBOOKMARK EXPAND CARD (#db-expand-card) -->
        <div class="bento-glass-panel db-ex-panel">
          <div class="db-ex-panel-head">
            <div>
              <h3 class="db-ex-panel-title">
                <span>🔥</span>
                <span>Top 3 Món Bán Chạy</span>
              </h3>
              <div class="db-ex-panel-sub">Bấm vào từng món để mở nhanh tồn kho &amp; thông số</div>
            </div>
          </div>

          <div class="db-ex-list" id="adminTopDishesExpand" data-expand-card>
            <?php
              $expandDishes = !empty($topExpandDishes) ? $topExpandDishes : [];
              foreach ($expandDishes as $idx => $dish):
                $stock = (int)($dish['TonKho'] ?? 0);
                $isLow = $stock < 10;
                $desc  = trim((string)($dish['MoTa'] ?? ''));
                if ($desc === '') {
                  $desc = 'Nguyên liệu sơ chế đóng túi vô trùng chuẩn bếp 9MEAL9LIFE, sẵn sàng chế biến nhanh trong ' . (int)($dish['ThoiGianNau'] ?? 9) . ' phút.';
                }
            ?>
              <div class="db-ex-card" data-i="<?= (int)$idx ?>" tabindex="0" role="button" aria-expanded="false">
                <div class="db-ex-thumb">
                  <img src="<?= e(productAdminThumb($dish['HinhAnh'])) ?>" alt="<?= e($dish['TenSP']) ?>" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='images/thumbs_sm/baroi_khotieu.webp';">
                </div>
                <div class="db-ex-head">
                  <p class="db-ex-title"><?= e($dish['TenSP']) ?></p>
                  <p class="db-ex-sub"><?= e($dish['TenDM']) ?> · <?= number_format((int)$dish['LuotBan']) ?> lượt bán</p>
                </div>
                <span class="db-ex-price"><?= formatMoney($dish['GiaBan']) ?></span>
                <div class="db-ex-more">
                  <p class="db-ex-desc"><?= e($desc) ?></p>
                  <div class="db-ex-row">
                    <span class="db-ex-chip <?= $isLow ? 'is-low' : '' ?>"><?= $isLow ? '⚠️ ' : '' ?>Kho: <?= $stock ?> suất</span>
                    <span class="db-ex-chip"><?= (int)($dish['Calo'] ?? 450) ?> kcal · <?= (int)($dish['ThoiGianNau'] ?? 9) ?>p</span>
                    <a href="admin.php?tab=products" class="db-ex-go">Mở Kho →</a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- KHỐI PHẢI: ĐƠN HÀNG MỚI NHẤT CHỜ SƠ CHẾ (BENTO GLASS TABLE) -->
        <div class="bento-glass-panel bento-orders-section" style="border-radius:22px;padding:24px;min-width:0">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px">
          <div>
            <h3 style="margin:0;font-size:18px;color:#0F172A;font-weight:900;display:flex;align-items:center;gap:8px">
              <span style="font-size:20px">📋</span>
              <span>Đơn Hàng Chờ Sơ Chế &amp; Bàn Giao Gần Nhất</span>
            </h3>
            <div style="font-size:12.5px;color:#64748B;margin-top:2px">Điều phối trực tiếp vào bếp theo 2 khung giờ nhận hàng</div>
          </div>

          <a href="admin.php?tab=orders" class="bento-link-capsule motion-btn-spring">
            <span>Xem toàn bộ đơn hàng</span>
            <span>→</span>
          </a>
        </div>

        <div class="table-responsive bento-table-wrapper">
          <table class="data-table dashboard-orders-table">
            <thead>
              <tr>
                <th>Mã Đơn</th>
                <th>Khách Hàng Nhận</th>
                <th>Khung Giờ Giao</th>
                <th>Thành Tiền</th>
                <th>Trạng Thái</th>
                <th style="text-align:center">Thao Tác Bếp</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (array_slice($allOrders, 0, 6) as $o): ?>
                <tr class="bento-table-row">
                  <td data-label="Mã đơn">
                    <strong style="color:#0F172A;font-size:13.5px"><?= e($o['MaDonHang']) ?></strong><br>
                    <small style="color:#64748B;font-weight:600"><?= date('H:i d/m', strtotime($o['NgayDat'])) ?></small>
                  </td>
                  <td data-label="Khách hàng" style="min-width:150px;white-space:nowrap">
                    <strong style="color:#0F172A"><?= e($o['HoTenNguoiNhan']) ?></strong><br>
                    <small style="color:#64748B;font-weight:600"><?= e($o['SoDienThoaiNhan']) ?></small>
                  </td>
                  <td data-label="Khung giờ" style="white-space:nowrap">
                    <?= renderDeliverySlotBadge($o['KhungGioGiao']) ?>
                  </td>
                  <td data-label="Thành tiền">
                    <strong style="color:#059669;font-size:14px"><?= formatMoney($o['ThanhTien']) ?></strong>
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
                  <td data-label="Thao tác bếp" style="text-align:center">
                    <a href="admin.php?action=print_ticket&order_id=<?= e($o['MaDonHang']) ?>" target="_blank" class="btn-print-ticket motion-btn-spring">
                      <span>🖨️</span>
                      <span>In Phiếu Bếp</span>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

      </div>
      </div>

  <!-- DỮ LIỆU BIỂU ĐỒ BẢNG TỔNG QUAN (ĐƯỢC NHÚNG TRỰC TIẾP TRONG CONTAINER ĐẢM BẢO CHUYỂN TAB SPA LUÔN CẬP NHẬT 100%) -->
  <script id="adminAnalyticsPayload" type="application/json"><?= $analyticsJson ?? '{}' ?></script>
  <script>
    (function() {
      const data = <?= $analyticsJson ?? '{}' ?>;
      if (typeof window.initAdminDashboardCharts === 'function') {
        window.initAdminDashboardCharts(data);
      }
      if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.initAdminStatCard === 'function') {
        window.DesignBookmarkMotion.initAdminStatCard(data);
      }
    })();
  </script>

<?php endif; ?>
