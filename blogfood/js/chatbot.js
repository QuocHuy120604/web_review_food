// === THAY ĐỔI 2 URL WEBHOOK DƯỚI ĐÂY BẰNG WEBHOOK THỰC TẾ TRONG N8N ===
const CHATBOT_WEBHOOK_URL = "http://localhost:5678/webhook/chatbot";
const SYNC_DATA_WEBHOOK_URL = "http://localhost:5678/webhook/blog-sync";

document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("chatbot-toggle");
    const container = document.getElementById("chatbot-container");
    const closeBtn = document.getElementById("chatbot-close");
    const input = document.getElementById("chatbot-input");
    const sendBtn = document.getElementById("chatbot-send");
    const messages = document.getElementById("chatbot-messages");

    if (!toggle || !container || !closeBtn || !input || !sendBtn || !messages) {
        console.error("Chatbot: Thiếu phần tử DOM");
        return;
    }

    // === LẤY VÀ LƯU LỊCH SỬ TIN NHẮN TRONG LOCALSTORAGE (để giữ sau F5) ===
    function loadChatHistory() {
        const history = localStorage.getItem("chatbotHistory");
        if (history) {
            const msgs = JSON.parse(history);
            msgs.forEach(msg => appendMessage(msg.text, msg.sender, false)); // false = không lưu lại
        }
    }

    function saveChatHistory() {
        const msgs = Array.from(messages.children).map(div => ({
            text: div.textContent,
            sender: div.classList.contains("user-message") ? "user" : "bot"
        }));
        localStorage.setItem("chatbotHistory", JSON.stringify(msgs));
    }

    // === HIỂN THỊ TIN NHẮN ===
    function appendMessage(text, sender, save = true) {
        const div = document.createElement("div");
        div.className = `message ${sender}-message`;
        div.textContent = text;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;

        if (save) saveChatHistory();
    }

    // === LỜI CHÀO CHỈ HIỆN 1 LẦN DUY NHẤT TRONG TOÀN BỘ TRÌNH DUYỆT ===
    function showWelcomeMessage() {
        if (localStorage.getItem("chatbotEverWelcomed") === "true") return;

        appendMessage(
            "Chào bạn! Mình là Bot Ẩm Thực đây 🍲\nHỏi mình về bài hot nhất, món ngon đang trending hay gợi ý công thức nào nhé!",
            "bot"
        );
        localStorage.setItem("chatbotEverWelcomed", "true");
    }

    // === MỞ CHATBOT ===
    function openChatbot() {
        container.classList.add("open");
        input.focus();
        sessionStorage.setItem("chatbotWasOpen", "true");

        // Chỉ hiện lời chào nếu chưa từng chào (localStorage, không reset khi F5)
        setTimeout(showWelcomeMessage, 600);
    }

    // === ĐÓNG CHATBOT ===
    function closeChatbot(e) {
        if (e) e.stopPropagation();
        container.classList.remove("open");
        sessionStorage.setItem("chatbotWasOpen", "false");
    }

    // === SỰ KIỆN CLICK ===
    toggle.addEventListener("click", (e) => {
        e.stopPropagation();
        container.classList.contains("open") ? closeChatbot() : openChatbot();
    });

    closeBtn.addEventListener("click", (e) => closeChatbot(e));

    document.addEventListener("click", (e) => {
        if (container.classList.contains("open") &&
            !container.contains(e.target) &&
            !toggle.contains(e.target)) {
            closeChatbot();
        }
    });

    container.addEventListener("click", (e) => e.stopPropagation());

    // === KHÔI PHỤC TRẠNG THÁI SAU F5 ===
    loadChatHistory(); // Khôi phục lịch sử tin nhắn cũ

    if (sessionStorage.getItem("chatbotWasOpen") === "true") {
        openChatbot(); // Mở lại chatbot + hiện lời chào nếu chưa từng chào
    } else {
        // Nếu chưa mở lần nào → hiện lời chào khi lần đầu click
        toggle.addEventListener("click", function firstOpen() {
            if (!container.classList.contains("open")) {
                setTimeout(showWelcomeMessage, 600);
                toggle.removeEventListener("click", firstOpen);
            }
        });
    }

    // === GỬI TIN NHẮN ===
    function sendMessage() {
        const text = input.value.trim();
        if (!text) return;

        appendMessage(text, "user");
        input.value = "";
        input.placeholder = "Đang suy nghĩ...";
        input.disabled = true;
        sendBtn.disabled = true;

        fetch(CHATBOT_WEBHOOK_URL, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ chatInput: text })
        })
            .then(response => {
                if (!response.ok) throw new Error("Network error");
                return response.json();
            })
            .then(data => {
                const reply = data.reply || data.answer || "Hihi mình chỉ chuyên về món ngon thôi nha 🍜";
                appendMessage(reply, "bot");
            })
            .catch(err => {
                console.error(err);
                appendMessage("Oops! Có lỗi kết nối rồi, thử lại sau ít phút nhé 😅", "bot");
            })
            .finally(() => {
                input.placeholder = "Hỏi mình về món ngon nào...";
                input.disabled = false;
                sendBtn.disabled = false;
                input.focus();
            });
    }

    sendBtn.addEventListener("click", sendMessage);
    input.addEventListener("keypress", (e) => {
        if (e.key === "Enter" && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
});

// === HÀM SYNC DỮ LIỆU TỪ PHP ===
function syncBlogData(postData) {
    fetch(SYNC_DATA_WEBHOOK_URL, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(postData)
    })
        .then(res => res.json())
        .then(data => console.log("Sync success:", data))
        .catch(err => console.error("Sync error:", err));
}