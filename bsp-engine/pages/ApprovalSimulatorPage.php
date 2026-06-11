<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

class ApprovalSimulatorPage extends BspPage
{
    public string $title = 'Approval Simulator — SAP MM Workflow';

    private const APPROVALS = [
        'PR' => [
            'title' => 'Purchase Requisition (PR) Approval',
            'icon' => '📋',
            'description' => 'Persetujuan Purchase Requisition menggunakan release strategy. Setiap PR yang memenuhi kriteria tertentu (nilai, plant, material type) harus melalui proses approval multi-level.',
            'tcode' => 'ME54N / ME55',
            'table' => 'EBAN (PR), CEKKO (Release Strategy)',
            'business_process' => 'PR dibuat → Release strategy menentukan level approval → Approver tiap level menyetujui/menolak via ME54N/ME55 → Jika semua level approve, PR siap dikonversi ke PO.',
            'flow_logic' => '1. PR dibuat (ME51N)<br>2. Sistem evaluasi karakteristik PR<br>3. Tentukan release strategy & level<br>4. Approver login & lihat workflow<br>5. Approve/Reject per level<br>6. Jika semua approve → status = Released',
            'source_code' => "CALL FUNCTION 'BAPI_PR_RELEASE'\n  EXPORTING\n    NUMBER              = lv_banfn\n    RELEASECODE         = lv_rel_code\n  TABLES\n    RETURN              = lt_return.",
        ],
        'PO' => [
            'title' => 'Purchase Order (PO) Approval',
            'icon' => '📄',
            'description' => 'Persetujuan Purchase Order — mirip dengan PR release tetapi untuk dokumen PO. Biasanya untuk PO dengan nilai tinggi, perubahan PO, atau PO ke vendor baru.',
            'tcode' => 'ME28',
            'table' => 'EKKO (PO Header), CEKKO (Release Strategy)',
            'business_process' => 'PO dibuat (ME21N) → Release strategy PO menentukan level approval → Approver menyetujui/menolak via ME28 → PO aktif setelah full release.',
            'flow_logic' => '1. PO dibuat (ME21N)<br>2. Klasifikasi: class release PO<br>3. Evaluasi karakteristik (nilai, vendor, plant)<br>4. Tentukan release strategy<br>5. Multi-level approval via ME28<br>6. PO released → siap GR',
            'source_code' => "CALL FUNCTION 'BAPI_PO_RELEASE'\n  EXPORTING\n    PURCHASEORDER = lv_ebeln\n    RELEASECODE   = lv_rel_code\n  TABLES\n    RETURN        = lt_return.",
        ],
        'INVOICE' => [
            'title' => 'Invoice Payment Approval',
            'icon' => '💰',
            'description' => 'Persetujuan pembayaran invoice yang memiliki selisih (variance) atau melebihi toleransi tertentu. Invoice dapat diposting dengan payment block, lalu direview dan direlease.',
            'tcode' => 'MRBR',
            'table' => 'RBKP (Invoice), REGUH (Payment Data)',
            'business_process' => 'Invoice diposting dengan payment block (karena selisih harga) → Approver review invoice → Release payment block → Invoice masuk ke payment run.',
            'flow_logic' => '1. Invoice diposting via MIRO<br>2. Selisih > toleransi → payment block aktif<br>3. Approver review via MRBR<br>4. Jika disetujui → release payment block<br>5. Invoice masuk F110 payment run',
            'source_code' => "CALL FUNCTION 'BAPI_INVOICE_RELEASEPAYMENT'\n  EXPORTING\n    INVOICEDOCUMENTNUMBER = lv_belnr\n    FISCALYEAR            = lv_gjahr\n  TABLES\n    RETURN                = lt_return.",
        ],
        'CONTRACT' => [
            'title' => 'Contract / Scheduling Agreement Approval',
            'icon' => '📝',
            'description' => 'Persetujuan kontrak pembelian jangka panjang atau scheduling agreement dengan vendor. Kontrak dengan nilai besar memerlukan approval legal dan direksi.',
            'tcode' => 'ME31K / ME32K',
            'table' => 'EKKO (Contract Header), EKPO (Contract Items)',
            'business_process' => 'Kontrak dibuat (ME31K) → Review legal & komersial → Approval multi-level berdasarkan nilai kontrak dan durasi.',
            'flow_logic' => '1. Buat kontrak (ME31K)<br>2. Review legal oleh Legal Dept<br>3. Review komersial oleh Purchasing<br>4. Approve oleh Direktur (jika > threshold)<br>5. Kontrak aktif → release order bisa dibuat',
            'source_code' => "CALL FUNCTION 'BAPI_CONTRACT_CREATE'\n  EXPORTING\n    CONTRACTHEADER = ls_header\n  TABLES\n    RETURN         = lt_return\n    CONTRACTITEMS  = lt_items.",
        ],
    ];

