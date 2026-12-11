<?php

declare(strict_types=1);

/*
 * Autoloader for the "tedem\Headlize\" namespace: tedem\Headlize\Support\Config
 * lives in src/Support/Config.php.
 */
spl_autoload_register(static function (string $class): void {
    $prefix = 'tedem\\Headlize\\';

    if (! str_starts_with($class, $prefix)) {
        return;
    }

    $file = TEDEM_HEADLIZE_DIR . TEDEM_HEADLIZE_SEP . 'src' . TEDEM_HEADLIZE_SEP
        . str_replace('\\', TEDEM_HEADLIZE_SEP, substr($class, \strlen($prefix))) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

// Hooks are registered on every request. The settings definitions
// (config/settings.php) are only read while installing or activating.
require_once TEDEM_HEADLIZE_DIR . TEDEM_HEADLIZE_SEP . 'config' . TEDEM_HEADLIZE_SEP . 'hooks.php';
