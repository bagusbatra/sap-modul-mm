<?php
/** @var array $samples */
/** @var string $inputCode */
/** @var array $output */
?>
<div class="sap-content-block">
    <h2>💻 ABAP Code Playground — SAP MM</h2>
    <p class="sap-hint">Tulis atau pilih contoh kode ABAP di bawah, lalu klik <strong>Run</strong> untuk melihat simulasi output. Cocok untuk eksperimen logika SAP MM tanpa perlu sistem SAP sungguhan.</p>

    <div class="sap-playground-samples">
        <?php foreach ($samples as $key => $sample): ?>
            <a href="?page=code-playground&action=sample&sample=<?= urlencode($key) ?>" class="sap-btn sap-btn-secondary">📄 <?= htmlspecialchars($sample['name']) ?></a>
        <?php endforeach; ?>
    </div>

    <div class="sap-playground-layout">
        <div class="sap-playground-editor">
            <form method="post" action="?page=code-playground">
                <div class="sap-playground-toolbar">
                    <button type="submit" name="action" value="run" class="sap-btn sap-btn-primary">▶ Run (F8)</button>
                    <button type="submit" name="action" value="clear" class="sap-btn">🗑 Clear</button>
                </div>
                <textarea name="code" class="sap-playground-textarea" spellcheck="false" placeholder="Tulis kode ABAP di sini..."><?= htmlspecialchars($inputCode) ?></textarea>
            </form>
        </div>

        <div class="sap-playground-output">
            <h4>Output</h4>
            <div class="sap-playground-output-box">
                <?php if (empty($output)): ?>
                    <span class="output-info">Masukkan kode ABAP dan klik Run untuk melihat hasil simulasi.</span>
                <?php else: ?>
                    <?php foreach ($output as $line): ?>
                        <div class="output-<?= htmlspecialchars($line['type']) ?>"><?= htmlspecialchars($line['text']) ?></div>
                    <?php endforeach; ?>
                    <div class="output-info" style="margin-top: 12px;">— END OF PROGRAM —</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
