<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;
use BspEngine\SapTableRepository;

class TableExplorerPage extends BspPage
{
    public string $title = 'Table Explorer — SAP MM';

    private SapTableRepository $repo;
    private array $tables = [];
    private string $search = '';
    private ?array $selectedTable = null;
    private bool $dbConnected = true;

    private const FALLBACK_TABLES = [
        'EBAN' => ['table_name'=>'EBAN','description'=>'Purchase Requisition (PR Item)','key_fields'=>'BANFN, BNFPO','important_fields'=>'MATNR, WERKS, MENGE, BSART','business_purpose'=>'Menyimpan data permintaan pembelian internal.'],
        'EKKO' => ['table_name'=>'EKKO','description'=>'Purchasing Document Header','key_fields'=>'EBELN','important_fields'=>'BUKRS, BSART, LIFNR, EKORG','business_purpose'=>'Menyimpan header PO, Contract, RFQ.'],
        'EKPO' => ['table_name'=>'EKPO','description'=>'Purchasing Document Item','key_fields'=>'EBELN, EBELP','important_fields'=>'MATNR, MENGE, NETPR, WERKS','business_purpose'=>'Menyimpan item-level data dokumen pembelian.'],
    ];

    public function onInitialization(): void
    {
        try {
            $this->repo = new SapTableRepository();
        } catch (\Throwable $e) {
            $this->dbConnected = false;
        }

        $this->search = trim((string) $this->input('search', ''));
        $selectedTableName = strtoupper(trim((string) $this->input('table', '')));

        if ($this->dbConnected) {
            $this->tables = $this->repo->findAll($this->search);
            if ($selectedTableName !== '') {
                $this->selectedTable = $this->repo->findByTableName($selectedTableName);
            }
        } else {
            $this->tables = self::FALLBACK_TABLES;
            if ($this->search !== '') {
                $this->tables = array_filter($this->tables, fn($t) =>
                    str_contains(strtolower($t['table_name']), strtolower($this->search)) ||
                    str_contains(strtolower($t['description']), strtolower($this->search))
                );
            }
            if ($selectedTableName !== '' && isset(self::FALLBACK_TABLES[$selectedTableName])) {
                $this->selectedTable = self::FALLBACK_TABLES[$selectedTableName];
            }
        }
    }

    public function onLayout(): array
    {
        $detail = $this->selectedTable;
        if ($detail !== null && !isset($detail['related_tcodes'])) {
            $detail['related_tcodes'] = $this->findRelatedTcodes($detail['table_name'] ?? '');
        }
        return [
            'tables' => $this->tables,
            'search' => $this->search,
            'detail' => $detail,
            'dbConnected' => $this->dbConnected,
        ];
    }

    private function findRelatedTcodes(string $tableName): array
    {
        try {
            $pdo = \BspEngine\Database::connection();
            $stmt = $pdo->prepare("SELECT code, name FROM t_codes WHERE related_tables LIKE :tbl ORDER BY code");
            $stmt->execute(['tbl' => "%$tableName%"]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/table-explorer.php';
    }
}
