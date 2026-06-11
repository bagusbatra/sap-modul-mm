<?php
/**
 * Main application shell layout — toolbar, navigation tree, message area,
 * page content, and status bar. Analogous to a BSP application's shared
 * "Theme"/master layout used by every page.
 *
 * @var \BspEngine\Session     $session
 * @var \BspEngine\Navigation  $navigation
 * @var array                  $messages
 * @var string                 $content
 * @var string                 $title
 * @var string                 $currentPage
 * @var int                    $responseTime
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> — BSP Engine</title>
    <link rel="stylesheet" href="css/bsp.css">
</head>
<body>
<div class="sap-shell">
    <?= \BspEngine\View::renderComponent('toolbar', [
        'session'     => $session,
        'currentPage' => $currentPage,
        'title'       => $title,
    ]) ?>

    <div class="sap-body">
        <?= \BspEngine\View::renderComponent('navtree', [
            'navigation'  => $navigation,
            'currentPage' => $currentPage,
        ]) ?>

        <main class="sap-main">
            <?= \BspEngine\View::renderComponent('message_area', ['messages' => $messages]) ?>
            <?= $content ?>
        </main>
    </div>

    <?= \BspEngine\View::renderComponent('statusbar', [
        'session'      => $session,
        'currentPage'  => $currentPage,
        'responseTime' => $responseTime,
    ]) ?>
</div>
<script src="js/bsp.js"></script>
</body>
</html>
