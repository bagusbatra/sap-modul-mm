<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;
use PDO;

class AdminPage extends BspPage
{
    public string $title = 'Admin Panel — SAP MM';

    private PDO $pdo;
    private string $entity = 't_codes';
    private string $action = 'list';
    private string $search = '';
    private array $items = [];
    private ?array $editItem = null;
    private array $flashMessages = [];
    private ?array $deleteItem = null;

    private const ENTITIES = ['t_codes' => 'Transaction Codes', 'sap_tables' => 'SAP Tables'];

    private const TCODE_FIELDS = ['code', 'name', 'module', 'purpose', 'related_tables', 'flow', 'tips', 'common_error'];
    private const TABLE_FIELDS = ['table_name', 'description', 'key_fields', 'important_fields', 'relations', 'sample_query', 'business_purpose'];

    public function onInitialization(): void
    {
        try {
            $this->pdo = \BspEngine\Database::connection();
        } catch (\Throwable $e) {
            $this->flashMessages[] = ['type' => 'error', 'text' => 'Database tidak tersedia.'];
            return;
        }

        $this->entity = in_array($this->input('entity', 't_codes'), ['t_codes', 'sap_tables'], true)
            ? $this->input('entity', 't_codes') : 't_codes';
        $this->action = $this->input('action', 'list');
        $this->search = trim((string) $this->input('search', ''));

        if ($this->method === 'POST') {
            $this->handlePost();
        }

        $deleteId = $this->input('delete', '');
        if ($deleteId !== '' && is_numeric($deleteId)) {
            $this->deleteItem = $this->findById((int) $deleteId);
        }

        $editId = $this->input('edit', '');
        if ($editId !== '' && is_numeric($editId) && $this->action !== 'save') {
            $this->editItem = $this->findById((int) $editId);
        }

        if ($this->action === 'new') {
            $this->editItem = $this->emptyRow();
        }

        $this->items = $this->fetchAll();
    }

    public function onLayout(): array
    {
        return [
            'entity' => $this->entity,
            'entities' => self::ENTITIES,
            'action' => $this->action,
            'search' => $this->search,
            'items' => $this->items,
            'editItem' => $this->editItem,
            'deleteItem' => $this->deleteItem,
            'messages' => $this->flashMessages,
            'fields' => $this->entity === 't_codes' ? self::TCODE_FIELDS : self::TABLE_FIELDS,
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/admin.php';
    }

    private function handlePost(): void
    {
        $postAction = $this->input('post_action', '');

        if ($postAction === 'save') {
            $this->handleSave();
        } elseif ($postAction === 'delete') {
            $this->handleDelete();
        }
    }

    private function handleSave(): void
    {
        $id = $this->input('id', '');
        $data = $this->extractFormData();

        $errors = $this->validate($data);
        if (!empty($errors)) {
            foreach ($errors as $err) {
                $this->flashMessages[] = ['type' => 'error', 'text' => $err];
            }
            $this->editItem = array_merge($this->emptyRow(), $data, ['id' => $id]);
            return;
        }

        try {
            if ($id !== '' && is_numeric($id)) {
                $this->update((int) $id, $data);
                $this->flashMessages[] = ['type' => 'success', 'text' => 'Data berhasil diupdate.'];
            } else {
                $this->insert($data);
                $this->flashMessages[] = ['type' => 'success', 'text' => 'Data berhasil ditambahkan.'];
            }
            $this->action = 'list';
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000' && str_contains($e->getMessage(), 'Duplicate')) {
                $label = $this->entity === 't_codes' ? 'Code' : 'Table Name';
                $this->flashMessages[] = ['type' => 'error', 'text' => "{$label} sudah ada. Gunakan nilai yang unik."];
            } else {
                $this->flashMessages[] = ['type' => 'error', 'text' => 'Database error: ' . $e->getMessage()];
            }
            $this->editItem = array_merge($this->emptyRow(), $data, ['id' => $id]);
        }
    }

