(function() {
    let totalTokens = 0;
    let conversationHistory = [];
    let isProcessing = false;
    let config = {};

    function init(cfg) {
        config = cfg;
        bindEvents();
    }

    function bindEvents() {
        // New chat
        document.getElementById('ai-block-new-chat')?.addEventListener('click', newChat);

        // Send button
        document.getElementById('ai-block-send-btn')?.addEventListener('click', sendMessage);

        // Textarea
        const textarea = document.getElementById('ai-block-textarea');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 100) + 'px';
            });

            textarea.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });
        }
    }

    function sendMessage() {
        if (isProcessing) return;

        const textarea = document.getElementById('ai-block-textarea');
        const text = textarea?.value.trim();

        if (!text) return;

        isProcessing = true;
        textarea.value = '';
        textarea.style.height = 'auto';
        
        const sendBtn = document.getElementById('ai-block-send-btn');
        if (sendBtn) sendBtn.disabled = true;

        addMessage('user', text);
        addThinkingIndicator();

        const includeContext = document.getElementById('ai-block-context-toggle')?.checked || false;

        // Call AJAX
        const xhr = new XMLHttpRequest();
        xhr.open('POST', M.cfg.wwwroot + '/lib/ajax/service.php', true);
        xhr.setRequestHeader('Content-Type', 'application/json');

        xhr.onload = function() {
            removeThinkingIndicator();
            
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response && response[0] && response[0].data) {
                        handleResponse(response[0].data);
                    } else {
                        showError('Error en la respuesta del servidor');
                    }
                } catch (e) {
                    showError('Error al procesar respuesta: ' + e.message);
                }
            } else {
                showError('Error de conexión: ' + xhr.status);
            }

            isProcessing = false;
            if (sendBtn) sendBtn.disabled = false;
        };

        xhr.onerror = function() {
            removeThinkingIndicator();
            showError('Error de red');
            isProcessing = false;
            if (sendBtn) sendBtn.disabled = false;
        };

        const payload = [{
            index: 0,
            methodname: 'block_aiassistant_chat',
            args: {
                text: text,
                history: JSON.stringify(conversationHistory),
                includecontext: includeContext,
                courseid: config.courseid || 0
            }
        }];

        xhr.send(JSON.stringify(payload));
    }

    function handleResponse(response) {
        if (response.success) {
            addMessage('assistant', response.answer);
            conversationHistory.push({role: 'assistant', content: response.answer});

            if (response.usage) {
                const usage = JSON.parse(response.usage);
                totalTokens += (usage.total_tokens || 0);
                updateTokenCounter();
            }
        } else {
            showError(response.error || 'Error desconocido');
        }
    }

    function addMessage(role, content) {
        const container = document.getElementById('ai-block-messages');
        if (!container) return;

        const welcome = container.querySelector('.ai-block-welcome');
        if (welcome) welcome.remove();

        const messageClass = role === 'user' ? 'ai-block-message-user' : 'ai-block-message-assistant';
        const formattedContent = role === 'assistant' ? formatMarkdown(content) : escapeHtml(content);

        const messageDiv = document.createElement('div');
        messageDiv.className = 'ai-block-message ' + messageClass;
        messageDiv.innerHTML = '<div class="ai-block-message-content">' + formattedContent + '</div>';

        container.appendChild(messageDiv);
        container.scrollTop = container.scrollHeight;

        if (role === 'user') {
            conversationHistory.push({role: 'user', content: content});
        }
    }

    function addThinkingIndicator() {
        const container = document.getElementById('ai-block-messages');
        if (!container) return;

        const thinkingDiv = document.createElement('div');
        thinkingDiv.className = 'ai-block-message ai-block-message-assistant ai-block-thinking';
        thinkingDiv.id = 'ai-block-thinking-indicator';
        thinkingDiv.innerHTML = '<div class="ai-block-message-content"><span class="ai-block-typing"><span></span><span></span><span></span></span></div>';

        container.appendChild(thinkingDiv);
        container.scrollTop = container.scrollHeight;
    }

    function removeThinkingIndicator() {
        const thinking = document.getElementById('ai-block-thinking-indicator');
        if (thinking) thinking.remove();
    }

    function showError(message) {
        const container = document.getElementById('ai-block-messages');
        if (!container) return;

        const errorDiv = document.createElement('div');
        errorDiv.className = 'ai-block-message ai-block-message-error';
        errorDiv.innerHTML = '<div class="ai-block-message-content"><strong>Error:</strong> ' + escapeHtml(message) + '</div>';

        container.appendChild(errorDiv);
        container.scrollTop = container.scrollHeight;
    }
function newChat() {
    conversationHistory = [];
    totalTokens = 0;

    const container = document.getElementById('ai-block-messages');
    if (container) {
        // USAR LA MISMA IMAGEN QUE EN PHP
        container.innerHTML = `
            <div class="ai-block-welcome">
                <img src="${M.cfg.wwwroot}/blocks/aiassistant/pix/icon.ico" 
                     alt="AI Assistant" 
                     class="ai-block-welcome-icon"
                     width="56" 
                     height="56">
                <p>¡Hola! ¿En qué puedo ayudarte?</p>
            </div>
        `;
    }

    updateTokenCounter();
}
    /* function newChat() {
        conversationHistory = [];
        totalTokens = 0;

        const container = document.getElementById('ai-block-messages');
        if (container) {
            container.innerHTML = '<div class="ai-block-welcome">🤖<p>¡Hola! ¿En qué puedo ayudarte?</p></div>';
        }

        updateTokenCounter();
    } */

    function updateTokenCounter() {
        const counter = document.getElementById('ai-block-token-counter');
        if (counter) {
            counter.textContent = 'Tokens: ' + totalTokens;
        }
    }

    function formatMarkdown(text) {
        let html = escapeHtml(text);
        html = html.replace(/```(\w+)?\n([\s\S]*?)```/g, '<pre><code>$2</code></pre>');
        html = html.replace(/`([^`]+)`/g, '<code>$1</code>');
        html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        html = html.replace(/\n/g, '<br>');
        return html;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Exponer globalmente
    window.BlockAIAssistant = { init: init };

    // Auto-init si ya está cargado
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            if (window.BlockAIAssistantConfig) {
                init(window.BlockAIAssistantConfig);
            }
        });
    } else {
        if (window.BlockAIAssistantConfig) {
            init(window.BlockAIAssistantConfig);
        }
    }
})();