<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'AI Assistant';
$string['aiassistant'] = 'AI Assistant';
$string['aiassistant:addinstance'] = 'Add a new AI Assistant block';
$string['aiassistant:myaddinstance'] = 'Add a new AI Assistant block to Dashboard';
$string['aiassistant:use'] = 'Use AI Assistant';

// Block content
$string['clickfab'] = 'Click the floating button to open AI Assistant';

// Settings
$string['enabled'] = 'Enable AI Assistant';
$string['enabled_desc'] = 'Enable or disable the AI assistant globally';
$string['api_base_url'] = 'API Base URL';
$string['api_base_url_desc'] = 'The base URL for the AI API endpoint';
$string['api_key'] = 'API Key';
$string['api_key_desc'] = 'Your API key for authentication';
$string['default_model'] = 'Default Model';
$string['default_model_desc'] = 'The default AI model to use (e.g., gpt-4o-mini)';
$string['temperature'] = 'Temperature';
$string['temperature_desc'] = 'Controls randomness (0.0-2.0)';
$string['max_tokens'] = 'Max Tokens';
$string['max_tokens_desc'] = 'Maximum number of tokens in the response';
$string['rate_limit'] = 'Rate Limit';
$string['rate_limit_desc'] = 'Maximum number of requests per user per hour';
$string['allow_course_context'] = 'Allow Course Context';
$string['allow_course_context_desc'] = 'Allow the assistant to access course information';
$string['save_conversations'] = 'Save Conversations';
$string['save_conversations_desc'] = 'Save conversation history in the database';
$string['enable_logging'] = 'Enable Logging';
$string['enable_logging_desc'] = 'Log all AI API calls for analytics';

// UI strings
$string['typequestion'] = 'Type your question...';
$string['send'] = 'Send';
$string['close'] = 'Close';
$string['includecontext'] = 'Include course context';
$string['thinking'] = 'Thinking...';
$string['error'] = 'Error';
$string['newchat'] = 'New Chat';
$string['tokensused'] = 'Tokens: {$a}';
$string['welcomemessage'] = 'Hello! How can I help you?';
// Errors
$string['apiconfigmissing'] = 'API configuration is missing. Please contact your administrator.';
$string['ratelimitexceeded'] = 'You have exceeded the rate limit. Please try again later.';
$string['networkerror'] = 'Network error. Please check your connection and try again.';
$string['plugindisabled'] = 'AI Assistant is currently disabled.';

// Privacy
$string['privacy:metadata:block_aiassistant_logs'] = 'Logs of AI assistant usage';
$string['privacy:metadata:block_aiassistant_logs:userid'] = 'The ID of the user';
$string['privacy:metadata:block_aiassistant_logs:courseid'] = 'The ID of the course';
$string['privacy:metadata:block_aiassistant_logs:tokens_in'] = 'Input tokens used';
$string['privacy:metadata:block_aiassistant_logs:tokens_out'] = 'Output tokens generated';
$string['privacy:metadata:block_aiassistant_logs:duration_ms'] = 'Request duration';
$string['privacy:metadata:block_aiassistant_logs:model'] = 'AI model used';
$string['privacy:metadata:block_aiassistant_logs:timecreated'] = 'When the request was made';
$string['welcomemessage'] = '¡Hola! ¿En qué puedo ayudarte?';