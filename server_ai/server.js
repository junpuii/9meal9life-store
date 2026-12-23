/**
 * =============================================================================
 * SERVER: server_ai/server.js
 * FRESH AI MARKET - TRỢ LÝ BẾP TRƯỞNG THÔNG MINH (NODE.JS & GEMINI 3.5 FLASH)
 * ĐỒ ÁN HỆ THỐNG BÁN LẺ THỰC PHẨM & CẨM NANG ẨM THỰC - NHÓM 09 VAA
 * =============================================================================
 */

const express = require('express');
const cors = require('cors');
const mysql = require('mysql2/promise');
const https = require('https');

const app = express();
const PORT = process.env.PORT || 5000;
const GEMINI_API_KEY = process.env.GEMINI_API_KEY || '';

const allowedOrigins = (process.env.CORS_ORIGINS || 'http://localhost,http://127.0.0.1,http://localhost:8000,http://127.0.0.1:8000,http://localhost:8080,http://127.0.0.1:8080')
    .split(',')
    .map(s => s.trim())
    .filter(Boolean);

app.use(cors({
    origin: (origin, cb) => {
        if (!origin) return cb(null, true);
        if (allowedOrigins.includes(origin) || /^https?:\/\/(localhost|127\.0\.0\.1)(:\d+)?$/i.test(origin)) {
            return cb(null, true);
        }
        return cb(new Error('Origin not allowed by CORS'));
    }
}));
app.use(express.json({ limit: '16kb' }));

// Rate limit theo IP chống spam đốt quota API AI (tối đa 25 request / 5 phút)
const aiRateLimitMap = new Map();
function checkAiRateLimit(req, res, next) {
    const ip = req.ip || req.socket?.remoteAddress || 'unknown';
    const now = Date.now();
    const windowMs = 5 * 60 * 1000;
    const maxHits = 25;
    const hits = (aiRateLimitMap.get(ip) || []).filter(t => now - t < windowMs);
    if (hits.length >= maxHits) {
        return res.status(429).json({
            success: false,
            reply: 'Bạn gửi yêu cầu quá nhanh. Vui lòng đợi vài phút rồi thử lại nhé!'
        });
    }
    hits.push(now);
    aiRateLimitMap.set(ip, hits);
    next();
}

// 1. Kết nối CSDL MySQL (XAMPP default)
const dbConfig = {
    host: process.env.DB_HOST || 'localhost',
    user: process.env.DB_USER || 'root',
    password: process.env.DB_PASSWORD || '',
    database: process.env.DB_NAME || 'csdl_tiem_an_vat',
    port: 3306,
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0
};

const pool = mysql.createPool(dbConfig);

// 2. Cơ chế Dynamic Context Injection từ MySQL
async function getInventoryContext() {
    try {
        const [categories] = await pool.query('SELECT MaDM, TenDM, MoTa FROM danhmuc ORDER BY ThuTu, MaDM');
        const [products] = await pool.query('SELECT MaSP, TenSP, MaDM, GiaBan, DonViTinh, LoaiSP, Calo, ThoiGianNau, ThanhPhan FROM sanpham ORDER BY MaDM, MaSP');

        let context = "DANH MỤC THỰC PHẨM ĐANG KINH DOANH:\n";
        categories.forEach(c => {
            context += `- [DM ${c.MaDM}] ${c.TenDM}: ${c.MoTa || 'Thực phẩm tươi sạch'}\n`;
        });

        context += "\nDANH SÁCH SẢN PHẨM & NGUYÊN LIỆU TRONG KHO (GIÁ BÁN, ĐƠN VỊ TÍNH, CALO, NẤU NHANH):\n";
        products.forEach(p => {
            const priceVND = Number(p.GiaBan).toLocaleString('vi-VN') + 'đ';
            const calo = p.Calo ? `${p.Calo} Kcal` : '450 Kcal';
            const time = p.ThoiGianNau ? `${p.ThoiGianNau} phút` : '9 phút';
            const unit = p.DonViTinh || 'khay';
            context += `• ${p.TenSP} (${p.MaSP}) | Giá: ${priceVND}/${unit} | Calo: ${calo} | Nấu: ${time}\n`;
        });

        return context;
    } catch (err) {
        console.error("Lỗi truy vấn CSDL để nạp context:", err.message);
        return "Kho hàng hiện có nhiều sản phẩm thực phẩm tươi sạch, thịt bò, thịt heo, tôm cá biển, rau củ, nấm tươi và các loại sốt độc quyền 9MEAL.";
    }
}

