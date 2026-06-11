<?php
/** @var string $entity */
/** @var array<string, string> $entities */
/** @var string $action */
/** @var string $search */
/** @var array $items */
/** @var array|null $editItem */
/** @var array|null $deleteItem */
/** @var array $messages */
/** @var array $fields */
?>
<div class="sap-content-block">
    <h2>🔧 Admin Panel — SAP MM Content</h2>

    <?php foreach ($messages as $msg): ?>
        <div class="sap-message sap-msg-<?= htmlspecialchars($msg['type']) ?>"><?= htmlspecialchars($msg['text']) ?></div>
    <?php endforeach; ?>

    <div class="sap-admin-nav">
        <?php foreach ($entities as $key => $label): ?>
            <a href="?page=admin&entity=<?= urlencode($key) ?>" class="sap-btn <?= $entity === $key ? 'sap-btn-primary' : '' ?>"><?= htmlspecialchars($label) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if ($deleteItem !== null): ?>
        <div class="sap-admin-delete-confirm">
            <p>Hapus <strong><?= htmlspecialchars($deleteItem[$entity === 't_codes' ? 'code' : 'table_name']) ?></strong>?</p>
            <form method="post" action="?page=admin&entity=<?= urlencode($entity ?: 't_codes') ?>">
                <input type="hidden" name="post_action" value="delete">
                <input type="hidden" name="id" value="<?= (int)($deleteItem['id'] ?? 0) ?>">
                <button type="submit" class="sap-btn sap-btn-danger">🗑 Hapus</button>
                <a href="?page=admin&entity=<?= urlencode($entity) ?>" class="sap-btn">Batal</a>
            </form>
        </div>
    <?php endif; ?>

    <?php if ($editItem !== null): ?>
        <div class="sap-admin-form-wrap">
            <h3><?= $editItem['id'] !== '' ? 'Edit' : 'Tambah' ?> <?= htmlspecialchars($entities[$entity] ?? '') ?></h3>
            <form method="post" action="?page=admin&entity=<?= urlencode($entity) ?>" class="sap-admin-form">
                <input type="hidden" name="post_action" value="save">
                <input type="hidden" name="id" value="<?= (int)($editItem['id'] ?? 0) ?>">

                <?php foreach ($fields as $field): ?>
                    <div class="sap-form-field">
                        <label for="fld_<?= $field ?>"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $field))) ?></label>
                        <?php if (in_array($field, ['purpose', 'flow', 'tips', 'common_error', 'relations', 'sample_query', 'business_purpose'], true)): ?>
                            <textarea name="<?= $field ?>" id="fld_<?= $field ?>" rows="4" class="sap-input"><?= htmlspecialchars($editItem[$field] ?? '') ?></textarea>
                        <?php else: ?>
                            <input type="text" name="<?= $field ?>" id="fld_<?= $field ?>" class="sap-input" value="<?= htmlspecialchars($editItem[$field] ?? '') ?>">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <div class="sap-form-actions">
                    <button type="submit" class="sap-btn sap-btn-primary">💾 Simpan</button>
                    <a href="?page=admin&entity=<?= urlencode($entity) ?>" class="sap-btn">Batal</a>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="sap-admin-toolbar">
            <a href="?page=admin&entity=<?= urlencode($entity) ?>&action=new" class="sap-btn sap-btn-primary">➕ Tambah <?= htmlspecialchars($entities[$entity] ?? '') ?></a>
            <form method="get" action="" class="sap-admin-search">
                <input type="hidden" name="page" value="admin">
                <input type="hidden" name="entity" value="<?= urlencode($entity) ?>">
                <input type="text" name="search" class="sap-input" placeholder="Cari..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="sap-btn">🔍</button>
            </form>
        </div>

        <table class="sap-table">
            <thead>
                <tr>
                    <?php if ($entity === 't_codes'): ?>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Module</th>
                        <th>Related Tables</th>
                    <?php else: ?>
                        <th>Table Name</th>
                        <th>Description</th>
                        <th>Key Fields</th>
                    <?php endif; ?>
                    <th style="width:140px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <?php if ($entity === 't_codes'): ?>
                            <td><code><?= htmlspecialchars($item['code']) ?></code></td>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= htmlspecialchars($item['module']) ?></td>
                            <td><code><?= htmlspecialchars($item['related_tables'] ?? '-') ?></code></td>
                        <?php else: ?>
                            <td><code><?= htmlspecialchars($item['table_name']) ?></code></td>
                            <td><?= htmlspecialchars($item['description']) ?></td>
                            <td><code><?= htmlspecialchars($item['key_fields'] ?? '-') ?></code></td>
                        <?php endif; ?>
                        <td class="sap-admin-actions">
                            <a href="?page=admin&entity=<?= urlencode($entity) ?>&edit=<?= (int)$item['id'] ?>" class="sap-btn">✏️</a>
                            <a href="?page=admin&entity=<?= urlencode($entity) ?>&delete=<?= (int)$item['id'] ?>" class="sap-btn sap-btn-danger" onclick="return confirm('Hapus data ini?')">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if (empty($items)): ?>
            <p class="sap-hint">Belum ada data. Klik "Tambah" untuk menambahkan.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
