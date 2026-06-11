@extends('layouts.app')

@section('title', 'ERD — SAP MM Data Structure')

@push('styles')
<style>
.erd-hero { text-align:center; margin-bottom:2.5rem; }
.erd-hero h1 { font-size:2.2rem; margin-bottom:.5rem; }
.erd-hero p { color:var(--text-muted); max-width:750px; margin:0 auto; }

.erd-mermaid-wrap {
    background: var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    padding:1.5rem;
    margin-bottom:2.5rem;
    overflow-x:auto;
    min-height:400px;
}
.erd-mermaid-wrap svg { max-width:100%; height:auto; }

.erd-tables-grid {
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap:14px;
    margin-bottom:2.5rem;
}

.erd-table-card {
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    overflow:hidden;
    transition:border-color .25s;
}
.erd-table-card:hover { border-color:var(--accent); }

.erd-table-header {
    padding:10px 14px;
    font-family:"Space Grotesk",sans-serif;
    font-weight:600;
    font-size:.95rem;
    color:#fff;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.erd-table-header small { font-weight:400; opacity:.7; font-size:.7rem; font-family:"Inter",sans-serif; }

.erd-table-body { padding:0 14px 10px; }
.erd-table-desc {
    font-size:.75rem;
    color:var(--text-muted);
    padding:8px 0;
    border-bottom:1px solid var(--border);
    margin-bottom:6px;
}

.erd-field {
    display:flex;
    align-items:center;
    gap:6px;
    padding:4px 0;
    border-bottom:1px solid rgba(255,255,255,0.04);
    font-size:.78rem;
    font-family:"JetBrains Mono",monospace;
}
.erd-field:last-child { border-bottom:none; }

.erd-field-name { color:var(--text); font-weight:500; }
.erd-field-type { color:var(--text-muted); font-size:.7rem; }
.erd-field-key {
    display:inline-flex;
    align-items:center;
    gap:2px;
    padding:0 6px;
    border-radius:3px;
    font-size:.65rem;
    font-weight:700;
    font-family:"Inter",sans-serif;
}
.erd-key-pk { background:rgba(79,209,255,0.15); color:var(--accent); }
.erd-key-fk { background:rgba(52,211,153,0.15); color:var(--accent-3); }

.erd-flow-section, .erd-rels-section {
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    padding:1.5rem;
    margin-bottom:1.5rem;
}
.erd-flow-section h3, .erd-rels-section h3 { margin-bottom:1rem; font-size:1.1rem; }

.erd-rel-item {
    display:flex;
    align-items:center;
    gap:12px;
    padding:8px 0;
    border-bottom:1px solid var(--border);
    font-size:.85rem;
}
.erd-rel-item:last-child { border-bottom:none; }

.erd-rel-arrow { color:var(--accent); font-size:1.1rem; white-space:nowrap; }
.erd-rel-desc { color:var(--text-muted); flex:1; }
.erd-rel-desc strong { color:var(--text); }

@media (max-width:600px) {
    .erd-hero h1 { font-size:1.6rem; }
    .erd-tables-grid { grid-template-columns:1fr; }
}
</style>
@endpush

@section('content')
<div class="erd-hero">
    <span class="badge-pill"><i class="bi bi-diagram-3"></i> Entity Relationship Diagram</span>
    <h1>Struktur Data <span class="gradient-text">SAP MM</span></h1>
    <p>Diagram relasi antar tabel SAP MM yang disimulasikan di database <code>sap_mm_portal</code>. Setiap tabel, field, dan hubungan dijelaskan secara detail untuk membantu pemahaman arsitektur data SAP Materials Management.</p>
</div>

{{-- Mermaid ERD --}}
<div class="erd-mermaid-wrap">
    <pre class="mermaid" style="background:transparent; text-align:center;">
        erDiagram
            MARA ||--o{ MAKT  : "1 material punya banyak deskripsi bahasa"
            MARA ||--o{ MARD  : "1 material punya stok di banyak plant"
            MARA ||--o{ EBAN  : "1 material direquest di banyak PR"
            MARA ||--o{ EKPO  : "1 material dibeli di banyak item PO"
            EKKO ||--o{ EKPO  : "1 PO header punya banyak item"
            EBAN |o--o| EKPO  : "1 item PR dikonversi menjadi 1 item PO"

            MARA {
                char_3   MANDT PK  "Client"
                varchar18 MATNR PK  "Material Number"
                char_4   MTART     "Type (ROH/HALB/FERT)"
                varchar9 MATKL     "Material Group"
                varchar3 MEINS     "Base UoM"
                decimal  BRGEW     "Gross Weight"
                decimal  NTGEW     "Net Weight"
                char_3   GEWEI     "Weight Unit"
                date     ERSDA     "Created On"
                varchar12 ERNAM    "Created By"
                date     LAEDA     "Last Changed On"
            }

            MAKT {
                char_3   MANDT PK,FK  "Client"
                varchar18 MATNR PK,FK  "Material Number"
                char_2   SPRAS PK     "Language Key"
                varchar40 MAKTX       "Description"
            }

            MARD {
                char_3   MANDT PK,FK  "Client"
                varchar18 MATNR PK,FK  "Material Number"
                char_4   WERKS PK     "Plant"
                char_4   LGORT PK     "Storage Location"
                decimal  LABST        "Unrestricted Stock"
                decimal  UMLME        "Stock in Transfer"
                decimal  INSME        "Stock in QI"
                decimal  SPEME        "Blocked Stock"
            }

            EBAN {
                char_3   MANDT PK     "Client"
                char_10  BANFN PK     "PR Number"
                char_5   BNFPO PK     "PR Item"
                char_4   BSART        "PR Type"
                varchar12 ERNAM       "Created By"
                date     BADAT        "Requisition Date"
                char_4   EKORG        "Purchasing Org"
                char_3   EKGRP        "Purchasing Group"
                char_4   WERKS        "Plant"
                varchar18 MATNR FK    "Material Number"
                varchar40 TXZ01       "Short Text"
                decimal  MENGE        "Quantity"
                varchar3 MEINS        "UoM"
                decimal  PREIS        "Price"
                date     LFDAT        "Delivery Date"
                char_1   FRGKZ        "Release Indicator"
                char_1   STATU        "Status"
                char_10  EBELN        "PO Number (back-ref)"
                char_5   EBELP        "PO Item (back-ref)"
            }

            EKKO {
                char_3   MANDT PK     "Client"
                char_10  EBELN PK     "PO Number"
                char_4   BUKRS        "Company Code"
                char_4   BSART        "Doc Type"
                char_10  LIFNR        "Vendor Number"
                char_4   EKORG        "Purchasing Org"
                char_3   EKGRP        "Purchasing Group"
                char_5   WAERS        "Currency"
                date     BEDAT        "Document Date"
                varchar12 ERNAM       "Created By"
                char_4   ZTERM        "Payment Terms"
            }

            EKPO {
                char_3   MANDT PK,FK  "Client"
                char_10  EBELN PK,FK  "PO Number"
                char_5   EBELP PK     "PO Item"
                varchar18 MATNR FK    "Material Number"
                char_4   WERKS        "Plant"
                varchar40 TXZ01       "Short Text"
                decimal  MENGE        "PO Quantity"
                varchar3 MEINS        "UoM"
                decimal  NETPR        "Net Price"
                decimal  NETWR        "Net Order Value"
                char_10  BANFN FK     "PR Number"
                char_5   BNFPO FK     "PR Item"
                char_1   LOEKZ        "Deletion Indicator"
                char_1   ELIKZ        "Delivery Completed"
            }
    </pre>
</div>

{{-- Brief intro --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body text-center">
                <div class="icon-badge"><i class="bi bi-table"></i></div>
                <h5 class="card-title">6 Tabel Utama</h5>
                <p class="card-text text-muted small">MARA, MAKT, MARD, EBAN, EKKO, EKPO — mencakup master data material, stok, PR, dan PO.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body text-center">
                <div class="icon-badge"><i class="bi bi-link-45deg"></i></div>
                <h5 class="card-title">6 Relasi</h5>
                <p class="card-text text-muted small">Hubungan one-to-many dan many-to-many antar tabel mencerminkan proses bisnis SAP MM nyata.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card feature-card h-100">
            <div class="card-body text-center">
                <div class="icon-badge"><i class="bi bi-database"></i></div>
                <h5 class="card-title">1 Client (MANDT=100)</h5>
                <p class="card-text text-muted small">Semua data menggunakan client 100 — konsisten dengan simulasi BSP Engine.</p>
            </div>
        </div>
    </div>
</div>

{{-- Detail Tables --}}
<h3 class="mb-3"><i class="bi bi-list-columns"></i> Detail Tabel &amp; Field</h3>
<div class="erd-tables-grid">
    @php
        $allTables = [
            'MARA' => [
                'title' => 'General Material Data',
                'color' => '#0ea5e9',
                'desc' => 'Master data utama untuk semua material. Setiap material terdaftar sekali di MARA dan direferensikan oleh semua tabel lain.',
                'fields' => [
                    ['name'=>'MANDT','type'=>'char(3)','key'=>'PK','desc'=>'Client'],
                    ['name'=>'MATNR','type'=>'varchar(18)','key'=>'PK','desc'=>'Material Number — identifier unik material'],
                    ['name'=>'MTART','type'=>'char(4)','key'=>'','desc'=>'Material Type: ROH (raw), HALB (semi-finished), FERT (finished)'],
                    ['name'=>'MATKL','type'=>'varchar(9)','key'=>'','desc'=>'Material Group — untuk grouping dan reporting'],
                    ['name'=>'MEINS','type'=>'varchar(3)','key'=>'','desc'=>'Base Unit of Measure (EA, KG, M, dll)'],
                    ['name'=>'BRGEW','type'=>'decimal','key'=>'','desc'=>'Gross Weight'],
                    ['name'=>'NTGEW','type'=>'decimal','key'=>'','desc'=>'Net Weight'],
                    ['name'=>'GEWEI','type'=>'char(3)','key'=>'','desc'=>'Weight Unit'],
                    ['name'=>'ERSDA','type'=>'date','key'=>'','desc'=>'Created On'],
                    ['name'=>'ERNAM','type'=>'varchar(12)','key'=>'','desc'=>'Created By'],
                    ['name'=>'LAEDA','type'=>'date','key'=>'','desc'=>'Last Changed On'],
                ],
            ],
            'MAKT' => [
                'title' => 'Material Descriptions',
                'color' => '#10b981',
                'desc' => 'Deskripsi material dalam berbagai bahasa. Satu material memiliki 1+ baris MAKT tergantung bahasa yang digunakan.',
                'fields' => [
                    ['name'=>'MANDT','type'=>'char(3)','key'=>'PK,FK','desc'=>'Client → MARA.MANDT'],
                    ['name'=>'MATNR','type'=>'varchar(18)','key'=>'PK,FK','desc'=>'Material Number → MARA.MATNR'],
                    ['name'=>'SPRAS','type'=>'char(2)','key'=>'PK','desc'=>'Language Key: ID, EN, dll'],
                    ['name'=>'MAKTX','type'=>'varchar(40)','key'=>'','desc'=>'Material Description in selected language'],
                ],
            ],
            'MARD' => [
                'title' => 'Storage Location Stock',
                'color' => '#8b5cf6',
                'desc' => 'Stok material per plant + storage location. Setiap material bisa memiliki stok di beberapa kombinasi plant/lokasi.',
                'fields' => [
                    ['name'=>'MANDT','type'=>'char(3)','key'=>'PK,FK','desc'=>'Client → MARA.MANDT'],
                    ['name'=>'MATNR','type'=>'varchar(18)','key'=>'PK,FK','desc'=>'Material Number → MARA.MATNR'],
                    ['name'=>'WERKS','type'=>'char(4)','key'=>'PK','desc'=>'Plant (1000 = Jakarta, 2000 = Cirebon)'],
                    ['name'=>'LGORT','type'=>'char(4)','key'=>'PK','desc'=>'Storage Location (0001 = RM, 0002 = WIP, 0003 = FG)'],
                    ['name'=>'LABST','type'=>'decimal','key'=>'','desc'=>'Unrestricted-use stock — stok bebas pakai'],
                    ['name'=>'UMLME','type'=>'decimal','key'=>'','desc'=>'Stock in Transfer — dalam perpindahan plant'],
                    ['name'=>'INSME','type'=>'decimal','key'=>'','desc'=>'Stock in Quality Inspection — sedang diperiksa'],
                    ['name'=>'SPEME','type'=>'decimal','key'=>'','desc'=>'Blocked Stock — diblokir tidak bisa dipakai'],
                ],
            ],
            'EBAN' => [
                'title' => 'Purchase Requisition',
                'color' => '#f59e0b',
                'desc' => 'Permintaan pembelian (PR) — dokumen awal proses procurement. Berisi material, quantity, plant, dan status release.',
                'fields' => [
                    ['name'=>'MANDT','type'=>'char(3)','key'=>'PK','desc'=>'Client'],
                    ['name'=>'BANFN','type'=>'char(10)','key'=>'PK','desc'=>'PR Number'],
                    ['name'=>'BNFPO','type'=>'char(5)','key'=>'PK','desc'=>'PR Item Number'],
                    ['name'=>'BSART','type'=>'char(4)','key'=>'','desc'=>'PR Type / Document Type'],
                    ['name'=>'ERNAM','type'=>'varchar(12)','key'=>'','desc'=>'Created By (requisitioner)'],
                    ['name'=>'BADAT','type'=>'date','key'=>'','desc'=>'Requisition Date'],
                    ['name'=>'EKORG','type'=>'char(4)','key'=>'','desc'=>'Purchasing Organization'],
                    ['name'=>'EKGRP','type'=>'char(3)','key'=>'','desc'=>'Purchasing Group (buyer team)'],
                    ['name'=>'WERKS','type'=>'char(4)','key'=>'','desc'=>'Plant tujuan'],
                    ['name'=>'MATNR','type'=>'varchar(18)','key'=>'FK','desc'=>'Material Number → MARA.MATNR'],
                    ['name'=>'TXZ01','type'=>'varchar(40)','key'=>'','desc'=>'Short Text / deskripsi PR'],
                    ['name'=>'MENGE','type'=>'decimal','key'=>'','desc'=>'Quantity Requested'],
                    ['name'=>'MEINS','type'=>'varchar(3)','key'=>'','desc'=>'Unit of Measure'],
                    ['name'=>'PREIS','type'=>'decimal','key'=>'','desc'=>'Valuation Price (estimated)'],
                    ['name'=>'LFDAT','type'=>'date','key'=>'','desc'=>'Delivery Date (requested)'],
                    ['name'=>'FRGKZ','type'=>'char(1)','key'=>'','desc'=>'Release Indicator — status approval PR'],
                    ['name'=>'STATU','type'=>'char(1)','key'=>'','desc'=>'Status: N = New, B = PO created'],
                    ['name'=>'EBELN','type'=>'char(10)','key'=>'','desc'=>'PO Number back-reference (jika sudah dikonversi)'],
                    ['name'=>'EBELP','type'=>'char(5)','key'=>'','desc'=>'PO Item back-reference'],
                ],
            ],
            'EKKO' => [
                'title' => 'Purchasing Document Header (PO)',
                'color' => '#ec4899',
                'desc' => 'Header Purchase Order — informasi umum PO: vendor, company code, purchasing org, currency.',
                'fields' => [
                    ['name'=>'MANDT','type'=>'char(3)','key'=>'PK','desc'=>'Client'],
                    ['name'=>'EBELN','type'=>'char(10)','key'=>'PK','desc'=>'PO Number'],
                    ['name'=>'BUKRS','type'=>'char(4)','key'=>'','desc'=>'Company Code (1000 = ID)'],
                    ['name'=>'BSART','type'=>'char(4)','key'=>'','desc'=>'Document Type: NB (standard), dll'],
                    ['name'=>'LIFNR','type'=>'char(10)','key'=>'','desc'=>'Vendor Number'],
                    ['name'=>'EKORG','type'=>'char(4)','key'=>'','desc'=>'Purchasing Organization'],
                    ['name'=>'EKGRP','type'=>'char(3)','key'=>'','desc'=>'Purchasing Group'],
                    ['name'=>'WAERS','type'=>'char(5)','key'=>'','desc'=>'Currency (IDR, USD)'],
                    ['name'=>'BEDAT','type'=>'date','key'=>'','desc'=>'Document Date'],
                    ['name'=>'ERNAM','type'=>'varchar(12)','key'=>'','desc'=>'Created By'],
                    ['name'=>'ZTERM','type'=>'char(4)','key'=>'','desc'=>'Payment Terms'],
                ],
            ],
            'EKPO' => [
                'title' => 'Purchasing Document Item (PO Item)',
                'color' => '#f97316',
                'desc' => 'Item-level PO: material, quantity, price, dan referensi ke PR asal. Satu PO (EKKO) bisa memiliki banyak item di EKPO.',
                'fields' => [
                    ['name'=>'MANDT','type'=>'char(3)','key'=>'PK,FK','desc'=>'Client → EKKO.MANDT'],
                    ['name'=>'EBELN','type'=>'char(10)','key'=>'PK,FK','desc'=>'PO Number → EKKO.EBELN'],
                    ['name'=>'EBELP','type'=>'char(5)','key'=>'PK','desc'=>'PO Item Number'],
                    ['name'=>'MATNR','type'=>'varchar(18)','key'=>'FK','desc'=>'Material Number → MARA.MATNR'],
                    ['name'=>'WERKS','type'=>'char(4)','key'=>'','desc'=>'Plant penerima barang'],
                    ['name'=>'TXZ01','type'=>'varchar(40)','key'=>'','desc'=>'Short Text / deskripsi item'],
                    ['name'=>'MENGE','type'=>'decimal','key'=>'','desc'=>'PO Quantity'],
                    ['name'=>'MEINS','type'=>'varchar(3)','key'=>'','desc'=>'Unit of Measure'],
                    ['name'=>'NETPR','type'=>'decimal','key'=>'','desc'=>'Net Price per unit'],
                    ['name'=>'NETWR','type'=>'decimal','key'=>'','desc'=>'Net Order Value (MENGE × NETPR)'],
                    ['name'=>'BANFN','type'=>'char(10)','key'=>'FK','desc'=>'PR Number referensi → EBAN.BANFN'],
                    ['name'=>'BNFPO','type'=>'char(5)','key'=>'FK','desc'=>'PR Item referensi → EBAN.BNFPO'],
                    ['name'=>'LOEKZ','type'=>'char(1)','key'=>'','desc'=>'Deletion Indicator (L = deleted)'],
                    ['name'=>'ELIKZ','type'=>'char(1)','key'=>'','desc'=>'Delivery Completed (X = complete)'],
                ],
            ],
        ];
    @endphp

    @foreach ($allTables as $tblName => $tbl)
        <div class="erd-table-card">
            <div class="erd-table-header" style="background:linear-gradient(135deg, {{ $tbl['color'] }}, {{ ['#0ea5e9'=>'#3b82f6','#10b981'=>'#34d399','#8b5cf6'=>'#6366f1','#f59e0b'=>'#f97316','#ec4899'=>'#d946ef','#f97316'=>'#f59e0b'][$tbl['color']] ?? $tbl['color'] }})">
                <span><code style="color:#fff;font-weight:700;">{{ $tblName }}</code> <small>{{ $tbl['title'] }}</small></span>
                <span><code style="color:rgba(255,255,255,0.7);font-weight:400;">{{ count($tbl['fields']) }} fields</code></span>
            </div>
            <div class="erd-table-body">
                <div class="erd-table-desc">{{ $tbl['desc'] }}</div>
                @foreach ($tbl['fields'] as $f)
                    <div class="erd-field">
                        <span class="erd-field-name">{{ $f['name'] }}</span>
                        <span class="erd-field-type">{{ $f['type'] }}</span>
                        @if ($f['key'])
                            <span class="erd-field-key {{ $f['key'] === 'PK' ? 'erd-key-pk' : (str_contains($f['key'],'FK') ? 'erd-key-fk' : 'erd-key-pk') }}">{{ $f['key'] }}</span>
                        @endif
                        <span style="flex:1;text-align:right;color:var(--text-muted);font-size:.65rem;font-family:Inter,sans-serif;">{{ $f['desc'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

{{-- Relationships --}}
<div class="erd-rels-section">
    <h3><i class="bi bi-link-45deg"></i> Relasi Antar Tabel</h3>
    @php
        $rels = [
            ['MARA','MAKT','1 : N','1 material → banyak deskripsi bahasa. MARA.MATNR = MAKT.MATNR. Satu MATNR bisa memiliki baris terpisah untuk EN, ID, dll.'],
            ['MARA','MARD','1 : N','1 material → banyak baris stok. MARA.MATNR = MARD.MATNR. Satu material bisa disimpan di beberapa plant + storage location.'],
            ['MARA','EBAN','1 : N','1 material → banyak PR. MARA.MATNR = EBAN.MATNR. Satu material bisa di-request berkali-kali di berbagai PR.'],
            ['MARA','EKPO','1 : N','1 material → banyak item PO. MARA.MATNR = EKPO.MATNR. Satu material bisa dibeli di banyak PO.'],
            ['EKKO','EKPO','1 : N','1 PO header → banyak item PO. EKKO.EBELN = EKPO.EBELN. Pola header-item standar SAP.'],
            ['EBAN','EKPO','1 : 0..1','1 item PR → 0 atau 1 item PO (jika sudah dikonversi). EKPO.BANFN/BNFPO = EBAN.BANFN/BNFPO. PR status "N" belum punya PO, status "B" sudah.'],
        ];
    @endphp
    @foreach ($rels as $r)
        <div class="erd-rel-item">
            <code style="color:var(--accent);font-weight:600;">{{ $r[0] }}</code>
            <span class="erd-rel-arrow">───{{ $r[2] }}───▶</span>
            <code style="color:var(--accent-3);font-weight:600;">{{ $r[1] }}</code>
            <span class="erd-rel-desc">{!! $r[3] !!}</span>
        </div>
    @endforeach
</div>

{{-- Business Flow --}}
<div class="erd-flow-section">
    <h3><i class="bi bi-diagram-2"></i> Alur Bisnis yang Disimulasikan</h3>
    <div style="display:flex;flex-direction:column;align-items:center;gap:8px;padding:1rem 0;">
        <div class="erd-flow-node">PPIC / User membuat Purchase Requisition (EBAN, STATU=\'N\')</div>
        <i class="bi bi-arrow-down" style="color:var(--accent);"></i>
        <div class="erd-flow-node">Purchasing menyetujui &amp; membuat PO dengan referensi PR (ME21N)</div>
        <i class="bi bi-arrow-down" style="color:var(--accent);"></i>
        <div style="display:flex;gap:16px;flex-wrap:wrap;justify-content:center;">
            <div class="erd-flow-node" style="background:rgba(236,72,153,0.1);border-color:#ec4899;">EKKO: header PO baru (EBELN)</div>
            <div class="erd-flow-node" style="background:rgba(249,115,22,0.1);border-color:#f97316;">EKPO: item PO + ref PR</div>
            <div class="erd-flow-node" style="background:rgba(245,158,11,0.1);border-color:#f59e0b;">EBAN: STATU → \'B\', back-ref PO</div>
        </div>
    </div>
    <p class="small text-muted mt-2 mb-0"><i class="bi bi-info-circle"></i> Proses Goods Receipt (MIGO → update MARD) dan Invoice Verification (MIRO) belum dimodelkan di dataset simulasi ini — fokus pada alur PR → PO.</p>
</div>

{{-- Data Sample Summary --}}
<div class="row g-3 mb-3">
    <div class="col-md-3 col-6"><div class="card feature-card h-100"><div class="card-body text-center"><h4>10</h4><small class="text-muted">Material (MARA)</small></div></div></div>
    <div class="col-md-3 col-6"><div class="card feature-card h-100"><div class="card-body text-center"><h4>12</h4><small class="text-muted">Baris Stok (MARD)</small></div></div></div>
    <div class="col-md-3 col-6"><div class="card feature-card h-100"><div class="card-body text-center"><h4>5</h4><small class="text-muted">PR (EBAN)</small></div></div></div>
    <div class="col-md-3 col-6"><div class="card feature-card h-100"><div class="card-body text-center"><h4>2 PO / 3 Item</h4><small class="text-muted">EKKO / EKPO</small></div></div></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/mermaid@11/dist/mermaid.min.js"></script>
<script>mermaid.initialize({startOnLoad:true,theme:'dark',themeVariables:{primaryColor:'#0a6ed1',primaryBorderColor:'#4fd1ff',lineColor:'rgba(255,255,255,0.25)',secondaryColor:'#0f1526',tertiaryColor:'#1a1f33',background:'transparent',mainBkg:'transparent',nodeBorder:'rgba(255,255,255,0.1)',clusterBkg:'transparent',clusterBorder:'transparent'}});</script>
@endpush
