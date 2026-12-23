<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$activeTab     = $activeTab ?? 'ai_logs';
$recentAILogs  = $recentAILogs ?? [];
$aiTotalCalls  = $aiTotalCalls ?? count($recentAILogs);
?>
<?php if ($activeTab === 'ai_logs'): ?>

  <div class="bento-panel" style="padding:24px">
    
    <!-- HEADER -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px">
      <div>
        <h3 style="margin:0;font-size:19px;color:#0F172A;font-weight:900;letter-spacing:-0.01em">
          🤖 Nhật Ký Tương Tác Trợ Lý Bếp Trưởng AI
        </h3>
        <p style="margin:4px 0 0;font-size:13px;color:#64748B">Theo dõi các câu hỏi thực tế của khách hàng và nội dung tư vấn thực đơn tự động của AI engine.</p>
      </div>
      <span style="font-size:12.5px;font-weight:700;color:#059669;background:#ECFDF5;padding:6px 14px;border-radius:9999px;border:1px solid #A7F3D0">
        ● Trực Tuyến Sẵn Sàng
      </span>
    </div>

    <!-- BỘ TÌM KIẾM NHẬT KÝ AI THÔNG MINH (CHUYÊN BIỆT, 0 LAG) -->
    <div class="bento-filter-bar">
      <div style="flex:2;min-width:240px;position:relative">
        <input type="text" id="aiLogSearchInput" onkeyup="filterAILogTable()" placeholder="🔍 Tìm câu hỏi khách hàng, từ khóa món ăn, calo, sốt..." style="width:100%;min-height:42px;padding:8px 14px 8px 36px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff;box-sizing:border-box">
        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;pointer-events:none">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </span>
      </div>

      <div style="flex:1;min-width:180px">
        <select id="aiTopicFilter" onchange="filterAILogTable()" style="width:100%;min-height:42px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:10px;font-size:13.5px;background:#fff">
          <option value="">Tất cả chủ đề câu hỏi</option>
          <option value="calo">Eat Clean &amp; Tính Calo</option>
          <option value="mâm">Mâm Cơm Gia Đình</option>
          <option value="sốt">Sốt Ướp &amp; Cách Dùng</option>
          <option value="bảo quản">Bảo Quản &amp; Độ Tươi</option>
        </select>
      </div>

      <button type="button" onclick="resetAILogFilter()" class="btn btn-outline" style="min-height:42px;padding:0 14px;border-radius:10px;font-size:13px;border-color:#CBD5E1;color:#64748B;background:#fff">
        Xóa Lọc
      </button>
    </div>

    <!-- BẢNG NHẬT KÝ AI RESPONSIVE -->
    <div class="bento-table-wrapper">
      <table class="data-table" id="aiLogsDataTable">
        <thead>
          <tr>
            <th style="min-width:60px">ID</th>
            <th style="min-width:260px">Câu Hỏi Khách Hàng</th>
            <th style="min-width:380px">Phản Hồi Từ Bếp Trưởng AI</th>
            <th style="min-width:130px">Thời Gian</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentAILogs)): ?>
            <tr>
              <td colspan="4" style="text-align:center;padding:36px;color:#94A3B8;font-size:14px">
                Chưa có dữ liệu nhật ký trò chuyện AI nào được lưu lại.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($recentAILogs as $l): ?>
              <?php
                $answerText = (string)($l['CauTraLoi'] ?: $l['TraLoi'] ?: $l['KetQuaGoiY'] ?: $l['PhanHoiAI'] ?: '');
              ?>
              <tr class="ai-log-table-row bento-table-row">
                <td style="color:#64748B;font-size:13px;font-weight:700">
                  #<?= $l['MaLog'] ?>
                </td>

                <td>
                  <div style="background:#FFF5F8;border:1px solid #FED7E2;padding:10px 14px;border-radius:12px;color:#880737;font-weight:700;font-size:13.5px;line-height:1.45;display:inline-block;max-width:320px">
                    💬 <?= e($l['CauHoi']) ?>
                  </div>
                </td>

                <td>
                  <div style="background:#F8FAFC;border:1px solid #E2E8F0;padding:12px 16px;border-radius:12px;color:#1E293B;font-size:13px;line-height:1.6;position:relative">
                    <div style="font-weight:800;font-size:11.5px;color:#0D9488;text-transform:uppercase;margin-bottom:4px;display:flex;align-items:center;gap:6px">
                      <span>👨‍🍳 Bếp Trưởng 9MEAL AI</span>
                    </div>
                    <div>
                      <?= nl2br(e($answerText)) ?>
                    </div>
                  </div>
                </td>

                <td style="color:#64748B;font-size:12.5px;white-space:nowrap">
                  <strong><?= date('d/m/Y', strtotime($l['ThoiGian'])) ?></strong><br>
                  <small style="color:#94A3B8"><?= date('H:i:s', strtotime($l['ThoiGian'])) ?></small>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

  <script>
    function filterAILogTable() {
      const q = (document.getElementById('aiLogSearchInput')?.value || '').toLowerCase().trim();
      const topic = (document.getElementById('aiTopicFilter')?.value || '').toLowerCase().trim();
      const rows = document.querySelectorAll('#aiLogsDataTable tbody tr.ai-log-table-row');
      const matchFn = window.matchesSearch || ((t, query) => !query || t.toLowerCase().includes(query.toLowerCase()));

      rows.forEach(r => {
        const text = r.innerText;
        const matchQ = matchFn(text, q);
        const matchTopic = !topic || matchFn(text, topic);
        r.style.display = (matchQ && matchTopic) ? '' : 'none';
      });
    }

    function resetAILogFilter() {
      if (document.getElementById('aiLogSearchInput')) document.getElementById('aiLogSearchInput').value = '';
      if (document.getElementById('aiTopicFilter')) document.getElementById('aiTopicFilter').value = '';
      filterAILogTable();
    }
  </script>
<?php endif; ?>
