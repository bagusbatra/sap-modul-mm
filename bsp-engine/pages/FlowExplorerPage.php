<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

class FlowExplorerPage extends BspPage
{
    public string $title = 'Flow Explorer — SAP MM Business Processes';

    private string $activeFlow = 'procurement';

    private const FLOWS = [
        'procurement' => [
            'title' => 'Procurement Cycle (Siklus Pembelian)',
            'icon' => '🔄',
            'description' => 'Siklus procurement adalah proses inti SAP MM, dari identifikasi kebutuhan hingga pembayaran ke vendor. Proses ini melibatkan beberapa modul: MM (Purchasing), IM (Inventory Management), IV (Invoice Verification), dan FI (Payment).',
            'steps' => [
                ['step' => 1, 'name' => 'Identifikasi Kebutuhan', 'description' => 'Kebutuhan material diidentifikasi melalui MRP (Material Requirements Planning) atau permintaan manual dari user departemen.', 'tcode' => 'MD01/MD04', 'table' => 'EBAN', 'abap' => "CALL FUNCTION 'BAPI_REQUISITION_CREATE'\n  EXPORTING\n    NUMBER = lv_banfn\n  TABLES\n    RETURN = lt_return."],
                ['step' => 2, 'name' => 'Purchase Requisition (PR)', 'description' => 'PR dibuat secara manual (ME51N) atau otomatis dari MRP. PR berisi material, quantity, delivery date, dan plant.', 'tcode' => 'ME51N', 'table' => 'EBAN', 'abap' => "CALL FUNCTION 'BAPI_PR_CREATE'\n  EXPORTING\n    PRHEADER       = ls_header\n  TABLES\n    PRITEM         = lt_items\n    RETURN         = lt_return."],
                ['step' => 3, 'name' => 'Release Strategy (Persetujuan PR)', 'description' => 'PR dengan nilai di atas threshold memerlukan persetujuan (release). Release strategy menentukan siapa yang harus approve berdasarkan nilai, plant, atau material.', 'tcode' => 'ME55/ME54N', 'table' => 'EBAN, CEKKO', 'abap' => "CALL FUNCTION 'BAPI_PR_RELEASE'\n  EXPORTING\n    NUMBER      = lv_banfn\n    RELEASECODE = '01'\n  TABLES\n    RETURN      = lt_return."],
                ['step' => 4, 'name' => 'Source Determination (Pilih Sumber)', 'description' => 'Menentukan vendor berdasarkan info record (ME11), quotation (ME47), atau kontrak. Source list (ME01) dapat merekomendasikan vendor.', 'tcode' => 'ME11/ME47', 'table' => 'EINA, EINE', 'abap' => "SELECT * FROM eine\n  WHERE matnr = lv_matnr\n  ORDER BY netpr ASCENDING."],
                ['step' => 5, 'name' => 'Purchase Order (PO)', 'description' => 'PR dikonversi menjadi Purchase Order (ME21N). PO adalah kontrak legal dengan vendor berisi material, harga, terms, dan delivery schedule.', 'tcode' => 'ME21N', 'table' => 'EKKO, EKPO', 'abap' => "CALL FUNCTION 'BAPI_PO_CREATE1'\n  EXPORTING\n    POHEADER       = ls_header\n  TABLES\n    RETURN         = lt_return\n    POITEM         = lt_items."],
                ['step' => 6, 'name' => 'Goods Receipt (Penerimaan Barang)', 'description' => 'Barang diterima dari vendor. GR dicatat di MIGO, mengupdate stock dan menghasilkan material document. Nilai GR mengupdate akun persediaan.', 'tcode' => 'MIGO', 'table' => 'MKPF, MSEG', 'abap' => "CALL FUNCTION 'BAPI_GOODSMVT_CREATE'\n  EXPORTING\n    GOODSMVT_HEADER = ls_header\n    GOODSMVT_CODE   = ls_code\n  TABLES\n    GOODSMVT_ITEM   = lt_items\n    RETURN          = lt_return."],
                ['step' => 7, 'name' => 'Invoice Verification (Verifikasi Invoice)', 'description' => 'Invoice dari vendor diverifikasi (MIRO) — dicocokkan dengan PO dan GR. Selisih harga/quantity dapat memicu payment block.', 'tcode' => 'MIRO', 'table' => 'RBKP, RSEG', 'abap' => "CALL FUNCTION 'BAPI_INVOICE_CREATE'\n  EXPORTING\n    INVOICEDOCUMENTHEADERIN = ls_header\n  TABLES\n    INVOICEDOCUMENTITEMIN   = lt_items\n    RETURN                  = lt_return."],
                ['step' => 8, 'name' => 'Payment (Pembayaran)', 'description' => 'Setelah invoice diverifikasi, FI melakukan pembayaran ke vendor. Proses ini berada di modul FI (F110 - Automatic Payment).', 'tcode' => 'F110', 'table' => 'REGUT, REGUH', 'abap' => "CALL FUNCTION 'F110_CREATE_PROPOSAL'\n  EXPORTING\n    I_PARAM = ls_param\n  TABLES\n    T_FIMSG = lt_msg."],
            ],
        ],
        'release_strategy' => [
            'title' => 'Release Strategy (Strategi Persetujuan)',
            'icon' => '✅',
            'description' => 'Release strategy adalah mekanisme approval di SAP MM yang memastikan dokumen pembelian (PR/PO) mendapat persetujuan dari otoritas yang sesuai sebelum diproses lebih lanjut. Strategi ini menggunakan workflow/SAP Business Workflow.',
            'steps' => [
                ['step' => 1, 'name' => 'Tentukan Karakteristik', 'description' => 'Karakteristik penentu release: nilai dokumen, plant, purchasing group, material type, atau kombinasi. Contoh: PR > 50 juta memerlukan approval Direktur.', 'tcode' => 'CL02', 'table' => 'CABN, CAWN', 'abap' => "CALL FUNCTION 'CLSM_SELECT_CHARACT'\n  EXPORTING\n    CLASS         = lv_class\n  TABLES\n    EXP_CHARACT   = lt_char\n    RETURN        = lt_return."],
                ['step' => 2, 'name' => 'Buat Classification', 'description' => 'Klasifikasikan dokumen ke dalam class release strategy berdasarkan karakteristik yang sudah ditentukan.', 'tcode' => 'CL01/CL02', 'table' => 'KLAH, SWOR', 'abap' => "CALL FUNCTION 'BAPI_CLASS_CREATE'\n  EXPORTING\n    CLASS       = lv_class\n    CLASSTYPE   = '032'\n  TABLES\n    RETURN      = lt_return."],
                ['step' => 3, 'name' => 'Definisi Release Strategy', 'description' => 'Buat release strategy dengan menentukan level-level approval. Setiap level memiliki release code yang menentukan siapa yang berhak approve.', 'tcode' => 'ME34 / OMCB', 'table' => 'CEPP* (T16FC, T16FG)', 'abap' => "CALL FUNCTION 'ME_REL_STRATEGY_SAVE'\n  EXPORTING\n    IS_STRATEGY = ls_strategy\n  TABLES\n    RETURN      = lt_return."],
                ['step' => 4, 'name' => 'Tentukan Release Code & Approver', 'description' => 'Setiap level memiliki release code. Release code diassign ke user/role tertentu sebagai approver.', 'tcode' => 'OMCB', 'table' => 'T16FC, T16FS', 'abap' => "CALL FUNCTION 'SUSR_USER_READ'\n  EXPORTING\n    USER_NAME = lv_uname\n  TABLES\n    RETURN    = lt_return."],
                ['step' => 5, 'name' => 'Simulasi Release', 'description' => 'Saat PR/PO dibuat, sistem mengevaluasi karakteristik → menentukan strategy → menentukan level mana yang harus approve → user di level tersebut menerima workflow item.', 'tcode' => 'ME54N / ME55', 'table' => 'EBAN / EKKO', 'abap' => "CALL FUNCTION 'BAPI_PR_RELEASE'\n  EXPORTING\n    NUMBER      = lv_banfn\n    RELEASECODE = lv_code\n  TABLES\n    RETURN      = lt_return."],
            ],
        ],
        'material_master' => [
            'title' => 'Material Master Process',
            'icon' => '📦',
            'description' => 'Proses pembuatan dan pemeliharaan data master material — fondasi dari semua transaksi MM. Material harus memiliki data master sebelum dapat dibeli, diproduksi, atau dijual.',
            'steps' => [
                ['step' => 1, 'name' => 'Tentukan Material Type', 'description' => 'Material type (MTART) menentukan view yang muncul, nomor range, dan pengaturan akuntansi. Contoh: ROHR = Raw Material, HALB = Semi-Finished, FERT = Finished Good.', 'tcode' => 'MM01', 'table' => 'MARA-MTART', 'abap' => "DATA: BEGIN OF ls_mara,\n        matnr TYPE mara-matnr,\n        mtart TYPE mara-mtart,\n      END OF ls_mara."],
                ['step' => 2, 'name' => 'Basic Data 1 & 2', 'description' => 'Data dasar material: deskripsi, base unit of measure, weight, volume, dan industry sector.', 'tcode' => 'MM01', 'table' => 'MARA', 'abap' => "ls_headdata-material = lv_matnr.\nls_headdata-industry_sector = 'M'.\nls_headdata-matl_type = 'ROHR'."],
                ['step' => 3, 'name' => 'Plant Data / Storage', 'description' => 'Data spesifik per plant: MRP type, procurement type, purchasing group, dan data storage location.', 'tcode' => 'MM01', 'table' => 'MARC, MARD', 'abap' => "ls_plantdata-plant = lv_werks.\nls_plantdata-prod_prof = 'X'.\nCALL FUNCTION 'BAPI_MATERIAL_SAVEDATA'."],
                ['step' => 4, 'name' => 'Purchasing Data', 'description' => 'Data purchasing: purchasing group, toleransi under/over delivery, shipping instructions.', 'tcode' => 'MM01', 'table' => 'MARC', 'abap' => "ls_purchasingdata-purgroup = '001'.\nls_purchasingdata-pur_status = 'X'."],
                ['step' => 5, 'name' => 'Accounting / Valuation', 'description' => 'Data valuation: price control (S = Standard, V = Moving Average), harga standar, price unit.', 'tcode' => 'MM01', 'table' => 'MBEW', 'abap' => "ls_accountingdata-price_ctrl = 'S'.\nls_accountingdata-price_unit = '1'."],
            ],
        ],
        'inventory' => [
            'title' => 'Inventory Management (Manajemen Persediaan)',
            'icon' => '📋',
            'description' => 'Proses manajemen persediaan mencakup semua pergerakan barang: goods receipt, goods issue, transfer posting, dan stock transfer. Setiap pergerakan dicatat dengan movement type tertentu.',
            'steps' => [
                ['step' => 1, 'name' => 'Goods Receipt (GR)', 'description' => 'Penerimaan barang dari vendor (terkait PO) atau dari produksi. Movement type 101 = GR ke PO, 102 = reversal GR.', 'tcode' => 'MIGO', 'table' => 'MKPF, MSEG', 'abap' => "CALL FUNCTION 'BAPI_GOODSMVT_CREATE'\n  EXPORTING\n    GOODSMVT_CODE   = VALUE bapi2017_gm_code( gm_code = '01' )\n  TABLES\n    GOODSMVT_ITEM   = lt_items\n    RETURN          = lt_return."],
                ['step' => 2, 'name' => 'Goods Issue (GI)', 'description' => 'Pengeluaran barang untuk produksi (261), ke cost center (201), atau untuk sample. Mengurangi stock dan membebankan biaya ke cost object.', 'tcode' => 'MIGO', 'table' => 'MKPF, MSEG', 'abap' => "CALL FUNCTION 'BAPI_GOODSMVT_CREATE'\n  EXPORTING\n    GOODSMVT_CODE   = VALUE bapi2017_gm_code( gm_code = '03' )\n  TABLES\n    GOODSMVT_ITEM   = lt_items\n    RETURN          = lt_return."],
                ['step' => 3, 'name' => 'Transfer Posting', 'description' => 'Memindahkan stock antar storage location dalam plant yang sama (311) atau antar plant (301).', 'tcode' => 'MB1B', 'table' => 'MARD, MSEG', 'abap' => "CALL FUNCTION 'BAPI_GOODSMVT_CREATE'\n  EXPORTING\n    GOODSMVT_CODE   = VALUE bapi2017_gm_code( gm_code = '04' )\n  TABLES\n    GOODSMVT_ITEM   = lt_items\n    RETURN          = lt_return."],
                ['step' => 4, 'name' => 'Stock Overview', 'description' => 'Cek stock material menggunakan MMBE atau MB5B. Melihat stock per plant, storage location, batch, dan special stock.', 'tcode' => 'MMBE/MB5B', 'table' => 'MARD, MARC', 'abap' => "CALL FUNCTION 'BAPI_MATERIAL_STOCK_GETLIST'\n  EXPORTING\n    MATERIAL = lv_matnr\n  TABLES\n    RETURN   = lt_return."],
            ],
        ],
        'invoice' => [
            'title' => 'Invoice Verification (Verifikasi Faktur)',
            'icon' => '📄',
            'description' => 'Proses verifikasi invoice yang diterima dari vendor. Invoice dicocokkan dengan PO dan Goods Receipt untuk memastikan kebenaran quantity, harga, dan nilai.',
            'steps' => [
                ['step' => 1, 'name' => 'Terima Invoice', 'description' => 'Invoice dari vendor diterima oleh departemen pembelian/akuntansi. Data invoice direkam dengan referensi ke PO.', 'tcode' => 'MIRO', 'table' => 'RBKP, RSEG', 'abap' => "CALL FUNCTION 'BAPI_INVOICE_CREATE'\n  EXPORTING\n    INVOICEDOCUMENTHEADERIN = ls_header\n  TABLES\n    RETURN                  = lt_return."],
                ['step' => 2, 'name' => 'Cocokkan dengan PO', 'description' => 'Sistem melakukan three-way matching: Invoice vs PO vs GR. Selisih harga lebih dari toleransi akan memicu payment block.', 'tcode' => 'MIRO', 'table' => 'EKBE, RBKP', 'abap' => "SELECT * FROM ekbe\n  WHERE ebeln = lv_ebeln\n    AND ebelp = lv_ebelp\n    AND vgabe = '1'."],
                ['step' => 3, 'name' => 'Posting Invoice', 'description' => 'Jika cocok, invoice diposting. Sistem menghasilkan invoice document number dan update akuntansi (GR/IR clearing).', 'tcode' => 'MIRO', 'table' => 'RBKP, RSEG', 'abap' => "CALL FUNCTION 'BAPI_INVOICE_POST'\n  EXPORTING\n    INVOICEDOCUMENTNUMBER = lv_belnr\n  TABLES\n    RETURN                = lt_return."],
                ['step' => 4, 'name' => 'Payment Block / Release', 'description' => 'Jika ada selisih, invoice dapat diposting dengan payment block. Setelah direview dan disetujui, payment block direlease.', 'tcode' => 'MRBR', 'table' => 'RBKP, REGUH', 'abap' => "CALL FUNCTION 'BAPI_INVOICE_RELEASEPAYMENT'\n  EXPORTING\n    INVOICEDOCUMENTNUMBER = lv_belnr\n    FISCALYEAR            = lv_gjahr\n  TABLES\n    RETURN                = lt_return."],
            ],
        ],
    ];

    public function onInitialization(): void
    {
        $flow = (string) $this->input('flow', 'procurement');
        if (isset(self::FLOWS[$flow])) {
            $this->activeFlow = $flow;
        }
    }

    public function onLayout(): array
    {
        return [
            'flows' => self::FLOWS,
            'activeFlow' => $this->activeFlow,
            'current' => self::FLOWS[$this->activeFlow],
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/flow-explorer.php';
    }
}
