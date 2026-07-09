<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'AI Assistant';
$string['aiassistant'] = 'AI Assistant';

// Settings
$string['enabled'] = 'Enable AI Assistant';
$string['enabled_desc'] = 'Enable or disable the AI assistant globally';
$string['api_base_url'] = 'API Base URL';
$string['api_base_url_desc'] = 'The base URL for the AI API endpoint (e.g., https://api.openai.com/v1/chat/completions)';
$string['api_key'] = 'API Key';
$string['api_key_desc'] = 'Your API key for authentication';
$string['default_model'] = 'Default Model';
$string['default_model_desc'] = 'The default AI model to use (e.g., gpt-4o-mini)';
$string['temperature'] = 'Temperature';
$string['temperature_desc'] = 'Controls randomness (0.0-2.0). Lower values make output more focused and deterministic';
$string['max_tokens'] = 'Max Tokens';
$string['max_tokens_desc'] = 'Maximum number of tokens in the response';
$string['rate_limit'] = 'Rate Limit';
$string['rate_limit_desc'] = 'Maximum number of requests per user per time window';
$string['rate_limit_window'] = 'Rate Limit Window';
$string['rate_limit_window_desc'] = 'Time window in hours for rate limiting';
$string['minimum_role'] = 'Minimum Role';
$string['minimum_role_desc'] = 'Minimum role required to use the AI assistant';
$string['allow_course_context'] = 'Allow Course Context';
$string['allow_course_context_desc'] = 'Allow the assistant to access course information when enabled by user';
$string['save_conversations'] = 'Save Conversations';
$string['save_conversations_desc'] = 'Save conversation history in the database';
$string['enable_logging'] = 'Enable Logging';
$string['enable_logging_desc'] = 'Log all AI API calls for analytics and monitoring';
$string['log_retention_days'] = 'Log Retention Days';
$string['log_retention_days_desc'] = 'Number of days to keep logs before automatic deletion';
$string['excluded_courses'] = 'Excluded Courses';
$string['excluded_courses_desc'] = 'Comma-separated list of course IDs where the assistant should not appear';
$string['timeout'] = 'API Timeout';
$string['timeout_desc'] = 'Maximum time in seconds to wait for API response';

// UI strings
$string['typequestion'] = 'Type your question...';
$string['send'] = 'Send';
$string['close'] = 'Close';
$string['includecontext'] = 'Include course context';
$string['thinking'] = 'Thinking...';
$string['error'] = 'Error';
$string['retry'] = 'Retry';
$string['newchat'] = 'New Chat';
$string['tokensused'] = 'Tokens: {$a}';

// Errors
$string['apiconfigmissing'] = 'API configuration is missing. Please contact your administrator.';
$string['ratelimitexceeded'] = 'You have exceeded the rate limit. Please try again later.';
$string['networkerror'] = 'Network error. Please check your connection and try again.';
$string['apierror'] = 'API error: {$a}';

// Capabilities
$string['aiassistant:use'] = 'Use AI Assistant';
$string['aiassistant:viewreports'] = 'View AI Assistant reports';

// Privacy
$string['privacy:metadata:logs'] = 'Logs of AI assistant usage';
$string['privacy:metadata:logs:userid'] = 'The ID of the user who made the request';
$string['privacy:metadata:logs:courseid'] = 'The ID of the course context';
$string['privacy:metadata:logs:tokens_in'] = 'Number of input tokens used';
$string['privacy:metadata:logs:tokens_out'] = 'Number of output tokens generated';
$string['privacy:metadata:logs:duration_ms'] = 'Request duration in milliseconds';
$string['privacy:metadata:logs:model'] = 'AI model used';
$string['privacy:metadata:logs:timecreated'] = 'When the request was made';

$string['privacy:metadata:conversations'] = 'Saved conversations with AI assistant';
$string['privacy:metadata:conversations:userid'] = 'The ID of the user who owns the conversation';
$string['privacy:metadata:conversations:courseid'] = 'The ID of the course context';
$string['privacy:metadata:conversations:messages'] = 'The conversation messages';
$string['privacy:metadata:conversations:timecreated'] = 'When the conversation was created';
$string['privacy:metadata:conversations:timemodified'] = 'When the conversation was last modified';

$string['privacy:metadata:rate'] = 'Rate limiting data';
$string['privacy:metadata:rate:userid'] = 'The ID of the user';
$string['privacy:metadata:rate:requests'] = 'Number of requests in current window';
$string['privacy:metadata:rate:window_start'] = 'Start time of current rate limit window';

$string['privacy:metadata:aiapi'] = 'Messages sent to external AI API';
$string['privacy:metadata:aiapi:messages'] = 'User messages and AI responses';
$string['privacy:metadata:aiapi:userid'] = 'User identification for context';

$string['privacy:path:logs'] = 'AI Assistant Logs';
$string['privacy:path:conversations'] = 'AI Assistant Conversations';

// Tasks
$string['task_cleanup_logs'] = 'Cleanup old AI Assistant logs';