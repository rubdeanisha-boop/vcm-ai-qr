<?php

namespace App\Core;

class AIService
{
    /**
     * Reads AI provider & credentials STRICTLY from backend environment variables (.env).
     * Never stores or reads raw API keys from the database or exposes them to frontend code.
     */
    public static function config(): array
    {
        $provider = strtolower((string) Env::get('AI_PROVIDER', 'gemini'));
        if (!in_array($provider, ['gemini', 'openai'], true)) {
            $provider = 'gemini';
        }
        return [
            'provider' => $provider,
            'gemini_api_key' => trim((string) Env::get('GEMINI_API_KEY', '')),
            'gemini_model' => trim((string) Env::get('GEMINI_MODEL', 'gemini-2.5-flash')) ?: 'gemini-2.5-flash',
            'openai_api_key' => trim((string) Env::get('OPENAI_API_KEY', '')),
            'openai_model' => trim((string) Env::get('OPENAI_MODEL', 'gpt-4o-mini')) ?: 'gpt-4o-mini',
            'ssl_verify' => Env::bool('AI_SSL_VERIFY', true),
        ];
    }

    public static function activeKey(): string
    {
        $cfg = self::config();
        return $cfg['provider'] === 'openai' ? $cfg['openai_api_key'] : $cfg['gemini_api_key'];
    }

    public static function activeModel(): string
    {
        $cfg = self::config();
        return $cfg['provider'] === 'openai' ? $cfg['openai_model'] : $cfg['gemini_model'];
    }

    public static function isConfigured(): bool
    {
        return self::activeKey() !== '';
    }

    /**
     * Safe masked hint for Admin Settings display only (never exposes the full key).
     */
    public static function maskedKey(string $provider = 'gemini'): string
    {
        $cfg = self::config();
        $key = $provider === 'openai' ? $cfg['openai_api_key'] : $cfg['gemini_api_key'];
        if ($key === '') {
            return '';
        }
        $len = strlen($key);
        if ($len <= 6) {
            return str_repeat('•', $len);
        }
        return str_repeat('•', 12) . substr($key, -4);
    }

    /**
     * Returns explicit connection state: connected | disconnected | error
     */
    public static function connectionStatus(): array
    {
        $cfg = self::config();
        $provider = $cfg['provider'];
        $model = self::activeModel();
        $key = self::activeKey();

        if ($key === '') {
            $envVar = $provider === 'openai' ? 'OPENAI_API_KEY' : 'GEMINI_API_KEY';
            return [
                'status' => 'disconnected',
                'label' => 'Disconnected',
                'provider' => $provider,
                'model' => $model,
                'message' => "{$envVar} is missing in .env. Add a valid API key in Admin Settings to enable live AI.",
                'checked_at' => (string) setting('ai_last_checked_at', ''),
            ];
        }

        $lastStatus = strtolower((string) setting('ai_last_status', ''));
        $lastMessage = (string) setting('ai_last_message', '');
        $checkedAt = (string) setting('ai_last_checked_at', '');

        if ($lastStatus === 'connected') {
            return [
                'status' => 'connected',
                'label' => 'Connected',
                'provider' => $provider,
                'model' => $model,
                'message' => $lastMessage !== '' ? $lastMessage : "Live " . strtoupper($provider) . " API verified ({$model}).",
                'checked_at' => $checkedAt,
            ];
        }

        if ($lastStatus === 'error') {
            return [
                'status' => 'error',
                'label' => 'Error',
                'provider' => $provider,
                'model' => $model,
                'message' => $lastMessage !== '' ? $lastMessage : 'Last live API check failed. Verify your API key and model.',
                'checked_at' => $checkedAt,
            ];
        }

        return [
            'status' => 'disconnected',
            'label' => 'Disconnected',
            'provider' => $provider,
            'model' => $model,
            'message' => 'API key is saved in .env — click "Test Live AI Connection" to verify.',
            'checked_at' => $checkedAt,
        ];
    }

