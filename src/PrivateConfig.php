<?php

declare(strict_types=1);

final class PrivateConfig
{
    private static bool $loaded = false;

    public static function get(string $name): string
    {
        if (!self::$loaded) {
            $file = dirname(__DIR__, 2) . '/private/zentdigital-env.php';
            if (is_file($file)) {
                // Suppress output and warnings from private configuration, including paths.
                ob_start();
                set_error_handler(static function (): never {
                    throw new RuntimeException('Private configuration unavailable.');
                });
                try {
                    require $file;
                } catch (Throwable) {
                    throw new RuntimeException('Private configuration unavailable.');
                } finally {
                    restore_error_handler();
                    ob_end_clean();
                }
            }
            self::$loaded = true;
        }
        $value = getenv($name);
        return is_string($value) ? trim($value) : '';
    }
}
