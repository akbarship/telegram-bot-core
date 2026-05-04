<?php

class TelegramContext
{
    public $type;
    public $chatId;
    public $text;
    public $data;
    public $messageId;
    public $raw;

    public function __construct($update)
    {
        $this->type = $update['type'] ?? null;
        $this->chatId = $update['chat_id'] ?? null;
        $this->text = $update['text'] ?? '';
        $this->data = $update['data'] ?? '';
        $this->messageId = $update['message_id'] ?? null;
        $this->raw = $update['raw'] ?? [];
    }
}