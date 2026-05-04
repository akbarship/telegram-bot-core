<?php
class CommandRouter
{
    private $routes = [];
    private $fallback;


    public function add($command, $controller, $method)
    {
        Logger::info("REGISTER: " . $controller ."". $method ."");
        $this->routes[$command] = [$controller, $method];
    }

    public function fallback($controller, $method)
    {
        $this->fallback = [$controller, $method];
    }

    public function handle(TelegramContext $ctx)
    {
        Logger::info($ctx);

        if ($ctx->type !== 'message') return;

        $text = trim($ctx->text);
        if (!$text) return;

        $parts = explode(' ', $text);

        // 🔥 FIX: remove bot username
        $command = explode('@', $parts[0])[0];

        $args = array_slice($parts, 1);

        if (isset($this->routes[$command])) {
            [$controller, $method] = $this->routes[$command];

            $ctrl = new $controller();
            return $ctrl->$method($ctx, $args);
        }

        if ($this->fallback) {
            [$controller, $method] = $this->fallback;

            $ctrl = new $controller();
            return $ctrl->$method($ctx, $args);
        }
    }
}
