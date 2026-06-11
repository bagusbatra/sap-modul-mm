<?php
/** @var array $tables */
/** @var string $search */
/** @var array|null $detail */
/** @var bool $dbConnected */
?>
<div class="sap-content-block">
    <h2>📊 Table Explorer — SAP MM Tables</h2>
    <p class="sap-hint">Jelajahi tabel SAP MM yang terdaftar di database. Cari berdasarkan nama, deskripsi, atau klik tabel untuk detail lengkap.</p>

    <?php if (!$dbConnected): ?>
        <div class="sap-mm-context" style="border-color:#ffc107;">
            <p>⚠️ Database tidak tersedia — menampilkan data sampel.</p>
        </div>
    <?php endif; ?>

    <form method="get" action="" class="sap-filter-bar">
        <input type="hidden" name="page" value="table-explorer">
        <div class="sap-filter-field">
            <label for="search">Cari Table</label>
            <input type="text" name="search" id="search" class="sap-input" placeholder="Nama atau deskripsi table..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="sap-filter-field">
            <button type="submit" class="sap-btn sap-btn-primary">🔍 Cari</button>
            <a href="?page=table-explorer" class="sap-btn">Reset</a>
        </div>
    </form>

    <?php if ($detail !== null): ?>
        <?php $t = $detail; ?>
        <div class="sap-detail-view">
            <div class="sap-detail-header">
                <h3><span class="sap-table-badge"><?= htmlspecialchars($t['table_name']) ?></span> <?= htmlspecialchars($t['description']) ?></h3>
                <a href="?page=table-explorer<?= $search !== '' ? '&search=' . urlencode($search) : '' ?>" class="sap-btn sap-btn-back">⬅ Kembali</a>
            </div>

            <div class="sap-tabs">
                <div class="sap-tab-nav">
                    <span class="sap-tab active" data-tab="bp">🏭 Business Process</span>
                    <span class="sap-tab" data-tab="fields">📋 Fields</span>
                    <span class="sap-tab" data-tab="code">💻 SQL</span>
                    <span class="sap-tab" data-tab="tcode">🔑 Related TCode</span>
                </div>

                <div class="sap-tab-content active" id="tab-bp">
                    <h4>Business Purpose</h4>
                    <p><?= nl2br(htmlspecialchars($t['business_purpose'] ?? '-')) ?></p>
                    <?php if (!empty($t['relations'])): ?>
                        <h4>Table Relations</h4>
                        <pre class="sap-code-block"><?= htmlspecialchars($t['relations']) ?></pre>
                    <?php endif; ?>
                </div>

                <div class="sap-tab-content" id="tab-fields">
                    <table class="sap-form-table">
                        <tr><th>Table Name</th><td><code><?= htmlspecialchars($t['table_name']) ?></code></td></tr>
                        <tr><th>Key Fields</th><td><code><?= htmlspecialchars($t['key_fields'] ?? '-') ?></code></td></tr>
                        <tr><th>Important Fields</th><td><code><?= htmlspecialchars($t['important_fields'] ?? '-') ?></code></td></tr>
                    </table>
                </div>

                <div class="sap-tab-content" id="tab-code">
                    <h4>Sample SQL/ABAP Query</h4>
                    <?php if (!empty($t['sample_query'])): ?>
                        <pre class="sap-code-block"><?= htmlspecialchars($t['sample_query']) ?></pre>
                    <?php else: ?>
                        <pre class="sap-code-block">SELECT *
  FROM <?= htmlspecialchars($t['table_name']) ?>
  WHERE mandt = sy-mandt
  ORDER BY <?= htmlspecialchars($t['key_fields'] ?? '1') ?>
  INTO TABLE @DATA(lt_data).</pre>
                    <?php endif; ?>
                </div>

                <div class="sap-tab-content" id="tab-tcode">
                    <h4>Transaction Codes Terkait</h4>
                    <?php if (!empty($t['related_tcodes'])): ?>
                        <ul class="sap-table-list">
                            <?php foreach ($t['related_tcodes'] as $tc): ?>
                                <li><a href="?page=tcode-explorer&tcode=<?= urlencode($tc['code']) ?>"><code><?= htmlspecialchars($tc['code']) ?></code> — <?= htmlspecialchars($tc['name']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="sap-hint">Tidak ada TCode terkait yang terdaftar.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <table class="sap-table">
            <thead>
                <tr>
                    <th>Table</th>
                    <th>Description</th>
                    <th>Key Fields</th>
                    <th>Important Fields</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tables as $t): ?>
                    <tr class="clickable-row" onclick="window.location.href='?page=table-explorer&table=<?= urlencode($t['table_name']) ?><?= $search !== '' ? '&search=' . urlencode($search) : '' ?>'">
                        <td><span class="sap-table-badge"><?= htmlspecialchars($t['table_name']) ?></span></td>
                        <td><?= htmlspecialchars($t['description'] ?? '-') ?></td>
                        <td><code><?= htmlspecialchars($t['key_fields'] ?? '-') ?></code></td>
                        <td><code><?= htmlspecialchars($t['important_fields'] ?? '-') ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if (empty($tables)): ?>
            <p class="sap-hint">Tidak ada tabel ditemukan untuk pencarian "<?= htmlspecialchars($search) ?>".</p>
        <?php else: ?>
            <p class="sap-hint">Klik baris untuk melihat detail lengkap: Business Purpose, Fields, SQL, dan TCode terkait.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
