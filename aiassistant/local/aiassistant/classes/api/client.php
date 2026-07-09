<?php
// This file is part of Moodle - http://moodle.org/

namespace local_aiassistant\api;

defined('MOODLE_INTERNAL') || die();

/**
 * API client for external AI service
 */
class client {

    private $apiurl;
    private $apikey;
    private $timeout;

    public function __construct() {
        $this->apiurl = get_config('local_aiassistant', 'api_base_url');
        $this->apikey = get_config('local_aiassistant', 'api_key');
        $this->timeout = get_config('local_aiassistant', 'timeout') ?: 30;
    }

    /**
     * Send chat completion request
     * @param array $messages Array of message objects
     * @param string $model Model identifier
     * @return array Response with answer, usage, etc.
     * @throws \moodle_exception
     */
    public function chat_completion($messages, $model = null) {
        if (empty($this->apiurl) || empty($this->apikey)) {
            throw new \moodle_exception('apiconfigmissing', 'local_aiassistant');
        }

        if ($model === null) {
            $model = get_config('local_aiassistant', 'default_model') ?: 'gpt-4o-mini';
        }

        $temperature = (float) get_config('local_aiassistant', 'temperature');
        $max_tokens = (int) get_config('local_aiassistant', 'max_tokens');

        $payload = [
            'model' => $model,
            'messages' => $messages,
            'temperature' => $temperature,
            'max_tokens' => $max_tokens
        ];

        $starttime = microtime(true);
        $response = $this->send_request($payload);
        $duration = round((microtime(true) - $starttime) * 1000);

        if (isset($response['error'])) {
            return [
                'success' => false,
                'error' => $response['error']['message'] ?? 'Unknown error',
                'duration_ms' => $duration
            ];
        }

        $answer = $response['choices'][0]['message']['content'] ?? '';
        $usage = $response['usage'] ?? [];

        return [
            'success' => true,
            'answer' => $answer,
            'usage' => [
                'prompt_tokens' => $usage['prompt_tokens'] ?? 0,
                'completion_tokens' => $usage['completion_tokens'] ?? 0,
                'total_tokens' => $usage['total_tokens'] ?? 0
            ],
            'finish_reason' => $response['choices'][0]['finish_reason'] ?? 'stop',
            'duration_ms' => $duration,
            'model' => $model
        ];
    }

    /**
     * Send HTTP request with exponential backoff retry
     * @param array $payload Request payload
     * @param int $attempt Current attempt number
     * @return array Decoded response
     */
    private function send_request($payload, $attempt = 1) {
        $maxattempts = 3;

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->apiurl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apikey
            ]
        ]);

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlerror = curl_error($curl);
        curl_close($curl);

        if ($response === false) {
            if ($attempt < $maxattempts) {
                sleep(pow(2, $attempt)); // Exponential backoff
                return $this->send_request($payload, $attempt + 1);
            }
            return ['error' => ['message' => 'Network error: ' . $curlerror]];
        }

        $decoded = json_decode($response, true);

        // Retry on 5xx errors
        if ($httpcode >= 500 && $httpcode < 600 && $attempt < $maxattempts) {
            sleep(pow(2, $attempt));
            return $this->send_request($payload, $attempt + 1);
        }

        // Handle 4xx errors
        if ($httpcode >= 400 && $httpcode < 500) {
            $errormsg = $decoded['error']['message'] ?? "HTTP $httpcode error";
            return ['error' => ['message' => $errormsg]];
        }

        return $decoded;
    }
}