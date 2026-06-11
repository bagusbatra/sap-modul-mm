<?php

namespace App\Http\Controllers;

use App\Models\TCode;
use App\Models\SapTable;

class IntegrationController extends Controller
{
    public function index()
    {
        $tcodes = TCode::orderBy('code')->get()->keyBy('code');
        $tables = SapTable::orderBy('table_name')->get()->keyBy('table_name');

        $integrations = [
            'fi' => [
                'title' => 'MM ↔ FI (Financial Accounting)',
                'icon' => 'bi-currency-dollar',
                'color' => '#f59e0b',
                'gradient' => 'linear-gradient(135deg, #f59e0b, #f97316)',
                'summary' => 'Integrasi MM dengan FI adalah yang paling kritis karena setiap transaksi MM (penerimaan barang, penerimaan invoice) menghasilkan posting akuntansi secara real-time. Sistem menentukan akun GL secara otomatis berdasarkan material, plant, movement type, dan valuation class (account determination / OBYC).',
                'sections' => [
                    [
                        'title' => 'Invoice Verification (MIRO) → FI Document',
                        'body' => 'Setelah Goods Receipt dan menerima invoice dari vendor, proses MIRO melakukan 3-way matching (PO ↔ GR ↔ Invoice). Jika cocok, sistem membuat FI document dengan posting ke akun GR/IR clearing (side entry), akun persediaan, dan akun hutang vendor. Selisih harga/quantity akan diposting ke akun variance yang sudah ditentukan di OBYC.',
                        'tcodes' => 'MIRO, MR11, F.13, FB60, FBL1N',
                        'tables' => 'RBKP, RSEG, BSEG, BKPF, REGUH',
                    ],
                    [
                        'title' => 'Goods Receipt (MIGO) → Inventory Valuation',
                        'body' => 'Penerimaan barang (MIGO, movement type 101) akan menambah stok di MARD dan secara bersamaan membuat FI document: Debit akun persediaan (inventory) dan Credit akun GR/IR clearing. Nilai posting diambil dari purchase order (moving average price atau standard price tergantung valuation class).',
                        'tcodes' => 'MIGO, MB03, MB5L, MR11',
                        'tables' => 'MARD, MSEG, MKPF, BSEG',
                    ],
                    [
                        'title' => 'Account Determination (OBYC)',
                        'body' => 'Konfigurasi account determination (OBYC/transaction key) memetakan setiao movement type + valuation class ke akun GL yang sesuai. Contoh: Movement type 101 dengan valuation class 3000 (raw material) akan mem-posting ke akun persediaan bahan baku. Sedangkan movement type 201 (goods issue ke produksi) akan mem-posting ke akun konsumsi / cost center.',
                        'tcodes' => 'OBYC, OMWB, MR11, FBL3N',
                        'tables' => 'T030, T156, T030K',
                    ],
                ],
            ],
            'sd' => [
                'title' => 'MM ↔ SD (Sales & Distribution)',
                'icon' => 'bi-cart',
                'color' => '#3b82f6',
                'gradient' => 'linear-gradient(135deg, #3b82f6, #6366f1)',
                'summary' => 'Hubungan MM dengan SD terjadi terutama pada proses pengiriman barang ke customer. Stok material di plant (MM) menjadi dasar availability check (ATP) untuk sales order (SD). Ketika barang dikirim, terjadi goods issue yang mengurangi stok (MM) dan menghasilkan FI posting. Subcontracting juga menghubungkan SD dengan MM.',
                'sections' => [
                    [
                        'title' => 'ATP Check & Availability',
                        'body' => 'Saat SD membuat sales order (VA01), sistem melakukan ATP (Available-to-Promise) check ke MARD (stock per plant) dan MD04 (receipts/issues). Hasil ATP menunjukkan kuantitas barang yang tersedia untuk dijanjikan ke customer. Jika stok tidak cukup, sistem bisa membuat purchase requisition (PR) otomatis melalui MRP (PP → MM → SD cross-function).',
                        'tcodes' => 'VA01, VA02, MD04, CO09, MB5B',
                        'tables' => 'MARD, VBAK, VBAP, MARC, MDKP',
                    ],
                    [
                        'title' => 'Delivery & Goods Issue (MIGO/VL01N)',
                        'body' => 'Setelah sales order selesai, SD membuat delivery document (VL01N). Proses selanjutnya adalah goods issue (transfer order atau MIGO) yang mengurangi stok material di plant (MARD → LABST berkurang). Pergerakan stok ini menggunakan movement type 601 (goods issue for delivery). Setiap goods issue menghasilkan FI document untuk cost of goods sold (COGS) dan mengurangi persediaan.',
                        'tcodes' => 'VL01N, VL02N, MIGO, MB03, VF01',
                        'tables' => 'LIKP, LIPS, MARD, MSEG, BSEG',
                    ],
                    [
                        'title' => 'Subcontracting & Third-Party',
                        'body' => 'Ketika material dijual tetapi diproduksi oleh pihak ketiga (third-party order), SD membuat sales order yang menghasilkan purchase requisiton secara otomatis (melalui MRP atau direct procurement). Komponen material dikirim ke vendor subcontractor (movement type 541 — goods issue to subcontractor) dan setelah proses selesai, barang jadi diterima (goods receipt type 543).',
                        'tcodes' => 'ME21N, MIGO, VA01, ME2O',
                        'tables' => 'EKKO, EKPO, MARD, RESB',
                    ],
                ],
            ],
            'pp' => [
                'title' => 'MM ↔ PP (Production Planning)',
                'icon' => 'bi-gear',
                'color' => '#10b981',
                'gradient' => 'linear-gradient(135deg, #10b981, #34d399)',
                'summary' => 'MM dan PP terintegrasi sangat erat melalui MRP (Material Requirements Planning). PP merencanakan produksi berdasarkan BOM (Bill of Materials), lalu MM menyediakan material melalui procurement (make-to-stock) atau goods issue ke produksi. Hasil MRP menentukan kapan dan berapa banyak material yang harus dipesan (procurement proposal → PR).',
                'sections' => [
                    [
                        'title' => 'MRP → Purchase Requisition (MD01/MD04)',
                        'body' => 'MRP (MD01 — MRP Live atau MD02 — classic MRP) menghitung kebutuhan material berdasarkan independent requirements (SD sales forecast) dan dependent requirements (BOM explosion). Jika stok tidak mencukupi, MRP membuat procurement proposal yang dikonversi menjadi PR (MD04 → MD15 → ME51N). Proses ini menghubungkan perencanaan produksi (PP) dengan pengadaan material (MM).',
                        'tcodes' => 'MD01, MD02, MD04, MD15, ME51N, MD06',
                        'tables' => 'MARC, MDKP, MDTB, EBAN, AFPO, RESB',
                    ],
                    [
                        'title' => 'Goods Issue to Production (MIGO/CO11N)',
                        'body' => 'Saat production order (CO01) dimulai, material dari gudang dikeluarkan ke lini produksi melalui goods issue (MIGO movement type 261). Komponen material diambil berdasarkan BOM (routing). Proses ini mengurangi stok MARD dan menambah WIP (Work In Process) di modul CO (Controlling). Material yang digunakan dicatat di RESB (material reservation for production).',
                        'tcodes' => 'CO01, CO02, CO11N, MIGO, MB1A',
                        'tables' => 'AFKO, AFPO, RESB, MARD, MSEG',
                    ],
                    [
                        'title' => 'Goods Receipt from Production (MIGO)',
                        'body' => 'Setelah produksi selesai dan hasilnya dicatat (CO11N — confirmation), barang jadi diterima ke gudang melalui MIGO (movement type 101 untuk production order). Barang jadi menambah stok di MARD dengan moving average price / standard price yang dihitung dari production order (actual cost). Selisih antara standard cost dan actual cost diposting ke variance. Proses ini menutup siklus PP → MM.',
                        'tcodes' => 'MIGO, CO11N, CO03, MB03, MFBF',
                        'tables' => 'MARD, MSEG, MKPF, AFKO',
                    ],
                ],
            ],
            'wm' => [
                'title' => 'MM ↔ WM (Warehouse Management)',
                'icon' => 'bi-buildings',
                'color' => '#8b5cf6',
                'gradient' => 'linear-gradient(135deg, #8b5cf6, #d946ef)',
                'summary' => 'WM (Warehouse Management) mengelola pergerakan barang di dalam gudang secara detail — dari storage bin level. MM bertanggung jawab atas kuantitas stok (MARD — plant level), sedangkan WM mengontrol posisi stok di storage bin (LQUA — bin level). Setiap goods movement di MM (MIGO) dapat memicu transfer requirement (TR) ke WM yang kemudian dikonversi menjadi transfer order (TO).',
                'sections' => [
                    [
                        'title' => 'Transfer Requirement & Transfer Order',
                        'body' => 'Ketika MIGO mencatat goods receipt (GR) atau goods issue (GI), sistem dapat secara otomatis membuat Transfer Requirement (TR) di WM. TR berisi informasi: material, quantity, source bin (untuk putaway), dan destination bin (untuk picking). WM operator kemudian membuat Transfer Order (TO) — instruksi untuk fisik memindahkan barang — dan mengonfirmasinya setelah selesai.',
                        'tcodes' => 'MIGO, LT01, LT03, LB01, LB02',
                        'tables' => 'LQUA, LAGP, LTBP, LTAK, LTBK',
                    ],
                    [
                        'title' => 'Putaway Strategy',
                        'body' => 'Setelah Goods Receipt (MIGO), WM menentukan lokasi penyimpanan barang secara otomatis berdasarkan putaway strategy. Contoh strategi: Fixed Bin (material selalu ke bin yang sama), Open Storage (ke bin dengan stok kosong terdekat), atau Bulk Storage (ke area penyimpanan massal). Strategi ini dikonfigurasi di customizing WM (OMB2).',
                        'tcodes' => 'OMB2, LS01, LS02, LS03, LT04',
                        'tables' => 'LAGP, LQUA, T333, T334',
                    ],
                    [
                        'title' => 'Picking & Goods Issue',
                        'body' => 'Untuk pengeluaran barang (goods issue — MIGO atau delivery SD), WM membuat TO untuk picking. Operator WM mengambil barang dari storage bin yang ditentukan, lalu mengonfirmasi TO. Setelah TO dikonfirmasi, stock di LQUA berkurang dan stok di MARD (plant level) juga berkurang. Proses ini memastikan akurasi stok di level gudang dan level plant.',
                        'tcodes' => 'LT01, LT03, LT12, MIGO, VL02N',
                        'tables' => 'LQUA, LTAK, LTBK, MARD',
                    ],
                ],
            ],
        ];

        return view('integration.index', compact('integrations', 'tcodes', 'tables'));
    }
}
