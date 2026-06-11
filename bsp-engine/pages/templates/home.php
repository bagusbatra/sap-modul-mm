<?php
/** @var \BspEngine\Session $session */
/** @var int $visitCount */
?>
<div class="sap-content-block">
    <h2>Selamat datang, <?= htmlspecialchars($session->uname()) ?> 👋</h2>

    <p>Anda sudah login ke <strong>BSP Engine Simulator</strong>. Engine ini meniru
        perilaku aplikasi <strong>SAP Business Server Pages (BSP)</strong>:
        server-side rendering, form submit dengan OK-Code, session handling,
        navigation tree, toolbar, status bar, dan message area — sebelum fitur
        bisnis MM ditambahkan.</p>

    <p>Halaman ini sudah dikunjungi <strong><?= (int) $visitCount ?></strong> kali pada
        session ini (disimpan via <code>Session::set('visit_count', ...)</code> —
        analog dengan attribute pada BSP Application Class).</p>

    <h3>Coba fitur engine:</h3>
    <ul>
        <li><a href="?page=demo-messages">💬 Message Area Demo</a> — contoh pesan Success / Error / Warning / Information.</li>
        <li><a href="?page=demo-form">📝 Form &amp; OK-Code Demo</a> — contoh form submit dengan event handler ala <code>OnInputProcessing</code>.</li>
        <li><a href="?page=demo-session">🗂 Session Data Demo</a> — contoh penyimpanan data lintas halaman.</li>
        <li><a href="?page=about">ℹ️ About this Engine</a> — penjelasan arsitektur &amp; pemetaan konsep BSP.</li>
    </ul>

    <p class="sap-hint">💡 Tip: ketik <code>/nhome</code>, <code>/nabout</code>, dst. pada
        kolom Command (OK-Code) di toolbar lalu tekan Enter — meniru transaksi SAP GUI
        (<code>/n&lt;tcode&gt;</code>). Ketik <code>/nex</code> untuk logoff.</p>
</div>
