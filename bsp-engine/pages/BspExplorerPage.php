<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

class BspExplorerPage extends BspPage
{
    public string $title = 'BSP Explorer — BSP Concepts for SAP MM';

    private static array $CONCEPTS = [
        'overview' => [
            'title' => 'Apa itu BSP?',
            'icon' => '🌐',
            'content' => [
                'Business Server Pages (BSP) adalah teknologi SAP untuk membangun aplikasi web yang terintegrasi langsung dengan sistem SAP. BSP memungkinkan developer membuat halaman HTML dinamis dengan logika ABAP di dalamnya — mirip seperti PHP atau JSP tetapi dengan akses penuh ke data dan fungsionalitas SAP.',
                'Dalam arsitektur SAP, BSP adalah bagian dari SAP NetWeaver Application Server (AS-ABAP). BSP Application terdiri dari kumpulan halaman (.htm) yang memiliki "Page with Flow Logic" — masing-masing halaman memiliki event handler: OnInitialization, OnInputProcessing, dan OnLayout.',
                'BSP sangat relevan untuk SAP MM karena memungkinkan pembuatan aplikasi web untuk transaksi pembelian, approval workflow, reporting, dan monitoring — tanpa perlu SAP GUI.',
            ],
        ],
        'page_lifecycle' => [
            'title' => 'BSP Page Lifecycle',
            'icon' => '🔄',
            'content' => [
                'Setiap BSP Page dengan Flow Logic memiliki tiga event handler yang dijalankan secara berurutan oleh runtime:',
            ],
            'events' => [
                ['event' => 'OnInitialization', 'description' => 'Dijalankan pertama kali setiap request (GET/POST). Digunakan untuk inisialisasi data, membaca parameter URL, atau memuat data master dari database. Di engine ini: onInitialization().'],
                ['event' => 'OnInputProcessing', 'description' => 'Dijalankan hanya saat POST (form submit). Digunakan untuk memproses input user, validasi, memanggil BAPI/FM, dan menentukan navigasi selanjutnya. Di engine ini: onInputProcessing().'],
                ['event' => 'OnLayout', 'description' => 'Dijalankan setelah processing. Bertanggung jawab menyiapkan data untuk template HTML dan merender halaman. Di engine ini: onLayout() + template().'],
            ],
            'sap_mm_example' => 'Contoh: Halaman Release PR → OnInitialization memuat data PR dari EBAN → OnInputProcessing memproses Approve/Reject → OnLayout mengirim data ke template HTML.',
        ],
        'okcode' => [
            'title' => 'OK-Code / Command Field',
            'icon' => '⌨️',
            'content' => [
                'OK-Code adalah mekanisme SAP untuk mengirim perintah dari UI ke server. Di SAP GUI, OK-Code diketik di command field. Di BSP, OK-Code dikirim sebagai field form (biasanya bernama okcode).',
                'Engine ini mendukung OK-Code style SAP: /n<page> untuk navigasi (seperti /nME21N), /nex untuk exit, serta tombol toolbar standar: Enter, Save, Back, Cancel.',
                'Dalam SAP MM, OK-Code digunakan untuk menjalankan transaksi, misalnya /nME51N untuk membuat PR, atau /nMIGO untuk goods movement.',
            ],
            'sap_mm_example' => 'Di BSP Release PR Simulator: tombol Approve mengirim OK-Code "approve" → onInputProcessing memanggil BAPI_PR_RELEASE → redirect ke list.',
        ],
        'session' => [
            'title' => 'Session & Application Data',
            'icon' => '🗂️',
            'content' => [
                'BSP Application memiliki session yang persisten selama user login — mirip session PHP. Data dapat disimpan sebagai attribute di Application Class atau Controller Class dan diakses dari halaman manapun.',
                'Data session mencakup: sy-uname (user login), sy-mandt (client), sy-sysid (system ID), sy-langu (language), serta custom data yang diset oleh developer.',
                'Engine ini menggunakan Session class yang menyediakan set/get/has/remove — analog dengan attribute BSP Application Class.',
            ],
            'sap_mm_example' => 'Session data dapat menyimpan PR yang sedang diproses, filter terakhir, atau preferensi user — sehingga konsisten antar halaman.',
        ],
        'message' => [
            'title' => 'Message Area (MESSAGE Statement)',
            'icon' => '💬',
            'content' => [
                'Di SAP, statement MESSAGE digunakan untuk menampilkan feedback ke user. Tipe message: S (Success — hijau), E (Error — merah), W (Warning — kuning), I (Information — biru). Message bersifat one-shot: sekali ditampilkan, langsung hilang.',
                'BSP dapat mengirim message dari server ke browser menggunakan mekanisme flash message — disimpan di session, ditampilkan sekali, lalu dihapus.',
                'Engine ini menerapkannya via MessageManager dengan metode addSuccess/addError/addWarning/addInfo yang setara dengan MESSAGE ... TYPE S/E/W/I.',
            ],
            'sap_mm_example' => 'Saat PR di-Approve, sistem mengirim: MESSAGE "PR 0010000001 telah di-approve" TYPE S. Jika gagal: TYPE E dengan penjelasan.',
        ],
        'navigation' => [
            'title' => 'Navigation Tree (Easy Access)',
            'icon' => '📂',
            'content' => [
                'SAP Easy Access adalah menu navigasi utama di SAP GUI. User dapat menjalankan transaksi dengan menavigasi menu tree — mirip dengan Start Menu di Windows.',
                'BSP Application dapat memiliki navigation tree sendiri yang didefinisikan di runtime repository. Setiap node bisa berupa folder (dapat diexpand) atau leaf (link ke halaman).',
                'Engine ini menggunakan config/navigation.php untuk mendefinisikan tree. Navigation class menyediakan getTree() dan findPath() untuk breadcrumb.',
            ],
            'sap_mm_example' => 'Menu SAP MM: Logistics → Materials Management → Purchasing → Purchase Requisition → ME51N - Create. Di BSP: folder "SAP MM Learning Platform" → subfolder → halaman.',
        ],
        'tcodes_mm' => [
            'title' => 'Transaction Codes (TCode) di SAP MM',
            'icon' => '🔑',
            'content' => [
                'Transaction Code (TCode) adalah shortcut untuk menjalankan program/transaksi SAP. Di SAP MM, setiap proses memiliki TCode-nya masing-masing. TCode terdiri dari 3-4 karakter (biasanya diawali ME, MM, MR, MB).',
                'Struktur TCode MM: ME* = Purchasing, MM* = Material Master, MR* = Invoice Verification, MB* = Inventory Management. TCode Z* = custom transaction.',
                'Di BSP Engine, setiap halaman memiliki TCode virtual: Z<NAMA_PAGE> yang ditampilkan di status bar — membantu pemula memahami konsep TCode.',
            ],
            'sap_mm_example' => 'ME51N = Create PR, ME21N = Create PO, MIGO = Goods Movement, MIRO = Invoice Receipt, MMBE = Stock Overview.',
        ],
        'tables_mm' => [
            'title' => 'SAP Tables & Data Dictionary',
            'icon' => '📊',
            'content' => [
                'Setiap data di SAP disimpan dalam tabel database. Tabel SAP memiliki prefix yang menunjukkan modul: MARA/MARC/MARD = Material, EKKO/EKPO = Purchasing, MKPF/MSEG = Inventory, RBKP/RSEG = Invoice.',
                'Struktur tabel SAP: MANDT (client) selalu menjadi key pertama. Tabel dihubungkan via foreign key relationship. Contoh: EKKO-EBELN ke EKPO-EBELN.',
                'Transaksi SE11 (Data Dictionary) digunakan untuk melihat definisi tabel. SE16N/SE16 untuk melihat data. Z-table dimulai dengan Z atau Y.',
            ],
            'sap_mm_example' => 'EBAN-* adalah tabel PR. Jika ingin menambah field custom (misal ZZRELSTATUS), buat append structure melalui SE11 dengan nama Z<APPEND>.',
        ],
    ];

    private string $activeConcept = 'overview';

    public function onInitialization(): void
    {
        $concept = (string) $this->input('concept', 'overview');
        if (isset(self::$CONCEPTS[$concept])) {
            $this->activeConcept = $concept;
        }
    }

    public function onLayout(): array
    {
        return [
            'concepts' => self::$CONCEPTS,
            'activeConcept' => $this->activeConcept,
            'current' => self::$CONCEPTS[$this->activeConcept],
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/bsp-explorer.php';
    }
}
