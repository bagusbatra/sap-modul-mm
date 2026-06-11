<?php

namespace Database\Seeders;

use App\Models\SapTable;
use Illuminate\Database\Seeder;

class SapTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tables = [
            [
                'table_name' => 'EBAN',
                'description' => 'Purchase Requisition (item PR)',
                'key_fields' => 'BANFN, BNFPO',
                'important_fields' => 'MATNR, WERKS, MENGE, BSART, FRGKZ',
                'relations' => "EBAN (Purchase Requisition)\n↓\nEKKO (PO Header, via EBAN-EBELN)\n↓\nEKPO (PO Item, via EBAN-EBELP)",
                'sample_query' => "SELECT BANFN, BNFPO, MATNR, WERKS, MENGE\nFROM EBAN\nWHERE WERKS = '1000' AND BSART = 'NB'",
                'business_purpose' => 'Menyimpan data permintaan pembelian (PR) sebagai titik awal proses procurement sebelum PO dibuat.',
            ],
            [
                'table_name' => 'EKKO',
                'description' => 'Purchasing Document Header (header PO/RFQ/Contract)',
                'key_fields' => 'EBELN',
                'important_fields' => 'BUKRS, BSART, LIFNR, EKORG, EKGRP, AEDAT',
                'relations' => "EKKO (Header)\n↓\nEKPO (Item, via EKKO-EBELN)\n↓\nEKBE (History GR/IR)",
                'sample_query' => "SELECT EBELN, BUKRS, LIFNR, BSART, AEDAT\nFROM EKKO\nWHERE LIFNR = '0000100123'",
                'business_purpose' => 'Menyimpan data header dokumen pembelian seperti vendor, tanggal, organisasi pembelian, dan jenis dokumen.',
            ],
            [
                'table_name' => 'EKPO',
                'description' => 'Purchasing Document Item (item PO/RFQ/Contract)',
                'key_fields' => 'EBELN, EBELP',
                'important_fields' => 'MATNR, WERKS, MENGE, NETPR, LOEKZ, ELIKZ',
                'relations' => "EKKO (Header)\n↓\nEKPO (Item)\n↓\nEKBE (History per item)",
                'sample_query' => "SELECT EBELN, EBELP, MATNR, MENGE, NETPR\nFROM EKPO\nWHERE EBELN = '4500001234'",
                'business_purpose' => 'Menyimpan detail item PO seperti material, plant, quantity, harga, dan status (deleted/final invoice).',
            ],
            [
                'table_name' => 'MARA',
                'description' => 'General Material Master Data',
                'key_fields' => 'MATNR',
                'important_fields' => 'MTART, MATKL, MEINS, BRGEW, NTGEW',
                'relations' => "MARA (General Data)\n↓\nMAKT (Description)\n↓\nMARD (Stock per Plant/Storage Location)",
                'sample_query' => "SELECT MATNR, MTART, MATKL, MEINS\nFROM MARA\nWHERE MTART = 'ROH'",
                'business_purpose' => 'Menyimpan data master material yang berlaku secara global (client level), seperti tipe material dan unit of measure.',
            ],
            [
                'table_name' => 'MAKT',
                'description' => 'Material Descriptions',
                'key_fields' => 'MATNR, SPRAS',
                'important_fields' => 'MAKTX',
                'relations' => "MARA (General Data)\n↓\nMAKT (Description per Language)",
                'sample_query' => "SELECT MATNR, MAKTX\nFROM MAKT\nWHERE SPRAS = 'EN' AND MATNR = '000000000100001'",
                'business_purpose' => 'Menyimpan deskripsi material dalam berbagai bahasa, digunakan untuk menampilkan nama material di laporan/transaksi.',
            ],
            [
                'table_name' => 'MARD',
                'description' => 'Storage Location Data for Material',
                'key_fields' => 'MATNR, WERKS, LGORT',
                'important_fields' => 'LABST, UMLME, INSME, SPEME',
                'relations' => "MARA (General Data)\n↓\nMARD (Stock per Plant & Storage Location)",
                'sample_query' => "SELECT MATNR, WERKS, LGORT, LABST\nFROM MARD\nWHERE WERKS = '1000' AND LABST > 0",
                'business_purpose' => 'Menyimpan data stok material per plant dan storage location, digunakan untuk inventory management (MIGO, stock report).',
            ],
            [
                'table_name' => 'EKBE',
                'description' => 'History per Purchasing Document (GR/IR History)',
                'key_fields' => 'EBELN, EBELP, ZEKKN, VGABE, GJAHR, BELNR, BUZEI',
                'important_fields' => 'BEWTP, MENGE, DMBTR, BUDAT',
                'relations' => "EKPO (PO Item)\n↓\nEKBE (History: Goods Receipt = VGABE 1, Invoice Receipt = VGABE 2)",
                'sample_query' => "SELECT EBELN, EBELP, VGABE, MENGE, DMBTR, BUDAT\nFROM EKBE\nWHERE EBELN = '4500001234'\nORDER BY BUDAT",
                'business_purpose' => 'Mencatat history pergerakan terhadap PO, terutama Goods Receipt (MIGO) dan Invoice Receipt (MIRO), digunakan untuk 3-way matching.',
            ],
        ];

        foreach ($tables as $table) {
            SapTable::updateOrCreate(['table_name' => $table['table_name']], $table);
        }
    }
}
