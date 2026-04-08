<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

WP_Mock::bootstrap();

if (! defined('HOUR_IN_SECONDS')) {
    define('HOUR_IN_SECONDS', 3600);
}
