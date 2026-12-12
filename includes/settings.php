<?php

declare(strict_types=1);

function app_setting(string $key, string $default = ''): string
{
    $environment = getenv($key);
    if ($environment !== false) {
        return $environment;
    }

    static $localSettings = null;
    if ($localSettings === null) {
        $path = __DIR__ . '/../.env';
        $localSettings = is_file($path) ? (parse_ini_file($path, false, INI_SCANNER_RAW) ?: []) : [];
    }

    return $localSettings[$key] ?? $default;
}
