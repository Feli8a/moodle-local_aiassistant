<?php
// This file is part of Moodle - http://moodle.org/

namespace local_aiassistant\task;

defined('MOODLE_INTERNAL') || die();

/**
 * Scheduled task to cleanup old logs
 */
class cleanup_logs extends \core\task\scheduled_task {

    /**
     * Get task name
     */
    public function get_name() {
        return get_string('task_cleanup_logs', 'local_aiassistant');
    }

    /**
     * Execute task
     */
    public function execute() {
        global $DB;

        $retentiondays = get_config('local_aiassistant', 'log_retention_days');
        
        if (!$retentiondays || $retentiondays <= 0) {
            mtrace('Log retention not configured, skipping cleanup');
            return;
        }

        $cutofftime = time() - ($retentiondays * 86400);

        // Delete old logs
        $deleted = $DB->delete_records_select(
            'local_aiassistant_logs',
            'timecreated < ?',
            [$cutofftime]
        );

        mtrace("Deleted {$deleted} old AI assistant log records");

        // Delete old conversations if retention is enabled
        if (get_config('local_aiassistant', 'save_conversations')) {
            $deleted = $DB->delete_records_select(
                'local_aiassistant_conversations',
                'timemodified < ?',
                [$cutofftime]
            );

            mtrace("Deleted {$deleted} old conversation records");
        }

        // Cleanup expired rate limit windows
        $windowhours = get_config('local_aiassistant', 'rate_limit_window') ?: 1;
        $windowcutoff = time() - ($windowhours * 3600 * 2); // 2x window to be safe

        $deleted = $DB->delete_records_select(
            'local_aiassistant_rate',
            'window_start < ?',
            [$windowcutoff]
        );

        mtrace("Deleted {$deleted} expired rate limit records");
    }
}