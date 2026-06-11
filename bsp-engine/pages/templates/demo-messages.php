<div class="sap-content-block">
    <h2>💬 Message Area Demo</h2>

    <p>Klik tombol di bawah untuk memicu pesan dengan tipe berbeda. Pesan akan muncul
        pada <strong>Message Area</strong> setelah halaman di-render ulang — meniru
        statement ABAP <code>MESSAGE ... TYPE 'S'/'E'/'W'/'I'</code>.</p>

    <form method="post" action="?page=demo-messages">
        <div class="sap-form-actions">
            <button type="submit" name="okcode" value="msg_s" class="sap-btn sap-msg-success">Trigger Success</button>
            <button type="submit" name="okcode" value="msg_e" class="sap-btn sap-msg-error">Trigger Error</button>
            <button type="submit" name="okcode" value="msg_w" class="sap-btn sap-msg-warning">Trigger Warning</button>
            <button type="submit" name="okcode" value="msg_i" class="sap-btn sap-msg-info">Trigger Information</button>
            <button type="submit" name="okcode" value="msg_multi" class="sap-btn">Trigger Multiple Messages</button>
        </div>
    </form>
</div>
