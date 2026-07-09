<?php
// This file is part of Moodle - http://moodle.org/

namespace local_aiassistant\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\writer;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\transform;

defined('MOODLE_INTERNAL') || die();

/**
 * Privacy provider for AI Assistant plugin
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\plugin\provider,
    \core_privacy\local\request\core_userlist_provider {

    /**
     * Get the list of contexts that contain user information
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'local_aiassistant_logs',
            [
                'userid' => 'privacy:metadata:logs:userid',
                'courseid' => 'privacy:metadata:logs:courseid',
                'tokens_in' => 'privacy:metadata:logs:tokens_in',
                'tokens_out' => 'privacy:metadata:logs:tokens_out',
                'duration_ms' => 'privacy:metadata:logs:duration_ms',
                'model' => 'privacy:metadata:logs:model',
                'timecreated' => 'privacy:metadata:logs:timecreated',
            ],
            'privacy:metadata:logs'
        );

        $collection->add_database_table(
            'local_aiassistant_conversations',
            [
                'userid' => 'privacy:metadata:conversations:userid',
                'courseid' => 'privacy:metadata:conversations:courseid',
                'messages' => 'privacy:metadata:conversations:messages',
                'timecreated' => 'privacy:metadata:conversations:timecreated',
                'timemodified' => 'privacy:metadata:conversations:timemodified',
            ],
            'privacy:metadata:conversations'
        );

        $collection->add_database_table(
            'local_aiassistant_rate',
            [
                'userid' => 'privacy:metadata:rate:userid',
                'requests' => 'privacy:metadata:rate:requests',
                'window_start' => 'privacy:metadata:rate:window_start',
            ],
            'privacy:metadata:rate'
        );

        $collection->add_external_location_link(
            'aiapi',
            [
                'messages' => 'privacy:metadata:aiapi:messages',
                'userid' => 'privacy:metadata:aiapi:userid',
            ],
            'privacy:metadata:aiapi'
        );

        return $collection;
    }

    /**
     * Get contexts for userid
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $contextlist->add_system_context();
        return $contextlist;
    }

    /**
     * Export user data
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;

        if (empty($contextlist->count())) {
            return;
        }

        $userid = $contextlist->get_user()->id;
        $context = \context_system::instance();

        // Export logs
        $logs = $DB->get_records('local_aiassistant_logs', ['userid' => $userid]);
        if (!empty($logs)) {
            $logdata = array_map(function($log) {
                return [
                    'courseid' => $log->courseid,
                    'tokens_in' => $log->tokens_in,
                    'tokens_out' => $log->tokens_out,
                    'duration_ms' => $log->duration_ms,
                    'model' => $log->model,
                    'timecreated' => transform::datetime($log->timecreated),
                ];
            }, $logs);

            writer::with_context($context)->export_data(
                [get_string('privacy:path:logs', 'local_aiassistant')],
                (object)['logs' => $logdata]
            );
        }

        // Export conversations
        $conversations = $DB->get_records('local_aiassistant_conversations', ['userid' => $userid]);
        if (!empty($conversations)) {
            $convdata = array_map(function($conv) {
                return [
                    'courseid' => $conv->courseid,
                    'messages' => $conv->messages,
                    'timecreated' => transform::datetime($conv->timecreated),
                    'timemodified' => transform::datetime($conv->timemodified),
                ];
            }, $conversations);

            writer::with_context($context)->export_data(
                [get_string('privacy:path:conversations', 'local_aiassistant')],
                (object)['conversations' => $convdata]
            );
        }
    }

    /**
     * Delete data for all users in context
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;

        if ($context->contextlevel == CONTEXT_SYSTEM) {
            $DB->delete_records('local_aiassistant_logs');
            $DB->delete_records('local_aiassistant_conversations');
            $DB->delete_records('local_aiassistant_rate');
        }
    }

    /**
     * Delete data for user
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        global $DB;

        if (empty($contextlist->count())) {
            return;
        }

        $userid = $contextlist->get_user()->id;

        $DB->delete_records('local_aiassistant_logs', ['userid' => $userid]);
        $DB->delete_records('local_aiassistant_conversations', ['userid' => $userid]);
        $DB->delete_records('local_aiassistant_rate', ['userid' => $userid]);
    }

    /**
     * Get users in context
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();

        if ($context->contextlevel != CONTEXT_SYSTEM) {
            return;
        }

        $sql = "SELECT userid FROM {local_aiassistant_logs}";
        $userlist->add_from_sql('userid', $sql, []);

        $sql = "SELECT userid FROM {local_aiassistant_conversations}";
        $userlist->add_from_sql('userid', $sql, []);
    }

    /**
     * Delete data for users
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;

        $context = $userlist->get_context();
        if ($context->contextlevel != CONTEXT_SYSTEM) {
            return;
        }

        $userids = $userlist->get_userids();
        if (empty($userids)) {
            return;
        }

        list($insql, $params) = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);

        $DB->delete_records_select('local_aiassistant_logs', "userid $insql", $params);
        $DB->delete_records_select('local_aiassistant_conversations', "userid $insql", $params);
        $DB->delete_records_select('local_aiassistant_rate', "userid $insql", $params);
    }
}