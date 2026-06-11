<?php
/** @var array<string, array> $tables */
/** @var string $search */
/** @var array|null $detail */
?>
<div class="sap-content-block">
    <h2>📊 Table Explorer — SAP MM Tables</h2>
    <p class="sap-hint">Jelajahi tabel-tabel SAP yang paling sering digunakan di modul MM. Cari berdasarkan nama tabel, modul, atau deskripsi. Klik tabel untuk melihat detail lengkap.</p>

    <form method="get" action="" class="sap-filter-bar">
        <input type="hidden" name="page" value="table-explorer">
        <div class="sap-filter-field">
            <label for="search">Cari Table</label>
            <input type="text" name="search" id="search" class="sap-input" placeholder="Nama tabel, modul, atau deskripsi..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="sap-filter-field">
            <button type="submit" class="sap-btn sap-btn-primary">🔍 Cari</button>
            <a href="?page=table-explorer" class="sap-btn">Reset</a>
        </div>
    </form>

    <?php if ($detail !== null): ?>
        <div class="sap-content-block" style="margin-top:16px;">
            <h3><code><?= htmlspecialchars($detail['table_name']) ?></code> — <?= htmlspecialchars($detail['description']) ?></h3>

            <div class="sap-tabs">
                <div class="sap-tab-nav">
                    <span class="sap-tab active" data-tab="bp">🏭 Business Process</span>
                    <span class="sap-tab" data-tab="fields">📋 Field Structure</span>
                    <span class="sap-tab" data-tab="flow">🔄 Flow Logic</span>
                    <span class="sap-tab" data-tab="code">💻 Source Code</span>
                    <span class="sap-tab" data-tab="tcode">🔑 TCode</span>
                </div>

                <div class="sap-tab-content active" id="tab-bp">
                    <h4>Business Process</h4>
                    <p><?= nl2br(htmlspecialchars($detail['business_process'])) ?></p>
                </div>
                <div class="sap-tab-content" id="tab-fields">
                    <h4>Field Structure</h4>
                    <table class="sap-form-table">
                        <tr><th>Key Fields</th><td><code><?= htmlspecialchars($detail['key_fields']) ?></code></td></tr>
                        <tr><th>Module</th><td><?= htmlspecialchars($detail['module']) ?></td></tr>
                    </table>
                    <h5>Contoh Field Penting:</h5>
                    <pre class="sap-code-block"><?= htmlspecialchars($detail['fields_example']) ?></pre>
                </div>
                <div class="sap-tab-content" id="tab-flow">
                    <h4>Flow Logic</h4>
                    <p><?= nl2br(htmlspecialchars($detail['flow_logic'])) ?></p>
                </div>
                <div class="sap-tab-content" id="tab-code">
                    <h4>Source Code (ABAP)</h4>
                    <pre class="sap-code-block"><?= htmlspecialchars($detail['source_code']) ?></pre>
                </div>
                <div class="sap-tab-content" id="tab-tcode">
                    <h4>Transaction Codes Terkait</h4>
                    <ul>
                        <?php foreach ($detail['related_tcodes'] as $tcode): ?>
                            <li><a href="?page=tcode-explorer&tcode=<?= urlencode($tcode) ?>"><code><?= htmlspecialchars($tcode) ?></code></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <p style="margin-top:12px;"><a href="?page=table-explorer<?= $search !== '' ? '&search=' . urlencode($search) : '' ?>" class="sap-btn">⬅ Kembali ke daftar Table</a></p>
        </div>
    <?php else: ?>
        <table class="sap-table">
            <thead>
                <tr>
                    <th>Table</th>
                    <th>Module</th>
                    <th>Deskripsi</th>
                    <th>Key Fields</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tables as $tableName => $data): ?>
                    <tr class="clickable-row" onclick="window.location.href='?page=table-explorer&table=<?= urlencode($tableName) ?><?= $search !== '' ? '&search=' . urlencode($search) : '' ?>'">
                        <td><code><?= htmlspecialchars($tableName) ?></code></td>
                        <td><?= htmlspecialchars($data['module']) ?></td>
                        <td><?= htmlspecialchars($data['description']) ?></td>
                        <td><code><?= htmlspecialchars($data['key_fields']) ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p class="sap-hint">Klik salah satu baris untuk melihat detail lengkap: Business Process, Field Structure, Flow Logic, Source Code, dan TCode terkait.</p>
    <?php endif; ?>
</div>
