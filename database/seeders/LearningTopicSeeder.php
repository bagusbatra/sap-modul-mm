<?php

namespace Database\Seeders;

use App\Models\LearningTopic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LearningTopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $topics = [
            // SAP MM Fundamental
            [
                'category' => 'SAP MM Fundamental',
                'title' => 'Apa itu SAP',
                'order' => 1,
                'content' => "SAP (Systems, Applications, and Products in Data Processing) adalah software ERP (Enterprise Resource Planning) yang mengintegrasikan berbagai proses bisnis perusahaan—seperti finance, logistik, produksi, dan SDM—dalam satu sistem terpusat.\n\nDengan SAP, data antar departemen tersimpan di satu database sehingga informasi lebih akurat, real-time, dan tidak duplikat.",
            ],
            [
                'category' => 'SAP MM Fundamental',
                'title' => 'Apa itu SAP MM',
                'order' => 2,
                'content' => "SAP MM (Material Management) adalah modul SAP yang menangani proses pengelolaan material dan procurement, mulai dari permintaan pembelian (Purchase Requisition), pembelian (Purchase Order), penerimaan barang (Goods Receipt), hingga verifikasi invoice (Invoice Verification).\n\nModul ini terintegrasi erat dengan modul FI (Finance), SD (Sales & Distribution), dan PP (Production Planning).",
            ],
            [
                'category' => 'SAP MM Fundamental',
                'title' => 'Organizational Structure',
                'order' => 3,
                'content' => "Struktur organisasi SAP MM terdiri dari beberapa level:\n\n* **Client** - level tertinggi, mewakili satu perusahaan/grup\n* **Company Code** - entitas legal/akuntansi\n* **Plant** - lokasi fisik (pabrik/gudang)\n* **Storage Location** - sub-lokasi penyimpanan dalam plant\n* **Purchasing Organization** - unit yang bertanggung jawab atas procurement\n* **Purchasing Group** - buyer/group pembeli\n\nStruktur ini menentukan bagaimana data master dan transaksi dikelompokkan dan diotorisasi.",
            ],
            [
                'category' => 'SAP MM Fundamental',
                'title' => 'Plant',
                'order' => 4,
                'content' => "Plant adalah unit organisasi yang merepresentasikan lokasi fisik di mana material disimpan atau diproduksi (pabrik, gudang, kantor cabang).\n\nSetiap material memiliki data spesifik per plant (misalnya stok, MRP, valuation), yang disimpan terpisah dari data material global (MARA).",
            ],
            [
                'category' => 'SAP MM Fundamental',
                'title' => 'Storage Location',
                'order' => 5,
                'content' => "Storage Location adalah sub-divisi dari Plant yang merepresentasikan area penyimpanan fisik tertentu, misalnya gudang bahan baku, gudang barang jadi, atau area quality inspection.\n\nStok material dicatat per kombinasi Plant + Storage Location pada tabel MARD.",
            ],
            [
                'category' => 'SAP MM Fundamental',
                'title' => 'Purchasing Organization',
                'order' => 6,
                'content' => "Purchasing Organization (EKORG) adalah unit organisasi yang bertanggung jawab atas aktivitas pembelian, termasuk negosiasi kontrak dan penentuan harga dengan vendor.\n\nSatu Purchasing Organization dapat melayani satu atau beberapa plant, tergantung model organisasi perusahaan (centralized atau decentralized procurement).",
            ],

            // Master Data
            [
                'category' => 'Master Data',
                'title' => 'Material Master',
                'order' => 1,
                'content' => "Material Master adalah data utama tentang material/barang yang digunakan di seluruh proses logistik. Disimpan utamanya pada tabel **MARA** (data umum), **MAKT** (deskripsi), dan **MARD** (stok per plant/storage location).\n\nMaterial Master memiliki banyak \"view\" sesuai modul yang menggunakannya: Basic Data, Purchasing, Accounting, MRP, Sales, dll.",
            ],
            [
                'category' => 'Master Data',
                'title' => 'Vendor Master',
                'order' => 2,
                'content' => "Vendor Master menyimpan data supplier/pemasok, termasuk data umum (nama, alamat), data company code (akun rekonsiliasi/payment terms), dan data purchasing organization (currency, incoterms).\n\nVendor Master menjadi referensi pada pembuatan Purchase Order (EKKO-LIFNR).",
            ],
            [
                'category' => 'Master Data',
                'title' => 'Purchasing Info Record',
                'order' => 3,
                'content' => "Purchasing Info Record (PIR) menyimpan informasi hubungan antara material dan vendor tertentu, seperti harga terakhir, lead time, dan nomor material vendor.\n\nPIR digunakan sebagai sumber harga otomatis ketika membuat Purchase Order (ME21N).",
            ],
            [
                'category' => 'Master Data',
                'title' => 'Source List',
                'order' => 4,
                'content' => "Source List adalah daftar sumber pengadaan (vendor) yang valid untuk material tertentu pada periode tertentu, termasuk vendor mana yang menjadi sumber tetap (fixed source).\n\nSource List digunakan dalam proses Source Determination saat memproses Purchase Requisition.",
            ],

            // Procurement Process
            [
                'category' => 'Procurement Process',
                'title' => 'Procurement Process Flow',
                'order' => 1,
                'content' => "Alur procurement standar pada SAP MM:\n\n```\nPurchase Requisition (ME51N)\n        ↓\nSource Determination\n        ↓\nRFQ (Request for Quotation)\n        ↓\nQuotation (dari vendor)\n        ↓\nPurchase Order (ME21N)\n        ↓\nGoods Receipt (MIGO)\n        ↓\nInvoice Verification (MIRO)\n```\n\nSetiap tahap menghasilkan dokumen yang saling terhubung: PR (EBAN) → PO (EKKO/EKPO) → GR & Invoice (EKBE).",
            ],

            // Inventory Management
            [
                'category' => 'Inventory Management',
                'title' => 'Goods Movement & Stock Overview',
                'order' => 1,
                'content' => "Inventory Management mencatat seluruh pergerakan stok (goods movement) seperti Goods Receipt, Goods Issue, Transfer Posting, dan Stock Transfer melalui transaksi MIGO dengan berbagai movement type.\n\nStok hasil pergerakan ini tercermin pada tabel MARD (stok per plant/storage location) dan dicatat historinya pada MSEG/MKPF.",
            ],

            // Invoice Verification
            [
                'category' => 'Invoice Verification',
                'title' => 'Logistics Invoice Verification (LIV)',
                'order' => 1,
                'content' => "Invoice Verification (MIRO) adalah proses pencocokan invoice vendor terhadap PO dan/atau Goods Receipt (3-way matching: PO - GR - Invoice).\n\nJika ada selisih harga atau quantity di luar toleransi, invoice akan diblokir untuk pembayaran sampai selisih diselesaikan.",
            ],

            // Reporting
            [
                'category' => 'Reporting',
                'title' => 'Reporting Dasar SAP MM',
                'order' => 1,
                'content' => "Beberapa laporan dasar SAP MM:\n\n* **ME2M / ME2N** - Laporan PO per material/vendor\n* **MB52** - Stock overview per plant/storage location\n* **MB51** - Material document list (history pergerakan stok)\n* **ME80FN** - General analysis purchasing\n\nLaporan-laporan ini sebagian besar mengambil data dari EKKO, EKPO, EKBE, dan MARD.",
            ],
        ];

        foreach ($topics as $topic) {
            $topic['slug'] = Str::slug($topic['category'].' '.$topic['title']);
            LearningTopic::updateOrCreate(['slug' => $topic['slug']], $topic);
        }
    }
}
