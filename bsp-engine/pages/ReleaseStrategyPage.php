<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

class ReleaseStrategyPage extends BspPage
{
    public string $title = 'Release Strategy Simulator — SAP MM';

    private const STRATEGIES = [
        'S001' => [
            'title' => 'Single-Level Release (PR < 50 Juta)',
            'description' => 'Untuk PR dengan nilai total kurang dari Rp 50.000.000. Cukup satu level approval — Kepala Departemen / Purchasing Manager.',
            'characteristics' => 'Total Nilai < IDR 50.000.000',
            'approval_levels' => [
                ['level' => 1, 'code' => '01', 'approver' => 'KEPALA', 'description' => 'Kepala Departemen / Purchasing Manager', 'min_value' => 0, 'max_value' => 50000000],
            ],
        ],
        'S002' => [
            'title' => 'Two-Level Release (PR 50-200 Juta)',
            'description' => 'Untuk PR dengan nilai antara Rp 50-200 juta. Memerlukan dua level approval: Kepala Departemen dan Direktur.',
            'characteristics' => 'IDR 50.000.000 ≤ Total Nilai < IDR 200.000.000',
            'approval_levels' => [
                ['level' => 1, 'code' => '01', 'approver' => 'KEPALA', 'description' => 'Kepala Departemen', 'min_value' => 50000000, 'max_value' => 200000000],
                ['level' => 2, 'code' => '02', 'approver' => 'DIREKTUR', 'description' => 'Direktur / VP', 'min_value' => 50000000, 'max_value' => 200000000],
            ],
        ],
        'S003' => [
            'title' => 'Three-Level Release (PR ≥ 200 Juta)',
            'description' => 'Untuk PR dengan nilai ≥ Rp 200 juta. Memerlukan tiga level approval: Kepala Departemen, Direktur, dan CEO/Dewan Direksi.',
            'characteristics' => 'Total Nilai ≥ IDR 200.000.000',
            'approval_levels' => [
                ['level' => 1, 'code' => '01', 'approver' => 'KEPALA', 'description' => 'Kepala Departemen', 'min_value' => 200000000, 'max_value' => 999999999],
                ['level' => 2, 'code' => '02', 'approver' => 'DIREKTUR', 'description' => 'Direktur', 'min_value' => 200000000, 'max_value' => 999999999],
                ['level' => 3, 'code' => '03', 'approver' => 'CEO', 'description' => 'CEO / Board of Directors', 'min_value' => 200000000, 'max_value' => 999999999],
            ],
        ],
        'S004' => [
            'title' => 'Plant-Specific Strategy (Plant 1000)',
            'description' => 'Strategi khusus untuk Plant 1000 (Jakarta). Untuk material tertentu (RAW MATERIAL) dengan nilai berapapun, memerlukan approval Kepala Gudang dan Purchasing Manager.',
            'characteristics' => 'Plant = 1000 & Material Type = ROHR (Raw Material)',
            'approval_levels' => [
                ['level' => 1, 'code' => '01', 'approver' => 'KABAG_GUDANG', 'description' => 'Kepala Bagian Gudang', 'min_value' => 0, 'max_value' => 999999999],
                ['level' => 2, 'code' => '02', 'approver' => 'PURCH_MGR', 'description' => 'Purchasing Manager', 'min_value' => 0, 'max_value' => 999999999],
            ],
        ],
    ];

    private string $selectedStrategy = '';
    private string $simBanfn = '';
    private string $simMatnr = '';
    private string $simMenge = '';
    private string $simValue = '';
    private string $simPlant = '';
    private string $simMaterialType = '';
    private ?array $simResult = null;
    private array $approvedLevels = [];

    public function onInitialization(): void
    {
        $this->simBanfn = (string) $this->session->get('rel_sim_banfn', '');
        $this->simMatnr = (string) $this->session->get('rel_sim_matnr', '');
        $this->simMenge = (string) $this->session->get('rel_sim_menge', '');
        $this->simValue = (string) $this->session->get('rel_sim_value', '');
        $this->simPlant = (string) $this->session->get('rel_sim_plant', '1000');
        $this->simMaterialType = (string) $this->session->get('rel_sim_mtart', 'ROHR');
        $this->approvedLevels = (array) $this->session->get('rel_sim_approved', []);

        $strat = (string) $this->input('strategy', '');
        if ($strat !== '' && isset(self::STRATEGIES[$strat])) {
            $this->selectedStrategy = $strat;
        }
    }

