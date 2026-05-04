<?php

class TelegramUpdate
{
    public static function parse($update)
    {
        // MESSAGE (text commands)
        if (isset($update['message'])) {
            return [
                'type' => 'message',
                'chat_id' => $update['message']['chat']['id'] ?? null,
                'text' => $update['message']['text'] ?? '',
                'raw' => $update
            ];
        }

        // CALLBACK (buttons)
        if (isset($update['callback_query'])) {
            return [
                'type' => 'callback',
                'chat_id' => $update['callback_query']['message']['chat']['id'] ?? null,
                'data' => $update['callback_query']['data'] ?? '',
                'message_id' => $update['callback_query']['message']['message_id'] ?? null,
                'raw' => $update
            ];
        }

        return null;
    }
}