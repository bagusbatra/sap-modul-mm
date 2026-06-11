<?php
/** @var array<string, array> $topics */
/** @var string $activeTopic */
/** @var array $current */
?>
<div class="sap-content-block">
    <h2>💻 Source Code Analysis — SAP MM ABAP Patterns</h2>
    <p class="sap-hint">Pelajari pola-pola kode ABAP untuk SAP MM: BAPI, Function Module, BADI/Enhancement, Reporting, dan CDS View. Setiap contoh dilengkapi Business Process, Table, TCode, Flow Logic, dan Source Code.</p>

    <div class="sap-tabs">
        <div class="sap-tab-nav">
            <?php foreach ($topics as $key => $topic): ?>
                <span class="sap-tab <?= $activeTopic === $key ? 'active' : '' ?>" onclick="window.location.href='?page=source-code-analysis&topic=<?= urlencode($key) ?>'">
                    <?= $topic['icon'] ?> <?= htmlspecialchars($topic['title']) ?>
                </span>
            <?php endforeach; ?>
        </div>

        <div class="sap-tab-content active" style="margin-top:16px;">
            <h3><?= $current['icon'] ?> <?= htmlspecialchars($current['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($current['description'])) ?></p>

            <?php foreach ($current['examples'] as $ex): ?>
                <div class="sap-content-block" style="margin:16px 0;">
                    <h4>📌 <?= htmlspecialchars($ex['name']) ?></h4>

                    <div class="sap-mm-context" style="margin:8px 0;">
                        <table class="sap-form-table">
                            <tr><th>Business Process</th><td><?= htmlspecialchars($ex['explanation']) ?></td></tr>
                            <tr><th>TCode</th><td><code><?= htmlspecialchars($ex['tcode']) ?></code></td></tr>
                            <tr><th>SAP Table</th><td><code><?= htmlspecialchars($ex['table']) ?></code></td></tr>
                        </table>
                    </div>

                    <h5>Flow Logic:</h5>
                    <ol class="sap-flow-logic-list">
                        <li>Identifikasi kebutuhan transaksi dan tentukan BAPI/Function Module yang sesuai</li>
                        <li>Siapkan data input (header, item, dan X-structures untuk update indicator)</li>
                        <li>Panggil BAPI/Function Module dengan parameter yang sudah disiapkan</li>
                        <li>Evaluasi tabel RETURN untuk mengecek error (TYPE = 'E', 'A', 'X')</li>
                        <li>Jika sukses, panggil BAPI_TRANSACTION_COMMIT untuk finalisasi data</li>
                        <li>Tampilkan message ke user (Success/Error/Warning) sesuai hasil</li>
                    </ol>

                    <h5>Source Code (ABAP):</h5>
                    <pre class="sap-code-block"><?= htmlspecialchars($ex['code']) ?></pre>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="sap-mm-context" style="margin-top:16px;">
        <h4>📚 Tips untuk Programmer Pemula</h4>
        <ul>
            <li><strong>BAPI</strong> — Gunakan BAPI untuk membuat/mengubah data SAP. Selalu cek tabel RETURN untuk error dan panggil BAPI_TRANSACTION_COMMIT jika sukses.</li>
            <li><strong>X-Structures</strong> — Perhatikan pola "X" pada BAPI (field dengan nilai 'X' menandakan field tersebut akan diupdate).</li>
            <li><strong>SELECT</strong> — Gunakan SELECT SINGLE untuk baca satu record, SELECT ... INTO TABLE untuk banyak record. Jangan lupa cek sy-subrc.</li>
            <li><strong>BADI</strong> — Implementasi BADI untuk custom logic tanpa modify source code standard. Cari BADI yang sesuai dengan transaksi.</li>
            <li><strong>CDS View</strong> — Di S/4HANA, CDS View adalah cara standard untuk mendefinisikan model data. Pelajari syntax CDS untuk reporting modern.</li>
        </ul>
    </div>
</div>
