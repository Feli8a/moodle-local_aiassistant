<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_aiassistant_chat' => [
        'classname'   => 'local_aiassistant\\external\\chat',
        'methodname'  => 'submit',
        'classpath'   => '',
        'description' => 'Submit a chat message to AI assistant',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'local/aiassistant:use',
        'loginrequired' => true
    ]
];