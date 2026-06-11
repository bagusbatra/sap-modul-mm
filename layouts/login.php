<?php
/**
 * Logon screen layout — deliberately minimal (no toolbar / navtree),
 * matching the plain SAP GUI logon screen.
 *
 * @var \BspEngine\Session $session
 * @var array              $messages
 * @var string             $content
 * @var string             $title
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
<body class="sap-login-page">
<div class="sap-login-shell">
    <div class="sap-login-header">
        <span class="sap-logo">SAP</span>
        <span>BSP Engine Simulator</span>
    </div>

    <?= \BspEngine\View::renderComponent('message_area', ['messages' => $messages]) ?>
    <?= $content ?>
</div>
</body>
</html>
