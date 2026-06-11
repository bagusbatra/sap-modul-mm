<?php
/**
 * SAP-GUI-style status bar: a "Ready" indicator on the left and
 * System / Client / User / Program / Transaction / response-time / clock
 * info on the right — mirroring the bottom status bar of SAP GUI.
 *
 * @var \BspEngine\Session $session
 * @var string             $currentPage
 * @var int                $responseTime
 */

$tcode = 'Z' . strtoupper(str_replace('-', '_', $currentPage));
$program = 'SAPMZBSP_' . strtoupper(str_replace('-', '_', $currentPage));
?>
<footer class="sap-statusbar">
    <div class="sap-statusbar-left">
        <span class="sap-status-icon">🟢</span>
        <span>Ready</span>
    </div>
    <div class="sap-statusbar-right">
        <span title="System ID"><?= htmlspecialchars($session->sysid()) ?></span>
        <span title="Client"><?= htmlspecialchars($session->mandt()) ?></span>
        <span title="User"><?= htmlspecialchars($session->uname() ?: '-') ?></span>
        <span title="Program"><?= htmlspecialchars($program) ?></span>
        <span title="Transaction"><?= htmlspecialchars($tcode) ?></span>
        <span title="Response Time"><?= (int) $responseTime ?> ms</span>
        <span title="Date / Time"><?= date('d.m.Y H:i:s') ?></span>
    </div>
</footer>
