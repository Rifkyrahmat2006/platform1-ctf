<!-- AI Chatbot Widget
@if(auth()->check())
<div id="ai-chatbot-container" style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;">
    
    <!-- Chat Window (Hidden by default) -->
    <div id="ai-chat-window" class="chatbot-window" style="display: none;">
        <div class="chatbot-header">
            <div class="d-flex align-items-center gap-2">
                <div class="chatbot-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <h6 class="mb-0 fw-bold">AI Assistant</h6>
            </div>
            <button type="button" class="chatbot-close" id="close-chat-btn" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="chatbot-body" id="chat-history">
            <!-- Welcome Message -->
            <div class="d-flex flex-column align-items-start mb-3">
                <div class="chat-message ai-message">
                    👋 Halo! Saya asisten AI Anda. Ada yang bisa saya bantu terkait data ERP atau tugas admin hari ini?
                </div>
                <small class="message-label">AI Assistant</small>
            </div>
        </div>

        <div class="chatbot-footer">
            <form id="chat-form" class="d-flex gap-2 align-items-center">
                <input type="text" id="chat-input" class="chatbot-input" placeholder="Tulis pesan..." autocomplete="off">
                <button type="submit" class="chatbot-send">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button id="ai-fab" class="chatbot-fab">
        <i class="fas fa-comment-dots"></i>
    </button>
</div>

