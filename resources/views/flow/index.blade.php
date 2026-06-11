@extends('layouts.app')

@section('title', 'MM Flowchart — SAP MM Learning Portal')

@push('styles')
<style>
.mm-flowchart-wrapper {
    max-width: 1200px;
    margin: 0 auto;
}

.mm-flow-hero {
    text-align: center;
    margin-bottom: 2.5rem;
}

.mm-flow-hero h1 {
    font-size: 2.2rem;
    margin-bottom: .5rem;
}

.mm-flow-hero p {
    color: var(--text-muted);
    max-width: 700px;
    margin: 0 auto;
}

.mm-flow-intro {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.5rem 2rem;
    margin-bottom: 2rem;
}

.mm-flow-intro ol {
    margin: .5rem 0 0 1.2rem;
    color: var(--text-muted);
}

.mm-flow-intro ol li {
    margin-bottom: .25rem;
}

.mm-flow-intro ol li strong {
    color: var(--text);
}

/* =========== Flow Diagram Grid =========== */
.mm-flow-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 12px;
    margin-bottom: 2rem;
}

.mm-flow-phase {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    transition: border-color .3s ease;
}

.mm-flow-phase:hover {
    border-color: var(--accent);
}

.mm-flow-phase-header {
    padding: 10px 12px;
    font-family: "Space Grotesk", sans-serif;
    font-weight: 600;
    font-size: .8rem;
    text-align: center;
    letter-spacing: .02em;
    color: #fff;
}