// 3. Hàm gọi Google Gemini API
async function callGeminiFlash(systemPrompt, userMessage) {
    const candidateModels = ['gemini-3.5-flash', 'gemini-3.7-flash', 'gemini-flash-latest'];

    for (const model of candidateModels) {
        try {
            const url = `https://generativelanguage.googleapis.com/v1beta/models/${model}:generateContent?key=${GEMINI_API_KEY}`;
            const payload = JSON.stringify({
                systemInstruction: {
                    parts: [{ text: systemPrompt }]
                },
                contents: [
                    {
                        parts: [{ text: userMessage }]
                    }
                ],
                generationConfig: {
                    temperature: 0.6
                }
            });

            const responseText = await new Promise((resolve, reject) => {
                const req = https.request(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Content-Length': Buffer.byteLength(payload)
                    },
                    timeout: 15000
                }, (res) => {
                    let data = '';
                    res.on('data', chunk => data += chunk);
                    res.on('end', () => {
                        if (res.statusCode === 200) {
                            try {
                                const parsed = JSON.parse(data);
                                const reply = parsed.candidates?.[0]?.content?.parts?.[0]?.text;
                                resolve(reply);
                            } catch (e) {
                                reject(e);
                            }
                        } else {
                            reject(new Error(`HTTP ${res.statusCode}: ${data}`));
                        }
                    });
                });

                req.on('error', reject);
                req.on('timeout', () => {
                    req.destroy();
                    reject(new Error('Gemini API timeout'));
                });

                req.write(payload);
                req.end();
            });

            if (responseText) {
                return { reply: responseText, model };
            }
        } catch (e) {
            console.warn(`Thử model ${model} thất bại: ${e.message}`);
        }
    }

    throw new Error('Tất cả các model Gemini Flash đều không phản hồi');
}

// 4. API Health Check
app.get('/api/ai/health', (req, res) => {
    res.json({
        status: 'online',
        service: 'Fresh AI Chef Assistant',
        version: '2.0.0',
        timestamp: new Date().toISOString()
    });
});