<style>
    /* Modern Clean Chatbot */
    .chatbot-window {
        width: 400px;
        max-width: calc(100vw - 60px);
        height: 550px;
        max-height: calc(100vh - 120px);
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(28, 200, 138, 0.15), 0 2px 8px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: slideUp 0.3s ease-out;
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .chatbot-header {
        background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
        color: white;
        padding: 18px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .chatbot-icon {
        width: 36px;
        height: 36px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }
    
    .chatbot-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        color: white;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .chatbot-close:hover {
        background: rgba(255, 255, 255, 0.3);
    }
    
    .chatbot-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        background: #f8f9fc;
    }
    
    .chat-message {
        padding: 12px 16px;
        border-radius: 16px;
        max-width: 80%;
        font-size: 0.9rem;
        line-height: 1.5;
        word-wrap: break-word;
    }
    
    .chat-message.user-message {
        background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
        color: white;
        border-bottom-right-radius: 4px;
        box-shadow: 0 2px 8px rgba(28, 200, 138, 0.25);
    }
    
    .chat-message.ai-message {
        background: white;
        color: #2d3748;
        border-bottom-left-radius: 4px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }
    
    .chat-message strong {
        font-weight: 600;
        color: inherit;
    }
    
    .chat-message ul,
    .chat-message ol {
        margin: 8px 0;
        padding-left: 20px;
    }
    
    .chat-message li {
        margin-bottom: 4px;
    }
    
    .message-label {
        font-size: 0.7rem;
        color: #a0aec0;
        margin-top: 4px;
        margin-left: 4px;
    }
    
    .chatbot-footer {
        padding: 16px 20px;
        background: white;
        border-top: 1px solid #e8ecef;
    }
    
    .chatbot-input {
        flex: 1;
        border: 2px solid #e8ecef;
        border-radius: 24px;
        padding: 10px 18px;
        font-size: 0.9rem;
        outline: none;
        transition: all 0.2s;
        background: #f8f9fc;
    }
    
    .chatbot-input:focus {
        border-color: #1cc88a;
        background: white;
        box-shadow: 0 0 0 3px rgba(28, 200, 138, 0.1);
    }
    
    .chatbot-send {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: none;
        background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(28, 200, 138, 0.25);
    }
    
    .chatbot-send:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(28, 200, 138, 0.35);
    }
    
    .chatbot-send:active {
        transform: scale(0.95);
    }
    
    .chatbot-fab {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: none;
        background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        box-shadow: 0 4px 16px rgba(28, 200, 138, 0.3);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: auto;
        margin-top: 16px;
    }
    
    .chatbot-fab:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 24px rgba(28, 200, 138, 0.4);
    }
    
    .chatbot-fab:active {
        transform: scale(0.95);
    }
    
    .chatbot-body::-webkit-scrollbar {
        width: 6px;
    }
    
    .chatbot-body::-webkit-scrollbar-track {
        background: transparent;
    }
    
    .chatbot-body::-webkit-scrollbar-thumb {
        background: rgba(28, 200, 138, 0.2);
        border-radius: 3px;
    }
    
    .chatbot-body::-webkit-scrollbar-thumb:hover {
        background: rgba(28, 200, 138, 0.4);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fab = document.getElementById('ai-fab');
    const chatWindow = document.getElementById('ai-chat-window');
    const closeBtn = document.getElementById('close-chat-btn');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const chatHistory = document.getElementById('chat-history');

    // Toggle Chat Window
    fab.addEventListener('click', () => {
        if (chatWindow.style.display === 'none') {
            chatWindow.style.display = 'flex';
            fab.style.display = 'none';
            scrollToBottom();
        }
    });

    closeBtn.addEventListener('click', () => {
        chatWindow.style.display = 'none';
        fab.style.display = 'flex';
    });

    // Load History from LocalStorage
    const savedHistory = JSON.parse(localStorage.getItem('ai_chat_history')) || [];
    // Render saved history (skip if empty, keeping welcome message)
    if (savedHistory.length > 0) {
        // Clear default welcome message if we have history? 
        // Or maybe keep it. Let's append history after welcome or clear everything.
        // Let's clear for now to avoid duplicates if we re-render.
        chatHistory.innerHTML = ''; 
        
        // Re-add welcome message if history is cleared or just append?
        // Let's just render history.
        savedHistory.forEach(msg => appendMessage(msg.text, msg.sender, false));
    } else {
        // Ensure welcome message is there if no history
         if (chatHistory.children.length === 0) {
             appendMessage('Halo! Saya asisten AI Anda. Ada yang bisa saya bantu terkait data ERP atau tugas admin hari ini?', 'ai', false);
         }
    }

    // Handle Form Submit
    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = chatInput.value.trim();
        if (!message) return;

        // Add User Message
        appendMessage(message, 'user');
        chatInput.value = '';
        
        // Show Loading
        const loadingId = showLoading();

        try {
            // Prepare history for API
            const historyContext = savedHistory.slice(-10); // Send last 10 messages for context

            const response = await fetch('{{ route("ai.chat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ 
                    message: message,
                    history: historyContext
                })
            });

            const data = await response.json();
            
            // Remove Loading
            removeLoading(loadingId);

            if (data.reply) {
                appendMessage(data.reply, 'ai');
            } else {
                appendMessage('Maaf, terjadi kesalahan.', 'ai');
            }

        } catch (error) {
            removeLoading(loadingId);
            appendMessage('Gagal terhubung ke server.', 'ai');
            console.error(error);
        }
    });

    function appendMessage(text, sender, save = true) {
        const div = document.createElement('div');
        div.className = `d-flex flex-column align-items-${sender === 'user' ? 'end' : 'start'} mb-3`;
        
        const bubble = document.createElement('div');
        bubble.className = 'chat-message ' + (sender === 'user' ? 'user-message' : 'ai-message');
        
        // Enhanced markdown
        let html = text
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/`(.+?)`/g, '<code style="background: rgba(28, 200, 138, 0.1); padding: 2px 6px; border-radius: 4px; color: #17a673; font-size: 0.85em;">$1</code>')
            .replace(/\n/g, '<br>');
        
        // Parse lists
        const lines = html.split('<br>');
        let inList = false;
        let processedLines = [];
        
        lines.forEach(line => {
            const trimmed = line.trim();
            if (/^\d+\.\s/.test(trimmed)) {
                if (!inList) {
                    processedLines.push('<ol style="margin: 8px 0;">');
                    inList = 'ol';
                }
                processedLines.push('<li>' + trimmed.replace(/^\d+\.\s/, '') + '</li>');
            } else if (/^[-*]\s/.test(trimmed)) {
                if (inList !== 'ul') {
                    if (inList === 'ol') processedLines.push('</ol>');
                    processedLines.push('<ul style="margin: 8px 0;">');
                    inList = 'ul';
                }
                processedLines.push('<li>' + trimmed.replace(/^[-*]\s/, '') + '</li>');
            } else {
                if (inList) {
                    processedLines.push(inList === 'ol' ? '</ol>' : '</ul>');
                    inList = false;
                }
                if (trimmed) processedLines.push(line);
            }
        });
        
        if (inList) {
            processedLines.push(inList === 'ol' ? '</ol>' : '</ul>');
        }
        
        bubble.innerHTML = processedLines.join('<br>');
        div.appendChild(bubble);
        
        const label = document.createElement('small');
        label.className = 'message-label';
        label.innerText = sender === 'user' ? 'You' : 'AI Assistant';
        div.appendChild(label);
        
        chatHistory.appendChild(div);
        scrollToBottom();

        if (save) {
            saveToHistory(text, sender);
        }
    }

    function saveToHistory(text, sender) {
        const history = JSON.parse(localStorage.getItem('ai_chat_history')) || [];
        history.push({ text, sender, timestamp: new Date().toISOString() });
        // Limit history size
        if (history.length > 50) history.shift();
        localStorage.setItem('ai_chat_history', JSON.stringify(history));
    }

    function showLoading() {
        const id = 'loading-' + Date.now();
        const div = document.createElement('div');
        div.id = id;
        div.className = 'd-flex align-items-start mb-3';
        div.innerHTML = `
            <div class="bg-white p-2 px-3 rounded-3 shadow-sm text-dark" style="border-bottom-left-radius: 0;">
                <i class="fas fa-spinner fa-spin"></i> Mengetik...
            </div>
        `;
        chatHistory.appendChild(div);
        scrollToBottom();
        return id;
    }

    function removeLoading(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }

    function scrollToBottom() {
        chatHistory.scrollTop = chatHistory.scrollHeight;
    }
});
</script>
@endif -->
