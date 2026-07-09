// This file is part of Moodle - http://moodle.org/

define(['core/ajax', 'core/str', 'core/templates', 'jquery'], function(Ajax, Str, Templates, $) {
    'use strict';

    let conversationHistory = [];
    let totalTokens = 0;
    let isProcessing = false;

    const Chat = {
        config: {},

        init: function(config) {
            this.config = config;
            this.render();
            this.bindEvents();
        },

        render: function() {
            const context = {
                allowcoursecontext: this.config.allowcoursecontext
            };

            Templates.render('local_aiassistant/panel', context)
                .then(function(html) {
                    $('body').append(html);
                    return true;
                })
                .catch(function(error) {
                    console.error('Error rendering template:', error);
                });
        },

        bindEvents: function() {
            const self = this;

            // FAB click
            $(document).on('click', '#aiassistant-fab', function() {
                self.togglePanel(true);
            });

            // Close button
            $(document).on('click', '.ai-close, .ai-panel-overlay', function() {
                self.togglePanel(false);
            });

            // New chat button
            $(document).on('click', '.ai-new-chat', function() {
                self.newChat();
            });

            // Send button
            $(document).on('click', '.ai-send', function() {
                self.sendMessage();
            });

            // Textarea auto-expand and enter key
            $(document).on('input', '#ai-textarea', function() {
                self.autoExpand(this);
            });

            $(document).on('keydown', '#ai-textarea', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    self.sendMessage();
                }
            });

            // Escape key to close
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $('#aiassistant-panel').hasClass('open')) {
                    self.togglePanel(false);
                }
            });
        },

        togglePanel: function(open) {
            const panel = $('#aiassistant-panel');
            const fab = $('#aiassistant-fab');

            if (open) {
                panel.addClass('open').attr('aria-hidden', 'false');
                fab.addClass('hidden');
                $('#ai-textarea').focus();
            } else {
                panel.removeClass('open').attr('aria-hidden', 'true');
                fab.removeClass('hidden');
            }
        },

        autoExpand: function(element) {
            element.style.height = 'auto';
            element.style.height = Math.min(element.scrollHeight, 120) + 'px';
        },

        newChat: function() {
            conversationHistory = [];
            totalTokens = 0;
            $('#ai-messages').html(
                '<div class="ai-welcome">' +
                '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">' +
                '<circle cx="12" cy="12" r="10"></circle>' +
                '<path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"></path>' +
                '</svg>' +
                '<p>Escribe tu pregunta...</p>' +
                '</div>'
            );
            this.updateTokenCounter();
        },

        sendMessage: function() {
            if (isProcessing) {
                return;
            }

            const textarea = $('#ai-textarea');
            const text = textarea.val().trim();

            if (!text) {
                return;
            }

            isProcessing = true;
            textarea.val('').css('height', 'auto');
            $('.ai-send').prop('disabled', true);

            // Add user message
            this.addMessage('user', text);

            // Add thinking indicator
            const thinkingId = 'thinking-' + Date.now();
            this.addThinkingIndicator(thinkingId);

            // Get context settings
            const includeContext = $('#ai-include-context').is(':checked');

            // Call API
            Ajax.call([{
                methodname: 'local_aiassistant_chat',
                args: {
                    text: text,
                    history: JSON.stringify(conversationHistory),
                    includecontext: includeContext,
                    courseid: this.config.courseid || 0
                },
                done: (response) => {
                    this.handleResponse(response, thinkingId);
                },
                fail: (error) => {
                    this.handleError(error, thinkingId);
                }
            }]);
        },

        handleResponse: function(response, thinkingId) {
            $('#' + thinkingId).remove();

            if (response.success) {
                // Add AI message
                this.addMessage('assistant', response.answer);

                // Update conversation history
                conversationHistory.push({role: 'assistant', content: response.answer});

                // Update token counter
                if (response.usage) {
                    const usage = JSON.parse(response.usage);
                    totalTokens += (usage.total_tokens || 0);
                    this.updateTokenCounter();
                }
            } else {
                this.showError(response.error || 'Error desconocido');
            }

            isProcessing = false;
            $('.ai-send').prop('disabled', false);
            $('#ai-textarea').focus();
        },

        handleError: function(error, thinkingId) {
            $('#' + thinkingId).remove();
            this.showError(error.message || 'Error de red');
            isProcessing = false;
            $('.ai-send').prop('disabled', false);
        },

        addMessage: function(role, content) {
            const messagesContainer = $('#ai-messages');
            $('.ai-welcome').remove();

            const messageClass = role === 'user' ? 'ai-message-user' : 'ai-message-assistant';
            const formattedContent = role === 'assistant' ? this.formatMarkdown(content) : this.escapeHtml(content);

            const messageHtml = 
                '<div class="ai-message ' + messageClass + '">' +
                '<div class="ai-message-content">' + formattedContent + '</div>' +
                '</div>';

            messagesContainer.append(messageHtml);
            this.scrollToBottom();

            // Update conversation history
            if (role === 'user') {
                conversationHistory.push({role: 'user', content: content});
            }
        },

        addThinkingIndicator: function(id) {
            const indicator = 
                '<div class="ai-message ai-message-assistant ai-thinking" id="' + id + '">' +
                '<div class="ai-message-content">' +
                '<span class="ai-typing-indicator">' +
                '<span></span><span></span><span></span>' +
                '</span>' +
                '</div>' +
                '</div>';

            $('#ai-messages').append(indicator);
            this.scrollToBottom();
        },

        showError: function(message) {
            const errorHtml = 
                '<div class="ai-message ai-message-error">' +
                '<div class="ai-message-content">' +
                '<strong>Error:</strong> ' + this.escapeHtml(message) +
                '</div>' +
                '</div>';

            $('#ai-messages').append(errorHtml);
            this.scrollToBottom();
        },

        formatMarkdown: function(text) {
            // Simple markdown parser
            let html = this.escapeHtml(text);

            // Code blocks
            html = html.replace(/```(\w+)?\n([\s\S]*?)```/g, function(match, lang, code) {
                return '<pre><code class="language-' + (lang || 'text') + '">' + code.trim() + '</code></pre>';
            });

            // Inline code
            html = html.replace(/`([^`]+)`/g, '<code>$1</code>');

            // Bold
            html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');

            // Italic
            html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');

            // Links
            html = html.replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>');

            // Lists
            html = html.replace(/^\* (.+)$/gm, '<li>$1</li>');
            html = html.replace(/(<li>.*<\/li>)/s, '<ul>$1</ul>');

            // Line breaks
            html = html.replace(/\n/g, '<br>');

            return html;
        },

        escapeHtml: function(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        },

        updateTokenCounter: function() {
            $('#ai-token-counter').text('Tokens: ' + totalTokens);
        },

        scrollToBottom: function() {
            const container = $('#ai-messages');
            container.scrollTop(container[0].scrollHeight);
        }
    };

    return Chat;
});