<?php
/** @var array<string, array> $tcodes */
/** @var string[] $modules */
/** @var string $selectedModule */
/** @var array|null $selectedTcode */
?>
<div class="sap-content-block">
    <h2>🔑 TCode Explorer — SAP MM Transaction Codes</h2>
    <p class="sap-hint">Jelajahi Transaction Code (TCode) SAP MM yang paling sering digunakan. Filter berdasarkan modul atau klik TCode untuk melihat detail lengkap: Business Process, SAP Table, Flow Logic, dan Source Code.</p>

    <form method="get" action="" class="sap-filter-bar">
        <input type="hidden" name="page" value="tcode-explorer">
        <div class="sap-filter-field">
            <label for="module">Filter Modul</label>
            <select name="module" id="module" class="sap-input">
                <option value="">(Semua Modul)</option>
                <?php foreach ($modules as $mod): ?>
                    <option value="<?= htmlspecialchars($mod) ?>" <?= $selectedModule === $mod ? 'selected' : '' ?>>
                        <?= htmlspecialchars($mod) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="sap-filter-field">
            <button type="submit" class="sap-btn sap-btn-primary">🔍 Filter</button>
            <a href="?page=tcode-explorer" class="sap-btn">Reset</a>
        </div>
    </form>

    <?php if ($selectedTcode !== null): ?>
        <div class="sap-content-block" style="margin-top:16px;">
            <h3><?= htmlspecialchars($selectedTcode['tcode']) ?> — <?= htmlspecialchars($selectedTcode['description']) ?></h3>

            <div class="sap-tabs">
                <div class="sap-tab-nav">
                    <span class="sap-tab active" data-tab="bp">🏭 Business Process</span>
                    <span class="sap-tab" data-tab="tables">📊 SAP Tables</span>
                    <span class="sap-tab" data-tab="flow">🔄 Flow Logic</span>
                    <span class="sap-tab" data-tab="code">💻 Source Code</span>
                    <span class="sap-tab" data-tab="tcode">🔑 TCode Info</span>
                </div>
                <div class="sap-tab-content active" id="tab-bp">
                    <h4>Business Process</h4>
                    <p><?= nl2br(htmlspecialchars($selectedTcode['business_process'])) ?></p>
                </div>
                <div class="sap-tab-content" id="tab-tables">
                    <h4>SAP Tables Terkait</h4>
                    <table class="sap-table">
                        <thead><tr><th>Table</th><th>Deskripsi</th></tr></thead>
                        <tbody>
                            <?php foreach ($selectedTcode['tables'] as $tbl => $desc): ?>
                                <tr>
                                    <td><code><?= htmlspecialchars($tbl) ?></code></td>
                                    <td><?= htmlspecialchars($desc) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="sap-tab-content" id="tab-flow">
                    <h4>Flow Logic</h4>
                    <p><?= nl2br(htmlspecialchars($selectedTcode['flow_logic'])) ?></p>
                </div>
                <div class="sap-tab-content" id="tab-code">
                    <h4>Source Code (ABAP / BAPI)</h4>
                    <pre class="sap-code-block"><?= htmlspecialchars($selectedTcode['source_code']) ?></pre>
                </div>
                <div class="sap-tab-content" id="tab-tcode">
                    <h4>TCode Information</h4>
                    <table class="sap-form-table">
                        <tr><th>Transaction Code</th><td><code><?= htmlspecialchars($selectedTcode['tcode']) ?></code></td></tr>
                        <tr><th>Module</th><td><?= htmlspecialchars($selectedTcode['module']) ?></td></tr>
                        <tr><th>Description</th><td><?= htmlspecialchars($selectedTcode['description']) ?></td></tr>
                    </table>
                    <p class="sap-hint">💡 Klik tab di atas untuk melihat Business Process, Tables, Flow Logic, dan Source Code.</p>
                </div>
            </div>
            <p style="margin-top:12px;"><a href="?page=tcode-explorer<?= $selectedModule !== '' ? '&module=' . urlencode($selectedModule) : '' ?>" class="sap-btn">⬅ Kembali ke daftar TCode</a></p>
        </div>
    <?php else: ?>
        <table class="sap-table">
            <thead>
                <tr>
                    <th>TCode</th>
                    <th>Module</th>
                    <th>Deskripsi</th>
                    <th>Tables</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tcodes as $tcode => $data): ?>
                    <?php $tables = implode(', ', array_keys($data['tables'])); ?>
                    <tr class="clickable-row" onclick="window.location.href='?page=tcode-explorer&tcode=<?= urlencode($tcode) ?><?= $selectedModule !== '' ? '&module=' . urlencode($selectedModule) : '' ?>'">
                        <td><code><?= htmlspecialchars($tcode) ?></code></td>
                        <td><?= htmlspecialchars($data['module']) ?></td>
                        <td><?= htmlspecialchars($data['description']) ?></td>
                        <td><code><?= htmlspecialchars($tables) ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p class="sap-hint">Klik salah satu baris untuk melihat detail lengkap TCode: Business Process, Tables, Flow Logic, dan Source Code.</p>
    <?php endif; ?>
</div>
