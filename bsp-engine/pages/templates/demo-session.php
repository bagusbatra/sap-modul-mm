<?php
/** @var array<string, mixed> $sessionData */
?>
<div class="sap-content-block">
    <h2>🗂 Session Data Demo</h2>

    <p>Form ini menyimpan pasangan key/value ke dalam session data bag
        (<code>Session::set()</code> / <code>get()</code>) — analog dengan attribute pada
        BSP Application Class / Controller Class yang persist sepanjang sesi user.</p>

    <form method="post" action="?page=demo-session">
        <table class="sap-form-table">
            <tr>
                <td class="label">Key</td>
                <td><input type="text" name="skey" class="sap-input"></td>
            </tr>
            <tr>
                <td class="label">Value</td>
                <td><input type="text" name="sval" class="sap-input"></td>
            </tr>
        </table>

        <div class="sap-form-actions">
            <button type="submit" name="okcode" value="set" class="sap-btn sap-btn-primary">💾 Set</button>
            <button type="submit" name="okcode" value="clear" class="sap-btn">🗑 Clear All</button>
        </div>
    </form>

    <h3>Isi Session Data Saat Ini</h3>
    <?php if (empty($sessionData)): ?>
        <p class="sap-hint">(kosong)</p>
    <?php else: ?>
        <table class="sap-table">
            <thead>
                <tr><th>Key</th><th>Value</th></tr>
            </thead>
            <tbody>
                <?php foreach ($sessionData as $k => $v): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $k) ?></td>
                        <td><?= htmlspecialchars(is_scalar($v) ? (string) $v : json_encode($v)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
