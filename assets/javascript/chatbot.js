// ============================================
// CHATBOT WIDGET - Bệnh viện A Thái Nguyên
// ============================================

document.addEventListener("DOMContentLoaded", function () {
    // Tạo HTML cho chatbot
    const chatbotHTML = `
        <!-- Nút mở chatbot -->
        <button class="chatbot-toggle" id="chatbot-toggle" title="Chat với trợ lý ảo">
            <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/></svg>
            <span class="badge">1</span>
        </button>

        <!-- Cửa sổ chat -->
        <div class="chatbot-container" id="chatbot-container">
            <div class="chatbot-header">
                <div class="chatbot-header-info">
                    <div class="avatar">🏥</div>
                    <div>
                        <div class="name">Trợ lý Bệnh viện A</div>
                        <div class="status">● Đang hoạt động</div>
                    </div>
                </div>
                <button class="chatbot-close" id="chatbot-close">&times;</button>
            </div>

            <div class="chatbot-messages" id="chatbot-messages">
                <!-- Tin nhắn chào mừng -->
                <div class="chat-message bot">
                    Xin chào! 👋 Tôi là trợ lý ảo của Bệnh viện A Thái Nguyên. Tôi có thể giúp bạn tra cứu thông tin chuyên khoa, dịch vụ và hướng dẫn đặt lịch khám.
                    <span class="time">${getCurrentTime()}</span>
                </div>
            </div>

            <div class="quick-suggestions" id="quick-suggestions">
                <button onclick="sendQuickMessage('Có những chuyên khoa nào?')">📋 Chuyên khoa</button>
                <button onclick="sendQuickMessage('Dịch vụ khám bệnh')">💰 Dịch vụ & Giá</button>
                <button onclick="sendQuickMessage('Làm thế nào để đặt lịch?')">📅 Đặt lịch</button>
                <button onclick="sendQuickMessage('Địa chỉ bệnh viện')">🏥 Liên hệ</button>
            </div>

            <div class="chatbot-input">
                <input type="text" id="chatbot-input-field" placeholder="Nhập câu hỏi..." autocomplete="off">
                <button id="chatbot-send" title="Gửi">
                    <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                </button>
            </div>
        </div>
    `;

    // Chèn chatbot vào body
    document.body.insertAdjacentHTML('beforeend', chatbotHTML);

    // Elements
    const toggleBtn = document.getElementById('chatbot-toggle');
    const container = document.getElementById('chatbot-container');
    const closeBtn = document.getElementById('chatbot-close');
    const inputField = document.getElementById('chatbot-input-field');
    const sendBtn = document.getElementById('chatbot-send');
    const messagesDiv = document.getElementById('chatbot-messages');

    // Toggle chatbot
    toggleBtn.addEventListener('click', () => {
        container.classList.toggle('active');
        const badge = toggleBtn.querySelector('.badge');
        if (badge) badge.style.display = 'none';
        inputField.focus();
    });

    closeBtn.addEventListener('click', () => {
        container.classList.remove('active');
    });

    // Gửi tin nhắn
    sendBtn.addEventListener('click', sendMessage);
    inputField.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });

    function sendMessage() {
        const message = inputField.value.trim();
        if (!message) return;

        // Hiển thị tin nhắn user
        addMessage(message, 'user');
        inputField.value = '';

        // Hiển thị typing indicator
        showTyping();

        // Xác định đường dẫn API dựa trên vị trí trang hiện tại
        let apiPath = './admin/ajax/chatbot_api.php';
        const currentPath = window.location.pathname;
        if (currentPath.includes('/views/customer/')) {
            apiPath = '../../admin/ajax/chatbot_api.php';
        } else if (currentPath.includes('/admin/')) {
            apiPath = './ajax/chatbot_api.php';
        }

        // Gọi API
        fetch(apiPath, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'message=' + encodeURIComponent(message)
        })
        .then(response => response.json())
        .then(data => {
            hideTyping();
            if (data.success) {
                addMessage(data.tra_loi, 'bot');
            } else {
                addMessage('Xin lỗi, đã có lỗi xảy ra. Vui lòng thử lại.', 'bot');
            }
        })
        .catch(error => {
            hideTyping();
            console.error('Chatbot error:', error);
            addMessage('Xin lỗi, không thể kết nối đến máy chủ. Vui lòng thử lại sau.', 'bot');
        });
    }

    function addMessage(text, sender) {
        const msgDiv = document.createElement('div');
        msgDiv.className = `chat-message ${sender}`;
        msgDiv.innerHTML = `${formatMessage(text)}<span class="time">${getCurrentTime()}</span>`;
        messagesDiv.appendChild(msgDiv);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }

    function showTyping() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'typing-indicator';
        typingDiv.id = 'typing-indicator';
        typingDiv.innerHTML = '<span></span><span></span><span></span>';
        messagesDiv.appendChild(typingDiv);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }

    function hideTyping() {
        const typing = document.getElementById('typing-indicator');
        if (typing) typing.remove();
    }

    function formatMessage(text) {
        // Bold: **text** → <strong>text</strong>
        text = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        // Newline
        text = text.replace(/\n/g, '<br>');
        return text;
    }
});

function getCurrentTime() {
    const now = new Date();
    return now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
}

function sendQuickMessage(msg) {
    const inputField = document.getElementById('chatbot-input-field');
    inputField.value = msg;
    document.getElementById('chatbot-send').click();
}
