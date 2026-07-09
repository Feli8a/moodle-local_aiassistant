<?php
defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    // Enable/Disable
    $settings->add(new admin_setting_configcheckbox(
        'block_aiassistant/enabled',
        get_string('enabled', 'block_aiassistant'),
        get_string('enabled_desc', 'block_aiassistant'),
        1
    ));

    // API Base URL
    $settings->add(new admin_setting_configtext(
        'block_aiassistant/api_base_url',
        get_string('api_base_url', 'block_aiassistant'),
        get_string('api_base_url_desc', 'block_aiassistant'),
        'https://api.openai.com/v1/chat/completions',
        PARAM_URL
    ));

    // API Key
    $settings->add(new admin_setting_configpasswordunmask(
        'block_aiassistant/api_key',
        get_string('api_key', 'block_aiassistant'),
        get_string('api_key_desc', 'block_aiassistant'),
        ''
    ));

    // Default Model
    $settings->add(new admin_setting_configtext(
        'block_aiassistant/default_model',
        get_string('default_model', 'block_aiassistant'),
        get_string('default_model_desc', 'block_aiassistant'),
        'gpt-4o-mini',
        PARAM_TEXT
    ));

    // Temperature
    $settings->add(new admin_setting_configtext(
        'block_aiassistant/temperature',
        get_string('temperature', 'block_aiassistant'),
        get_string('temperature_desc', 'block_aiassistant'),
        '0.3',
        PARAM_FLOAT
    ));

    // Max Tokens
    $settings->add(new admin_setting_configtext(
        'block_aiassistant/max_tokens',
        get_string('max_tokens', 'block_aiassistant'),
        get_string('max_tokens_desc', 'block_aiassistant'),
        '800',
        PARAM_INT
    ));

    // Rate Limit
    $settings->add(new admin_setting_configtext(
        'block_aiassistant/rate_limit',
        get_string('rate_limit', 'block_aiassistant'),
        get_string('rate_limit_desc', 'block_aiassistant'),
        '20',
        PARAM_INT
    ));

    // Allow Course Context
    $settings->add(new admin_setting_configcheckbox(
        'block_aiassistant/allow_course_context',
        get_string('allow_course_context', 'block_aiassistant'),
        get_string('allow_course_context_desc', 'block_aiassistant'),
        1
    ));

    // Save Conversations
    $settings->add(new admin_setting_configcheckbox(
        'block_aiassistant/save_conversations',
        get_string('save_conversations', 'block_aiassistant'),
        get_string('save_conversations_desc', 'block_aiassistant'),
        0
    ));

    // Enable Logging
    $settings->add(new admin_setting_configcheckbox(
        'block_aiassistant/enable_logging',
        get_string('enable_logging', 'block_aiassistant'),
        get_string('enable_logging_desc', 'block_aiassistant'),
        1
    ));
}