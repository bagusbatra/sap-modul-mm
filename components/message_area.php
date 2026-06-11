<?php
/**
 * SAP-style message area — renders one-shot flash messages with the
 * classic Success (green) / Error (red) / Warning (yellow) / Information
 * (blue) colour coding, including the "message class + number" badge
 * (e.g. ZBSP012) when provided.
 *
 * @var array<int, array{type:string,text:string,id:?string,number:?string,time:string}> $messages
 */

$typeMap = [
    'S' => ['class' => 'sap-msg-success', 'icon' => '✅', 'label' => 'Success'],
    'E' => ['class' => 'sap-msg-error',   'icon' => '⛔', 'label' => 'Error'],
    'W' => ['class' => 'sap-msg-warning', 'icon' => '⚠️', 'label' => 'Warning'],
    'I' => ['class' => 'sap-msg-info',    'icon' => 'ℹ️', 'label' => 'Information'],
];
?>
<?php if (!empty($messages)): ?>
    <div class="sap-message-area">
        <?php foreach ($messages as $msg): ?>
            <?php $t = $typeMap[$msg['type']] ?? $typeMap['I']; ?>
            <div class="sap-message <?= $t['class'] ?>">
                <span class="sap-message-icon"><?= $t['icon'] ?></span>
                <span class="sap-message-text"><?= htmlspecialchars($msg['text']) ?></span>
                <?php if (!empty($msg['id']) && !empty($msg['number'])): ?>
                    <span class="sap-message-id"><?= htmlspecialchars($msg['id'] . $msg['number']) ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
