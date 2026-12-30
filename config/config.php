<?php

declare(strict_types=1);

function env(string $name, string $default = ''): string
{
    $value = getenv($name);
    return $value === false ? $default : $value;
}

define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_NAME', env('DB_NAME', 'chifa'));
define('DB_USER', env('DB_USER'));
define('DB_PASS', env('DB_PASS'));

define('BASE_URL', env('BASE_URL', ''));
define('SITE_NAME', env('SITE_NAME', 'جسر الشفا | JisrChifa'));

date_default_timezone_set('Africa/Algiers');
