<?php
/**
 * @var string $sentMsg
 * @var string $msgType
 * @var string $oldName
 * @var string $oldEmail
 * @var string $oldPhone
 * @var string $oldTitle
 * @var string $oldBody
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

<main class="section" style="padding:40px 0 96px;background:#F8FAFC">
  <div class="container">

    <div class="section-title" style="text-align:center;margin-bottom:36px">
      <span style="display:inline-block;padding:6px 16px;background:rgba(227,11,92,0.08);color:#880737;border-radius:9999px;font-size:13px;font-weight:700;margin-bottom:10px">
        📞 TRUNG TÂM HỖ TRỢ KHÁCH HÀNG
      </span>
      <h1 style="font-size:32px;color:#2D0212;margin:0 0 12px;font-weight:800">Liên Hệ Cửa Hàng Thực Phẩm 9MEAL9LIFE</h1>
      <p style="color:#64748B;font-size:16px;max-width:720px;margin:0 auto;line-height:1.6">
        Chúng tôi luôn sẵn sàng lắng nghe mọi góp ý về chất lượng nguyên liệu, hương vị món ăn và hỗ trợ đặt mâm cơm theo khẩu vị riêng.
      </p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:28px;align-items:start;margin-bottom:40px;box-sizing:border-box">
      
      <!-- THÔNG TIN LIÊN HỆ -->
      <div style="background:#fff;border-radius:24px;border:1px solid #E2E8F0;padding:clamp(20px, 4vw, 32px);box-shadow:0 6px 20px rgba(0,0,0,0.03);box-sizing:border-box">
        <h2 style="font-size:20px;color:#2D0212;margin:0 0 20px;font-weight:800">Thông Tin Cửa Hàng & Kho Vận</h2>
        
        <div style="display:flex;gap:14px;margin-bottom:20px">
          <div style="width:44px;height:44px;background:#FFF0F5;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#880737;flex-shrink:0">📍</div>
          <div>
            <strong style="display:block;color:#0F172A;font-size:14.5px;margin-bottom:3px">Địa Chỉ Cửa Hàng &amp; Kho Vận</strong>
            <span style="color:#64748B;font-size:13.5px;line-height:1.5">
              • TP.HCM: 45 Nguyễn Đình Chiểu, Quận 3<br>
              • Hà Nội: 123 Cầu Giấy, Quận Cầu Giấy
            </span>
          </div>
        </div>

        <div style="display:flex;gap:14px;margin-bottom:20px">
          <div style="width:44px;height:44px;background:#FFF0F5;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#880737;flex-shrink:0">☎️</div>
          <div>
            <strong style="display:block;color:#0F172A;font-size:14.5px;margin-bottom:3px">Hotline &amp; Zalo Đặt Bếp</strong>
            <span style="color:#880737;font-size:16px;font-weight:700">0123 456 789</span>
            <span style="display:block;color:#64748B;font-size:12px">Hỗ trợ 07:30 – 21:00 (Thứ 2 – Chủ Nhật)</span>
          </div>
        </div>

        <div style="display:flex;gap:14px;margin-bottom:20px">
          <div style="width:44px;height:44px;background:#FFF0F5;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#880737;flex-shrink:0">✉️</div>
          <div>
            <strong style="display:block;color:#0F172A;font-size:14.5px;margin-bottom:3px">Email Chăm Sóc Khách Hàng &amp; Đơn Hàng</strong>
            <span style="color:#64748B;font-size:13.5px">cskh@9meal9life.vn / bep@9meal9life.vn</span>
          </div>
        </div>

        <div style="display:flex;gap:14px;margin-bottom:24px">
          <div style="width:44px;height:44px;background:#FFF0F5;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#880737;flex-shrink:0">🕒</div>
          <div>
            <strong style="display:block;color:#0F172A;font-size:14.5px;margin-bottom:3px">Khung Giờ Sơ Chế &amp; Giao Hàng</strong>
            <span style="color:#64748B;font-size:13.5px;line-height:1.5">
              • Ca Trưa: 10:00 – 11:30<br>
              • Ca Tối: 16:30 – 18:30
            </span>
          </div>
        </div>

        <div style="background:#FAF0F4;border-radius:14px;padding:16px;border:1px solid rgba(136,7,55,0.2)">
          <div style="font-size:13px;font-weight:700;color:#2D0212;margin-bottom:4px">🍲 Đội Ngũ Chăm Sóc Khách Hàng 9MEAL9LIFE</div>
          <div style="font-size:12.5px;color:#880737">Cam kết phản hồi trong 15 phút • Hỗ trợ tư vấn khẩu phần &amp; công thức nấu 9 phút</div>
        </div>
      </div>

      <!-- FORM GỬI TIN NHẮN -->
      <div style="background:#fff;border-radius:24px;border:1px solid #E2E8F0;padding:clamp(20px, 4vw, 36px);box-shadow:0 6px 20px rgba(0,0,0,0.03);box-sizing:border-box">
        <h2 style="font-size:20px;color:#2D0212;margin:0 0 6px;font-weight:800">Gửi Tin Nhắn / Góp Ý Tới Bếp Trưởng</h2>
        <p style="color:#64748B;font-size:13.5px;margin:0 0 20px">Đội ngũ chăm sóc khách hàng và Bếp trưởng sẽ tiếp nhận và phản hồi sớm nhất.</p>

        <?php if ($sentMsg !== ''): ?>
          <div role="alert" style="background:<?= $msgType === 'success' ? '#ECFDF5' : '#FEF2F2' ?>;color:<?= $msgType === 'success' ? '#065F46' : '#991B1B' ?>;border:1px solid <?= $msgType === 'success' ? '#A7F3D0' : '#FECACA' ?>;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:13.5px;display:flex;align-items:center;gap:8px">
            <span><?= $msgType === 'success' ? '✅' : '⚠️' ?></span> <span><?= e($sentMsg) ?></span>
          </div>
        <?php endif; ?>

        <form method="POST" action="contact.php" style="box-sizing:border-box">
          <?= csrfField() ?>
          <div style="margin-bottom:14px">
            <label style="display:block;font-size:13px;font-weight:700;color:#1E293B;margin-bottom:6px">Họ và tên của bạn *</label>
            <input type="text" name="ho_ten" required value="<?= e($oldName) ?>" placeholder="Ví dụ: Hoàng Nam" style="width:100%;min-height:48px;padding:10px 14px;border:1.5px solid #CBD5E1;border-radius:12px;font-size:14px;box-sizing:border-box">
          </div>

          <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:12px;margin-bottom:14px;box-sizing:border-box">
            <div>
              <label style="display:block;font-size:13px;font-weight:700;color:#1E293B;margin-bottom:6px">Email *</label>
              <input type="email" name="email" required value="<?= e($oldEmail) ?>" placeholder="email@gmail.com" style="width:100%;min-height:48px;padding:10px 14px;border:1.5px solid #CBD5E1;border-radius:12px;font-size:14px;box-sizing:border-box">
            </div>
            <div>
              <label style="display:block;font-size:13px;font-weight:700;color:#1E293B;margin-bottom:6px">Số điện thoại</label>
              <input type="tel" name="so_dien_thoai" value="<?= e($oldPhone) ?>" placeholder="0987654321" style="width:100%;min-height:48px;padding:10px 14px;border:1.5px solid #CBD5E1;border-radius:12px;font-size:14px;box-sizing:border-box">
            </div>
          </div>

          <div style="margin-bottom:14px">
            <label style="display:block;font-size:13px;font-weight:700;color:#1E293B;margin-bottom:6px">Chủ đề cần hỗ trợ</label>
            <input type="text" name="tieu_de" value="<?= e($oldTitle ?: 'Tư vấn mâm cơm sơ chế 9MEAL9LIFE') ?>" placeholder="Ví dụ: Đặt thực đơn cho 4 người ăn kiêng" style="width:100%;min-height:48px;padding:10px 14px;border:1.5px solid #CBD5E1;border-radius:12px;font-size:14px;box-sizing:border-box">
          </div>

          <div style="margin-bottom:20px">
            <label style="display:block;font-size:13px;font-weight:700;color:#1E293B;margin-bottom:6px">Nội dung chi tiết *</label>
            <textarea name="noi_dung" rows="4" required placeholder="Nhập câu hỏi, yêu cầu sơ chế riêng hoặc đóng góp của bạn..." style="width:100%;max-width:100%;padding:12px 14px;border:1.5px solid #CBD5E1;border-radius:12px;font-size:14px;box-sizing:border-box"><?= e($oldBody) ?></textarea>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;min-height:50px;font-size:15px;font-weight:700;border-radius:14px;background:#880737;color:#fff;border:none;cursor:pointer;box-shadow:0 4px 14px rgba(136,7,55,0.28)">
            Gửi Tin Nhắn Tới Bếp Trưởng Ngay
          </button>
        </form>
      </div>

    </div>

    <!-- HƯỚNG DẪN THANH TOÁN VIETQR (ANCHOR TỪ FOOTER) -->
    <section id="vietqr-guide" style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:24px;padding:clamp(22px, 4vw, 34px);box-shadow:0 6px 20px rgba(0,0,0,0.03);scroll-margin-top:92px">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:18px">
        <div>
          <span style="display:inline-block;padding:4px 12px;background:#FAF0F4;color:#880737;border-radius:9999px;font-size:12px;font-weight:800;margin-bottom:6px">
            THANH TOÁN AN TOÀN 24/7
          </span>
          <h2 style="font-size:22px;font-weight:900;color:#2D0212;margin:0">Hướng Dẫn Thanh Toán Chuyển Khoản VietQR &amp; COD</h2>
        </div>
        <a href="products.php" class="btn btn-outline" style="min-height:42px;padding:8px 18px;font-size:13px">Chọn Món Ngay ➔</a>
      </div>
      <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:16px">
        <div style="background:#FAF0F4;border:1px solid rgba(136,7,55,0.16);border-radius:14px;padding:16px">
          <strong style="display:block;color:#880737;font-size:14px;margin-bottom:6px">Bước 1 · Chọn mâm cơm</strong>
          <p style="margin:0;font-size:13.5px;color:#475569;line-height:1.55">Thêm các set mâm cơm, nguyên liệu tươi hoặc sốt ướp vào giỏ hàng và áp dụng mã giảm giá (nếu có).</p>
        </div>
        <div style="background:#FAF0F4;border:1px solid rgba(136,7,55,0.16);border-radius:14px;padding:16px">
          <strong style="display:block;color:#880737;font-size:14px;margin-bottom:6px">Bước 2 · Quét mã VietQR Napas247</strong>
          <p style="margin:0;font-size:13.5px;color:#475569;line-height:1.55">Tại trang thanh toán, mở ứng dụng ngân hàng quét mã QR Techcombank (<strong>STK 19038446476015</strong> — <strong>9MEAL9LIFE STORE</strong>). Số tiền &amp; nội dung được điền sẵn.</p>
        </div>
        <div style="background:#FAF0F4;border:1px solid rgba(136,7,55,0.16);border-radius:14px;padding:16px">
          <strong style="display:block;color:#880737;font-size:14px;margin-bottom:6px">Bước 3 · Nhận hàng giữ lạnh 4°C</strong>
          <p style="margin:0;font-size:13.5px;color:#475569;line-height:1.55">Bạn cũng có thể chọn <strong>COD (Thanh toán tiền mặt)</strong>, kiểm tra túi đá gel và nguyên liệu trước khi thanh toán.</p>
        </div>
      </div>
    </section>

  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