    public function onInputProcessing(): void
    {
        $ok = $this->ok();

        switch ($ok) {
            case 'simulate':
                $this->simBanfn = trim((string) $this->input('sim_banfn', ''));
                $this->simMatnr = trim((string) $this->input('sim_matnr', ''));
                $this->simMenge = trim((string) $this->input('sim_menge', ''));
                $this->simValue = trim((string) $this->input('sim_value', ''));
                $this->simPlant = trim((string) $this->input('sim_plant', '1000'));
                $this->simMaterialType = trim((string) $this->input('sim_mtart', 'ROHR'));

                $value = (float) str_replace(['.', ','], ['', '.'], $this->simValue);

                $this->session->set('rel_sim_banfn', $this->simBanfn);
                $this->session->set('rel_sim_matnr', $this->simMatnr);
                $this->session->set('rel_sim_menge', $this->simMenge);
                $this->session->set('rel_sim_value', $this->simValue);
                $this->session->set('rel_sim_plant', $this->simPlant);
                $this->session->set('rel_sim_mtart', $this->simMaterialType);

                if ($this->simBanfn === '' || $this->simValue === '' || (float) $this->simValue <= 0) {
                    $this->messages->addError('Nomor PR dan Nilai harus diisi dengan benar.', 'ZREL', '001');
                    return;
                }

                if (str_contains(strtolower($this->simPlant), '1000') && strtoupper($this->simMaterialType) === 'ROHR') {
                    $this->selectedStrategy = 'S004';
                } elseif ($value >= 200000000) {
                    $this->selectedStrategy = 'S003';
                } elseif ($value >= 50000000) {
                    $this->selectedStrategy = 'S002';
                } else {
                    $this->selectedStrategy = 'S001';
                }

                $this->session->set('rel_sim_strategy', $this->selectedStrategy);
                $this->session->set('rel_sim_approved', []);
                $this->approvedLevels = [];

                $stratName = self::STRATEGIES[$this->selectedStrategy]['title'];
                $this->messages->addSuccess("Strategi terdeteksi: {$stratName}. Silakan lakukan approval per level.", 'ZREL', '002');
                break;

            case 'approve_level':
                $level = (int) $this->input('level', 0);
                $approved = $this->approvedLevels;
                $strategy = $this->selectedStrategy ?: (string) $this->session->get('rel_sim_strategy', '');

                if ($strategy === '' || !isset(self::STRATEGIES[$strategy])) {
                    $this->messages->addError('Silakan lakukan simulasi terlebih dahulu.', 'ZREL', '003');
                    return;
                }

                $levels = self::STRATEGIES[$strategy]['approval_levels'];

                if ($level < 1 || $level > count($levels)) {
                    $this->messages->addError('Level tidak valid.', 'ZREL', '004');
                    return;
                }

                $prevLevel = $level - 2;
                if ($prevLevel >= 0 && !in_array($prevLevel, $approved)) {
                    $this->messages->addError('Level sebelumnya harus di-approve terlebih dahulu.', 'ZREL', '005');
                    return;
                }

                if (!in_array($level - 1, $approved)) {
                    $approved[] = $level - 1;
                    $this->approvedLevels = $approved;
                    $this->session->set('rel_sim_approved', $approved);

                    $approver = $levels[$level - 1]['approver'];
                    $this->messages->addSuccess("Level {$level} ({$approver}) telah di-approve.", 'ZREL', '006');
                }

                if (count($approved) === count($levels)) {
                    $this->messages->addSuccess('✅ SEMUA LEVEL TELAH DI-APPROVE! PR siap dikonversi ke Purchase Order.', 'ZREL', '007');
                }
                break;

            case 'reset':
                $this->session->remove('rel_sim_banfn');
                $this->session->remove('rel_sim_matnr');
                $this->session->remove('rel_sim_menge');
                $this->session->remove('rel_sim_value');
                $this->session->remove('rel_sim_plant');
                $this->session->remove('rel_sim_mtart');
                $this->session->remove('rel_sim_strategy');
                $this->session->remove('rel_sim_approved');
                $this->simBanfn = '';
                $this->simMatnr = '';
                $this->simMenge = '';
                $this->simValue = '';
                $this->simPlant = '1000';
                $this->simMaterialType = 'ROHR';
                $this->selectedStrategy = '';
                $this->approvedLevels = [];
                $this->messages->addInfo('Simulasi telah di-reset.', 'ZREL', '008');
                break;
        }
    }

    public function onLayout(): array
    {
        $strategy = $this->selectedStrategy;
        if ($strategy === '') {
            $strategy = (string) $this->session->get('rel_sim_strategy', '');
        }
        $detail = $strategy !== '' && isset(self::STRATEGIES[$strategy]) ? self::STRATEGIES[$strategy] : null;

        return [
            'strategies' => self::STRATEGIES,
            'selectedStrategy' => $strategy,
            'detail' => $detail,
            'simBanfn' => $this->simBanfn,
            'simMatnr' => $this->simMatnr,
            'simMenge' => $this->simMenge,
            'simValue' => $this->simValue,
            'simPlant' => $this->simPlant,
            'simMaterialType' => $this->simMaterialType,
            'approvedLevels' => $this->approvedLevels,
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/release-strategy.php';
    }
}
