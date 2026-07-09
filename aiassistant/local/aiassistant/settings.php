<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_aiassistant', get_string('pluginname', 'local_aiassistant'));
    $ADMIN->add('localplugins', $settings);

    // Enable/Disable plugin
    $settings->add(new admin_setting_configcheckbox(
        'local_aiassistant/enabled',
        get_string('enabled', 'local_aiassistant'),
        get_string('enabled_desc', 'local_aiassistant'),
        0
    ));

    // API Base URL
    $settings->add(new admin_setting_configtext(
        'local_aiassistant/api_base_url',
        get_string('api_base_url', 'local_aiassistant'),
        get_string('api_base_url_desc', 'local_aiassistant'),
        'https://api.openai.com/v1/chat/completions',
        PARAM_URL
    ));

    // API Key
    $settings->add(new admin_setting_configpasswordunmask(
        'local_aiassistant/api_key',
        get_string('api_key', 'local_aiassistant'),
        get_string('api_key_desc', 'local_aiassistant'),
        ''
    ));

    // Default Model
    $settings->add(new admin_setting_configtext(
        'local_aiassistant/default_model',
        get_string('default_model', 'local_aiassistant'),
        get_string('default_model_desc', 'local_aiassistant'),
        'gpt-4o-mini',
        PARAM_TEXT
    ));

    // Temperature
    $settings->add(new admin_setting_configtext(
        'local_aiassistant/temperature',
        get_string('temperature', 'local_aiassistant'),
        get_string('temperature_desc', 'local_aiassistant'),
        '0.3',
        PARAM_FLOAT
    ));

    // Max Tokens
    $settings->add(new admin_setting_configtext(
        'local_aiassistant/max_tokens',
        get_string('max_tokens', 'local_aiassistant'),
        get_string('max_tokens_desc', 'local_aiassistant'),
        '800',
        PARAM_INT
    ));

    // Rate Limit
    $settings->add(new admin_setting_configtext(
        'local_aiassistant/rate_limit',
        get_string('rate_limit', 'local_aiassistant'),
        get_string('rate_limit_desc', 'local_aiassistant'),
        '20',
        PARAM_INT
    ));

    // Rate Limit Window (hours)
    $settings->add(new admin_setting_configtext(
        'local_aiassistant/rate_limit_window',
        get_string('rate_limit_window', 'local_aiassistant'),
        get_string('rate_limit_window_desc', 'local_aiassistant'),
        '1',
        PARAM_INT
    ));

    // Minimum Role
    $roles = [
        'student' => get_string('student'),
        'teacher' => get_string('teacher'),
        'editingteacher' => get_string('editingteacher'),
        'manager' => get_string('manager')
    ];
    $settings->add(new admin_setting_configselect(
        'local_aiassistant/minimum_role',
        get_string('minimum_role', 'local_aiassistant'),
        get_string('minimum_role_desc', 'local_aiassistant'),
        'student',
        $roles
    ));

    // Allow Course Context
    $settings->add(new admin_setting_configcheckbox(
        'local_aiassistant/allow_course_context',
        get_string('allow_course_context', 'local_aiassistant'),
        get_string('allow_course_context_desc', 'local_aiassistant'),
        1
    ));

    // Save Conversations
    $settings->add(new admin_setting_configcheckbox(
        'local_aiassistant/save_conversations',
        get_string('save_conversations', 'local_aiassistant'),
        get_string('save_conversations_desc', 'local_aiassistant'),
        0
    ));

    // Enable Logging
    $settings->add(new admin_setting_configcheckbox(
        'local_aiassistant/enable_logging',
        get_string('enable_logging', 'local_aiassistant'),
        get_string('enable_logging_desc', 'local_aiassistant'),
        1
    ));

    // Log Retention Days
    $settings->add(new admin_setting_configtext(
        'local_aiassistant/log_retention_days',
        get_string('log_retention_days', 'local_aiassistant'),
        get_string('log_retention_days_desc', 'local_aiassistant'),
        '90',
        PARAM_INT
    ));

    // Excluded Courses
    $settings->add(new admin_setting_configtextarea(
        'local_aiassistant/excluded_courses',
        get_string('excluded_courses', 'local_aiassistant'),
        get_string('excluded_courses_desc', 'local_aiassistant'),
        '',
        PARAM_TEXT
    ));

    // Timeout (seconds)
    $settings->add(new admin_setting_configtext(
        'local_aiassistant/timeout',
        get_string('timeout', 'local_aiassistant'),
        get_string('timeout_desc', 'local_aiassistant'),
        '30',
        PARAM_INT
    ));
}