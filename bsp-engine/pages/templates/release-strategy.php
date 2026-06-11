<?php
/** @var array<string, array> $strategies */
/** @var string $selectedStrategy */
/** @var array|null $detail */
/** @var string $simBanfn */
/** @var string $simMatnr */
/** @var string $simMenge */
/** @var string $simValue */
/** @var string $simPlant */
/** @var string $simMaterialType */
/** @var array $approvedLevels */
?>
<div class="sap-content-block">
    <h2>✅ Release Strategy Simulator — SAP MM</h2>
    <p class="sap-hint">Simulasikan Release Strategy (Strategi Persetujuan) untuk Purchase Requisition. Masukkan data PR, sistem akan mendeteksi strategi yang sesuai, lalu lakukan approval per level.</p>

    <h3>📋 Business Process</h3>
    <p>Release Strategy adalah mekanisme approval multi-level di SAP MM. Setiap PR/PO yang memenuhi kriteria tertentu (berdasarkan nilai, plant, material type, dll.) harus melalui serangkaian persetujuan sebelum dapat diproses lebih lanjut. Proses ini memastikan pengendalian internal dan kepatuhan terhadap kebijakan perusahaan.</p>

    <table class="sap-form-table">
        <tr>
            <th>TCode</th>
            <td>ME54N (Single Release), ME55 (Collective Release), OMCB (Configuration)</td>
        </tr>
        <tr>
            <th>SAP Table</th>
            <td>EBAN (PR), CEKKO (Release Strategy), T16FC (Release Codes), T16FG (Release Groups)</td>
        </tr>
        <tr>
            <th>Flow Logic</th>
            <td>PR dibuat → Klasifikasi otomatis → Tentukan strategi → Level 1 approve → Level 2 approve (jika ada) → Level 3 approve (jika ada) → PR Released</td>
        </tr>
    </table>

    <h3>🧪 Simulasi Release Strategy</h3>

    <form method="post" action="?page=release-strategy" class="sap-filter-bar">
        <div class="sap-filter-field">
            <label for="sim_banfn">No. PR</label>
            <input type="text" name="sim_banfn" id="sim_banfn" class="sap-input" placeholder="cth. 0010000001" value="<?= htmlspecialchars($simBanfn) ?>">
        </div>
        <div class="sap-filter-field">
            <label for="sim_matnr">Material</label>
            <input type="text" name="sim_matnr" id="sim_matnr" class="sap-input" placeholder="cth. MAT-001" value="<?= htmlspecialchars($simMatnr) ?>">
        </div>
        <div class="sap-filter-field">
            <label for="sim_menge">Quantity</label>
            <input type="text" name="sim_menge" id="sim_menge" class="sap-input small" placeholder="100" value="<?= htmlspecialchars($simMenge) ?>">
        </div>
        <div class="sap-filter-field">
            <label for="sim_value">Total Nilai (IDR)</label>
            <input type="text" name="sim_value" id="sim_value" class="sap-input" placeholder="cth. 75000000" value="<?= htmlspecialchars($simValue) ?>">
        </div>
        <div class="sap-filter-field">
            <label for="sim_plant">Plant</label>
            <input type="text" name="sim_plant" id="sim_plant" class="sap-input small" placeholder="1000" value="<?= htmlspecialchars($simPlant) ?>">
        </div>
        <div class="sap-filter-field">
            <label for="sim_mtart">Material Type</label>
            <input type="text" name="sim_mtart" id="sim_mtart" class="sap-input small" placeholder="ROHR" value="<?= htmlspecialchars($simMaterialType) ?>">
        </div>
        <div class="sap-filter-field">
            <button type="submit" name="okcode" value="simulate" class="sap-btn sap-btn-primary">🔍 Simulasikan</button>
            <button type="submit" name="okcode" value="reset" class="sap-btn">🗑 Reset</button>
        </div>
    </form>

    <?php if ($detail !== null): ?>
        <div class="sap-content-block" style="margin-top:16px;">
            <h4>📌 Strategi Terdeteksi: <?= htmlspecialchars($detail['title']) ?></h4>
            <p><?= htmlspecialchars($detail['description']) ?></p>
            <p><strong>Karakteristik:</strong> <?= htmlspecialchars($detail['characteristics']) ?></p>

            <h4>Approval Level</h4>
            <table class="sap-table">
                <thead>
                    <tr>
                        <th>Level</th>
                        <th>Release Code</th>
                        <th>Approver</th>
                        <th>Rentang Nilai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detail['approval_levels'] as $level): ?>
                        <?php $isApproved = in_array($level['level'] - 1, $approvedLevels); ?>
                        <tr>
                            <td><?= (int) $level['level'] ?></td>
                            <td><?= htmlspecialchars($level['code']) ?></td>
                            <td><?= htmlspecialchars($level['approver']) ?> — <?= htmlspecialchars($level['description']) ?></td>
                            <td>IDR <?= number_format((int) $level['min_value'], 0, ',', '.') ?> — <?= number_format((int) $level['max_value'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($isApproved): ?>
                                    <span class="sap-badge sap-badge-approved">✅ Approved</span>
                                <?php elseif ($level['level'] === 1 || in_array($level['level'] - 2, $approvedLevels)): ?>
                                    <span class="sap-badge sap-badge-pending">⏳ Pending</span>
                                <?php else: ?>
                                    <span class="sap-badge sap-badge-rejected">🔒 Locked</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if (count($approvedLevels) < count($detail['approval_levels'])): ?>
                <?php $nextLevel = count($approvedLevels); ?>
                <?php if ($nextLevel < count($detail['approval_levels'])): ?>
                    <form method="post" action="?page=release-strategy" style="margin-top:12px;">
                        <input type="hidden" name="level" value="<?= $nextLevel + 1 ?>">
                        <button type="submit" name="okcode" value="approve_level" class="sap-btn sap-btn-success">
                            ✅ Approve Level <?= $nextLevel + 1 ?> (<?= htmlspecialchars($detail['approval_levels'][$nextLevel]['approver']) ?>)
                        </button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <div class="sap-mm-context" style="margin-top:12px;">
                    <h4>🎉 SEMUA LEVEL TELAH DI-APPROVE!</h4>
                    <p>PR <?= htmlspecialchars($simBanfn) ?> telah sepenuhnya dirilis dan siap dikonversi menjadi Purchase Order menggunakan transaksi ME21N.</p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <h3>📖 Release Strategy Configuration</h3>
    <pre class="sap-code-block">* Konfigurasi Release Strategy di SAP MM
* Path: SPRO → MM → Purchasing → Release Procedure

* 1. Buat Karakteristik (CL02):
*    Characteristic: Z_VAL_PR (Total Nilai PR)
*    Data Type: Amount, Number of Digits: 13

* 2. Buat Class (CL02):
*    Class: Z_REL_PR (Release Strategy PR)
*    Class Type: 032 (Release Strategy)

* 3. Release Strategy (OMCB):
*    Strategi: ZM001 (PR Single Level)
*    Level: 1, Release Code: 01
*    Approver: KEPALA

* 4. Release Code (OMCB):
*    Code: 01, Desc: Approval Kepala Dept
*    Assign ke user/role

* 5. Tentukan karakteristik di OMCB:
*    Class: Z_REL_PR
*    Karakteristik: Z_VAL_PR
*    Range: 0 - 50,000,000

CALL FUNCTION 'BAPI_PR_RELEASE'
  EXPORTING
    NUMBER      = lv_banfn
    RELEASECODE = '01'
  TABLES
    RETURN      = lt_return.

IF sy-subrc = 0.
  CALL FUNCTION 'BAPI_TRANSACTION_COMMIT'.
  MESSAGE 'PR released successfully' TYPE 'S'.
ENDIF.</pre>
</div>
