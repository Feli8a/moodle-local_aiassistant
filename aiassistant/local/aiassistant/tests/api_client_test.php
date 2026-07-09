<?php
// This file is part of Moodle - http://moodle.org/

namespace local_aiassistant;

defined('MOODLE_INTERNAL') || die();

/**
 * Unit tests for API client
 *
 * @package    local_aiassistant
 * @category   test
 * @copyright  2025
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class api_client_test extends \advanced_testcase {

    /**
     * Set up test environment
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest(true);
    }

    /**
     * Test client instantiation
     */
    public function test_client_creation() {
        set_config('api_base_url', 'https://api.example.com/chat', 'local_aiassistant');
        set_config('api_key', 'test-key', 'local_aiassistant');

        $client = new \local_aiassistant\api\client();
        $this->assertInstanceOf(\local_aiassistant\api\client::class, $client);
    }

    /**
     * Test missing configuration throws exception
     */
    public function test_missing_config_throws_exception() {
        set_config('api_base_url', '', 'local_aiassistant');
        set_config('api_key', '', 'local_aiassistant');

        $client = new \local_aiassistant\api\client();
        
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage('apiconfigmissing');
        
        $client->chat_completion([
            ['role' => 'user', 'content' => 'test']
        ]);
    }

    /**
     * Test conversation history structure
     */
    public function test_conversation_history() {
        $messages = [
            ['role' => 'user', 'content' => 'Hello'],
            ['role' => 'assistant', 'content' => 'Hi there!']
        ];

        $json = json_encode($messages);
        $decoded = json_decode($json, true);

        $this->assertIsArray($decoded);
        $this->assertCount(2, $decoded);
        $this->assertEquals('user', $decoded[0]['role']);
        $this->assertEquals('assistant', $decoded[1]['role']);
    }

    /**
     * Test log creation
     */
    public function test_log_creation() {
        global $DB;

        set_config('enable_logging', 1, 'local_aiassistant');

        $user = $this->getDataGenerator()->create_user();

        $log = new \stdClass();
        $log->userid = $user->id;
        $log->courseid = 1;
        $log->tokens_in = 100;
        $log->tokens_out = 50;
        $log->duration_ms = 1500;
        $log->model = 'gpt-4o-mini';
        $log->timecreated = time();

        $id = $DB->insert_record('local_aiassistant_logs', $log);
        $this->assertNotEmpty($id);

        $retrieved = $DB->get_record('local_aiassistant_logs', ['id' => $id]);
        $this->assertEquals($user->id, $retrieved->userid);
        $this->assertEquals(100, $retrieved->tokens_in);
    }
}