.mm-flow-phase-body {
    padding: 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.mm-flow-node {
    background: var(--surface-strong);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 8px 10px;
    text-align: center;
    transition: all .25s ease;
    cursor: default;
}

.mm-flow-node:hover {
    border-color: var(--accent);
    background: rgba(79, 209, 255, 0.08);
    transform: translateY(-1px);
}

.mm-flow-node-code {
    font-family: "JetBrains Mono", monospace;
    font-weight: 600;
    font-size: .8rem;
    color: var(--accent);
}

.mm-flow-node-label {
    font-size: .7rem;
    color: var(--text-muted);
    margin-top: 2px;
    line-height: 1.3;
}

.mm-flow-node-table {
    font-size: .65rem;
    color: rgba(52, 211, 153, 0.7);
    font-family: "JetBrains Mono", monospace;
}

.mm-flow-arrow-row {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    margin: -4px 0 0;
    padding-bottom: 8px;
}

.mm-flow-arrow-row .bi {
    color: var(--border-strong);
    font-size: .9rem;
}

/* Phase header colors */
.phase-masterdata .mm-flow-phase-header { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
.phase-pr .mm-flow-phase-header          { background: linear-gradient(135deg, #0ea5e9, #3b82f6); }
.phase-po .mm-flow-phase-header          { background: linear-gradient(135deg, #8b5cf6, #d946ef); }
.phase-gr .mm-flow-phase-header          { background: linear-gradient(135deg, #10b981, #34d399); }
.phase-iv .mm-flow-phase-header          { background: linear-gradient(135deg, #f59e0b, #f97316); }
.phase-pay .mm-flow-phase-header         { background: linear-gradient(135deg, #ef4444, #ec4899); }

/* =========== SVG Flow =========== */
.mm-flow-svg-wrap {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.5rem;
    margin-bottom: 2rem;
    overflow-x: auto;
}

.mm-flow-svg-wrap svg {
    width: 100%;
    min-height: 200px;
}

/* =========== Detail Table =========== */
.mm-flow-detail h3 {
    margin-bottom: 1rem;
}

.mm-flow-detail table {
    width: 100%;
    border-collapse: collapse;
    font-size: .85rem;
}

.mm-flow-detail th {
    text-align: left;
    padding: 8px 12px;
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    font-family: "Space Grotesk", sans-serif;
    font-weight: 600;
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--text-muted);
}

.mm-flow-detail td {
    padding: 8px 12px;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}

.mm-flow-detail tr:hover td {
    background: var(--surface);
}

.mm-flow-detail .phase-badge {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: .7rem;
    font-weight: 600;
    color: #fff;
}

@media (max-width: 992px) {
    .mm-flow-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 600px) {
    .mm-flow-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .mm-flow-hero h1 { font-size: 1.6rem; }
}
</style>
@endpush

@section('content')
<div class="mm-flowchart-wrapper">
    <div class="mm-flow-hero">
        <span class="badge-pill"><i class="bi bi-diagram-3"></i> Complete Procurement Flow</span>
        <h1>Siklus <span class="gradient-text">Procurement</span> SAP MM</h1>
        <p>Diagram alur end-to-end proses Material Management: dari Master Data hingga Pembayaran ke Vendor, mencakup transaksi utama dan tabel sistem terkait.</p>
    </div>

    <div class="mm-flow-intro">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-info-circle fs-5" style="color:var(--accent);"></i>
            <strong>6 Fase Utama Procurement</strong>
        </div>
        <ol>
            <li><strong>Master Data</strong> — Setup material, vendor, info record, source list sebagai fondasi transaksi.</li>
            <li><strong>Purchase Requisition (PR)</strong> — Permintaan pembelian internal, release strategy, siap dikonversi ke PO.</li>
            <li><strong>Purchase Order (PO)</strong> — Pemesanan resmi ke vendor, release strategy, monitoring pengiriman.</li>
            <li><strong>Goods Receipt (GR)</strong> — Penerimaan barang, update stok, dan pembuatan material document.</li>
            <li><strong>Invoice Verification (IV)</strong> — Pencatatan invoice vendor dengan 3-way matching (PO vs GR vs Invoice).</li>
            <li><strong>Payment</strong> — Pembayaran ke vendor via automatic payment run (F110) atau manual.</li>
        </ol>
    </div>

    {{-- Phase Grid --}}
    @php
        $phases = [
            'masterdata' => ['label' => 'Master Data', 'class' => 'phase-masterdata', 'color' => '#6366f1', 'icon' => 'bi-database'],
            'pr' => ['label' => 'Purchase Requisition', 'class' => 'phase-pr', 'color' => '#0ea5e9', 'icon' => 'bi-file-text'],
            'po' => ['label' => 'Purchase Order', 'class' => 'phase-po', 'color' => '#8b5cf6', 'icon' => 'bi-file-earmark-check'],
            'gr' => ['label' => 'Goods Receipt', 'class' => 'phase-gr', 'color' => '#10b981', 'icon' => 'bi-box-seam'],
            'iv' => ['label' => 'Invoice Verification', 'class' => 'phase-iv', 'color' => '#f59e0b', 'icon' => 'bi-receipt'],
            'pay' => ['label' => 'Payment', 'class' => 'phase-pay', 'color' => '#ef4444', 'icon' => 'bi-credit-card'],
        ];

        $nodes = [
            'masterdata' => [
                ['code' => 'MM01', 'label' => 'Create Material', 'table' => 'MARA, MAKT'],
                ['code' => 'XK01', 'label' => 'Create Vendor', 'table' => 'LFA1, LFB1'],
                ['code' => 'ME11', 'label' => 'Info Record', 'table' => 'EINA, EINE'],
                ['code' => 'ME01', 'label' => 'Source List', 'table' => 'EORD'],
            ],
            'pr' => [
                ['code' => 'ME51N', 'label' => 'Create PR', 'table' => 'EBAN'],
                ['code' => 'ME52N', 'label' => 'Change PR', 'table' => 'EBAN'],
                ['code' => 'ME53N', 'label' => 'Display PR', 'table' => 'EBAN'],
                ['code' => 'ME54N', 'label' => 'Release PR', 'table' => 'EBAN'],
            ],
            'po' => [
                ['code' => 'ME21N', 'label' => 'Create PO', 'table' => 'EKKO, EKPO'],
                ['code' => 'ME22N', 'label' => 'Change PO', 'table' => 'EKKO, EKPO'],
                ['code' => 'ME23N', 'label' => 'Display PO', 'table' => 'EKKO, EKPO, EKBE'],
                ['code' => 'ME28', 'label' => 'Release PO', 'table' => 'EKKO'],
            ],
            'gr' => [
                ['code' => 'MIGO', 'label' => 'Goods Receipt', 'table' => 'MARD, EKBE, MSEG'],
                ['code' => 'MB03', 'label' => 'Display Mat. Doc.', 'table' => 'MSEG, MKPF'],
                ['code' => 'MB51', 'label' => 'Mat. Doc. List', 'table' => 'MSEG'],
                ['code' => 'MB5B', 'label' => 'Stock Overview', 'table' => 'MARD'],
            ],
            'iv' => [
                ['code' => 'MIRO', 'label' => 'Enter Invoice', 'table' => 'RBKP, RSEG'],
                ['code' => 'MIR4', 'label' => 'Display Invoice', 'table' => 'RBKP, RSEG'],
                ['code' => 'MIR5', 'label' => 'Invoice List', 'table' => 'RBKP'],
                ['code' => 'MRBR', 'label' => 'Release Blocked', 'table' => 'RBKP'],
            ],
            'pay' => [
                ['code' => 'F110', 'label' => 'Auto. Payment', 'table' => 'REGUH, REGUD'],
                ['code' => 'FB60', 'label' => 'Enter Invoice', 'table' => 'BKPF, BSEG'],
                ['code' => 'FBL1N', 'label' => 'Vendor Line Items', 'table' => 'BKPF, BSEG'],
                ['code' => 'F.13', 'label' => 'Auto Clearing', 'table' => 'BKPF'],
            ],
        ];
    @endphp

    <div class="mm-flow-grid">
        @foreach ($phases as $key => $phase)
            <div class="mm-flow-phase {{ $phase['class'] }}">
                <div class="mm-flow-phase-header">
                    <i class="bi {{ $phase['icon'] }} me-1"></i>
                    {{ $phase['label'] }}
                </div>
                <div class="mm-flow-phase-body">
                    @foreach ($nodes[$key] as $node)
                        <div class="mm-flow-node">
                            <div class="mm-flow-node-code">{{ $node['code'] }}</div>
                            <div class="mm-flow-node-label">{{ $node['label'] }}</div>
                            <div class="mm-flow-node-table">{{ $node['table'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    {{-- Arrow between phases --}}
    <div class="mm-flow-arrow-row">
        <i class="bi bi-arrow-right-short"></i>
        <i class="bi bi-arrow-right-short"></i>
        <i class="bi bi-arrow-right-short"></i>
        <i class="bi bi-arrow-right-short"></i>
        <i class="bi bi-arrow-right-short"></i>
    </div>

    {{-- SVG Flow Diagram --}}
    <div class="mm-flow-svg-wrap">
        <svg viewBox="0 0 1100 320" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <marker id="mm-arrow" markerWidth="10" markerHeight="7" refX="10" refY="3.5" orient="auto">
                    <polygon points="0 0, 10 3.5, 0 7" fill="rgba(255,255,255,0.25)" />
                </marker>
                <filter id="mm-shadow" x="-4%" y="-4%" width="108%" height="112%">
                    <feDropShadow dx="0" dy="2" stdDeviation="4" flood-color="rgba(0,0,0,0.4)" flood-opacity="0.5" />
                </filter>
                @foreach(['#6366f1','#0ea5e9','#8b5cf6','#10b981','#f59e0b','#ef4444'] as $i => $c)
                    <linearGradient id="mm-grad-{{ $i }}" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="{{ $c }}" />
                        <stop offset="100%" stop-color="{{ ['#8b5cf6','#3b82f6','#d946ef','#34d399','#f97316','#ec4899'][$i] }}" />
                    </linearGradient>
                @endforeach
            </defs>

            @php
                $ys = [30, 90, 150, 210, 270];
                $xs = [60, 220, 380, 540, 700, 860];
                $phaseLabels = ['Master Data', 'Purchase\nRequisition', 'Purchase\nOrder', 'Goods\nReceipt', 'Invoice\nVerification', 'Payment'];
                $svgNodes = [
                    [['MM01','XK01','ME11','ME01']],
                    [['ME51N','ME52N','ME53N','ME54N']],
                    [['ME21N','ME22N','ME23N','ME28']],
                    [['MIGO','MB03','MB51','MB5B']],
                    [['MIRO','MIR4','MIR5','MRBR']],
                    [['F110','FB60','FBL1N','F.13']],
                ];
            @endphp

            {{-- Phase columns --}}
            @foreach ($xs as $ci => $cx)
                <rect x="{{ $cx - 50 }}" y="8" width="100" height="20" rx="10" fill="url(#mm-grad-{{ $ci }})" opacity="0.9" />
                <text x="{{ $cx }}" y="23" text-anchor="middle" fill="#fff" font-size="10" font-weight="600" font-family="Space Grotesk, sans-serif">{{ ['Master Data','Purchase Requisition','Purchase Order','Goods Receipt','Invoice Verification','Payment'][$ci] }}</text>

                @if ($ci < 5)
                    <line x1="{{ $cx + 50 }}" y1="18" x2="{{ $xs[$ci + 1] - 90 }}" y2="18" stroke="rgba(255,255,255,0.12)" stroke-width="1.5" stroke-dasharray="4,4" />
                    <polygon points="{{ $cx + 50 }},14 {{ $cx + 58 }},18 {{ $cx + 50 }},22" fill="rgba(255,255,255,0.2)" />
                @endif

                {{-- Column background --}}
                <rect x="{{ $cx - 55 }}" y="36" width="110" height="270" rx="8" fill="rgba(255,255,255,0.02)" stroke="rgba(255,255,255,0.04)" stroke-width="1" />

                {{-- Nodes --}}
                @foreach ($svgNodes[$ci][0] as $ri => $code)
                    @php $ry = $ys[$ri]; @endphp
                    <rect x="{{ $cx - 42 }}" y="{{ $ry }}" width="84" height="38" rx="6" fill="rgba(255,255,255,0.06)" stroke="url(#mm-grad-{{ $ci }})" stroke-width="1.2" filter="url(#mm-shadow)" class="mm-svg-node" />
                    <text x="{{ $cx }}" y="{{ $ry + 16 }}" text-anchor="middle" fill="{{ ['#4fd1ff','#0ea5e9','#a78bfa','#34d399','#fbbf24','#f87171'][$ci] }}" font-size="10" font-weight="700" font-family="JetBrains Mono, monospace">{{ $code }}</text>
                    <text x="{{ $cx }}" y="{{ $ry + 30 }}" text-anchor="middle" fill="rgba(255,255,255,0.45)" font-size="8" font-family="Inter, sans-serif">{{ [
                        ['Create Material','Create Vendor','Info Record','Source List'],
                        ['Create PR','Change PR','Display PR','Release PR'],
                        ['Create PO','Change PO','Display PO','Release PO'],
                        ['Goods Receipt','Display Mat.Doc','Mat.Doc List','Stock Overview'],
                        ['Enter Invoice','Display Invoice','Invoice List','Release Blocked'],
                        ['Auto Payment','Enter Invoice','Vendor Items','Auto Clearing'],
                    ][$ci][$ri] }}</text>

                    {{-- Intra-phase arrows --}}
                    @if ($ri < 4)
                        <line x1="{{ $cx }}" y1="{{ $ry + 38 }}" x2="{{ $cx }}" y2="{{ $ry + 48 }}" stroke="rgba(255,255,255,0.08)" stroke-width="1" marker-end="url(#mm-arrow)" />
                    @endif
                @endforeach

                {{-- Inter-phase arrows (bottom) --}}
                @if ($ci < 5)
                    <path d="M {{ $cx + 55 }} 290 Q {{ $cx + ($xs[$ci+1] - $cx)/2 }} 310, {{ $xs[$ci+1] - 55 }} 290" stroke="rgba(255,255,255,0.12)" stroke-width="1.5" fill="none" marker-end="url(#mm-arrow)" stroke-dasharray="6,3" />
                @endif
            @endforeach

            {{-- Bottom label --}}
            <text x="550" y="308" text-anchor="middle" fill="rgba(255,255,255,0.15)" font-size="9" font-family="Inter, sans-serif">End-to-End SAP MM Procurement Cycle</text>
        </svg>
    </div>

    {{-- Detail Table --}}
    <div class="mm-flow-detail">
        <h3><i class="bi bi-list-columns"></i> Daftar Transaksi per Fase</h3>
        <table>
            <thead>
                <tr><th>Fase</th><th>TCode</th><th>Deskripsi</th><th>Tabel Utama</th></tr>
            </thead>
            <tbody>
                @foreach ($phases as $key => $phase)
                    @foreach ($nodes[$key] as $i => $node)
                        <tr>
                            @if ($i === 0)
                                <td rowspan="{{ count($nodes[$key]) }}"><span class="phase-badge" style="background:{{ $phase['color'] }}">{{ $phase['label'] }}</span></td>
                            @endif
                            <td><code>{{ $node['code'] }}</code></td>
                            <td>{{ $node['label'] }}</td>
                            <td><code>{{ $node['table'] }}</code></td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
