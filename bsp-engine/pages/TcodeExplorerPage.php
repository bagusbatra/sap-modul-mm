<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;
use BspEngine\TcodeRepository;
use BspEngine\Database;

class TcodeExplorerPage extends BspPage
{
    public string $title = 'TCode Explorer — SAP MM';

    private TcodeRepository $repo;
    private array $tcodes = [];
    private array $modules = [];
    private string $selectedModule = '';
    private ?array $selectedTcode = null;
    private bool $dbConnected = true;

    private const FALLBACK_TCODES = [
        'ME51N' => ['code'=>'ME51N','name'=>'Create Purchase Requisition','module'=>'MM Purchasing','purpose'=>'Membuat Purchase Requisition (PR) — dokumen permintaan pembelian internal.','related_tables'=>'EBAN','flow'=>'User → ME51N → EBAN (PR dibuat)'],
        'ME21N' => ['code'=>'ME21N','name'=>'Create Purchase Order','module'=>'MM Purchasing','purpose'=>'Membuat Purchase Order (PO) ke vendor untuk pembelian barang/jasa.','related_tables'=>'EKKO, EKPO','flow'=>'User → ME21N → EKKO (header) + EKPO (item)'],
        'MIGO' => ['code'=>'MIGO','name'=>'Goods Movement','module'=>'MM Inventory','purpose'=>'Mencatat goods receipt, goods issue, dan transfer posting.','related_tables'=>'MKPF, MSEG, MARD','flow'=>'User → MIGO → MKPF/MSEG (document) + MARD (stock update)'],
        'MIRO' => ['code'=>'MIRO','name'=>'Invoice Verification','module'=>'MM Invoice','purpose'=>'Mencatat invoice vendor dan melakukan 3-way matching.','related_tables'=>'RBKP, RSEG, EKBE','flow'=>'User → MIRO → RBKP/RSEG (invoice) + EKBE (history)'],
    ];

    public function onInitialization(): void
    {
        try {
            $this->repo = new TcodeRepository();
            $this->modules = $this->repo->listModules();
        } catch (\Throwable $e) {
            $this->dbConnected = false;
            $this->modules = ['MM Purchasing', 'MM Inventory', 'MM Invoice'];
        }

        $this->selectedModule = (string) $this->input('module', '');
        $selectedCode = strtoupper(trim((string) $this->input('tcode', '')));

        if ($this->dbConnected) {
            $this->tcodes = $this->repo->findAll($this->selectedModule, '');
            if ($selectedCode !== '') {
                $this->selectedTcode = $this->repo->findByCode($selectedCode);
            }
        } else {
            $this->tcodes = self::FALLBACK_TCODES;
            if ($this->selectedModule !== '') {
                $this->tcodes = array_filter($this->tcodes, fn($t) => $t['module'] === $this->selectedModule);
            }
            if ($selectedCode !== '' && isset(self::FALLBACK_TCODES[$selectedCode])) {
                $this->selectedTcode = self::FALLBACK_TCODES[$selectedCode];
            }
        }
    }

    public function onLayout(): array
    {
        return [
            'tcodes' => $this->tcodes,
            'modules' => $this->modules,
            'selectedModule' => $this->selectedModule,
            'selectedTcode' => $this->selectedTcode,
            'dbConnected' => $this->dbConnected,
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/tcode-explorer.php';
    }
}
