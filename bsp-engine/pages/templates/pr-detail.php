<?php
/**
 * @var array<string, mixed>|null $pr
 * @var string $banfn
 * @var string $bnfpo
 * @var array<string, string> $statusLabels
 */

$badgeClass = [
    'P' => 'sap-badge-pending',
    'A' => 'sap-badge-approved',
    'R' => 'sap-badge-rejected',
];

$qs = '&banfn=' . urlencode($banfn) . '&bnfpo=' . urlencode($bnfpo);
?>
<div class="sap-content-block">
    <h2>📄 Release Purchase Requisition — Detail</h2>

    <?php if ($pr === null): ?>
        <p class="sap-hint">Purchase Requisition tidak ditemukan.</p>
        <a href="?page=pr-list" class="sap-btn">⬅ Kembali ke List</a>
        <?php return; ?>
    <?php endif; ?>

    <table class="sap-form-table">
        <tr>
            <th>No. Purchase Requisition</th>
            <td><?= htmlspecialchars($pr['banfn']) ?></td>
            <th>Item</th>
            <td><?= htmlspecialchars($pr['bnfpo']) ?></td>
        </tr>
        <tr>
            <th>Tipe PR</th>
            <td><?= htmlspecialchars($pr['bsart']) ?></td>
            <th>Tgl. Permintaan</th>
            <td><?= htmlspecialchars((new DateTime($pr['badat']))->format('d.m.Y')) ?></td>
        </tr>
        <tr>
            <th>Dibuat Oleh</th>
            <td><?= htmlspecialchars($pr['ernam']) ?></td>
            <th>Tgl. Pengiriman</th>
            <td><?= $pr['lfdat'] ? htmlspecialchars((new DateTime($pr['lfdat']))->format('d.m.Y')) : '-' ?></td>
        </tr>
        <tr>
            <th>Purchasing Org.</th>
            <td><?= htmlspecialchars($pr['ekorg']) ?></td>
            <th>Purchasing Group</th>
            <td><?= htmlspecialchars($pr['ekgrp']) ?></td>
        </tr>
        <tr>
            <th>Plant</th>
            <td><?= htmlspecialchars($pr['werks']) ?></td>
            <th>Storage Location</th>
            <td><?= htmlspecialchars($pr['lgort'] ?? '-') ?></td>
        </tr>
    </table>

    <h3>Detail Material</h3>
    <table class="sap-form-table">
        <tr>
            <th>Material</th>
            <td><?= htmlspecialchars($pr['matnr']) ?></td>
            <th>Material Type</th>
            <td><?= htmlspecialchars($pr['mtart'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Deskripsi</th>
            <td colspan="3"><?= htmlspecialchars($pr['maktx'] ?? $pr['txz01']) ?></td>
        </tr>
        <tr>
            <th>Quantity</th>
            <td><?= number_format((float) $pr['menge'], 3, ',', '.') ?> <?= htmlspecialchars($pr['meins']) ?></td>
            <th>Harga Satuan</th>
            <td>IDR <?= number_format((float) $pr['preis'], 2, ',', '.') ?></td>
        </tr>
        <tr>
            <th>Total Nilai</th>
            <td colspan="3"><strong>IDR <?= number_format((float) $pr['gesamtwert'], 2, ',', '.') ?></strong></td>
        </tr>
    </table>

    <h3>Status Release</h3>
    <table class="sap-form-table">
        <tr>
            <th>Status Saat Ini</th>
            <td>
                <span class="sap-badge <?= $badgeClass[$pr['zzrelstatus']] ?? '' ?>">
                    <?= htmlspecialchars($statusLabels[$pr['zzrelstatus']] ?? $pr['zzrelstatus']) ?>
                </span>
            </td>
            <th>Diproses Oleh</th>
            <td><?= htmlspecialchars($pr['zzrelby'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Tgl. Proses</th>
            <td><?= $pr['zzreldat'] ? htmlspecialchars((new DateTime($pr['zzreldat']))->format('d.m.Y')) : '-' ?></td>
            <th>Catatan</th>
            <td><?= htmlspecialchars($pr['zzrelnote'] ?? '-') ?></td>
        </tr>
    </table>

    <?php if ($pr['zzrelstatus'] === 'P'): ?>
        <div class="sap-content-block" style="margin-top:16px;">
            <h3>Aksi</h3>

            <form method="post" action="?page=pr-detail<?= $qs ?>" style="margin-bottom:12px;">
                <input type="hidden" name="banfn" value="<?= htmlspecialchars($banfn) ?>">
                <input type="hidden" name="bnfpo" value="<?= htmlspecialchars($bnfpo) ?>">
                <button type="submit" name="okcode" value="approve" class="sap-btn sap-btn-success">✅ Approve</button>
            </form>

            <form method="post" action="?page=pr-detail<?= $qs ?>">
                <input type="hidden" name="banfn" value="<?= htmlspecialchars($banfn) ?>">
                <input type="hidden" name="bnfpo" value="<?= htmlspecialchars($bnfpo) ?>">
                <div class="sap-filter-field" style="margin-bottom:8px;">
                    <label for="rejectnote">Reject Reason</label>
                    <input type="text" name="rejectnote" id="rejectnote" class="sap-input" style="width:100%;max-width:500px;"
                           placeholder="Wajib diisi untuk Reject, cth. Anggaran belum tersedia">
                </div>
                <button type="submit" name="okcode" value="reject" class="sap-btn sap-btn-error">⛔ Reject</button>
            </form>
        </div>
    <?php else: ?>
        <p class="sap-hint">Purchase Requisition ini sudah diproses (<?= htmlspecialchars($statusLabels[$pr['zzrelstatus']] ?? $pr['zzrelstatus']) ?>)
            dan tidak dapat di-Approve/Reject lagi.</p>
    <?php endif; ?>

    <form method="post" action="?page=pr-detail<?= $qs ?>" style="margin-top:16px;">
        <input type="hidden" name="banfn" value="<?= htmlspecialchars($banfn) ?>">
        <input type="hidden" name="bnfpo" value="<?= htmlspecialchars($bnfpo) ?>">
        <button type="submit" name="okcode" value="back" class="sap-btn">⬅ Kembali ke List</button>
    </form>
</div>
