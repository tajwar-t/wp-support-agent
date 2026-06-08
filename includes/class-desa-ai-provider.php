<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * AI Provider abstraction.
 * Add a new provider by adding a case to get_response().
 *
 * Supported providers:
 *  - openrouter  (free models available, e.g. mistralai/mistral-7b-instruct:free)
 *  - openai      (GPT-4o, etc.)
 *  - anthropic   (Claude models)
 *  - groq        (fast free tier)
 *  - ollama      (local, no key needed)
 */
class DESA_AI_Provider {

    private string $provider;
    private string $api_key;
    private string $model;
    private string $system_prompt;
    private int    $max_tokens;

    public function __construct() {
        $this->provider     = get_option( 'desa_ai_provider',   'openrouter' );
        $this->api_key      = get_option( 'desa_ai_api_key',    '' );
        $this->model        = get_option( 'desa_ai_model',       'mistralai/mistral-7b-instruct:free' );
        $this->system_prompt = get_option( 'desa_system_prompt', 'You are a helpful customer support assistant.' );
        $this->max_tokens   = intval( get_option( 'desa_ai_max_tokens', 800 ) );
    }

    /**
     * Send messages array to AI and return reply string.
     *
     * @param array $messages  [ ['role'=>'user','content'=>'...'], ... ]
     * @return string|WP_Error
     */
    public function get_response( array $messages ) {
        switch ( $this->provider ) {
            case 'openrouter':
                return $this->call_openai_compatible(
                    'https://openrouter.ai/api/v1/chat/completions',
                    [ 'HTTP-Referer' => home_url(), 'X-Title' => get_bloginfo( 'name' ) ]
                , $messages );

            case 'openai':
                return $this->call_openai_compatible(
                    'https://api.openai.com/v1/chat/completions',
                    [], $messages
                );

            case 'groq':
                return $this->call_openai_compatible(
                    'https://api.groq.com/openai/v1/chat/completions',
                    [], $messages
                );

            case 'anthropic':
                return $this->call_anthropic( $messages );

            case 'ollama':
                return $this->call_ollama( $messages );

            default:
                return new WP_Error( 'desa_unknown_provider', 'Unknown AI provider: ' . $this->provider );
        }
    }

    // ── OpenAI-compatible endpoint (OpenRouter, OpenAI, Groq) ──
    private function call_openai_compatible( string $url, array $extra_headers, array $messages ): string|WP_Error {
        $payload = [
            'model'       => $this->model,
            'max_tokens'  => $this->max_tokens,
            'messages'    => array_merge(
                [ [ 'role' => 'system', 'content' => $this->system_prompt ] ],
                $messages
            ),
        ];

        $headers = array_merge( [
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->api_key,
        ], $extra_headers );

        $response = wp_remote_post( $url, [
            'headers' => $headers,
            'body'    => wp_json_encode( $payload ),
            'timeout' => 30,
        ] );

        if ( is_wp_error( $response ) ) return $response;

        $body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( isset( $body['error'] ) ) {
            return new WP_Error( 'desa_ai_error', $body['error']['message'] ?? 'AI error' );
        }

        return $body['choices'][0]['message']['content'] ?? 'Sorry, I could not generate a response.';
    }

    // ── Anthropic Claude ─────────────────────────────────────
    private function call_anthropic( array $messages ): string|WP_Error {
        $response = wp_remote_post( 'https://api.anthropic.com/v1/messages', [
            'headers' => [
                'Content-Type'      => 'application/json',
                'x-api-key'         => $this->api_key,
                'anthropic-version' => '2023-06-01',
            ],
            'body' => wp_json_encode( [
                'model'      => $this->model ?: 'claude-haiku-4-5-20251001',
                'max_tokens' => $this->max_tokens,
                'system'     => $this->system_prompt,
                'messages'   => $messages,
            ] ),
            'timeout' => 30,
        ] );

        if ( is_wp_error( $response ) ) return $response;

        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        if ( isset( $body['error'] ) ) {
            return new WP_Error( 'desa_ai_error', $body['error']['message'] ?? 'Anthropic error' );
        }

        return $body['content'][0]['text'] ?? 'No response.';
    }

    // ── Ollama (local) ────────────────────────────────────────
    private function call_ollama( array $messages ): string|WP_Error {
        $base_url = get_option( 'desa_ollama_url', 'http://localhost:11434' );
        $response = wp_remote_post( trailingslashit( $base_url ) . 'api/chat', [
            'headers' => [ 'Content-Type' => 'application/json' ],
            'body'    => wp_json_encode( [
                'model'    => $this->model ?: 'llama3',
                'messages' => array_merge(
                    [ [ 'role' => 'system', 'content' => $this->system_prompt ] ],
                    $messages
                ),
                'stream'   => false,
            ] ),
            'timeout' => 60,
        ] );

        if ( is_wp_error( $response ) ) return $response;

        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        return $body['message']['content'] ?? 'No response from Ollama.';
    }

    // ── Provider metadata (for admin UI) ─────────────────────
    public static function get_providers(): array {
        return [
            'openrouter' => [
                'label'    => 'OpenRouter (Free models available)',
                'key_label'=> 'OpenRouter API Key',
                'key_url'  => 'https://openrouter.ai/keys',
                'models'   => [
                    'mistralai/mistral-7b-instruct:free'  => 'Mistral 7B (FREE)',
                    'meta-llama/llama-3-8b-instruct:free' => 'LLaMA 3 8B (FREE)',
                    'google/gemma-7b-it:free'             => 'Gemma 7B (FREE)',
                    'openai/gpt-4o-mini'                  => 'GPT-4o Mini (paid)',
                    'anthropic/claude-haiku'              => 'Claude Haiku (paid)',
                    'custom'                              => 'Custom model string',
                ],
            ],
            'openai' => [
                'label'    => 'OpenAI',
                'key_label'=> 'OpenAI API Key',
                'key_url'  => 'https://platform.openai.com/api-keys',
                'models'   => [
                    'gpt-4o-mini' => 'GPT-4o Mini',
                    'gpt-4o'      => 'GPT-4o',
                    'custom'      => 'Custom model string',
                ],
            ],
            'groq' => [
                'label'    => 'Groq (Fast free tier)',
                'key_label'=> 'Groq API Key',
                'key_url'  => 'https://console.groq.com/keys',
                'models'   => [
                    'llama-3.1-8b-instant' => 'LLaMA 3.1 8B (fast, free)',
                    'mixtral-8x7b-32768'   => 'Mixtral 8x7B',
                    'custom'               => 'Custom model string',
                ],
            ],
            'anthropic' => [
                'label'    => 'Anthropic (Claude)',
                'key_label'=> 'Anthropic API Key',
                'key_url'  => 'https://console.anthropic.com/',
                'models'   => [
                    'claude-haiku-4-5-20251001' => 'Claude Haiku (fast)',
                    'claude-sonnet-4-6'         => 'Claude Sonnet (smart)',
                    'custom'                    => 'Custom model string',
                ],
            ],
            'ollama' => [
                'label'    => 'Ollama (Local / Self-hosted)',
                'key_label'=> '',
                'key_url'  => 'https://ollama.com/',
                'models'   => [
                    'llama3'   => 'LLaMA 3',
                    'mistral'  => 'Mistral',
                    'phi3'     => 'Phi-3',
                    'custom'   => 'Custom model string',
                ],
            ],
        ];
    }
}
