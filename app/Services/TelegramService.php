<?php

class TelegramService
{
    private string $apiUrl;

    public function __construct()
    {
        if (!defined('BOT_URL')) {
            throw new RuntimeException('BOT_URL is not defined. Load config.php first.');
        }
        $this->apiUrl = BOT_URL;
    }

    public function sendMessage(int $chatId, string $text, array $options = []): ?array
    {
        $payload = array_merge([
            'chat_id'                  => $chatId,
            'text'                     => $text,
            'parse_mode'               => 'HTML',
            'disable_web_page_preview' => true,
        ], $options);

        return $this->request('sendMessage', $payload);
    }

    public function sendButtons(int $chatId, string $text, array $buttons, array $options = []): ?array
    {
        return $this->sendMessage($chatId, $text, array_merge([
            'reply_markup' => json_encode([
                'inline_keyboard' => $buttons
            ])
        ], $options));
    }

    public function editMessage(int $chatId, int $messageId, string $text, array $options = []): ?array
    {
        $payload = array_merge([
            'chat_id'    => $chatId,
            'message_id' => $messageId,
            'text'       => $text,
            'parse_mode' => 'HTML',
        ], $options);

        return $this->request('editMessageText', $payload);
    }

    public function sendPhoto(int $chatId, string $photo, string $caption = '', array $options = []): ?array
    {
        $payload = array_merge([
            'chat_id'    => $chatId,
            'photo'      => $photo,
            'caption'    => $caption,
            'parse_mode' => 'HTML',
        ], $options);

        return $this->request('sendPhoto', $payload);
    }

    public function answerCallback(string $callbackId, string $text = '', bool $alert = false): ?array
    {
        return $this->request('answerCallbackQuery', [
            'callback_query_id' => $callbackId,
            'text'              => $text,
            'show_alert'        => $alert,
        ]);
    }

    private function request(string $method, array $data): ?array
    {
        $url = $this->apiUrl . $method;

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // curl failed entirely
        if ($response === false) {
            error_log("[TelegramService] curl failed on {$method}: {$curlError}");
            return null;
        }

        $decoded = json_decode($response, true);

        // Telegram returned an error
        if (empty($decoded['ok'])) {
            error_log("[TelegramService] API error on {$method} (HTTP {$httpCode}): {$response}");
            return $decoded;
        }

        return $decoded;
    }
}