<?php
/**
 * SAP-GUI-style toolbar: menu bar, OK-Code/command field, and the
 * standard function-key toolbar (Enter/Save/Back/Cancel/Print/Home/Exit).
 *
 * @var \BspEngine\Session $session
 * @var string             $currentPage
 * @var string             $title
 */
?>
<header class="sap-toolbar">
    <div class="sap-menubar">
        <span class="sap-menu-item">Menu</span>
        <span class="sap-menu-item">Edit</span>
        <span class="sap-menu-item">Favorites</span>
        <span class="sap-menu-item">Extras</span>
        <span class="sap-menu-item">System</span>
        <span class="sap-menu-item">Help</span>
        <span class="sap-menubar-spacer"></span>
        <span class="sap-user">👤 <?= htmlspecialchars($session->uname()) ?></span>
    </div>

    <div class="sap-cmdbar">
        <form method="post" action="?page=<?= htmlspecialchars($currentPage) ?>" class="sap-okcode-form">
            <span class="sap-cmd-label" title="Command field">⌨</span>
            <input type="text" name="okcode" class="sap-okcode" placeholder="Command field (e.g. /nhome, /nex)" autocomplete="off">

            <div class="sap-std-toolbar">
                <button type="submit" name="okcode" value="enter" class="sap-tbtn" title="Enter">✔</button>
                <button type="submit" name="okcode" value="save" class="sap-tbtn" title="Save">💾</button>
                <button type="submit" name="okcode" value="back" class="sap-tbtn" title="Back">⬅</button>
                <button type="submit" name="okcode" value="cancel" class="sap-tbtn" title="Cancel">⛔</button>
                <button type="submit" name="okcode" value="print" class="sap-tbtn" title="Print">🖶</button>
                <button type="submit" name="okcode" value="/nhome" class="sap-tbtn" title="Home">🏠</button>
                <button type="submit" name="okcode" value="/nex" class="sap-tbtn sap-tbtn-exit" title="Logoff / Exit">✖</button>
            </div>
        </form>
    </div>

    <div class="sap-titlebar">
        <h1><?= htmlspecialchars($title) ?></h1>
    </div>
</header>
