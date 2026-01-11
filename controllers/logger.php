<?php

class Logger
{
    private static string $logFile = __DIR__ . '/logs/error_logs.log';

    public static function setLogFile(string $path): void
    {
        self::$logFile = $path;
    }

    private static function ensureLogDirectoryExists(): void
    {
        $dir = dirname(self::$logFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
    }

    public static function log(string $message, string $level = 'INFO'): void
    {
        self::ensureLogDirectoryExists();
        $timestamp = date("Y-m-d H:i:s");
        $formatted = "[$timestamp][$level] $message" . PHP_EOL;
        file_put_contents(self::$logFile, $formatted, FILE_APPEND);
    }

    public static function error(string $message): void
    {
        self::log($message, 'ERROR');
    }

    public static function info(string $message): void
    {
        self::log($message, 'INFO');
    }

    public static function debug(string $message): void
    {
        self::log($message, 'DEBUG');
    }
}