    private function handleDelete(): void
    {
        $id = (int) $this->input('id', 0);
        if ($id <= 0) return;

        try {
            $table = $this->entity;
            $pk = $table === 't_codes' ? 'code' : 'table_name';
            $stmt = $this->pdo->prepare("DELETE FROM {$table} WHERE id = ?");
            $stmt->execute([$id]);
            $this->flashMessages[] = ['type' => 'success', 'text' => 'Data berhasil dihapus.'];
        } catch (\PDOException $e) {
            $this->flashMessages[] = ['type' => 'error', 'text' => 'Gagal menghapus: ' . $e->getMessage()];
        }
    }

    private function extractFormData(): array
    {
        if ($this->entity === 't_codes') {
            return [
                'code' => strtoupper(trim((string) $this->input('code', ''))),
                'name' => trim((string) $this->input('name', '')),
                'module' => strtoupper(trim((string) $this->input('module', 'MM'))),
                'purpose' => trim((string) $this->input('purpose', '')),
                'related_tables' => trim((string) $this->input('related_tables', '')),
                'flow' => trim((string) $this->input('flow', '')),
                'tips' => trim((string) $this->input('tips', '')),
                'common_error' => trim((string) $this->input('common_error', '')),
            ];
        }

        return [
            'table_name' => strtoupper(trim((string) $this->input('table_name', ''))),
            'description' => trim((string) $this->input('description', '')),
            'key_fields' => trim((string) $this->input('key_fields', '')),
            'important_fields' => trim((string) $this->input('important_fields', '')),
            'relations' => trim((string) $this->input('relations', '')),
            'sample_query' => trim((string) $this->input('sample_query', '')),
            'business_purpose' => trim((string) $this->input('business_purpose', '')),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        if ($this->entity === 't_codes') {
            if ($data['code'] === '') $errors[] = 'Code wajib diisi.';
            if ($data['name'] === '') $errors[] = 'Name wajib diisi.';
        } else {
            if ($data['table_name'] === '') $errors[] = 'Table Name wajib diisi.';
            if ($data['description'] === '') $errors[] = 'Description wajib diisi.';
        }
        return $errors;
    }

    private function fetchAll(): array
    {
        $table = $this->entity;
        $sql = "SELECT * FROM {$table}";

        if ($this->search !== '') {
            if ($table === 't_codes') {
                $sql .= " WHERE code LIKE :s OR name LIKE :s2 OR purpose LIKE :s3";
            } else {
                $sql .= " WHERE table_name LIKE :s OR description LIKE :s2 OR business_purpose LIKE :s3";
            }
            $like = '%' . $this->search . '%';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['s' => $like, 's2' => $like, 's3' => $like]);
        } else {
            $order = $table === 't_codes' ? 'code' : 'table_name';
            $stmt = $this->pdo->query("SELECT * FROM {$table} ORDER BY {$order}");
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function findById(int $id): ?array
    {
        $table = $this->entity;
        $stmt = $this->pdo->prepare("SELECT * FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    private function insert(array $data): void
    {
        $table = $this->entity;
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $stmt = $this->pdo->prepare("INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute($data);
    }

    private function update(int $id, array $data): void
    {
        $table = $this->entity;
        $sets = implode(', ', array_map(fn($c) => "{$c} = :{$c}", array_keys($data)));
        $data['id'] = $id;
        $stmt = $this->pdo->prepare("UPDATE {$table} SET {$sets} WHERE id = :id");
        $stmt->execute($data);
    }

    private function emptyRow(): array
    {
        if ($this->entity === 't_codes') {
            return ['id' => '', 'code' => '', 'name' => '', 'module' => 'MM', 'purpose' => '', 'related_tables' => '', 'flow' => '', 'tips' => '', 'common_error' => ''];
        }
        return ['id' => '', 'table_name' => '', 'description' => '', 'key_fields' => '', 'important_fields' => '', 'relations' => '', 'sample_query' => '', 'business_purpose' => ''];
    }
}
