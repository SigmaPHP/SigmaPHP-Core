<?php

require_once 'vendor/autoload.php';

// only for PHP 8.0 and PHPUnit 9.x
if ((PHP_VERSION_ID >= 80000) && (PHP_VERSION_ID < 80100)) {
    require_once 'GlobalHooksLegacy.php';
} else {
    require_once 'GlobalHooks.php';
}