    public static function recordStatus(string $status, string $message): void
    {
        if (!in_array($status, ['connected', 'disconnected', 'error'], true)) {
            $status = 'error';
        }
        save_setting('ai_last_status', $status);
        save_setting('ai_last_message', substr($message, 0, 300));
        save_setting('ai_last_checked_at', now());
    }

    /**
     * Performs a real live health-check call to Google Gemini / OpenAI.
     *
     * @throws \RuntimeException
     */
    public static function testConnection(): array
    {
        $cfg = self::config();
        $model = self::activeModel();
        if (!self::isConfigured()) {
            $envVar = $cfg['provider'] === 'openai' ? 'OPENAI_API_KEY' : 'GEMINI_API_KEY';
            $msg = "Disconnected: {$envVar} is not configured in .env.";
            self::recordStatus('disconnected', $msg);
            throw new \RuntimeException($msg, 503);
        }

        $reply = self::generateText(
            'Respond with a single short sentence confirming live API connection is working.',
            'You are a concise health-check responder.',
            0.1
        );
        self::recordStatus('connected', "Connected to " . strtoupper($cfg['provider']) . " ({$model}).");
        return [
            'status' => 'connected',
            'label' => 'Connected',
            'provider' => $cfg['provider'],
            'model' => $model,
            'message' => $reply,
        ];
    }

    /**
     * Calls the configured LIVE AI provider (Google Gemini or OpenAI).
     * Never falls back to templates. Throws descriptive errors if missing or failed.
     *
     * @throws \RuntimeException
     */
    public static function generateText(string $prompt, string $systemInstruction = '', float $temperature = 0.7): string
    {
        $cfg = self::config();
        $envVar = $cfg['provider'] === 'openai' ? 'OPENAI_API_KEY' : 'GEMINI_API_KEY';

        if (!self::isConfigured()) {
            $msg = "AI is disconnected: {$envVar} is not configured in .env. Please add a valid API key in Admin Settings.";
            self::recordStatus('disconnected', $msg);
            throw new \RuntimeException($msg, 503);
        }

        try {
            $text = $cfg['provider'] === 'openai'
                ? self::callOpenAI($cfg, $prompt, $systemInstruction, $temperature)
                : self::callGemini($cfg, $prompt, $systemInstruction, $temperature);

            self::recordStatus('connected', "Live " . strtoupper($cfg['provider']) . " API active (" . self::activeModel() . ").");
            return $text;
        } catch (\RuntimeException $e) {
            self::recordStatus('error', $e->getMessage());
            throw $e;
        }
    }

