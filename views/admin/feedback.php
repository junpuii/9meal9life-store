<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab            = $activeTab ?? 'feedback';
$allFeedbacks         = $allFeedbacks ?? [];
$feedbackCount        = $feedbackCount ?? count($allFeedbacks);
$statUnreadFeedback   = $statUnreadFeedback ?? 0;
?>
<?php if ($activeTab === 'feedback'): ?>

  <div class="bento-panel" style="padding:24px">
    
    <!-- HEADER -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px">
      <div>
        <h3 style="margin:0;font-size:19px;color:#0F172A;font-weight:900;letter-spacing:-0.01em">
          💬 Hộp Thư Góp Ý & Phản Hồi Dịch Vụ
        </h3>
        <p style="margin:4px 0 0;font-size:13px;color:#64748B">Quản lý các ý kiến đóng góp, câu hỏi về thực phẩm sạch và hỗ trợ giải đáp kịp thời.</p>
      </div>
      <span style="font-size:13px;font-weight:700;color:#D97706;background:#FEF3C7;padding:6px 14px;border-radius:9999px">
        <?= $statUnreadFeedback ?> Thư Chưa Xem
      </span>
    </div>

    <!-- BỘ TÌM KIẾM & LỌC THƯ GÓP Ý (CHUYÊN BIỆT, 0 LAG) -->
    <div class="bento-filter-bar">
      <div style="flex:2;min-width:240px;position:relative">
        <input type="text" id="feedbackSearchInput" onkeyup="filterFeedbackTable()" placeholder="🔍 Tìm tên khách hàng, email, số điện thoại, nội dung góp ý..." style="width:100%;min-height:42px;padding:8px 14px 8px 36px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff;box-sizing:border-box">
        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;pointer-events:none">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </span>
      </div>

      <div style="flex:1;min-width:180px">
        <select id="feedbackStatusFilter" onchange="filterFeedbackTable()" style="width:100%;min-height:42px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff">
          <option value="">Tất cả trạng thái thư</option>
          <option value="chưa">Chưa phản hồi (Ưu tiên)</option>
          <option value="đã">Đã giải đáp</option>
        </select>
      </div>

      <button type="button" onclick="resetFeedbackFilter()" class="btn btn-outline" style="min-height:42px;padding:0 14px;border-radius:10px;font-size:13px;border-color:#CBD5E1;color:#64748B;background:#fff">
        Xóa Lọc
      </button>
    </div>

    <!-- BẢNG GÓP Ý RESPONSIVE -->
    <div class="bento-table-wrapper">
      <table class="data-table" id="feedbackDataTable">
        <thead>
          <tr>
            <th style="min-width:120px">Thời Gian</th>
            <th style="min-width:200px">Khách Hàng & Liên Hệ</th>
            <th style="min-width:180px">Tiêu Đề</th>
            <th style="min-width:320px">Nội Dung Góp Ý</th>
            <th style="min-width:130px">Trạng Thái</th>
            <th style="text-align:center;min-width:140px">Thao Tác</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($allFeedbacks)): ?>
            <tr>
              <td colspan="6" style="text-align:center;padding:36px;color:#94A3B8;font-size:14px">
                Chưa có thư liên hệ hoặc góp ý nào.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($allFeedbacks as $fb): ?>
              <?php
                $isPending = ($fb['TrangThai'] === 'Chưa phản hồi' || empty($fb['TrangThai']));
                $initial = mb_strtoupper(mb_substr(trim($fb['HoTen']), 0, 1, 'UTF-8'), 'UTF-8') ?: 'K';
              ?>
              <tr class="feedback-table-row bento-table-row" data-status="<?= $isPending ? 'chưa' : 'đã' ?>">
                <td style="color:#64748B;font-size:12.5px;white-space:nowrap">
                  <strong><?= date('d/m/Y', strtotime($fb['NgayGui'])) ?></strong><br>
                  <small style="color:#94A3B8"><?= date('H:i', strtotime($fb['NgayGui'])) ?></small>
                </td>

                <td>
                  <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:34px;height:34px;border-radius:50%;background:#F1F5F9;color:#0F172A;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;flex-shrink:0">
                      <?= $initial ?>
                    </div>
                    <div>
                      <strong style="color:#0F172A;font-size:13.5px"><?= e($fb['HoTen']) ?></strong><br>
                      <small style="color:#64748B">✉️ <?= e($fb['Email']) ?></small><br>
                      <small style="color:#64748B">📞 <?= e($fb['SoDienThoai']) ?></small>
                    </div>
                  </div>
                </td>

                <td>
                  <strong style="color:#1E293B;font-size:13.5px"><?= e($fb['TieuDe'] ?: 'Thư góp ý dịch vụ') ?></strong>
                </td>

                <td>
                  <div style="color:#334155;font-size:13px;line-height:1.5;max-width:340px">
                    <?= nl2br(e($fb['NoiDung'])) ?>
                  </div>
                  <?php if (!empty($fb['PhanHoi'])): ?>
                    <div style="margin-top:6px;padding:6px 10px;background:#F0FDF4;border-left:3px solid #10B981;border-radius:4px;font-size:12px;color:#065F46">
                      <strong>Đã trả lời:</strong> <?= e($fb['PhanHoi']) ?>
                    </div>
                  <?php endif; ?>
                </td>

                <td>
                  <?php if ($isPending): ?>
                    <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;background:#FEF3C7;color:#B45309;font-weight:700;border-radius:9999px;font-size:12px">
                      <span style="width:6px;height:6px;border-radius:50%;background:#F59E0B"></span>
                      Chưa phản hồi
                    </span>
                  <?php else: ?>
                    <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;background:#ECFDF5;color:#059669;font-weight:700;border-radius:9999px;font-size:12px">
                      <span style="width:6px;height:6px;border-radius:50%;background:#10B981"></span>
                      Đã phản hồi
                    </span>
                  <?php endif; ?>
                </td>

                <td style="text-align:center">
                  <div style="display:flex;gap:6px;justify-content:center;align-items:center;flex-wrap:wrap">
                    <button type="button" class="btn-view-feedback" onclick="openFeedbackDetailModal(<?= htmlspecialchars(json_encode([
                        'id' => (int)$fb['MaLH'],
                        'name' => $fb['HoTen'],
                        'email' => $fb['Email'],
                        'phone' => $fb['SoDienThoai'],
                        'date' => date('d/m/Y H:i', strtotime($fb['NgayGui'])),
                        'title' => $fb['TieuDe'] ?: 'Thư góp ý dịch vụ',
                        'content' => $fb['NoiDung'],
                        'status' => $fb['TrangThai'] ?: 'Chưa phản hồi',
                        'reply' => $fb['PhanHoi'] ?? '',
                        'isPending' => $isPending
                    ]), ENT_QUOTES, 'UTF-8') ?>)" style="background:#F8FAFC;color:#334155;border:1px solid #CBD5E1;padding:6px 10px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;transition:all 0.15s ease" onmouseover="this.style.background='#E2E8F0'" onmouseout="this.style.background='#F8FAFC'">
                      🔍 Xem
                    </button>
                    <?php if ($isPending): ?>
                      <form method="POST" action="admin.php?tab=feedback" style="margin:0">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="resolve_feedback">
                        <input type="hidden" name="ma_lh" value="<?= (int)($fb['MaLH'] ?? $fb['id'] ?? 0) ?>">
                        <input type="hidden" name="id" value="<?= (int)($fb['MaLH'] ?? $fb['id'] ?? 0) ?>">
                        <button type="submit" style="background:#0D9488;color:#fff;border:none;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;transition:transform 0.15s ease,background 0.15s ease" onmouseover="this.style.background='#0F766E'" onmouseout="this.style.background='#0D9488'">
                          ✓ Xử lý
                        </button>
                      </form>
                    <?php else: ?>
                      <span style="font-size:12px;color:#10B981;font-weight:700">✓ Đã giải quyết</span>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

  <script>
    function filterFeedbackTable() {
      const q = (document.getElementById('feedbackSearchInput')?.value || '').toLowerCase().trim();
      const statusFilter = document.getElementById('feedbackStatusFilter')?.value || '';
      const rows = document.querySelectorAll('#feedbackDataTable tbody tr.feedback-table-row');
      const matchFn = window.matchesSearch || ((t, query) => !query || t.toLowerCase().includes(query.toLowerCase()));

      rows.forEach(r => {
        const text = r.innerText;
        const rowStatus = r.getAttribute('data-status') || '';

        const matchQ = matchFn(text, q);
        let matchStatus = true;
        if (statusFilter === 'chưa') matchStatus = (rowStatus === 'chưa');
        else if (statusFilter === 'đã') matchStatus = (rowStatus === 'đã');

        r.style.display = (matchQ && matchStatus) ? '' : 'none';
      });
    }

    function resetFeedbackFilter() {
      if (document.getElementById('feedbackSearchInput')) document.getElementById('feedbackSearchInput').value = '';
      if (document.getElementById('feedbackStatusFilter')) document.getElementById('feedbackStatusFilter').value = '';
      filterFeedbackTable();
    }

    // ==========================================
    // POPUP MODAL XEM CHI TIẾT & TRẢ LỜI GÓP Ý
    // ==========================================
    function openFeedbackDetailModal(data) {
      if (!data) return;
      document.getElementById('modalFbId').value = data.id || '';
      document.getElementById('modalFbMaLhHidden').value = data.id || '';
      document.getElementById('modalFbSender').innerText = data.name || 'Khách hàng';
      document.getElementById('modalFbEmail').innerText = data.email || '—';
      document.getElementById('modalFbPhone').innerText = data.phone || '—';
      document.getElementById('modalFbDate').innerText = data.date || '—';
      document.getElementById('modalFbTitle').innerText = data.title || 'Thư góp ý dịch vụ';
      document.getElementById('modalFbContent').innerText = data.content || '';
      
      const badge = document.getElementById('modalFbStatusBadge');
      if (data.isPending) {
        badge.innerHTML = '<span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;background:#FEF3C7;color:#D97706;font-weight:700;border-radius:9999px;font-size:12px"><span style="width:6px;height:6px;border-radius:50%;background:#F59E0B"></span>Chưa phản hồi</span>';
        document.getElementById('modalFbReplyBox').style.display = 'block';
        const fbTa = document.getElementById('modalFbReplyText');
        fbTa.value = data.reply || '';
        fbTa.dispatchEvent(new Event('input', { bubbles: true }));
        document.getElementById('modalFbResolvedView').style.display = 'none';
      } else {
        badge.innerHTML = '<span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;background:#ECFDF5;color:#059669;font-weight:700;border-radius:9999px;font-size:12px"><span style="width:6px;height:6px;border-radius:50%;background:#10B981"></span>Đã phản hồi</span>';
        document.getElementById('modalFbReplyBox').style.display = 'none';
        document.getElementById('modalFbResolvedView').style.display = 'block';
        document.getElementById('modalFbResolvedText').innerText = data.reply || 'Đã xử lý & giải quyết yêu cầu.';
      }

      const modal = document.getElementById('adminFeedbackModal');
      if (modal) {
        modal.style.display = 'flex';
        modal.style.opacity = '0';
        setTimeout(() => {
          modal.style.opacity = '1';
          modal.style.transition = 'opacity 0.2s ease';
        }, 10);
      }
    }

    function closeFeedbackDetailModal() {
      const modal = document.getElementById('adminFeedbackModal');
      if (modal) {
        modal.style.opacity = '0';
        setTimeout(() => { modal.style.display = 'none'; }, 200);
      }
    }

    function openFirstPendingFeedbackModal() {
      const pendingBtn = document.querySelector('#feedbackDataTable tbody tr[data-status="chưa"] .btn-view-feedback');
      if (pendingBtn) {
        pendingBtn.click();
      } else {
        const firstBtn = document.querySelector('#feedbackDataTable tbody tr .btn-view-feedback');
        if (firstBtn) firstBtn.click();
      }
    }

    // Đóng khi click ngoài hoặc ESC (guard tránh gắn trùng listener khi chuyển tab SPA)
    if (!window._feedbackEscBound) {
      window._feedbackEscBound = true;
      window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && typeof closeFeedbackDetailModal === 'function') closeFeedbackDetailModal();
      });
    }
  </script>

  <!-- MODAL BENTO CHI TIẾT GÓP Ý -->
  <div id="adminFeedbackModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.62);z-index:99999;align-items:center;justify-content:center;padding:16px" onclick="if(event.target===this)closeFeedbackDetailModal()">
    <div style="background:#ffffff;border-radius:20px;max-width:580px;width:100%;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);border:1px solid #E2E8F0;overflow:hidden;animation:adminModalPop 0.25s cubic-bezier(0.16,1,0.3,1)">
      <!-- Modal Header -->
      <div style="padding:18px 24px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;background:#F8FAFC">
        <div style="display:flex;align-items:center;gap:10px">
          <span style="font-size:20px">📬</span>
          <div>
            <h4 style="margin:0;font-size:16px;font-weight:800;color:#0F172A">Chi Tiết Thư Góp Ý</h4>
            <span style="font-size:12px;color:#64748B" id="modalFbDate">—</span>
          </div>
        </div>
        <button type="button" onclick="closeFeedbackDetailModal()" style="background:transparent;border:none;font-size:22px;color:#64748B;cursor:pointer;line-height:1;padding:4px 8px;border-radius:8px">✕</button>
      </div>

      <!-- Modal Body -->
      <div style="padding:22px 24px;max-height:75vh;overflow-y:auto">
        <!-- Khách hàng -->
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;padding-bottom:14px;border-bottom:1px dashed #E2E8F0">
          <div>
            <strong style="font-size:15px;color:#0F172A;display:block" id="modalFbSender">—</strong>
            <span style="font-size:12.5px;color:#64748B">✉️ <span id="modalFbEmail">—</span> · 📞 <span id="modalFbPhone">—</span></span>
          </div>
          <div id="modalFbStatusBadge"></div>
        </div>

        <!-- Tiêu đề & Nội dung -->
        <div style="margin-bottom:18px">
          <label style="font-size:12px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Tiêu đề</label>
          <div id="modalFbTitle" style="font-size:14px;font-weight:700;color:#1E293B"></div>
        </div>

        <div style="margin-bottom:20px">
          <label style="font-size:12px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:6px">Nội dung từ khách hàng</label>
          <div id="modalFbContent" style="padding:14px 16px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;font-size:13.5px;color:#334155;line-height:1.6;white-space:pre-wrap"></div>
        </div>

        <!-- Form phản hồi (khi chưa giải quyết) -->
        <div id="modalFbReplyBox" style="display:none">
          <form method="POST" action="admin.php?tab=feedback" style="margin:0">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="reply_feedback">
            <input type="hidden" name="id" id="modalFbId" value="">
            <input type="hidden" name="ma_lh" id="modalFbMaLhHidden" value="">
            
            <label for="modalFbReplyText" style="font-size:12px;font-weight:700;color:#2D0212;display:block;margin-bottom:6px">
              💬 Soạn phản hồi cho khách hàng <span style="font-weight:500;color:#7A4B5C">(tối đa 300 ký tự)</span>:
            </label>
            <div class="ll-stage" data-letter-limit="300" data-letter-near="35">
              <div class="ll-card">
                <div class="ll-area">
                  <textarea name="noi_dung_phan_hoi" id="modalFbReplyText" rows="3" class="ll-ta" aria-describedby="llCountAdminFb" spellcheck="false" autocomplete="off" placeholder="Nhập câu trả lời hoặc ghi chú giải quyết..."></textarea>
                  <div class="ll-mirror" aria-hidden="true"></div>
                </div>
                <div class="ll-foot">
                  <svg class="ll-meter" viewBox="0 0 24 24" aria-hidden="true"><circle class="ll-track" cx="12" cy="12" r="9"/><circle class="ll-fill" cx="12" cy="12" r="9" pathLength="1"/></svg>
                  <span class="ll-count" id="llCountAdminFb" aria-live="polite">300</span>
                  <span class="ll-hint">ký tự còn lại</span>
                  <div style="margin-left:auto;display:flex;gap:8px;flex-wrap:wrap">
                    <button type="submit" name="action" value="resolve_feedback" style="background:#F1F5F9;color:#334155;border:1px solid #CBD5E1;padding:7px 12px;border-radius:10px;font-size:12px;font-weight:700;cursor:pointer">
                      ✓ Đánh dấu xử lý
                    </button>
                    <button type="submit" class="ll-post" style="background:#0D9488;color:#fff;border:none;padding:7px 14px;border-radius:10px;font-size:12px;font-weight:700;cursor:pointer">
                      🚀 Gửi &amp; Hoàn tất
                    </button>
                  </div>
                </div>
              </div>
              <div class="ll-pile" aria-hidden="true"></div>
            </div>
          </form>
        </div>

        <!-- Xem phản hồi đã có -->
        <div id="modalFbResolvedView" style="display:none;background:#F0FDF4;border:1px solid #BBF7D0;border-radius:12px;padding:14px 16px">
          <strong style="color:#166534;font-size:13px;display:block;margin-bottom:4px">✅ Phản hồi của ban quản trị:</strong>
          <p id="modalFbResolvedText" style="margin:0;font-size:13px;color:#15803D;line-height:1.5"></p>
        </div>
      </div>
    </div>
  </div>

  <style>
    @keyframes adminModalPop {
      0% { transform: scale(0.95); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }
  </style>
<?php endif; ?>
