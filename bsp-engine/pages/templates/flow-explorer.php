<?php
/** @var array<string, array> $flows */
/** @var string $activeFlow */
/** @var array $current */
?>
<div class="sap-content-block">
    <h2>🔄 Flow Explorer — SAP MM Business Process Flows</h2>
    <p class="sap-hint">Pelajari alur proses bisnis SAP MM melalui diagram interaktif. Klik node pada diagram atau gunakan navigasi di samping.</p>

    <div class="sap-explorer-layout">
        <div class="sap-explorer-nav">
            <h4>Business Processes</h4>
            <ul class="sap-explorer-list">
                <?php foreach ($flows as $key => $flow): ?>
                    <li class="<?= $activeFlow === $key ? 'active' : '' ?>">
                        <a href="?page=flow-explorer&flow=<?= urlencode($key) ?>">
                            <?= $flow['icon'] ?> <span class="sap-flow-nav-label"><?= htmlspecialchars($flow['title']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="sap-explorer-content">
            <h3><?= $current['icon'] ?> <?= htmlspecialchars($current['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($current['description'])) ?></p>

            <div class="sap-svg-diagram">
                <svg viewBox="0 0 800 520" xmlns="http://www.w3.org/2000/svg" class="sap-flow-svg">
                    <defs>
                        <marker id="arrowhead" markerWidth="10" markerHeight="7" refX="10" refY="3.5" orient="auto">
                            <polygon points="0 0, 10 3.5, 0 7" fill="#0a6ed1" />
                        </marker>
                        <filter id="shadow" x="-5%" y="-5%" width="110%" height="110%">
                            <feDropShadow dx="1" dy="1" stdDeviation="2" flood-opacity="0.15" />
                        </filter>
                        <?php
                        $colors = ['#0a6ed1','#28a745','#ffc107','#dc3545','#17a2b8','#6f42c1','#fd7e14','#20c997'];
                        $stepCount = count($current['steps'] ?? []);
                        ?>
                    </defs>

                    <?php if (!empty($current['steps'])): ?>
                        <?php
                        $cols = min(4, $stepCount);
                        $rows = (int)ceil($stepCount / $cols);
                        $cw = 180;
                        $rh = 100;
                        $mx = 30;
                        $my = 20;
                        $totalWidth = $cols * ($cw + $mx) + $mx;
                        ?>
                        <g transform="translate(15, 10)">
                            <?php foreach ($current['steps'] as $i => $step): ?>
                                <?php
                                $col = $i % $cols;
                                $row = (int)($i / $cols);
                                $x = $col * ($cw + $mx);
                                $y = $row * ($rh + $my);
                                $color = $colors[$i % count($colors)];
                                $nextIdx = $i + 1;
                                ?>
                                <g class="sap-svg-node" data-step="<?= $i ?>">
                                    <rect x="<?= $x ?>" y="<?= $y ?>" width="<?= $cw ?>" height="<?= $rh ?>" rx="8" fill="#fff" stroke="<?= $color ?>" stroke-width="2" filter="url(#shadow)" class="sap-svg-rect" />
                                    <circle cx="<?= $x + 16 ?>" cy="<?= $y + 18 ?>" r="12" fill="<?= $color ?>" />
                                    <text x="<?= $x + 16 ?>" y="<?= $y + 23 ?>" text-anchor="middle" fill="#fff" font-size="11" font-weight="bold"><?= $i + 1 ?></text>
                                    <text x="<?= $x + 22 ?>" y="<?= $y + 38 ?>" font-size="11" font-weight="bold" fill="#32363a"><?= htmlspecialchars($step['tcode'] ?? '') ?></text>
                                    <text x="<?= $x + 8 ?>" y="<?= $y + 55 ?>" font-size="10" fill="#5a6873">
                                        <tspan x="<?= $x + 8 ?>"><?= htmlspecialchars(mb_substr($step['name'] ?? '', 0, 22)) ?></tspan>
                                        <?php $descLine2 = mb_substr($step['name'] ?? '', 22, 22); if ($descLine2 !== ''): ?>
                                            <tspan x="<?= $x + 8 ?>" dy="14"><?= htmlspecialchars($descLine2) ?></tspan>
                                        <?php endif; ?>
                                    </text>
                                    <text x="<?= $x + 8 ?>" y="<?= $y + $rh - 8 ?>" font-size="9" fill="<?= $color ?>" font-weight="bold">📊 <?= htmlspecialchars($step['table'] ?? '') ?></text>
                                </g>

                                <?php if ($nextIdx < $stepCount && $nextIdx % $cols !== 0): ?>
                                    <?php
                                    $nextCol = $nextIdx % $cols;
                                    $nextRow = (int)($nextIdx / $cols);
                                    $x2 = $nextCol * ($cw + $mx);
                                    $y2 = $nextRow * ($rh + $my);
                                    ?>
                                    <?php if ($nextRow === $row): ?>
                                        <line x1="<?= $x + $cw ?>" y1="<?= $y + $rh / 2 ?>" x2="<?= $x2 ?>" y2="<?= $y2 + $rh / 2 ?>" stroke="#0a6ed1" stroke-width="2" marker-end="url(#arrowhead)" class="sap-svg-arrow" />
                                    <?php else: ?>
                                        <path d="M <?= $x + $cw / 2 ?> <?= $y + $rh ?> L <?= $x + $cw / 2 ?> <?= $y2 ?>" stroke="#0a6ed1" stroke-width="2" fill="none" marker-end="url(#arrowhead)" class="sap-svg-arrow" />
                                    <?php endif; ?>
                                <?php elseif ($nextIdx < $stepCount): ?>
                                    <?php
                                    $nextCol = $nextIdx % $cols;
                                    $nextRow = (int)($nextIdx / $cols);
                                    $x2 = $nextCol * ($cw + $mx);
                                    $y2 = $nextRow * ($rh + $my);
                                    ?>
                                    <path d="M <?= $x + $cw / 2 ?> <?= $y + $rh ?> L <?= $x + $cw / 2 ?> <?= $y + $rh + $my - 10 ?> L <?= $x2 + $cw / 2 ?> <?= $y + $rh + $my - 10 ?> L <?= $x2 + $cw / 2 ?> <?= $y2 ?>" stroke="#0a6ed1" stroke-width="2" fill="none" marker-end="url(#arrowhead)" class="sap-svg-arrow" />
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </g>
                    <?php endif; ?>
                </svg>
            </div>

            <?php if (!empty($current['steps'])): ?>
                <div class="sap-flow-steps">
                    <?php foreach ($current['steps'] as $step): ?>
                        <div class="sap-flow-step" data-step="<?= (int)$step['step'] - 1 ?>">
                            <div class="sap-flow-step-header">
                                <span class="sap-flow-step-num"><?= (int) $step['step'] ?></span>
                                <div>
                                    <h4><?= htmlspecialchars($step['name'] ?? '') ?> <code class="sap-tcode-inline"><?= htmlspecialchars($step['tcode'] ?? '') ?></code></h4>
                                    <p><?= htmlspecialchars($step['description'] ?? '') ?></p>
                                </div>
                            </div>
                            <div class="sap-flow-step-details">
                                <div class="sap-flow-detail-item">
                                    <span class="sap-flow-detail-label">📊 Table:</span>
                                    <code><?= htmlspecialchars($step['table'] ?? '-') ?></code>
                                </div>
                                <div class="sap-flow-detail-item">
                                    <span class="sap-flow-detail-label">💻 Source Code:</span>
                                    <pre class="sap-code-block compact"><?= htmlspecialchars($step['abap'] ?? '-') ?></pre>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
