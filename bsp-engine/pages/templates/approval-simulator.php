<?php
/** @var array<string, array> $approvals */
/** @var string $activeApproval */
/** @var array $current */
/** @var string $simStep */
/** @var string $docNumber */
/** @var string $docValue */
/** @var string $approver */
/** @var string $rejectReason */
?>
<div class="sap-content-block">
    <h2>📋 Approval Simulator — SAP MM Workflow</h2>
    <p class="sap-hint">Simulasikan proses approval untuk dokumen SAP MM. Pilih tipe approval, masukkan data dokumen, dan lakukan proses approve/reject seperti di sistem SAP.</p>

    <div class="sap-tabs">
        <div class="sap-tab-nav">
            <?php $first = true; foreach ($approvals as $key => $appr): ?>
                <a href="?page=approval-simulator&type=<?= urlencode($key) ?>" class="sap-tab <?= $activeApproval === $key ? 'active' : '' ?>">
                    <?= $appr['icon'] ?> <?= htmlspecialchars($appr['title']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="sap-tab-content active" style="margin-top:16px;">
            <h3><?= $current['icon'] ?> <?= htmlspecialchars($current['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($current['description'])) ?></p>

            <div class="sap-mm-context">
                <h4>📚 Informasi Proses</h4>
                <table class="sap-form-table">
                    <tr><th>Business Process</th><td><?= htmlspecialchars($current['business_process']) ?></td></tr>
                    <tr><th>TCode</th><td><code><?= htmlspecialchars($current['tcode']) ?></code></td></tr>
                    <tr><th>SAP Table</th><td><code><?= htmlspecialchars($current['table']) ?></code></td></tr>
                    <tr><th>Flow Logic</th><td><?= $current['flow_logic'] ?></td></tr>
                    <tr><th>Source Code</th><td><pre class="sap-code-block"><?= htmlspecialchars($current['source_code']) ?></pre></td></tr>
                </table>
            </div>

            <h4>🧪 Simulasi Approval</h4>

            <?php if ($simStep === 'input'): ?>
                <form method="post" action="?page=approval-simulator&type=<?= urlencode($activeApproval) ?>" class="sap-filter-bar">
                    <div class="sap-filter-field">
                        <label for="doc_number">No. Dokumen</label>
                        <input type="text" name="doc_number" id="doc_number" class="sap-input" placeholder="cth. 0010000001" required>
                    </div>
                    <div class="sap-filter-field">
                        <label for="doc_value">Nilai Dokumen (IDR)</label>
                        <input type="text" name="doc_value" id="doc_value" class="sap-input" placeholder="cth. 50000000">
                    </div>
                    <div class="sap-filter-field">
                        <label for="approver">Nama Approver</label>
                        <input type="text" name="approver" id="approver" class="sap-input" placeholder="cth. KEPALA_DEPT" required>
                    </div>
                    <div class="sap-filter-field">
                        <button type="submit" name="okcode" value="start_approve" class="sap-btn sap-btn-primary">🚀 Ajukan untuk Approval</button>
                    </div>
                </form>

            <?php elseif ($simStep === 'review'): ?>
                <div class="sap-content-block">
                    <h4>📄 Review Dokumen</h4>
                    <table class="sap-form-table">
                        <tr><th>No. Dokumen</th><td><?= htmlspecialchars($docNumber) ?></td></tr>
                        <tr><th>Nilai</th><td>IDR <?= htmlspecialchars($docValue ?: '-') ?></td></tr>
                        <tr><th>Approver</th><td><?= htmlspecialchars($approver) ?></td></tr>
                        <tr><th>Tipe</th><td><?= htmlspecialchars($current['title']) ?></td></tr>
                    </table>

                    <form method="post" action="?page=approval-simulator&type=<?= urlencode($activeApproval) ?>" style="margin-top:12px;">
                        <input type="hidden" name="doc_number" value="<?= htmlspecialchars($docNumber) ?>">
                        <button type="submit" name="okcode" value="approve" class="sap-btn sap-btn-success">✅ Approve</button>
                    </form>

                    <form method="post" action="?page=approval-simulator&type=<?= urlencode($activeApproval) ?>">
                        <input type="hidden" name="doc_number" value="<?= htmlspecialchars($docNumber) ?>">
                        <div class="sap-filter-field" style="margin:8px 0;">
                            <label for="reject_reason">Alasan Reject (wajib)</label>
                            <input type="text" name="reject_reason" id="reject_reason" class="sap-input" style="width:100%;max-width:500px;" placeholder="Alasan penolakan...">
                        </div>
                        <button type="submit" name="okcode" value="reject" class="sap-btn sap-btn-error">⛔ Reject</button>
                    </form>

                    <form method="post" action="?page=approval-simulator&type=<?= urlencode($activeApproval) ?>" style="margin-top:8px;">
                        <button type="submit" name="okcode" value="reset_approval" class="sap-btn">🗑 Reset</button>
                    </form>
                </div>

            <?php elseif ($simStep === 'approved'): ?>
                <div class="sap-mm-context">
                    <h4>✅ APPROVED</h4>
                    <p>Dokumen <strong><?= htmlspecialchars($docNumber) ?></strong> telah disetujui oleh <strong><?= htmlspecialchars($approver) ?></strong>.</p>
                    <p>Status: <span class="sap-badge sap-badge-approved">Approved</span></p>
                    <form method="post" action="?page=approval-simulator&type=<?= urlencode($activeApproval) ?>" style="margin-top:12px;">
                        <button type="submit" name="okcode" value="reset_approval" class="sap-btn">🔄 Simulasi Ulang</button>
                    </form>
                </div>

            <?php elseif ($simStep === 'rejected'): ?>
                <div class="sap-mm-context" style="border-color:#dc3545;">
                    <h4 style="color:#dc3545;">⛔ REJECTED</h4>
                    <p>Dokumen <strong><?= htmlspecialchars($docNumber) ?></strong> telah ditolak oleh <strong><?= htmlspecialchars($approver) ?></strong>.</p>
                    <p>Alasan: <?= htmlspecialchars($rejectReason) ?></p>
                    <p>Status: <span class="sap-badge sap-badge-rejected">Rejected</span></p>
                    <form method="post" action="?page=approval-simulator&type=<?= urlencode($activeApproval) ?>" style="margin-top:12px;">
                        <button type="submit" name="okcode" value="reset_approval" class="sap-btn">🔄 Simulasi Ulang</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
