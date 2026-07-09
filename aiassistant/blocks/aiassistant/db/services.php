<?php
defined('MOODLE_INTERNAL') || die();

$functions = [
    'block_aiassistant_chat' => [
        'classname'   => 'block_aiassistant\\external\\chat',
        'methodname'  => 'submit',
        'classpath'   => '',
        'description' => 'Submit a chat message to AI assistant',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'block/aiassistant:use',
        'loginrequired' => true
    ]
];