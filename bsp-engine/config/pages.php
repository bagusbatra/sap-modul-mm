<?php

/**
 * Page registry — maps a page id (?page=<id>) to its page class, source
 * file, and whether the logon (Session::isLoggedIn) is required.
 *
 * This is the BSP-application equivalent of the list of .htm pages that
 * belong to a BSP application.
 */

return [
    'login' => [
        'class' => \BspEngine\Pages\LoginPage::class,
        'file'  => __DIR__ . '/../pages/LoginPage.php',
        'auth'  => false,
    ],
    'home' => [
        'class' => \BspEngine\Pages\HomePage::class,
        'file'  => __DIR__ . '/../pages/HomePage.php',
        'auth'  => true,
    ],
    'demo-form' => [
        'class' => \BspEngine\Pages\DemoFormPage::class,
        'file'  => __DIR__ . '/../pages/DemoFormPage.php',
        'auth'  => true,
    ],
    'demo-messages' => [
        'class' => \BspEngine\Pages\DemoMessagesPage::class,
        'file'  => __DIR__ . '/../pages/DemoMessagesPage.php',
        'auth'  => true,
    ],
    'demo-session' => [
        'class' => \BspEngine\Pages\DemoSessionPage::class,
        'file'  => __DIR__ . '/../pages/DemoSessionPage.php',
        'auth'  => true,
    ],
    'pr-list' => [
        'class' => \BspEngine\Pages\PrListPage::class,
        'file'  => __DIR__ . '/../pages/PrListPage.php',
        'auth'  => true,
    ],
    'pr-detail' => [
        'class' => \BspEngine\Pages\PrDetailPage::class,
        'file'  => __DIR__ . '/../pages/PrDetailPage.php',
        'auth'  => true,
    ],
    'tcode-explorer' => [
        'class' => \BspEngine\Pages\TcodeExplorerPage::class,
        'file'  => __DIR__ . '/../pages/TcodeExplorerPage.php',
        'auth'  => true,
    ],
    'table-explorer' => [
        'class' => \BspEngine\Pages\TableExplorerPage::class,
        'file'  => __DIR__ . '/../pages/TableExplorerPage.php',
        'auth'  => true,
    ],
    'bsp-explorer' => [
        'class' => \BspEngine\Pages\BspExplorerPage::class,
        'file'  => __DIR__ . '/../pages/BspExplorerPage.php',
        'auth'  => true,
    ],
    'flow-explorer' => [
        'class' => \BspEngine\Pages\FlowExplorerPage::class,
        'file'  => __DIR__ . '/../pages/FlowExplorerPage.php',
        'auth'  => true,
    ],
    'release-strategy' => [
        'class' => \BspEngine\Pages\ReleaseStrategyPage::class,
        'file'  => __DIR__ . '/../pages/ReleaseStrategyPage.php',
        'auth'  => true,
    ],
    'approval-simulator' => [
        'class' => \BspEngine\Pages\ApprovalSimulatorPage::class,
        'file'  => __DIR__ . '/../pages/ApprovalSimulatorPage.php',
        'auth'  => true,
    ],
    'mm-quiz' => [
        'class' => \BspEngine\Pages\MmQuizPage::class,
        'file'  => __DIR__ . '/../pages/MmQuizPage.php',
        'auth'  => true,
    ],
    'source-code-analysis' => [
        'class' => \BspEngine\Pages\SourceCodeAnalysisPage::class,
        'file'  => __DIR__ . '/../pages/SourceCodeAnalysisPage.php',
        'auth'  => true,
    ],
    'code-playground' => [
        'class' => \BspEngine\Pages\CodePlaygroundPage::class,
        'file'  => __DIR__ . '/../pages/CodePlaygroundPage.php',
        'auth'  => true,
    ],
    'about' => [
        'class' => \BspEngine\Pages\AboutPage::class,
        'file'  => __DIR__ . '/../pages/AboutPage.php',
        'auth'  => true,
    ],
    'admin' => [
        'class' => \BspEngine\Pages\AdminPage::class,
        'file'  => __DIR__ . '/../pages/AdminPage.php',
        'auth'  => true,
    ],
    'not-found' => [
        'class' => \BspEngine\Pages\NotFoundPage::class,
        'file'  => __DIR__ . '/../pages/NotFoundPage.php',
        'auth'  => true,
    ],
];
