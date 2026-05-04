<?php 
class DefaultController
{
    public function handle($ctx, $args = [], TelegramService $telegram)
    {
        Logger::info($ctx);
        $telegram->sendMessage($ctx->chatId, "Unknown command");
    }
}