    private static function callGemini(array $cfg, string $prompt, string $systemInstruction, float $temperature): string
    {
        $model = preg_replace('/[^a-zA-Z0-9._-]/', '', $cfg['gemini_model']) ?: 'gemini-2.5-flash';
        // Send API key via official x-goog-api-key header (never in URL query string / access logs)
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $prompt]],
                ],
            ],
            'generationConfig' => [
                'temperature' => $temperature,
                'maxOutputTokens' => 1024,
            ],
        ];

        if ($systemInstruction !== '') {
            $payload['systemInstruction'] = [
                'parts' => [['text' => $systemInstruction]],
            ];
        }

        $headers = ['x-goog-api-key: ' . $cfg['gemini_api_key']];
        $response = self::httpPostJson($url, $payload, $headers, $cfg['ssl_verify'], 'Gemini');

        $parts = $response['candidates'][0]['content']['parts'] ?? [];
        $text = '';
        foreach ($parts as $part) {
            if (!empty($part['text'])) {
                $text .= $part['text'];
            }
        }
        $text = trim($text);

        if ($text === '') {
            $blockReason = $response['promptFeedback']['blockReason'] ?? '';
            $errMsg = $response['error']['message']
                ?? ($blockReason !== '' ? "Request blocked by Gemini safety filter ({$blockReason})." : 'Gemini returned an empty response.');
            throw new \RuntimeException('Gemini API error: ' . $errMsg, 502);
        }

        return $text;
    }

    private static function callOpenAI(array $cfg, string $prompt, string $systemInstruction, float $temperature): string
    {
        $url = 'https://api.openai.com/v1/chat/completions';
        $messages = [];
        if ($systemInstruction !== '') {
            $messages[] = ['role' => 'system', 'content' => $systemInstruction];
        }
        $messages[] = ['role' => 'user', 'content' => $prompt];

        $payload = [
            'model' => $cfg['openai_model'] ?: 'gpt-4o-mini',
            'messages' => $messages,
            'temperature' => $temperature,
            'max_tokens' => 900,
        ];

        $headers = ['Authorization: Bearer ' . $cfg['openai_api_key']];
        $response = self::httpPostJson($url, $payload, $headers, $cfg['ssl_verify'], 'OpenAI');
        $text = trim((string) ($response['choices'][0]['message']['content'] ?? ''));

        if ($text === '') {
            $errMsg = $response['error']['message'] ?? 'OpenAI returned an empty response.';
            throw new \RuntimeException('OpenAI API error: ' . $errMsg, 502);
        }

        return $text;
    }

    private static function httpPostJson(string $url, array $payload, array $extraHeaders, bool $sslVerify, string $providerLabel): array
    {
        if (!function_exists('curl_init')) {
            throw new \RuntimeException('PHP cURL extension is not enabled. Enable extension=curl in php.ini.', 500);
        }

        $ch = curl_init($url);
        $headers = array_merge(['Content-Type: application/json'], $extraHeaders);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => $sslVerify,
        ]);

        $raw = curl_exec($ch);
        $errno = curl_errno($ch);
        $error = curl_error($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errno !== 0) {
            throw new \RuntimeException("Network/SSL error connecting to {$providerLabel} API: {$error}", 502);
        }

        $decoded = json_decode($raw ?: '', true);
        if (!is_array($decoded)) {
            throw new \RuntimeException("{$providerLabel} API returned invalid JSON (HTTP {$status}).", 502);
        }

        if ($status >= 400) {
            $rawMsg = (string) ($decoded['error']['message'] ?? "HTTP {$status}");
            if ($status === 401 || $status === 403 || stripos($rawMsg, 'API key not valid') !== false || stripos($rawMsg, 'API_KEY_INVALID') !== false) {
                throw new \RuntimeException("Invalid {$providerLabel} API key ({$status}): {$rawMsg}", 401);
            }
            if ($status === 429) {
                throw new \RuntimeException("{$providerLabel} rate limit or quota exceeded (429): {$rawMsg}", 429);
            }
            throw new \RuntimeException("{$providerLabel} API error ({$status}): {$rawMsg}", 502);
        }

        return $decoded;
    }

    /**
     * Generates 3 authentic, varied review drafts via LIVE AI ONLY (no template fallback).
     */
    public static function generateReviews(
        string $businessName,
        string $category,
        int $rating,
        array $keywords = [],
        string $language = 'English',
        string $description = '',
        string $customerFeedback = ''
    ): array {
        $feedback = trim($customerFeedback);
        $kwText = !empty($keywords) ? implode(', ', $keywords) : '';
        $descLine = $description !== '' ? "Business description (context only — do NOT copy unstated claims): {$description}\n" : '';
        $kwLine = $kwText !== '' ? "Customer-selected tags: {$kwText}\n" : '';
        $system = 'You are an ethical review drafting assistant. Rewrite ONLY the customer\'s actual visit feedback and selected tags into 3 natural, varied review options matching their star rating. NEVER invent customer experiences, services, treatments, facilities, staff names, prices, or claims that the customer did not explicitly state. Never use placeholders, quotes, or hashtags. Return ONLY a valid JSON array of 3 strings.';
        $prompt = "Business: \"{$businessName}\" (category: {$category}).\n"
            . $descLine
            . $kwLine
            . "Customer rating: {$rating} out of 5 stars.\n"
            . ($feedback !== '' ? "Actual customer feedback: \"{$feedback}\"\n" : "Actual customer feedback: (none typed — rely strictly on the customer-selected tags and rating)\n")
            . "Language: {$language}.\n"
            . "Write 3 distinct, natural review drafts (1: concise, 2: warm & conversational, 3: clear & detailed) strictly reflecting ONLY what the customer wrote/selected and their {$rating}-star rating. Do not fabricate anything beyond their words. Keep each draft between 18 and 55 words. "
            . 'Return ONLY JSON array: ["draft 1", "draft 2", "draft 3"]';

        $raw = self::generateText($prompt, $system, 0.75);
        $clean = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($raw)) ?? $raw;
        $parsed = json_decode($clean, true);

        if (is_array($parsed) && count($parsed) >= 1) {
            return array_values(array_slice(array_filter(array_map('trim', $parsed)), 0, 3));
        }

        $lines = preg_split('/\n\s*(?:\d+[.)]\s*|-\s*)/', $clean) ?: [];
        $lines = array_values(array_filter(array_map(fn($l) => trim($l, " \t\n\r\"'"), $lines), fn($l) => strlen($l) > 15));
        if (!empty($lines)) {
            return array_slice($lines, 0, 3);
        }

        return [$clean];
    }

    /**
     * Generates a professional Google Business Profile reply via LIVE AI ONLY (no template fallback).
     */
    public static function generateReply(string $businessName, string $reviewerName, int $rating, string $reviewText, string $tone = 'Warm & Professional'): string
    {
        $system = 'You write polished, empathetic, SEO-friendly Google Business Profile owner replies. Keep replies concise (40-85 words), avoid clichés, never use placeholders like [Your Name]. Return only the reply text.';
        $namePart = $reviewerName !== '' ? "by {$reviewerName}" : 'by a customer';
        $prompt = "Write a {$tone} owner reply from \"{$businessName}\" to this {$rating}-star Google review {$namePart}:\n\n\"{$reviewText}\"\n\n"
            . ($rating <= 3
                ? 'Acknowledge their concern sincerely, apologize without sounding defensive, and invite them to connect directly to resolve it.'
                : 'Thank them genuinely, reinforce what they liked naturally with subtle local SEO phrasing, and welcome them back.');

        return self::generateText($prompt, $system, 0.7);
    }

    /**
     * Generates conversion-focused website copy via LIVE AI ONLY (no template fallback).
     */
    public static function generateWebsiteCopy(string $businessName, string $niche, string $goal = 'Get more local leads and bookings'): array
    {
        $system = 'You are an expert conversion copywriter for local business single-page websites. Return ONLY valid JSON with keys: hero_title, hero_subtitle, about_text, cta_text, services (array of 3 objects with title and description).';
        $prompt = "Create persuasive website copy for \"{$businessName}\" in the \"{$niche}\" niche. Main goal: {$goal}. Keep hero_title under 10 words, hero_subtitle under 24 words, about_text around 45 words, cta_text under 4 words. Return ONLY JSON.";

        $raw = self::generateText($prompt, $system, 0.75);
        $clean = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($raw)) ?? $raw;
        $parsed = json_decode($clean, true);
        if (!is_array($parsed) || empty($parsed['hero_title'])) {
            throw new \RuntimeException('AI returned unexpected format for website copy. Please try again.', 502);
        }
        return $parsed;
    }

    /**
     * Generates an appetizing menu item description via LIVE AI ONLY (no template fallback).
     */
    public static function generateMenuDescription(string $itemName, string $category, bool $isVeg = true): string
    {
        $diet = $isVeg ? 'vegetarian' : 'non-vegetarian';
        $system = 'You write concise, mouth-watering restaurant menu descriptions (14-24 words). Return only the description text without quotes.';
        $prompt = "Write an appetizing menu description for a {$diet} dish called \"{$itemName}\" in the \"{$category}\" category.";
        return self::generateText($prompt, $system, 0.8);
    }
}