    private string $activeApproval = 'PR';
    private string $simStep = 'input';
    private string $docNumber = '';
    private string $docValue = '';
    private string $approver = '';

    public function onInitialization(): void
    {
        $type = (string) $this->input('type', 'PR');
        if (isset(self::APPROVALS[$type])) {
            $this->activeApproval = $type;
        }

        $this->simStep = (string) $this->session->get('app_sim_step', 'input');
        $this->docNumber = (string) $this->session->get('app_sim_doc', '');
        $this->docValue = (string) $this->session->get('app_sim_value', '');
        $this->approver = (string) $this->session->get('app_sim_approver', '');
    }

    public function onInputProcessing(): void
    {
        $ok = $this->ok();

        switch ($ok) {
            case 'start_approve':
                $this->docNumber = trim((string) $this->input('doc_number', ''));
                $this->docValue = trim((string) $this->input('doc_value', ''));
                $this->approver = trim((string) $this->input('approver', ''));

                if ($this->docNumber === '') {
                    $this->messages->addError('Nomor dokumen harus diisi.', 'ZAPPR', '001');
                    return;
                }
                if ($this->approver === '') {
                    $this->messages->addError('Nama approver harus diisi.', 'ZAPPR', '002');
                    return;
                }

                $this->session->set('app_sim_doc', $this->docNumber);
                $this->session->set('app_sim_value', $this->docValue);
                $this->session->set('app_sim_approver', $this->approver);
                $this->session->set('app_sim_step', 'review');
                $this->simStep = 'review';

                $this->messages->addInfo(
                    "Dokumen {$this->docNumber} diajukan untuk approval oleh {$this->approver}. Menunggu review...",
                    'ZAPPR', '003'
                );
                break;

            case 'approve':
                $this->session->set('app_sim_step', 'approved');
                $this->simStep = 'approved';
                $this->messages->addSuccess(
                    "✅ Dokumen {$this->docNumber} telah DISETUJUI oleh {$this->approver}.",
                    'ZAPPR', '004'
                );
                break;

            case 'reject':
                $reason = trim((string) $this->input('reject_reason', ''));
                if ($reason === '') {
                    $this->messages->addError('Alasan penolakan harus diisi.', 'ZAPPR', '005');
                    return;
                }
                $this->session->set('app_sim_step', 'rejected');
                $this->session->set('app_sim_reason', $reason);
                $this->simStep = 'rejected';
                $this->messages->addWarning(
                    "⛔ Dokumen {$this->docNumber} telah DITOLAK oleh {$this->approver}. Alasan: {$reason}",
                    'ZAPPR', '006'
                );
                break;

            case 'reset_approval':
                $this->session->remove('app_sim_step');
                $this->session->remove('app_sim_doc');
                $this->session->remove('app_sim_value');
                $this->session->remove('app_sim_approver');
                $this->session->remove('app_sim_reason');
                $this->simStep = 'input';
                $this->docNumber = '';
                $this->docValue = '';
                $this->approver = '';
                $this->messages->addInfo('Simulasi approval telah di-reset.', 'ZAPPR', '007');
                break;
        }
    }

    public function onLayout(): array
    {
        return [
            'approvals' => self::APPROVALS,
            'activeApproval' => $this->activeApproval,
            'current' => self::APPROVALS[$this->activeApproval],
            'simStep' => $this->simStep,
            'docNumber' => $this->docNumber,
            'docValue' => $this->docValue,
            'approver' => $this->approver,
            'rejectReason' => $this->session->get('app_sim_reason', ''),
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/approval-simulator.php';
    }
}