// 5. API Chat Endpoint: POST /api/ai/chat
app.post('/api/ai/chat', checkAiRateLimit, async (req, res) => {
    const question = String(req.body.question || req.body.message || '').trim().slice(0, 1000);
    const sessionId = req.body.sessionId || req.body.session_id || 'sess_' + Date.now();
    const maKH = req.body.userId || req.body.maKH || null;

    if (!question) {
        return res.status(400).json({
            success: false,
            reply: 'Dạ Bếp Trưởng chưa nhận được tin nhắn, bạn gửi lại giúp em nhé!'
        });
    }

    // Câu từ chối tuyệt đối theo quy tắc số 2
    const exactRejection = 'Xin lỗi bạn nha, mình chỉ hỗ trợ các thông tin xoay quanh hệ thống bán lẻ thực phẩm và cẩm nang ẩm thực của Fresh AI Market thôi. Bạn cần tư vấn món ăn hay mua nguyên liệu gì cứ hỏi mình nhé!';

    // Kiểm tra nhanh các từ khóa lạc đề nghiêm trọng
    const offTopicStrict = ['viết code', 'lập trình', 'javascript', 'python', 'giải toán', 'đạo hàm', 'chính trị', 'thời tiết hôm nay', 'bóng đá c1'];
    const lowerQ = question.toLowerCase();
    for (const kw of offTopicStrict) {
        if (lowerQ.includes(kw)) {
            // Lưu log và trả lời ngay
            try {
                await pool.query(
                    `INSERT INTO lichsu_ai (MaPhien, MaKH, LoaiTieuChuan, CauHoi, PhanHoiAI, ThoiGian, SessionId, TraLoi, CauTraLoi, PhanLoai)
                     VALUES (?, ?, 'Chatbox', ?, ?, NOW(), ?, ?, ?, 'Ngoài phạm vi')`,
                    [sessionId, maKH, question, exactRejection, sessionId, exactRejection, exactRejection]
                );
            } catch (err) {}

            return res.json({
                success: true,
                reply: exactRejection,
                model: 'guardrail-shield'
            });
        }
    }

    try {
        // Nạp bối cảnh thực tế từ CSDL
        const inventoryContext = await getInventoryContext();

        // Xây dựng System Prompt chuẩn xác theo yêu cầu
        const systemPrompt = `Bạn là Trợ lý Bếp trưởng thông minh và chuyên gia dinh dưỡng của hệ thống 'Fresh AI Market' (Hệ thống bán lẻ thực phẩm và tích hợp AI gợi ý cẩm nang ẩm thực - Nhóm 09 VAA).

NGỮ CẢNH HỆ THỐNG & KHO HÀNG HIỆN TẠI:
${inventoryContext}

QUY TẮC HOẠT ĐỘNG:
1. Tương tác linh hoạt, tự nhiên (Khi câu hỏi CÓ liên quan):
- Miễn là câu hỏi, ý định, từ lóng hoặc ngữ cảnh của người dùng có liên quan đến thực phẩm, nấu ăn, đi chợ, cẩm nang ẩm thực, công thức món ăn, giá cả, cách bảo quản rau củ/thịt cá, hoặc các sản phẩm có bán trên website, bạn được tự do trò chuyện, tư vấn một cách linh hoạt, thân thiện, thông minh như một đầu bếp thực thụ.
- Không trả lời rập khuôn máy móc. Nếu khách hỏi ngắn gọn hoặc dùng từ đời thường, hãy bắt nhịp mượt mà và tận dụng kho dữ liệu thực phẩm ở trên để tư vấn món ăn hoặc gợi ý nguyên liệu mua kèm (Recipe-to-Cart).
- Các câu chào hỏi xã giao mở đầu (như 'hi', 'alo', 'hôm nay nấu món gì ngon', 'có bán thịt bò không') được tính là hợp lệ, hãy chào lại tự nhiên và tư vấn nhiệt tình.

2. Chặn ngoài luồng (Khi câu hỏi KHÔNG liên quan):
- Nếu người dùng hỏi về các chủ đề hoàn toàn tách biệt với thực phẩm, nấu nướng và dịch vụ bán lẻ của trang web (ví dụ: thời tiết ngoài lề, chính trị, giải toán hộ, viết code lập trình, hỏi chuyện đời tư, bóng đá...), tuyệt đối KHÔNG giải thích dài dòng và BẮT BUỘC phải xuất ra nguyên văn duy nhất câu phản hồi sau, không thêm bớt bất kỳ ký tự nào:
'Xin lỗi bạn nha, mình chỉ hỗ trợ các thông tin xoay quanh hệ thống bán lẻ thực phẩm và cẩm nang ẩm thực của Fresh AI Market thôi. Bạn cần tư vấn món ăn hay mua nguyên liệu gì cứ hỏi mình nhé!'`;

        // Gọi Gemini Flash
        const { reply, model } = await callGeminiFlash(systemPrompt, question);

        // Lưu vết lịch sử vào bảng LICHSU_AI
        try {
            await pool.query(
                `INSERT INTO lichsu_ai (MaPhien, MaKH, LoaiTieuChuan, CauHoi, PhanHoiAI, ThoiGian, SessionId, TraLoi, CauTraLoi, PhanLoai)
                 VALUES (?, ?, 'Chatbox', ?, ?, NOW(), ?, ?, ?, 'Bếp trưởng Fresh AI')`,
                [sessionId, maKH, question, reply, sessionId, reply, reply]
            );
        } catch (dbErr) {
            console.error("Lỗi ghi log LICHSU_AI:", dbErr.message);
        }

        res.json({
            success: true,
            reply: reply,
            model: model,
            timestamp: new Date().toISOString()
        });

    } catch (err) {
        console.error("Lỗi xử lý AI chat:", err.message);

        // Fallback cứu hộ thông minh khi mạng Google lag
        let fallbackReply = "Dạ Bếp Trưởng Fresh AI Market xin chào quý khách! Hôm nay tiệm có sẵn Set Ba Chỉ Kho Tiêu, Set Canh Chua Cá Bớp tươi rói và Bắp Bò Úc thái lát mỏng. Quý khách muốn em tư vấn món ngon gì cho bữa cơm hôm nay ạ?";

        res.json({
            success: true,
            reply: fallbackReply,
            model: 'fresh-ai-offline-knowledge'
        });
    }
});

app.listen(PORT, () => {
    console.log(`=======================================================`);
    console.log(`🚀 FRESH AI CHEF ASSISTANT SERVER RUNNING ON PORT ${PORT}`);
    console.log(`📡 Endpoint: http://localhost:${PORT}/api/ai/chat`);
    console.log(`🛡️ Model: Google Gemini Flash (temperature: 0.6)`);
    console.log(`=======================================================`);
});
