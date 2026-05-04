<?php

class CallbackRouter
{
    private $routes = [];

    public function add($key, $controller, $method)
    {
        $this->routes[$key] = [$controller, $method];
    }

    public function handle(TelegramContext $ctx)
    {
        if ($ctx->type !== 'callback') return;

        $data = $ctx->data;

        if (!isset($this->routes[$data])) return;

        [$controller, $method] = $this->routes[$data];

        $ctrl = new $controller();
        return $ctrl->$method($ctx);
    }
}