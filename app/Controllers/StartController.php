<?php

require_once APP_PATH . '/config/config.php';

class StartController extends Controller
{
    public function handle(TelegramContext $ctx, $args = [])
{
    Logger::info('before');

    try {
        $telegram = new TelegramService();
        Logger::info('TelegramService created successfully');
    } catch (Exception $e) {
        Logger::info('TelegramService failed: ' . $e->getMessage());
        return;
    }

    $chatId = $ctx->chatId;

    $text = "👋 <b>Welcome to Lexigo !</b>";

    $telegram->sendMessage($chatId, $text);
}
}