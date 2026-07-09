<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

/**
 * Inject the AI assistant FAB and panel into all pages
 */
function local_aiassistant_before_footer() {
    global $PAGE, $USER;

    if (!get_config('local_aiassistant', 'enabled')) {
        return;
    }

    if (!isloggedin() || isguestuser()) {
        return;
    }

    $context = context_system::instance();
    if (!has_capability('local/aiassistant:use', $context)) {
        return;
    }

    // Check if current course is excluded
    $courseid = $PAGE->course->id ?? 0;
    if ($courseid > 1) {
        $excluded = get_config('local_aiassistant', 'excluded_courses');
        if ($excluded) {
            $excluded_ids = array_map('trim', explode(',', $excluded));
            if (in_array($courseid, $excluded_ids)) {
                return;
            }
        }
    }

    $PAGE->requires->js_call_amd('local_aiassistant/chat', 'init', [
        [
            'userid' => $USER->id,
            'courseid' => $courseid,
            'allowcoursecontext' => get_config('local_aiassistant', 'allow_course_context'),
            'saveconversations' => get_config('local_aiassistant', 'save_conversations')
        ]
    ]);
}