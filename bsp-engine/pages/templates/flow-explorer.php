<?php
/** @var array<string, array> $flows */
/** @var string $activeFlow */
/** @var array $current */
?>
<div class="sap-content-block">
    <h2>🔄 Flow Explorer — SAP MM Business Process Flows</h2>
    <p class="sap-hint">Pelajari alur proses bisnis SAP MM langkah demi langkah. Setiap flow mencakup Business Process, TCode, SAP Table, Flow Logic, dan Source Code.</p>

    <div class="sap-explorer-layout">
        <div class="sap-explorer-nav">
            <h4>Business Processes</h4>
            <ul class="sap-explorer-list">
                <?php foreach ($flows as $key => $flow): ?>
                    <li class="<?= $activeFlow === $key ? 'active' : '' ?>">
                        <a href="?page=flow-explorer&flow=<?= urlencode($key) ?>">
                            <?= $flow['icon'] ?> <?= htmlspecialchars($flow['title']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="sap-explorer-content">
            <h3><?= $current['icon'] ?> <?= htmlspecialchars($current['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($current['description'])) ?></p>

            <?php if (!empty($current['steps'])): ?>
                <div class="sap-flow-steps">
                    <?php foreach ($current['steps'] as $step): ?>
                        <div class="sap-flow-step">
                            <div class="sap-flow-step-header">
                                <span class="sap-flow-step-num"><?= (int) $step['step'] ?></span>
                                <div>
                                    <h4><?= htmlspecialchars($step['name'] ?? '') ?></h4>
                                    <p><?= htmlspecialchars($step['description'] ?? '') ?></p>
                                </div>
                            </div>
                            <div class="sap-flow-step-details">
                                <div class="sap-flow-detail-item">
                                    <span class="sap-flow-detail-label">🔑 TCode:</span>
                                    <code><?= htmlspecialchars($step['tcode'] ?? '-') ?></code>
                                </div>
                                <div class="sap-flow-detail-item">
                                    <span class="sap-flow-detail-label">📊 Table:</span>
                                    <code><?= htmlspecialchars($step['table'] ?? '-') ?></code>
                                </div>
                                <div class="sap-flow-detail-item">
                                    <span class="sap-flow-detail-label">💻 Source Code:</span>
                                    <pre class="sap-code-block"><?= htmlspecialchars($step['abap'] ?? '-') ?></pre>
                                </div>
                            </div>
                        </div>
                        <?php if ($step['step'] < count($current['steps'])): ?>
                            <div class="sap-flow-arrow">⬇</div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="sap-mm-context" style="margin-top:16px;">
                <h4>📚 Ringkasan</h4>
                <table class="sap-table">
                    <thead>
                        <tr>
                            <th>Step</th>
                            <th>Proses</th>
                            <th>TCode</th>
                            <th>Tabel Utama</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($current['steps'] as $step): ?>
                            <tr>
                                <td><?= (int) $step['step'] ?></td>
                                <td><?= htmlspecialchars($step['name'] ?? '') ?></td>
                                <td><code><?= htmlspecialchars($step['tcode'] ?? '-') ?></code></td>
                                <td><code><?= htmlspecialchars($step['table'] ?? '-') ?></code></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
