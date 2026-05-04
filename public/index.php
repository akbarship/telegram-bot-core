<?php


ini_set('display_errors', 1);
error_reporting(E_ALL);

define('APP_PATH', dirname(__DIR__));
define('CORE_PATH', APP_PATH . '/core');
define('APP_DIR', APP_PATH . '/app');

// Database + base MVC core
require_once CORE_PATH . '/DataBase.php';
require_once CORE_PATH . '/Model.php';
require_once CORE_PATH . '/Controller.php';
require_once CORE_PATH . '/Router.php';
require_once CORE_PATH . '/Logger.php';

// Telegram core
require_once CORE_PATH . '/Telegram/TelegramUpdate.php';
require_once CORE_PATH . '/Telegram/TelegramContext.php';
require_once CORE_PATH . '/Telegram/CommandRouter.php';
require_once CORE_PATH . '/Telegram/CallbackRouter.php';



// AutoLoad
spl_autoload_register(function ($class) {

    $paths = [
        APP_PATH . "/app/Controllers/$class.php",
        APP_PATH . "/app/Models/$class.php",
        APP_PATH . "/app/Services/$class.php"
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Register routes
$router = new Router();
$router->post('/webhook', 'WebhookController', 'handle');

// Run
$router->resolve();