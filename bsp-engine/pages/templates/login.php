<?php
/** @var \BspEngine\Session $session */
?>
<div class="sap-login-box">
    <h2>SAP BSP Engine — Logon</h2>
    <p>Simulasi layar logon SAP. Masukkan User ID apa saja untuk masuk
        (tanpa password — demo only, belum ada fitur MM).</p>

    <form method="post" action="?page=login">
        <table class="sap-form-table">
            <tr>
                <td class="label">Client</td>
                <td><input type="text" value="<?= htmlspecialchars($session->mandt()) ?>" disabled class="sap-input small"></td>
            </tr>
            <tr>
                <td class="label">User</td>
                <td><input type="text" name="uname" class="sap-input" autofocus required></td>
            </tr>
            <tr>
                <td class="label">Password</td>
                <td><input type="password" name="password" class="sap-input" placeholder="(diabaikan)"></td>
            </tr>
            <tr>
                <td class="label">Language</td>
                <td><input type="text" value="<?= htmlspecialchars($session->langu()) ?>" disabled class="sap-input small"></td>
            </tr>
        </table>

        <div class="sap-login-actions">
            <button type="submit" name="okcode" value="logon" class="sap-btn sap-btn-primary">✔ Logon</button>
        </div>
    </form>
</div>
