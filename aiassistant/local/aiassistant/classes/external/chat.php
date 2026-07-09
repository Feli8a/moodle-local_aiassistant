<?php
// This file is part of Moodle - http://moodle.org/

namespace local_aiassistant\external;

use external_api;
use external_function_parameters;
use external_value;
use external_single_structure;
use context_system;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/externallib.php');

/**
 * External API for chat functionality
 */
class chat extends external_api {

    /**
     * Returns description of method parameters
     * @return external_function_parameters
     */
    public static function submit_parameters() {
        return new external_function_parameters([
            'text' => new external_value(PARAM_TEXT, 'User message text'),
            'history' => new external_value(PARAM_RAW, 'Conversation history JSON', VALUE_DEFAULT, '[]'),
            'includecontext' => new external_value(PARAM_BOOL, 'Include course context', VALUE_DEFAULT, false),
            'courseid' => new external_value(PARAM_INT, 'Course ID', VALUE_DEFAULT, 0)
        ]);
    }

    /**
     * Submit chat message
     * @param string $text User message
     * @param string $history JSON conversation history
     * @param bool $includecontext Include course context
     * @param int $courseid Course ID
     * @return array Response
     */
    public static function submit($text, $history = '[]', $includecontext = false, $courseid = 0) {
        global $USER, $DB, $SITE;

        $params = self::validate_parameters(self::submit_parameters(), [
            'text' => $text,
            'history' => $history,
            'includecontext' => $includecontext,
            'courseid' => $courseid
        ]);

        $context = context_system::instance();
        self::validate_context($context);
        require_capability('local/aiassistant:use', $context);

        // Check rate limit
        if (!self::check_rate_limit($USER->id)) {
            return [
                'success' => false,
                'error' => get_string('ratelimitexceeded', 'local_aiassistant'),
                'answer' => '',
                'usage' => json_encode([])
            ];
        }

        // Build messages array
        $messages = [];
        
        // System message with context
        $systemmessage = self::build_system_message($USER, $params['courseid'], $params['includecontext']);
        $messages[] = ['role' => 'system', 'content' => $systemmessage];

        // Add conversation history
        $historyarray = json_decode($params['history'], true);
        if (is_array($historyarray)) {
            foreach ($historyarray as $msg) {
                if (isset($msg['role']) && isset($msg['content'])) {
                    $messages[] = [
                        'role' => $msg['role'],
                        'content' => clean_param($msg['content'], PARAM_TEXT)
                    ];
                }
            }
        }

        // Add current user message
        $messages[] = ['role' => 'user', 'content' => clean_param($params['text'], PARAM_TEXT)];

        // Call API
        try {
            $client = new \local_aiassistant\api\client();
            $result = $client->chat_completion($messages);

            // Log usage
            if (get_config('local_aiassistant', 'enable_logging')) {
                self::log_usage($USER->id, $params['courseid'], $result);
            }

            // Update rate limit
            self::update_rate_limit($USER->id);

            if ($result['success']) {
                return [
                    'success' => true,
                    'answer' => $result['answer'],
                    'usage' => json_encode($result['usage']),
                    'error' => ''
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $result['error'],
                    'answer' => '',
                    'usage' => json_encode([])
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'answer' => '',
                'usage' => json_encode([])
            ];
        }
    }

    /**
     * Returns description of method result value
     * @return external_single_structure
     */
    public static function submit_returns() {
        return new external_single_structure([
            'success' => new external_value(PARAM_BOOL, 'Success status'),
            'answer' => new external_value(PARAM_RAW, 'Markdown formatted answer'),
            'usage' => new external_value(PARAM_RAW, 'Token usage JSON'),
            'error' => new external_value(PARAM_TEXT, 'Error message if any')
        ]);
    }

    /**
     * Build system message with context
     */
    private static function build_system_message($user, $courseid, $includecontext) {
        global $DB, $SITE;

        $lang = current_language();
        $fullname = fullname($user);
        
        $message = "You are an AI assistant for {$SITE->fullname}, a Moodle learning platform. ";
        $message .= "Current user: {$fullname}. ";
        $message .= "Language: {$lang}. ";
        $message .= "Provide clear, concise, and helpful responses. ";
        $message .= "Use bullet points and step-by-step explanations when appropriate. ";
        $message .= "Include relevant links or references when possible. ";

        if ($includecontext && $courseid > 1) {
            try {
                $course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
                $message .= "\n\nCurrent course context:\n";
                $message .= "- Course: {$course->fullname} ({$course->shortname})\n";
                
                if (!empty($course->summary)) {
                    $summary = strip_tags($course->summary);
                    $summary = substr($summary, 0, 500);
                    $message .= "- Description: {$summary}\n";
                }

                // Get user role in course
                $context = \context_course::instance($courseid);
                $roles = get_user_roles($context, $user->id);
                if (!empty($roles)) {
                    $rolenames = array_map(function($role) {
                        return $role->shortname;
                    }, $roles);
                    $message .= "- User role(s): " . implode(', ', $rolenames) . "\n";
                }
            } catch (\Exception $e) {
                // Course not found or other error, continue without context
            }
        }

        return $message;
    }

    /**
     * Check rate limit for user
     */
    private static function check_rate_limit($userid) {
        global $DB;

        $limit = get_config('local_aiassistant', 'rate_limit') ?: 20;
        $window = get_config('local_aiassistant', 'rate_limit_window') ?: 1;
        $windowseconds = $window * 3600;
        $now = time();

        $record = $DB->get_record('local_aiassistant_rate', ['userid' => $userid]);

        if (!$record) {
            return true;
        }

        // Check if window has expired
        if (($now - $record->window_start) > $windowseconds) {
            return true;
        }

        // Check if limit exceeded
        return $record->requests < $limit;
    }

    /**
     * Update rate limit counter
     */
    private static function update_rate_limit($userid) {
        global $DB;

        $window = get_config('local_aiassistant', 'rate_limit_window') ?: 1;
        $windowseconds = $window * 3600;
        $now = time();

        $record = $DB->get_record('local_aiassistant_rate', ['userid' => $userid]);

        if (!$record) {
            $record = new \stdClass();
            $record->userid = $userid;
            $record->requests = 1;
            $record->window_start = $now;
            $record->timemodified = $now;
            $DB->insert_record('local_aiassistant_rate', $record);
        } else {
            // Reset window if expired
            if (($now - $record->window_start) > $windowseconds) {
                $record->requests = 1;
                $record->window_start = $now;
            } else {
                $record->requests++;
            }
            $record->timemodified = $now;
            $DB->update_record('local_aiassistant_rate', $record);
        }
    }

    /**
     * Log API usage
     */
    private static function log_usage($userid, $courseid, $result) {
        global $DB;

        $log = new \stdClass();
        $log->userid = $userid;
        $log->courseid = $courseid > 1 ? $courseid : null;
        $log->tokens_in = $result['usage']['prompt_tokens'] ?? 0;
        $log->tokens_out = $result['usage']['completion_tokens'] ?? 0;
        $log->duration_ms = $result['duration_ms'] ?? 0;
        $log->model = $result['model'] ?? '';
        $log->error = $result['success'] ? null : ($result['error'] ?? '');
        $log->timecreated = time();

        $DB->insert_record('local_aiassistant_logs', $log);
    }
}