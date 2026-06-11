<?php
/** @var array<string, array> $concepts */
/** @var string $activeConcept */
/** @var array $current */
?>
<div class="sap-content-block">
    <h2>🌐 BSP Explorer — BSP Concepts untuk SAP MM</h2>
    <p class="sap-hint">Pelajari konsep Business Server Pages (BSP) dan bagaimana engine ini memetakan arsitektur BSP ke dalam konteks SAP MM untuk programmer pemula.</p>

    <div class="sap-explorer-layout">
        <div class="sap-explorer-nav">
            <h4>Konsep BSP</h4>
            <ul class="sap-explorer-list">
                <?php foreach ($concepts as $key => $concept): ?>
                    <li class="<?= $activeConcept === $key ? 'active' : '' ?>">
                        <a href="?page=bsp-explorer&concept=<?= urlencode($key) ?>">
                            <?= $concept['icon'] ?> <?= htmlspecialchars($concept['title']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="sap-explorer-content">
            <h3><?= $current['icon'] ?> <?= htmlspecialchars($current['title']) ?></h3>

            <?php foreach ($current['content'] as $paragraph): ?>
                <p><?= nl2br(htmlspecialchars($paragraph)) ?></p>
            <?php endforeach; ?>

            <?php if (!empty($current['events'])): ?>
                <table class="sap-table">
                    <thead>
                        <tr><th>Event</th><th>Deskripsi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($current['events'] as $event): ?>
                            <tr>
                                <td><code><?= htmlspecialchars($event['event']) ?></code></td>
                                <td><?= htmlspecialchars($event['description']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <?php if (!empty($current['sap_mm_example'])): ?>
                <div class="sap-mm-context">
                    <h4>🔗 Konteks SAP MM</h4>
                    <p><?= nl2br(htmlspecialchars($current['sap_mm_example'])) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
