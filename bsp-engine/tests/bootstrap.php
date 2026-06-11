<?php

define('BSP_ROOT', dirname(__DIR__));
define('PROJECT_ROOT', dirname(BSP_ROOT));
define('LAYOUTS_PATH', PROJECT_ROOT . '/layouts');
define('COMPONENTS_PATH', PROJECT_ROOT . '/components');

$_ENV['APP_ENV'] = 'testing';

require dirname(__DIR__) . '/vendor/autoload.php';
