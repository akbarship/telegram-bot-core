<?php

require_once __DIR__ . '/config/config.php';

$url = "https://fba6-2a05-45c2-102d-be00-832e-a9d3-255a-2533.ngrok-free.app/webhook";

$response = file_get_contents(BOT_URL . "setWebhook?url=" . urlencode($url));

echo $response;