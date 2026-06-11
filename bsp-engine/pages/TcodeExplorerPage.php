<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

class TcodeExplorerPage extends BspPage
{
    public string $title = 'TCode Explorer — SAP MM';

    private array $tcodes;
    private string $selectedModule = '';
    private ?array $selectedTcode = null;

    private const TCODE_DATA = [
        'MM01' => [
            'module' => 'Material Master',
            'description' => 'Create Material Master (Anlegen Materialstamm)',
            'tables' => ['MARA' => 'General Material Data', 'MAKT' => 'Material Descriptions', 'MARC' => 'Plant Data', 'MARD' => 'Storage Location Data', 'MBEW' => 'Valuation Data'],
            'business_process' => 'Membuat data master material baru yang mencakup data dasar, data plant, data storage location, data purchasing, data accounting, dan data classification. Proses ini adalah fondasi dari semua transaksi MM karena material harus ada sebelum dapat dibeli, diproduksi, atau dijual.',
            'flow_logic' => 'Input data dasar → Input data plant/storage → Input data purchasing → Input data accounting → Simpan. Validasi dilakukan per screen sequence berdasarkan material type dan industry sector.',
            'source_code' => "CALL FUNCTION 'BAPI_MATERIAL_SAVEDATA'\n  EXPORTING\n    HEADDATA            = ls_headdata\n    CLIENTDATA          = ls_clientdata\n    PLANTDATA           = ls_plantdata\n    STORAGELOCATIONDATA = ls_storagelocationdata\n  TABLES\n    RETURN              = lt_return.",
        ],
        'MM02' => [
            'module' => 'Material Master',
            'description' => 'Change Material Master (Ändern Materialstamm)',
            'tables' => ['MARA', 'MAKT', 'MARC', 'MARD', 'MBEW'],
            'business_process' => 'Mengubah data master material yang sudah ada. Dapat mengubah data di berbagai area (basic data, plant data, storage data, dll) tergantung otorisasi user.',
            'flow_logic' => 'Masukkan material → Pilih view yang akan diubah → Ubah data → Simpan. Audit log mencatat perubahan.',
            'source_code' => "CALL FUNCTION 'BAPI_MATERIAL_SAVEDATA'\n  EXPORTING\n    HEADDATA       = ls_headdata\n    CLIENTDATA     = ls_clientdata\n  TABLES\n    RETURN         = lt_return.",
        ],
        'MM03' => [
            'module' => 'Material Master',
            'description' => 'Display Material Master (Anzeigen Materialstamm)',
            'tables' => ['MARA', 'MAKT', 'MARC', 'MARD', 'MBEW'],
            'business_process' => 'Menampilkan data master material secara detail. Mode display (read-only) untuk melihat seluruh informasi material.',
            'flow_logic' => 'Masukkan material → Pilih view → Sistem menampilkan data dari berbagai tabel.',
            'source_code' => "CALL FUNCTION 'BAPI_MATERIAL_GET_DETAIL'\n  EXPORTING\n    MATERIAL = lv_matnr\n  TABLES\n    RETURN   = lt_return.",
        ],
        'ME11' => [
            'module' => 'Purchasing — Info Record',
            'description' => 'Create Purchasing Info Record',
            'tables' => ['EINA' => 'Info Record: Purchasing Data', 'EINE' => 'Info Record: Purchasing Organization Data'],
            'business_process' => 'Membuat info record pembelian yang menyimpan data kesepakatan antara perusahaan dan vendor untuk material tertentu, termasuk harga, terms of delivery, dan informasi purchasing organization.',
            'flow_logic' => 'Masukkan Material + Vendor → Masukkan Purchasing Org + Plant → Data umum → Data purchasing → Data kondisi harga → Simpan.',
            'source_code' => "CALL FUNCTION 'BAPI_INFORECORD_CREATE'\n  EXPORTING\n    PURCHASEINFOCORD = ls_inforecord\n  TABLES\n    RETURN           = lt_return.",
        ],
        'ME12' => [
            'module' => 'Purchasing — Info Record',
            'description' => 'Change Purchasing Info Record',
            'tables' => ['EINA', 'EINE'],
            'business_process' => 'Mengubah data info record pembelian yang sudah ada, seperti harga terbaru, lead time, atau kondisi pembelian lainnya.',
            'flow_logic' => 'Masukkan Info Record → Ubah data → Simpan. Perubahan harga dapat menggunakan kondisi (condition).',
            'source_code' => "CALL FUNCTION 'BAPI_INFORECORD_CHANGE'\n  EXPORTING\n    PURCHASEINFOCORD = ls_inforecord\n  TABLES\n    RETURN           = lt_return.",
        ],
        'ME13' => [
            'module' => 'Purchasing — Info Record',
            'description' => 'Display Purchasing Info Record',
            'tables' => ['EINA', 'EINE'],
            'business_process' => 'Menampilkan detail info record pembelian.',
            'flow_logic' => 'Masukkan Info Record → Sistem menampilkan data dari EINA/EINE.',
            'source_code' => "CALL FUNCTION 'BAPI_INFORECORD_GETDETAIL'\n  EXPORTING\n    PURCHASEINFOCORD = lv_infnr\n  TABLES\n    RETURN           = lt_return.",
        ],
        'ME51N' => [
            'module' => 'Purchasing — PR',
            'description' => 'Create Purchase Requisition',
            'tables' => ['EBAN' => 'Purchase Requisition', 'EBKN' => 'PR Account Assignment'],
            'business_process' => 'Membuat Purchase Requisition (PR) — permintaan pembelian internal. PR bisa dibuat untuk material dengan atau tanpa material master, untuk jasa, atau untuk konsumsi. Proses awal dari siklus procurement.',
            'flow_logic' => 'Masukkan material/jasa → Tentukan quantity, delivery date, plant → Account assignment (untuk konsumsi) → Simpan. PR dapat langsung dirilis (release) atau melalui release strategy.',
            'source_code' => "CALL FUNCTION 'BAPI_PR_CREATE'\n  EXPORTING\n    NUMBER         = lv_banfn\n    PRHEADER       = ls_header\n  TABLES\n    PRITEM         = lt_items\n    RETURN         = lt_return.",
        ],
        'ME52N' => [
            'module' => 'Purchasing — PR',
            'description' => 'Change Purchase Requisition',
            'tables' => ['EBAN', 'EBKN'],
            'business_process' => 'Mengubah Purchase Requisition yang sudah ada sebelum dirilis menjadi Purchase Order.',
            'flow_logic' => 'Cari PR → Ubah item → Simpan. Perubahan terbatas jika PR sudah dirilis sebagian.',
            'source_code' => "CALL FUNCTION 'BAPI_PR_CHANGE'\n  EXPORTING\n    NUMBER    = lv_banfn\n    PRHEADER  = ls_header\n  TABLES\n    PRITEM    = lt_items\n    RETURN    = lt_return.",
        ],
        'ME53N' => [
            'module' => 'Purchasing — PR',
            'description' => 'Display Purchase Requisition',
            'tables' => ['EBAN', 'EBKN'],
            'business_process' => 'Menampilkan detail Purchase Requisition.',
            'flow_logic' => 'Masukkan nomor PR → Sistem menampilkan data header dan item.',
            'source_code' => "CALL FUNCTION 'BAPI_PR_GETDETAIL'\n  EXPORTING\n    NUMBER = lv_banfn\n  TABLES\n    RETURN = lt_return.",
        ],
        'ME55' => [
            'module' => 'Purchasing — PR',
            'description' => 'Collective Release of Purchase Requisitions',
            'tables' => ['EBAN', 'CEPP*' => 'Release Strategy'],
            'business_process' => 'Release (persetujuan) PR secara kolektif. Pengguna dapat memilih beberapa PR sekaligus dan menyetujui/menolaknya dalam satu layar.',
            'flow_logic' => 'Filter PR → Pilih item → Approve/Reject → Sistem update release status.',
            'source_code' => "LOOP AT lt_pr INTO ls_pr.\n  CALL FUNCTION 'BAPI_PR_RELEASE'\n    EXPORTING\n      NUMBER           = ls_pr-banfn\n      RELEASECODE      = '01'\n    TABLES\n      RETURN           = lt_return.\nENDLOOP.",
        ],
        'ME21N' => [
            'module' => 'Purchasing — PO',
            'description' => 'Create Purchase Order',
            'tables' => ['EKKO' => 'PO Header', 'EKPO' => 'PO Item', 'EKET' => 'Schedule Line'],
            'business_process' => 'Membuat Purchase Order (PO) — dokumen pembelian resmi ke vendor. PO dapat dibuat dengan referensi dari PR, contract, atau tanpa referensi. Ini adalah kontrak legal antara perusahaan dan vendor.',
            'flow_logic' => 'Pilih vendor → Masukkan material/jasa → Tentukan quantity, harga, delivery schedule → Account assignment → Tax → Simpan. PO bisa dari referensi PR (lebih umum).',
            'source_code' => "CALL FUNCTION 'BAPI_PO_CREATE1'\n  EXPORTING\n    POHEADER       = ls_header\n    POHEADERX      = ls_headerx\n  TABLES\n    RETURN         = lt_return\n    POITEM         = lt_items\n    POITEMX        = lt_itemsx.",
        ],
        'ME22N' => [
            'module' => 'Purchasing — PO',
            'description' => 'Change Purchase Order',
            'tables' => ['EKKO', 'EKPO', 'EKET'],
            'business_process' => 'Mengubah Purchase Order yang sudah ada. Perubahan terbatas tergantung status PO (belum/telah diterbitkan, goods receipt, invoice).',
            'flow_logic' => 'Masukkan nomor PO → Ubah item/schedule → Simpan. Perubahan harga dapat menggunakan kondisi.',
            'source_code' => "CALL FUNCTION 'BAPI_PO_CHANGE'\n  EXPORTING\n    PURCHASEORDER = lv_ebeln\n    POHEADER      = ls_header\n  TABLES\n    RETURN        = lt_return\n    POITEM        = lt_items.",
        ],
        'ME23N' => [
            'module' => 'Purchasing — PO',
            'description' => 'Display Purchase Order',
            'tables' => ['EKKO', 'EKPO', 'EKET', 'EKBE' => 'PO History'],
            'business_process' => 'Menampilkan detail Purchase Order termasuk header, item, schedule lines, kondisi harga, dan history pembelian.',
            'flow_logic' => 'Masukkan nomor PO → Sistem menampilkan data dari EKKO/EKPO/EKET/EKBE.',
            'source_code' => "CALL FUNCTION 'BAPI_PO_GETDETAIL'\n  EXPORTING\n    PURCHASEORDER = lv_ebeln\n  TABLES\n    RETURN        = lt_return.",
        ],
        'ME28' => [
            'module' => 'Purchasing — PO',
            'description' => 'Release Purchase Orders',
            'tables' => ['EKKO', 'CEPPO*' => 'PO Release Strategy'],
            'business_process' => 'Release (persetujuan) Purchase Order melalui release strategy. PO dengan nilai tertentu memerlukan persetujuan dari otoritas yang lebih tinggi.',
            'flow_logic' => 'PO dibuat → Release strategy menentukan level approval → Approver tiap level menyetujui/menolak → PO aktif jika semua level disetujui.',
            'source_code' => "CALL FUNCTION 'BAPI_PO_RELEASE'\n  EXPORTING\n    PURCHASEORDER = lv_ebeln\n    RELEASECODE   = lv_rel_code\n  TABLES\n    RETURN        = lt_return.",
        ],
        'ME41' => [
            'module' => 'Purchasing — RFQ',
            'description' => 'Create RFQ (Request for Quotation)',
            'tables' => ['EKKO' => 'RFQ Header', 'EKPO' => 'RFQ Item'],
            'business_process' => 'Membuat Request for Quotation (RFQ) — permintaan penawaran harga ke beberapa vendor sekaligus. Digunakan untuk mendapatkan harga terbaik.',
            'flow_logic' => 'Masukkan material → Tentukan vendor → Deadline penawaran → Kirim RFQ → Vendor mengirim quotation.',
            'source_code' => "CALL FUNCTION 'BAPI_REQUISITION_CREATE'\n  EXPORTING\n    NUMBER = lv_banfn\n  TABLES\n    RETURN = lt_return.",
        ],
        'ME47' => [
            'module' => 'Purchasing — RFQ',
            'description' => 'Maintain Quotation',
            'tables' => ['EKKO', 'EKPO'],
            'business_process' => 'Mencatat penawaran harga (quotation) yang diterima dari vendor sebagai respon atas RFQ.',
            'flow_logic' => 'Pilih RFQ → Masukkan quotation dari vendor → Harga, delivery time, terms → Simpan.',
            'source_code' => "CALL FUNCTION 'BAPI_QUOTATION_CREATE'\n  EXPORTING\n    QUOTATION = ls_quotation\n  TABLES\n    RETURN    = lt_return.",
        ],
        'ME49' => [
            'module' => 'Purchasing — RFQ',
            'description' => 'Price Comparison List',
            'tables' => ['EKKO', 'EKPO'],
            'business_process' => 'Membandingkan penawaran harga dari berbagai vendor secara side-by-side untuk memilih vendor terbaik.',
            'flow_logic' => 'Pilih RFQ → Sistem membandingkan quotation → Tampilkan perbandingan harga dan kondisi → Pilih vendor.',
            'source_code' => "SELECT * FROM eina INTO ls_eina\n  WHERE matnr = lv_matnr\n  ORDER BY netpr.",
        ],
        'MIGO' => [
            'module' => 'Inventory Management',
            'description' => 'Goods Movement (Ein-/Ausgang)',
            'tables' => ['MKPF' => 'Material Document Header', 'MSEG' => 'Material Document Item'],
            'business_process' => 'Mencatat semua pergerakan barang: goods receipt (GR), goods issue (GI), transfer posting, dan stock transfer. Setiap movement menghasilkan material document.',
            'flow_logic' => 'Pilih movement type (GR/GI/Transfer) → Masukkan material, quantity, plant/storage → Referensi PO (untuk GR) → Simpan → Material document terbit.',
            'source_code' => "CALL FUNCTION 'BAPI_GOODSMVT_CREATE'\n  EXPORTING\n    GOODSMVT_HEADER = ls_header\n    GOODSMVT_CODE   = ls_code\n  TABLES\n    GOODSMVT_ITEM   = lt_items\n    RETURN          = lt_return.",
        ],
        'MB1B' => [
            'module' => 'Inventory Management',
            'description' => 'Transfer Posting',
            'tables' => ['MKPF', 'MSEG'],
            'business_process' => 'Transfer posting barang dari satu plant/storage ke plant/storage lain, atau perubahan status material (misal dari unrestricted ke quality inspection).',
            'flow_logic' => 'Pilih movement type (3xx untuk transfer) → Masukkan material from/to → Simpan.',
            'source_code' => "CALL FUNCTION 'BAPI_GOODSMVT_CREATE'\n  EXPORTING\n    GOODSMVT_HEADER = ls_header\n    GOODSMVT_CODE   = ls_code\n  TABLES\n    GOODSMVT_ITEM   = lt_items\n    RETURN          = lt_return.",
        ],
        'MB5B' => [
            'module' => 'Inventory Management',
            'description' => 'Stock Overview (Bestandsliste)',
            'tables' => ['MARD' => 'Storage Location Stock', 'MARC' => 'Plant Stock', 'MSKU' => 'Special Stock'],
            'business_process' => 'Menampilkan overview stock material per plant, storage location, batch, dan special stock (konsinyasi, project).',
            'flow_logic' => 'Masukkan material → Pilih plant → Sistem menampilkan stock dari MARD/MARC/MSKU.',
            'source_code' => "SELECT mard~werks, mard~lgort, mard~labst\n  FROM mard\n  WHERE mard~matnr = lv_matnr.",
        ],
        'MRKO' => [
            'module' => 'Invoice Verification',
            'description' => 'Invoice Verification (Rechnungsprüfung)',
            'tables' => ['RBKP' => 'Invoice Document Header', 'RSEG' => 'Invoice Document Item'],
            'business_process' => 'Verifikasi invoice dari vendor — mencocokkan invoice dengan PO dan goods receipt. Proses ini menghasilkan invoice document dan dapat memblokir pembayaran jika ada selisih.',
            'flow_logic' => 'Masukkan invoice vendor → Sistem cocokkan dengan PO/GR → Jika sesuai → Simpan → Invoice document terbit → Payment block jika perlu.',
            'source_code' => "CALL FUNCTION 'BAPI_INVOICE_CREATE'\n  EXPORTING\n    INVOICEDOCUMENTHEADERIN = ls_header\n  TABLES\n    INVOICEDOCUMENTITEMIN   = lt_items\n    RETURN                  = lt_return.",
        ],
        'MR8M' => [
            'module' => 'Invoice Verification',
            'description' => 'Cancel Invoice Document',
            'tables' => ['RBKP', 'RSEG'],
            'business_process' => 'Membatalkan (reverse) invoice document yang sudah diposting.',
            'flow_logic' => 'Masukkan invoice document → Sistem reverse → Storno document terbit.',
            'source_code' => "CALL FUNCTION 'BAPI_INVOICE_REVERSAL'\n  EXPORTING\n    INVOICEDOCUMENTNUMBER = lv_belnr\n    FISCALYEAR            = lv_gjahr\n  TABLES\n    RETURN                = lt_return.",
        ],
        'ME2L' => [
            'module' => 'Reporting',
            'description' => 'Purchasing Document by Vendor',
            'tables' => ['EKKO', 'EKPO'],
            'business_process' => 'Melaporkan semua dokumen pembelian (PO/Contract/Scheduling Agreement) berdasarkan vendor tertentu.',
            'flow_logic' => 'Masukkan vendor → Tentukan periode → Sistem menampilkan daftar dokumen.',
            'source_code' => "SELECT ekko~ebeln, ekko~bukrs, ekko~ekorg\n  FROM ekko\n  WHERE ekko~lifnr = lv_lifnr.",
        ],
        'ME2M' => [
            'module' => 'Reporting',
            'description' => 'Purchasing Document by Material',
            'tables' => ['EKKO', 'EKPO'],
            'business_process' => 'Melaporkan semua dokumen pembelian yang berkaitan dengan material tertentu.',
            'flow_logic' => 'Masukkan material → Sistem menampilkan daftar dokumen pembelian.',
            'source_code' => "SELECT ekpo~ebeln, ekpo~ebelp, ekpo~matnr\n  FROM ekpo\n  WHERE ekpo~matnr = lv_matnr.",
        ],
        'MMBE' => [
            'module' => 'Reporting',
            'description' => 'Stock Overview (Bestandsübersicht)',
            'tables' => ['MARD', 'MARC', 'MSKU', 'MSSQ'],
            'business_process' => 'Menampilkan stock material secara lengkap di semua plant dan storage location.',
            'flow_logic' => 'Masukkan material → Sistem menampilkan stock per plant.',
            'source_code' => "CALL FUNCTION 'BAPI_MATERIAL_STOCK_GETLIST'\n  EXPORTING\n    MATERIAL = lv_matnr\n  TABLES\n    RETURN   = lt_return.",
        ],
    ];

    private const MODULES = [
        'Material Master',
        'Purchasing — Info Record',
        'Purchasing — PR',
        'Purchasing — PO',
        'Purchasing — RFQ',
        'Inventory Management',
        'Invoice Verification',
        'Reporting',
    ];

    public function onInitialization(): void
    {
        $this->selectedModule = (string) $this->input('module', '');
        $selectedTcode = strtoupper(trim((string) $this->input('tcode', '')));

        $this->tcodes = self::TCODE_DATA;
        if ($this->selectedModule !== '') {
            $this->tcodes = array_filter($this->tcodes, fn($t) => $t['module'] === $this->selectedModule);
        }
        if ($selectedTcode !== '' && isset(self::TCODE_DATA[$selectedTcode])) {
            $this->selectedTcode = self::TCODE_DATA[$selectedTcode];
            $this->selectedTcode['tcode'] = $selectedTcode;
        }
    }

    public function onLayout(): array
    {
        return [
            'tcodes' => $this->tcodes,
            'modules' => self::MODULES,
            'selectedModule' => $this->selectedModule,
            'selectedTcode' => $this->selectedTcode,
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/tcode-explorer.php';
    }
}
