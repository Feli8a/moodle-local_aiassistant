// AMD module for Block AI Assistant (integrated in sidebar)

define(['core/ajax', 'core/str', 'jquery'], function(Ajax, Str, $) {
    'use strict';

    let conversationHistory = [];
    let totalTokens = 0;
    let isProcessing = false;

    const Chat = {
        config: {},

        init: function(config) {
            this.config = config;
            this.bindEvents();
        },

        bindEvents: function() {
            const self = this;

            // New chat button
            $(document).on('click', '#ai-block-new-chat', function() {
                self.newChat();
            });

            // Send button
            $(document).on('click', '#ai-block-send-btn', function() {
                self.sendMessage();
            });

            // Textarea auto-expand
            $(document).on('input', '#ai-block-textarea', function() {
                self.autoExpand(this);
            });

            // Send on Enter
            $(document).on('keydown', '#ai-block-textarea', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    self.sendMessage();
                }
            });
        },

        autoExpand: function(element) {
            element.style.height = 'auto';
            element.style.height = Math.min(element.scrollHeight, 100) + 'px';
        },

        newChat: function() {
            conversationHistory = [];
            totalTokens = 0;
            
            const messagesContainer = $('#ai-block-messages');
            messagesContainer.html(
                '<div class="ai-block-welcome">' +
               '<img src="AdvanceSímbolo-azul1.png" alt="logo" style="width:60px;height:60px;object-fit:contain;">' + // '🤖' +
                '<p>¡Hola! ¿En qué puedo ayudarte?</p>' +
                '</div>'
            );
            
            this.updateTokenCounter();
        },

        sendMessage: function() {
            if (isProcessing) {
                return;
            }

            const textarea = $('#ai-block-textarea');
            const text = textarea.val().trim();

            if (!text) {
                return;
            }

            isProcessing = true;
            textarea.val('').css('height', 'auto');
            $('#ai-block-send-btn').prop('disabled', true);

            this.addMessage('user', text);
            this.addThinkingIndicator();

            const includeContext = $('#ai-block-context-toggle').is(':checked');

            Ajax.call([{
                methodname: 'block_aiassistant_chat',
                args: {
                    text: text,
                    history: JSON.stringify(conversationHistory),
                    includecontext: includeContext,
                    courseid: this.config.courseid || 0
                },
                done: (response) => {
                    this.handleResponse(response);
                },
                fail: (error) => {
                    this.handleError(error);
                }
            }]);
        },

        handleResponse: function(response) {
            $('.ai-block-thinking').remove();

            if (response.success) {
                this.addMessage('assistant', response.answer);
                conversationHistory.push({role: 'assistant', content: response.answer});

                if (response.usage) {
                    const usage = JSON.parse(response.usage);
                    totalTokens += (usage.total_tokens || 0);
                    this.updateTokenCounter();
                }
            } else {
                this.showError(response.error || 'Error desconocido');
            }

            isProcessing = false;
            $('#ai-block-send-btn').prop('disabled', false);
            $('#ai-block-textarea').focus();
        },

        handleError: function(error) {
            $('.ai-block-thinking').remove();
            this.showError(error.message || 'Error de red');
            isProcessing = false;
            $('#ai-block-send-btn').prop('disabled', false);
        },

        addMessage: function(role, content) {
            const messagesContainer = $('#ai-block-messages');
            $('.ai-block-welcome').remove();

            const messageClass = role === 'user' ? 'ai-block-message-user' : 'ai-block-message-assistant';
            const formattedContent = role === 'assistant' ? this.formatMarkdown(content) : this.escapeHtml(content);

            const messageHtml = 
                '<div class="ai-block-message ' + messageClass + '">' +
                '<div class="ai-block-message-content">' + formattedContent + '</div>' +
                '</div>';

            messagesContainer.append(messageHtml);
            this.scrollToBottom();

            if (role === 'user') {
                conversationHistory.push({role: 'user', content: content});
            }
        },

        addThinkingIndicator: function() {
            const indicator = 
                '<div class="ai-block-message ai-block-message-assistant ai-block-thinking">' +
                '<div class="ai-block-message-content">' +
                '<span class="ai-block-typing">' +
                '<span></span><span></span><span></span>' +
                '</span>' +
                '</div>' +
                '</div>';

            $('#ai-block-messages').append(indicator);
            this.scrollToBottom();
        },

        showError: function(message) {
            const errorHtml = 
                '<div class="ai-block-message ai-block-message-error">' +
                '<div class="ai-block-message-content">' +
                '<strong>Error:</strong> ' + this.escapeHtml(message) +
                '</div>' +
                '</div>';

            $('#ai-block-messages').append(errorHtml);
            this.scrollToBottom();
        },

        formatMarkdown: function(text) {
            let html = this.escapeHtml(text);
            html = html.replace(/```(\w+)?\n([\s\S]*?)```/g, '<pre><code>$2</code></pre>');
            html = html.replace(/`([^`]+)`/g, '<code>$1</code>');
            html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
            html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');
            html = html.replace(/\n/g, '<br>');
            return html;
        },

        escapeHtml: function(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        },

        updateTokenCounter: function() {
            $('#ai-block-token-counter').text('Tokens: ' + totalTokens);
        },

        scrollToBottom: function() {
            const container = $('#ai-block-messages');
            container.scrollTop(container[0].scrollHeight);
        }
    };

    return Chat;
});