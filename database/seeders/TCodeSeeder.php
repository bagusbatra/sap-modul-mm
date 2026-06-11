<?php

namespace Database\Seeders;

use App\Models\TCode;
use Illuminate\Database\Seeder;

class TCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tcodes = [
            [
                'code' => 'ME51N',
                'name' => 'Create Purchase Requisition',
                'module' => 'MM',
                'purpose' => 'Membuat Purchase Requisition (PR) sebagai dokumen permintaan pembelian internal sebelum proses procurement dimulai.',
                'related_tables' => 'EBAN',
                'flow' => "User\n↓\nME51N\n↓\nEBAN",
                'tips' => 'Pastikan Material Number, Plant, dan Quantity terisi dengan benar sebelum simpan.',
                'common_error' => 'Akun GL atau Cost Center tidak valid untuk item non-stock.',
            ],
            [
                'code' => 'ME52N',
                'name' => 'Change Purchase Requisition',
                'module' => 'MM',
                'purpose' => 'Mengubah data PR yang sudah dibuat, misalnya quantity, tanggal kebutuhan, atau release strategy.',
                'related_tables' => 'EBAN',
                'flow' => "User\n↓\nME52N\n↓\nEBAN (update)",
                'tips' => 'Perubahan pada item yang sudah di-release dapat memicu reset release strategy.',
                'common_error' => 'PR tidak bisa diubah karena sudah menjadi referensi Purchase Order.',
            ],
            [
                'code' => 'ME53N',
                'name' => 'Display Purchase Requisition',
                'module' => 'MM',
                'purpose' => 'Menampilkan detail PR tanpa melakukan perubahan, digunakan untuk review dan approval.',
                'related_tables' => 'EBAN',
                'flow' => "User\n↓\nME53N\n↓\nEBAN (read only)",
                'tips' => 'Gunakan untuk verifikasi status release sebelum membuat PO.',
                'common_error' => 'PR number tidak ditemukan jika salah input nomor.',
            ],
            [
                'code' => 'ME21N',
                'name' => 'Create Purchase Order',
                'module' => 'MM',
                'purpose' => 'Membuat Purchase Order (PO) ke vendor, dapat direferensikan dari PR (ME51N).',
                'related_tables' => 'EKKO, EKPO',
                'flow' => "User\n↓\nME21N\n↓\nEKKO (header) + EKPO (item)",
                'tips' => 'PO dapat dibuat dengan referensi PR untuk menjaga traceability dan source determination.',
                'common_error' => 'Vendor belum memiliki Purchasing Info Record sehingga harga tidak otomatis terisi.',
            ],
            [
                'code' => 'ME22N',
                'name' => 'Change Purchase Order',
                'module' => 'MM',
                'purpose' => 'Mengubah data PO seperti quantity, harga, tanggal pengiriman, atau menambah item baru.',
                'related_tables' => 'EKKO, EKPO',
                'flow' => "User\n↓\nME22N\n↓\nEKKO + EKPO (update)",
                'tips' => 'Perubahan harga setelah Goods Receipt dapat memengaruhi proses Invoice Verification (MIRO).',
                'common_error' => 'PO tidak bisa diubah karena sudah memiliki history Goods Receipt/Invoice.',
            ],
            [
                'code' => 'ME23N',
                'name' => 'Display Purchase Order',
                'module' => 'MM',
                'purpose' => 'Menampilkan detail PO termasuk history Goods Receipt dan Invoice (tab "Purchase Order History").',
                'related_tables' => 'EKKO, EKPO, EKBE',
                'flow' => "User\n↓\nME23N\n↓\nEKKO + EKPO + EKBE (read only)",
                'tips' => 'Tab Purchase Order History (EKBE) berguna untuk menelusuri status GR/IR.',
                'common_error' => 'PO number tidak ditemukan jika dokumen sudah di-archive.',
            ],
            [
                'code' => 'MIGO',
                'name' => 'Goods Movement (Goods Receipt)',
                'module' => 'MM',
                'purpose' => 'Mencatat penerimaan barang (Goods Receipt) terhadap PO, yang akan menambah stok di MARD dan membuat history di EKBE.',
                'related_tables' => 'EKBE, MARD, MSEG, MKPF',
                'flow' => "User\n↓\nMIGO\n↓\nEKPO (referensi) → MARD (update stok) + EKBE (history GR)",
                'tips' => 'Movement type 101 untuk Goods Receipt PO ke stok, 102 untuk reversal.',
                'common_error' => 'Quantity GR melebihi quantity PO (over-delivery tolerance) sehingga ditolak sistem.',
            ],
            [
                'code' => 'MIRO',
                'name' => 'Enter Incoming Invoice (Invoice Verification)',
                'module' => 'MM',
                'purpose' => 'Mencatat invoice/tagihan dari vendor berdasarkan PO dan/atau Goods Receipt (proses 3-way matching).',
                'related_tables' => 'EKBE, RBKP, RSEG',
                'flow' => "User\n↓\nMIRO\n↓\nEKPO + EKBE (referensi GR) → RBKP/RSEG (invoice document)",
                'tips' => 'Selisih harga/quantity antara PO, GR, dan Invoice akan masuk ke akun selisih (price/quantity variance).',
                'common_error' => 'Invoice diblokir karena selisih melebihi toleransi (tolerance limit) yang ditentukan.',
            ],
        ];

        foreach ($tcodes as $tcode) {
            TCode::updateOrCreate(['code' => $tcode['code']], $tcode);
        }
    }
}
