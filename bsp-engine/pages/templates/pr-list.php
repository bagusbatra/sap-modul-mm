<?php
/**
 * @var array<int, array<string, mixed>> $items
 * @var array{status:string, werks:string, search:string} $filters
 * @var array<int, string> $plants
 * @var array<string, string> $statusLabels
 */

$badgeClass = [
    'P' => 'sap-badge-pending',
    'A' => 'sap-badge-approved',
    'R' => 'sap-badge-rejected',
];
?>
<div class="sap-content-block">
    <h2>📋 Release Purchase Requisition — List</h2>
    <p class="sap-hint">Daftar Purchase Requisition (EBAN). Gunakan filter di bawah untuk
        menyaring berdasarkan status, plant, atau kata kunci, lalu klik
        salah satu baris untuk membuka detail dan melakukan
        Approve / Reject.</p>

    <form method="get" action="" class="sap-filter-bar">
        <input type="hidden" name="page" value="pr-list">

        <div class="sap-filter-field">
            <label for="f-status">Release Status</label>
            <select name="status" id="f-status" class="sap-input small">
                <option value="">(Semua)</option>
                <?php foreach ($statusLabels as $code => $label): ?>
                    <option value="<?= htmlspecialchars($code) ?>" <?= $filters['status'] === $code ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="sap-filter-field">
            <label for="f-werks">Plant</label>
            <select name="werks" id="f-werks" class="sap-input small">
                <option value="">(Semua)</option>
                <?php foreach ($plants as $plant): ?>
                    <option value="<?= htmlspecialchars($plant) ?>" <?= $filters['werks'] === $plant ? 'selected' : '' ?>>
                        <?= htmlspecialchars($plant) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="sap-filter-field">
            <label for="f-search">Search (No. PR / Material / Deskripsi)</label>
            <input type="text" name="search" id="f-search" class="sap-input"
                   placeholder="cth. 0010000001, 10000001, kayu jati"
                   value="<?= htmlspecialchars($filters['search']) ?>">
        </div>

        <div class="sap-filter-field">
            <button type="submit" class="sap-btn sap-btn-primary">🔍 Search</button>
            <a href="?page=pr-list" class="sap-btn">Reset</a>
        </div>
    </form>

    <?php if (empty($items)): ?>
        <p class="sap-hint">Tidak ada Purchase Requisition yang sesuai dengan kriteria filter/search.</p>
    <?php else: ?>
        <table class="sap-table">
            <thead>
                <tr>
                    <th>No. PR</th>
                    <th>Item</th>
                    <th>Material</th>
                    <th>Deskripsi</th>
                    <th class="num">Qty</th>
                    <th>UoM</th>
                    <th>Plant</th>
                    <th>Pur. Group</th>
                    <th>Tgl. Permintaan</th>
                    <th class="num">Nilai (IDR)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $row): ?>
                    <?php $href = '?page=pr-detail&banfn=' . urlencode($row['banfn']) . '&bnfpo=' . urlencode($row['bnfpo']); ?>
                    <tr class="clickable-row" onclick="window.location.href='<?= htmlspecialchars($href) ?>'">
                        <td><?= htmlspecialchars($row['banfn']) ?></td>
                        <td><?= htmlspecialchars($row['bnfpo']) ?></td>
                        <td><?= htmlspecialchars($row['matnr']) ?></td>
                        <td><?= htmlspecialchars($row['maktx'] ?? $row['txz01']) ?></td>
                        <td class="num"><?= number_format((float) $row['menge'], 3, ',', '.') ?></td>
                        <td><?= htmlspecialchars($row['meins']) ?></td>
                        <td><?= htmlspecialchars($row['werks']) ?></td>
                        <td><?= htmlspecialchars($row['ekgrp']) ?></td>
                        <td><?= htmlspecialchars((new DateTime($row['badat']))->format('d.m.Y')) ?></td>
                        <td class="num"><?= number_format((float) $row['gesamtwert'], 2, ',', '.') ?></td>
                        <td>
                            <span class="sap-badge <?= $badgeClass[$row['zzrelstatus']] ?? '' ?>">
                                <?= htmlspecialchars($statusLabels[$row['zzrelstatus']] ?? $row['zzrelstatus']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p class="sap-hint"><?= count($items) ?> item ditemukan.</p>
    <?php endif; ?>
</div>
