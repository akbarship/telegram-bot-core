<?php 
class Logger
{
    public static function info($data)
    {
        self::write("INFO", $data);
    }

    public static function error($data)
    {
        self::write("ERROR", $data);
    }

    private static function write($level, $data)
    {
        file_put_contents(
            APP_PATH . '/storage/logs/app.log',
            date('Y-m-d H:i:s') . " [$level] " . print_r($data, true) . PHP_EOL,
            FILE_APPEND
        );
    }
}