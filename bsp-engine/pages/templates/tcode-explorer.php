<?php
/** @var array $tcodes */
/** @var string[] $modules */
/** @var string $selectedModule */
/** @var array|null $selectedTcode */
/** @var bool $dbConnected */
?>
<div class="sap-content-block">
    <h2>🔑 TCode Explorer — SAP MM Transaction Codes</h2>
    <p class="sap-hint">Jelajahi Transaction Code (TCode) SAP MM yang terdaftar. Klik TCode untuk melihat detail: Business Process, SAP Table, Flow Logic, dan Source Code.</p>

    <?php if (!$dbConnected): ?>
        <div class="sap-mm-context" style="border-color:#ffc107;">
            <p>⚠️ Database tidak tersedia — menampilkan data sampel. Beberapa fitur mungkin terbatas.</p>
        </div>
    <?php endif; ?>

    <form method="get" action="" class="sap-filter-bar">
        <input type="hidden" name="page" value="tcode-explorer">
        <div class="sap-filter-field">
            <label for="module">Filter Modul</label>
            <select name="module" id="module" class="sap-input" onchange="this.form.submit()">
                <option value="">(Semua Modul)</option>
                <?php foreach ($modules as $mod): ?>
                    <option value="<?= htmlspecialchars($mod) ?>" <?= $selectedModule === $mod ? 'selected' : '' ?>>
                        <?= htmlspecialchars($mod) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="sap-filter-field">
            <a href="?page=tcode-explorer" class="sap-btn">Reset</a>
        </div>
    </form>

    <?php if ($selectedTcode !== null): ?>
        <div class="sap-detail-view">
            <div class="sap-detail-header">
                <h3><span class="sap-tcode-badge"><?= htmlspecialchars($selectedTcode['code']) ?></span> <?= htmlspecialchars($selectedTcode['name']) ?></h3>
                <a href="?page=tcode-explorer<?= $selectedModule !== '' ? '&module=' . urlencode($selectedModule) : '' ?>" class="sap-btn sap-btn-back">⬅ Kembali</a>
            </div>

            <div class="sap-tabs">
                <div class="sap-tab-nav">
                    <span class="sap-tab active" data-tab="bp">🏭 Business Process</span>
                    <span class="sap-tab" data-tab="tables">📊 SAP Tables</span>
                    <span class="sap-tab" data-tab="flow">🔄 Flow Logic</span>
                    <span class="sap-tab" data-tab="code">💻 Source Code</span>
                </div>

                <div class="sap-tab-content active" id="tab-bp">
                    <h4>Purpose</h4>
                    <p><?= nl2br(htmlspecialchars($selectedTcode['purpose'] ?? '-')) ?></p>
                    <?php if (!empty($selectedTcode['common_error'])): ?>
                        <h4>Common Errors</h4>
                        <p><?= nl2br(htmlspecialchars($selectedTcode['common_error'])) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($selectedTcode['tips'])): ?>
                        <div class="sap-mm-context"><strong>💡 Tips:</strong> <?= nl2br(htmlspecialchars($selectedTcode['tips'])) ?></div>
                    <?php endif; ?>
                </div>

                <div class="sap-tab-content" id="tab-tables">
                    <h4>Related Tables</h4>
                    <?php
                        $tables = array_map('trim', explode(',', $selectedTcode['related_tables'] ?? ''));
                    ?>
                    <ul class="sap-table-list">
                        <?php foreach ($tables as $tbl): if ($tbl === '') continue; ?>
                            <li><a href="?page=table-explorer&table=<?= urlencode($tbl) ?>"><code><?= htmlspecialchars($tbl) ?></code></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="sap-tab-content" id="tab-flow">
                    <h4>Flow Logic</h4>
                    <?php if (!empty($selectedTcode['flow'])): ?>
                        <div class="sap-flow-diagram-container">
                            <?php
                                $flowLines = array_map('trim', explode("\n", $selectedTcode['flow']));
                            ?>
                            <div class="sap-flow-ascii">
                                <?php foreach ($flowLines as $line): if ($line === '') continue; ?>
                                    <div class="sap-flow-node"><?= htmlspecialchars($line) ?></div>
                                    <?php if ($line !== end($flowLines)): ?>
                                        <div class="sap-flow-arrow-small">↓</div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="sap-hint">Flow logic belum tersedia untuk TCode ini.</p>
                    <?php endif; ?>
                </div>

                <div class="sap-tab-content" id="tab-code">
                    <h4>ABAP Code Example</h4>
                    <?php
                        $abapCode = match ($selectedTcode['code']) {
                            'ME51N' => "CALL FUNCTION 'BAPI_PR_CREATE'\n  EXPORTING\n    PRHEADER       = ls_header\n  TABLES\n    PRITEM         = lt_items\n    RETURN         = lt_return.\n\nLOOP AT lt_return WHERE type CA 'EAX'.\n  WRITE: / ls_return-message.\nENDLOOP.",
                            'ME21N' => "CALL FUNCTION 'BAPI_PO_CREATE1'\n  EXPORTING\n    POHEADER       = ls_header\n    POHEADERX      = ls_headerx\n  TABLES\n    RETURN         = lt_return\n    POITEM         = lt_items.",
                            'MIGO' => "CALL FUNCTION 'BAPI_GOODSMVT_CREATE'\n  EXPORTING\n    GOODSMVT_HEADER = ls_header\n    GOODSMVT_CODE   = VALUE bapi2017_gm_code( gm_code = '01' )\n  TABLES\n    GOODSMVT_ITEM   = lt_items\n    RETURN          = lt_return.",
                            'MIRO' => "CALL FUNCTION 'BAPI_INVOICE_CREATE'\n  EXPORTING\n    INVOICEDOCUMENTHEADERIN = ls_header\n  TABLES\n    INVOICEDOCUMENTITEMIN   = lt_items\n    RETURN                  = lt_return.",
                            default => "* ABAP code for " . $selectedTcode['code'] . "\n* Refer to SAP documentation for the specific BAPI/Function Module."
                        };
                    ?>
                    <pre class="sap-code-block"><?= htmlspecialchars($abapCode) ?></pre>
                </div>
            </div>
        </div>
    <?php else: ?>
        <table class="sap-table">
            <thead>
                <tr>
                    <th>TCode</th>
                    <th>Name</th>
                    <th>Module</th>
                    <th>Related Tables</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tcodes as $tcode): ?>
                    <?php $t = is_array($tcode) ? $tcode : []; if (empty($t['code'])) continue; ?>
                    <tr class="clickable-row" onclick="window.location.href='?page=tcode-explorer&tcode=<?= urlencode($t['code']) ?><?= $selectedModule !== '' ? '&module=' . urlencode($selectedModule) : '' ?>'">
                        <td><span class="sap-tcode-badge"><?= htmlspecialchars($t['code']) ?></span></td>
                        <td><?= htmlspecialchars($t['name'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($t['module'] ?? '-') ?></td>
                        <td><code><?= htmlspecialchars($t['related_tables'] ?? '-') ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if (empty($tcodes)): ?>
            <p class="sap-hint">Tidak ada TCode ditemukan untuk modul "<?= htmlspecialchars($selectedModule) ?>".</p>
        <?php else: ?>
            <p class="sap-hint">Klik baris untuk melihat detail lengkap TCode.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
