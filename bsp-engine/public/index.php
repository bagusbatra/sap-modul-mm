<?php

declare(strict_types=1);

// Front controller — equivalent to the BSP runtime entry point.
//
// BSP_ROOT     => .../bsp-engine
// PROJECT_ROOT => project root (parent of bsp-engine)
// LAYOUTS_PATH => /layouts   (shared page layouts: toolbar + navtree + statusbar)
// COMPONENTS_PATH => /components (reusable UI fragments)

define('BSP_ROOT', dirname(__DIR__));
define('PROJECT_ROOT', dirname(BSP_ROOT));
define('LAYOUTS_PATH', PROJECT_ROOT . '/layouts');
define('COMPONENTS_PATH', PROJECT_ROOT . '/components');

require BSP_ROOT . '/core/Session.php';
require BSP_ROOT . '/core/MessageManager.php';
require BSP_ROOT . '/core/Navigation.php';
require BSP_ROOT . '/core/View.php';
require BSP_ROOT . '/core/BspPage.php';
require BSP_ROOT . '/core/Database.php';
require BSP_ROOT . '/core/EbanRepository.php';
require BSP_ROOT . '/core/Router.php';
require BSP_ROOT . '/core/Application.php';

(new \BspEngine\Application())->run();
