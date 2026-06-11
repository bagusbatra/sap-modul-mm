<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

class TableExplorerPage extends BspPage
{
    public string $title = 'Table Explorer — SAP MM';

    private const TABLES = [
        'MARA' => [
            'module' => 'Material Master',
            'description' => 'General Material Data — data dasar material yang independen terhadap plant',
            'key_fields' => 'MANDT (Client), MATNR (Material Number)',
            'related_tcodes' => ['MM01', 'MM02', 'MM03'],
            'fields_example' => 'MATNR, MTART (Material Type), MBRSH (Industry Sector), MEINS (Base UoM), BRGEW (Gross Weight), NTGEW (Net Weight), VOLUM (Volume), VKORG (Sales Org)',
            'business_process' => 'Menyimpan data inti material yang berlaku di seluruh organisasi. Setiap material harus memiliki record di MARA sebelum dapat digunakan di modul manapun.',
            'flow_logic' => 'Saat material dibuat (MM01), data di MARA diisi pertama kali → kemudian data plant-specific di MARC, data storage di MARD, data valuation di MBEW, dll.',
            'source_code' => "SELECT SINGLE *\n  FROM mara\n  WHERE matnr = lv_matnr.\n\nIF sy-subrc = 0.\n  \" Material ditemukan\n  lv_mtart = mara-mtart.\nENDIF.",
        ],
        'MAKT' => [
            'module' => 'Material Master',
            'description' => 'Material Descriptions — teks deskripsi material dalam berbagai bahasa',
            'key_fields' => 'MANDT, MATNR, SPRAS (Language Key)',
            'related_tcodes' => ['MM01', 'MM02', 'MM03'],
            'fields_example' => 'MATNR, SPRAS, MAKTX (Description text), MAKTG (Description in uppercase)',
            'business_process' => 'Menyimpan deskripsi material dalam berbagai bahasa. Satu material bisa memiliki beberapa deskripsi dalam bahasa yang berbeda (ID, EN, dll).',
            'flow_logic' => 'Saat material dibuat, sistem meminta deskripsi material → disimpan di MAKT dengan SPRAS sesuai language user logon.',
            'source_code' => "SELECT maktx\n  FROM makt\n  WHERE matnr = lv_matnr\n    AND spras = sy-langu.\n\nIF sy-subrc <> 0.\n  \" Fallback ke bahasa Inggris\n  SELECT SINGLE maktx\n    FROM makt\n    WHERE matnr = lv_matnr\n      AND spras = 'E'.\nENDIF.",
        ],
        'MARC' => [
            'module' => 'Material Master',
            'description' => 'Plant Data for Material — data material spesifik per plant',
            'key_fields' => 'MANDT, MATNR, WERKS (Plant)',
            'related_tcodes' => ['MM01', 'MM02', 'MM03'],
            'fields_example' => 'MATNR, WERKS, DISMM (MRP Type), DISPO (MRP Controller), BESKZ (Procurement Type), PLIFZ (Planned Delivery Time), EKGRP (Purchasing Group), MAABC (ABC Indicator)',
            'business_process' => 'Menyimpan data yang spesifik untuk kombinasi material dan plant, seperti data MRP, data purchasing, data planning, dan data work scheduling.',
            'flow_logic' => 'Setelah data MARA diisi, sistem meminta data per plant → disimpan di MARC dengan WERKS sebagai key kedua.',
            'source_code' => "SELECT SINGLE dismm, dispo, beskz, ekgrp\n  FROM marc\n  WHERE matnr = lv_matnr\n    AND werks = lv_werks.",
        ],
        'MARD' => [
            'module' => 'Material Master',
            'description' => 'Storage Location Data for Material — stock per storage location',
            'key_fields' => 'MANDT, MATNR, WERKS, LGORT (Storage Location)',
            'related_tcodes' => ['MM01', 'MM02', 'MM03', 'MMBE', 'MB5B'],
            'fields_example' => 'MATNR, WERKS, LGORT, LABST (Unrestricted Stock), UMLME (Stock in Transfer), INSME (Quality Inspection Stock), EINME (Total Received Stock)',
            'business_process' => 'Menyimpan quantity stock material per storage location. Kolom LABST, UMLME, INSME mencerminkan stock aktual di masing-masing storage location.',
            'flow_logic' => 'Setiap goods movement (MIGO) mengupdate MARD secara realtime. Movement type menentukan kolom mana yang bertambah/berkurang.',
            'source_code' => "SELECT SUM( labst ) AS total_stock\n  FROM mard\n  WHERE matnr = lv_matnr\n    AND werks = lv_werks.",
        ],
        'MBEW' => [
            'module' => 'Material Master',
            'description' => 'Material Valuation — data valuation material',
            'key_fields' => 'MANDT, MATNR, BWKEY (Valuation Area)',
            'related_tcodes' => ['MM01', 'MM02', 'MM03', 'MR21'],
            'fields_example' => 'MATNR, BWKEY, VPRSV (Price Control Indicator), VERPR (Moving Average Price), STPRS (Standard Price), PEINH (Price Unit), EKALR (Material Origin)',
            'business_process' => 'Menyimpan data valuation material termasuk price control (Standard Price / Moving Average Price) dan harga aktual.',
            'flow_logic' => 'Saat goods receipt dengan PO, sistem menghitung ulang moving average price (MAP) jika price control = V (MAP).',
            'source_code' => "SELECT SINGLE vprsv, verpr, stprs\n  FROM mbew\n  WHERE matnr = lv_matnr\n    AND bwkey = lv_bwkey.",
        ],
        'EINA' => [
            'module' => 'Info Record',
            'description' => 'Info Record: General Data — data umum info record',
            'key_fields' => 'MANDT, INFNR (Info Record Number)',
            'related_tcodes' => ['ME11', 'ME12', 'ME13'],
            'fields_example' => 'INFNR, MATNR, LIFNR (Vendor), LOEKZ (Deletion Flag), LVORM (Deletion Flag for Purchasing Org)',
            'business_process' => 'Menyimpan data umum info record yang menghubungkan material dengan vendor. Info record menyimpan harga, terms, dan data historis pembelian.',
            'flow_logic' => 'Info record dibuat otomatis saat PO pertama kali atau manual via ME11. Digunakan sebagai source data harga saat membuat PO.',
            'source_code' => "SELECT SINGLE infnr, matnr, lifnr\n  FROM eina\n  WHERE matnr = lv_matnr\n    AND lifnr = lv_lifnr.",
        ],
        'EINE' => [
            'module' => 'Info Record',
            'description' => 'Info Record: Purchasing Organization Data — data per purchasing org',
            'key_fields' => 'MANDT, INFNR, EKORG (Purchasing Organization)',
            'related_tcodes' => ['ME11', 'ME12', 'ME13'],
            'fields_example' => 'INFNR, EKORG, WERKS, NETPR (Net Price), PEINH (Price Unit), APLFZ (Planned Delivery Time), WEBRE (GR-Based Invoice Verification)',
            'business_process' => 'Menyimpan data spesifik per purchasing organization untuk info record. Satu info record bisa memiliki data berbeda di tiap purchasing organization.',
            'flow_logic' => 'Saat PO dibuat, sistem membaca EINE untuk mendapatkan harga dan kondisi terakhir.',
            'source_code' => "SELECT SINGLE netpr, peinh, ekgrp\n  FROM eine\n  WHERE infnr = lv_infnr\n    AND ekorg = lv_ekorg.",
        ],
        'EBAN' => [
            'module' => 'Purchase Requisition',
            'description' => 'Purchase Requisition — data permintaan pembelian',
            'key_fields' => 'MANDT, BANFN (PR Number), BNFPO (PR Item)',
            'related_tcodes' => ['ME51N', 'ME52N', 'ME53N', 'ME55', 'ME54N'],
            'fields_example' => 'BANFN, BNFPO, BSART (Doc Type), MATNR, MENGE (Quantity), MEINS, WERKS, EKGRP, LFDAT (Delivery Date), PREIS (Price), TXZ01 (Short Text)',
            'business_process' => 'Menyimpan data Purchase Requisition — permintaan internal untuk pembelian barang/jasa. PR bisa dibuat manual atau otomatis dari MRP.',
            'flow_logic' => 'PR dibuat (manual/MRP) → Release strategy (jika perlu) → Konversi ke PO → PR ditutup / dikurangi quantity.',
            'source_code' => "SELECT banfn, bnfpo, matnr, menge, meins, werks\n  FROM eban\n  WHERE banfn = lv_banfn\n  ORDER BY bnfpo.",
        ],
        'EKKO' => [
            'module' => 'Purchase Order',
            'description' => 'Purchasing Document Header — header PO/Contract/Scheduling Agreement',
            'key_fields' => 'MANDT, EBELN (PO Number)',
            'related_tcodes' => ['ME21N', 'ME22N', 'ME23N', 'ME2L', 'ME28'],
            'fields_example' => 'EBELN, BSART (Doc Type), LIFNR (Vendor), BUKRS (Company Code), EKORG (Purchasing Org), EKGRP (Purchasing Group), WAERS (Currency), AEDAT (Created On)',
            'business_process' => 'Header dari setiap dokumen pembelian (PO, Contract, Scheduling Agreement). Berisi data yang berlaku untuk seluruh item dalam dokumen.',
            'flow_logic' => 'PO dibuat → Release → Goods receipt → Invoice verification → Payment. Status PO dilacak dari field-status di EKKO dan EKPO.',
            'source_code' => "SELECT SINGLE ebeln, bsart, lifnr, ekorg, waers\n  FROM ekko\n  WHERE ebeln = lv_ebeln.",
        ],
        'EKPO' => [
            'module' => 'Purchase Order',
            'description' => 'Purchasing Document Item — item PO',
            'key_fields' => 'MANDT, EBELN, EBELP (Item Number)',
            'related_tcodes' => ['ME21N', 'ME22N', 'ME23N'],
            'fields_example' => 'EBELN, EBELP, MATNR, MENGE, MEINS, NETPR (Net Price), PEINH, WERKS, LGORT, LOEKZ (Deletion Flag), BANFN (PR Number)',
            'business_process' => 'Item-level data untuk setiap dokumen pembelian. Berisi material, quantity, harga, plant, dan referensi ke dokumen sumber (PR/Contract).',
            'flow_logic' => 'Satu PO header (EKKO) bisa memiliki banyak item (EKPO). Goods receipt dan invoice verification di-post per item.',
            'source_code' => "SELECT ebeln, ebelp, matnr, menge, netpr, werks\n  FROM ekpo\n  WHERE ebeln = lv_ebeln\n  ORDER BY ebelp.",
        ],
        'EKBE' => [
            'module' => 'Purchase Order',
            'description' => 'PO History — histori pergerakan dokumen pembelian',
            'key_fields' => 'MANDT, EBELN, EBELP, VGABE (Document Category)',
            'related_tcodes' => ['ME23N', 'ME2M'],
            'fields_example' => 'EBELN, EBELP, VGABE, GJAHR (Fiscal Year), BELNR (Document Number), BUDAT (Posting Date), MENGE (Quantity), SHKZG (Debit/Credit)',
            'business_process' => 'Menyimpan histori setiap transaksi yang terkait dengan PO: goods receipt, invoice receipt, dan delivery. Memberikan gambaran lengkap siklus hidup PO.',
            'flow_logic' => 'Setiap goods receipt (MIGO) dan invoice (MIRO) menambahkan record ke EKBE. Quantity goods receipt dan invoice dapat dilihat dari sini.',
            'source_code' => "SELECT *\n  FROM ekbe\n  WHERE ebeln = lv_ebeln\n    AND ebelp = lv_ebelp\n  ORDER BY budat.",
        ],
        'EKET' => [
            'module' => 'Purchase Order',
            'description' => 'Schedule Line — jadwal pengiriman PO',
            'key_fields' => 'MANDT, EBELN, EBELP, ETENR (Schedule Line Number)',
            'related_tcodes' => ['ME21N', 'ME22N', 'ME23N'],
            'fields_example' => 'EBELN, EBELP, ETENR, EINDT (Delivery Date), SLMNG (Quantity), WEMNG (GR Quantity), AMOUNT (Value)',
            'business_process' => 'Menyimpan schedule/jadwal pengiriman untuk setiap item PO. Satu item PO bisa memiliki beberapa schedule line dengan tanggal pengiriman berbeda.',
            'flow_logic' => 'Saat PO dibuat, schedule line dihasilkan. Goods receipt mengurangi open quantity di schedule line yang sesuai.',
            'source_code' => "SELECT etenr, eindt, slmng, wemng\n  FROM eket\n  WHERE ebeln = lv_ebeln\n    AND ebelp = lv_ebelp\n  ORDER BY etenr.",
        ],
        'MKPF' => [
            'module' => 'Inventory',
            'description' => 'Material Document Header — header dokumen material',
            'key_fields' => 'MANDT, MBLNR (Material Document), MJAHR (Material Document Year)',
            'related_tcodes' => ['MIGO', 'MB1B', 'MB1C'],
            'fields_example' => 'MBLNR, MJAHR, BLDAT (Document Date), BUDAT (Posting Date), USNAM (User Name), TCODE (Transaction), BLART (Doc Type)',
            'business_process' => 'Header dari setiap dokumen pergerakan material. Setiap goods movement (receipt/issue/transfer) menghasilkan material document yang tercatat di sini.',
            'flow_logic' => 'Setiap transaksi MIGO → Buat material document (MKPF header + MSEG items) → Update MARD stock → Update EKBE (untuk GR terkait PO).',
            'source_code' => "SELECT SINGLE mblnr, mjahr, budat, usnam\n  FROM mkpf\n  WHERE mblnr = lv_mblnr\n    AND mjahr = lv_mjahr.",
        ],
        'MSEG' => [
            'module' => 'Inventory',
            'description' => 'Material Document Item — item dokumen material',
            'key_fields' => 'MANDT, MBLNR, MJAHR, ZEILE (Line Item)',
            'related_tcodes' => ['MIGO', 'MB1B', 'MB03'],
            'fields_example' => 'MBLNR, MJAHR, ZEILE, BWART (Movement Type), MATNR, WERKS, LGORT, MENGE (Quantity), MEINS, SHKZG (Debit/Credit Indicator), EBELN (PO Number)',
            'business_process' => 'Item-level data untuk material document. Mencatat material, quantity, plant, storage location, dan movement type. Referensi ke PO/PR juga disimpan di sini.',
            'flow_logic' => 'Movement type (BWART) menentukan dampak akuntansi dan stock update: 101 = GR ke PO, 201 = GI ke cost center, 301 = transfer plant-to-plant.',
            'source_code' => "SELECT mseg~matnr, mseg~menge, mseg~werks,\n       mseg~lgort, mseg~bwart\n  FROM mseg\n  WHERE mseg~mblnr = lv_mblnr\n    AND mseg~mjahr = lv_mjahr.",
        ],
        'RBKP' => [
            'module' => 'Invoice Verification',
            'description' => 'Invoice Document Header — header dokumen invoice',
            'key_fields' => 'MANDT, BELNR (Invoice Document), GJAHR (Fiscal Year)',
            'related_tcodes' => ['MIRO', 'MR8M', 'MRKO'],
            'fields_example' => 'BELNR, GJAHR, BLDAT, BUDAT, LIFNR (Vendor), BUKRS, WAERS, RMWWR (Invoice Amount in Document Currency), SKNTO (Cash Discount)',
            'business_process' => 'Header dari dokumen invoice yang diterima dari vendor. Mencatat jumlah invoice, vendor, dan status pembayaran.',
            'flow_logic' => 'Invoice dibuat (MIRO) → Cocokkan dengan PO/GR → Jika sesuai → Posting → Update EKBE → Payment dilakukan oleh FI.',
            'source_code' => "SELECT SINGLE belnr, gjahr, lifnr, bukrs,\n       rmwwr, waers\n  FROM rbdid\n  WHERE belnr = lv_belnr\n    AND gjahr = lv_gjahr.",
        ],
        'T024' => [
            'module' => 'Organizational Data',
            'description' => 'Purchasing Groups — master data purchasing group',
            'key_fields' => 'MANDT, EKGRP',
            'related_tcodes' => ['ME51N', 'ME21N', 'ME54N'],
            'fields_example' => 'EKGRP (Purchasing Group), EKNAM (Name), EKTEL (Phone Number)',
            'business_process' => 'Menyimpan data purchasing group — kelompok pembeli yang bertanggung jawab atas aktivitas pembelian tertentu.',
            'flow_logic' => 'Purchasing group ditentukan di material master (MARC-EKGRP) atau saat pembuatan PR/PO. Setiap transaksi pembelian membutuhkan purchasing group.',
            'source_code' => "SELECT ekgrp, eknam\n  FROM t024\n  WHERE ekgrp = lv_ekgrp.",
        ],
        'T001W' => [
            'module' => 'Organizational Data',
            'description' => 'Plants — master data plant',
            'key_fields' => 'MANDT, WERKS',
            'related_tcodes' => ['MM01', 'MM03', 'MMBE'],
            'fields_example' => 'WERKS (Plant), NAME1 (Name), KUNNR (Customer Number), LIFNR (Vendor Number)',
            'business_process' => 'Menyimpan data plant — lokasi fisik atau logis di mana material diproduksi, disimpan, atau diproses.',
            'flow_logic' => 'Plant adalah organisasi level tertinggi dalam logistik. Semua transaksi MM membutuhkan plant sebagai unit organisasi.',
            'source_code' => "SELECT SINGLE werks, name1\n  FROM t001w\n  WHERE werks = lv_werks.",
        ],
    ];

    private string $search = '';
    private string $selectedTable = '';
    private array $tables;

    public function onInitialization(): void
    {
        $this->search = trim((string) $this->input('search', ''));
        $selectedTable = strtoupper(trim((string) $this->input('table', '')));

        $this->tables = self::TABLES;
        if ($this->search !== '') {
            $this->tables = array_filter($this->tables, function ($t, $k) {
                $s = strtolower($this->search);
                return str_contains(strtolower($k), $s)
                    || str_contains(strtolower($t['description']), $s)
                    || str_contains(strtolower($t['module']), $s);
            }, ARRAY_FILTER_USE_BOTH);
        }
        if ($selectedTable !== '' && isset(self::TABLES[$selectedTable])) {
            $this->selectedTable = $selectedTable;
        }
    }

    public function onLayout(): array
    {
        $detail = $this->selectedTable !== '' ? self::TABLES[$this->selectedTable] : null;
        if ($detail !== null) {
            $detail['table_name'] = $this->selectedTable;
        }
        return [
            'tables' => $this->tables,
            'search' => $this->search,
            'detail' => $detail,
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/table-explorer.php';
    }
}
