<?php
/** @var array<string, string> $data */
?>
<div class="sap-content-block">
    <h2>📝 Form &amp; OK-Code Demo</h2>

    <p>Form ini disubmit dengan method <code>POST</code>. Setiap tombol mengirim
        <code>okcode</code> berbeda yang ditangani pada <code>onInputProcessing()</code> —
        analog dengan event <code>OnInputProcessing</code> pada BSP Page with Flow Logic.</p>

    <form method="post" action="?page=demo-form">
        <table class="sap-form-table">
            <tr>
                <td class="label">Material (MATNR)</td>
                <td><input type="text" name="matnr" class="sap-input" maxlength="18"
                           value="<?= htmlspecialchars($data['matnr']) ?>"></td>
            </tr>
            <tr>
                <td class="label">Quantity (MENGE)</td>
                <td><input type="text" name="menge" class="sap-input small"
                           value="<?= htmlspecialchars($data['menge']) ?>"></td>
            </tr>
            <tr>
                <td class="label">Unit (MEINS)</td>
                <td><input type="text" name="meins" class="sap-input small" maxlength="3"
                           value="<?= htmlspecialchars($data['meins']) ?>"></td>
            </tr>
        </table>

        <div class="sap-form-actions">
            <button type="submit" name="okcode" value="check" class="sap-btn">🔍 Check</button>
            <button type="submit" name="okcode" value="save" class="sap-btn sap-btn-primary">💾 Save</button>
            <button type="submit" name="okcode" value="clear" class="sap-btn">🗑 Clear</button>
            <button type="submit" name="okcode" value="back" class="sap-btn">⬅ Back</button>
        </div>
    </form>
</div>
