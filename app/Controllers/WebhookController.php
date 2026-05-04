<?php

class WebhookController extends Controller
{
    public function handle()
    {
        $update = json_decode(file_get_contents("php://input"), true);
        $parsed = TelegramUpdate::parse($update);

        if (!$parsed) return;

        $ctx = new TelegramContext($parsed);

        // routers
        $commandRouter = new CommandRouter();
        $callbackRouter = new CallbackRouter();

        // commands
        $commandRouter->add('/start', StartController::class, 'handle');
        $commandRouter->fallback(DefaultController::class, 'handle');
        // callbacks
        // $callbackRouter->add('game_start', GameController::class, 'start');

        Logger::info($commandRouter);
        // route
        $commandRouter->handle($ctx);
        $callbackRouter->handle($ctx);
    }
}