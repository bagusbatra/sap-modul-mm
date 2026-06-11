@extends('layouts.app')

@section('title', 'Cross-Module Integration — SAP MM Learning Portal')

@push('styles')
<style>
/* =========== Hero =========== */
.integration-hero {
    text-align: center;
    margin-bottom: 2.5rem;
}
.integration-hero h1 { font-size: 2.2rem; margin-bottom: .5rem; }
.integration-hero p { color: var(--text-muted); max-width: 750px; margin: 0 auto; }

/* =========== Module Grid (overview) =========== */
.mod-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 2.5rem;
}
.mod-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.2rem 1rem;
    text-align: center;
    cursor: pointer;
    transition: all .25s ease;
}
.mod-card:hover {
    border-color: var(--accent);
    transform: translateY(-3px);
}
.mod-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-size: 1.3rem;
    color: #fff;
}
.mod-card h5 { font-size: .9rem; margin-bottom: 4px; }
.mod-card small { color: var(--text-muted); font-size: .75rem; }

/* =========== Integration Section =========== */
.int-section {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    margin-bottom: 2rem;
    overflow: hidden;
}
.int-section-header {
    padding: 1.2rem 1.5rem;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 12px;
}
.int-section-header h2 { margin: 0; font-size: 1.2rem; }
.int-section-header .bi { font-size: 1.5rem; }
.int-section-body { padding: 1.5rem; }
.int-summary {
    font-size: .9rem;
    line-height: 1.7;
    color: var(--text-muted);
    margin-bottom: 1.5rem;
    padding: 1rem 1.2rem;
    background: rgba(255,255,255,0.03);
    border-radius: 10px;
    border-left: 3px solid;
}

/* =========== SVG Diagram =========== */
.int-svg-wrap {
    background: rgba(0,0,0,0.2);
    border-radius: 10px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    overflow-x: auto;
}
.int-svg-wrap svg { width: 100%; min-height: 150px; display: block; }

/* =========== Detail Card =========== */
.int-card {
    background: rgba(255,255,255,0.03);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 1rem 1.2rem;
    margin-bottom: 1rem;
    transition: border-color .2s;
}
.int-card:hover { border-color: var(--accent); }
.int-card h4 {
    font-size: .95rem;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.int-card h4 .bi { font-size: 1rem; opacity: .7; }
.int-card p { font-size: .85rem; line-height: 1.7; color: var(--text-muted); margin-bottom: 10px; }
.int-card .ref-row {
    display: flex;
    flex-wrap: wrap;
    gap: 6px 16px;
    font-size: .78rem;
}
.int-card .ref-row strong { color: var(--text); margin-right: 2px; }
.int-card .ref-row code {
    font-family: "JetBrains Mono", monospace;
    font-size: .78rem;
    padding: 1px 6px;
    border-radius: 4px;
    background: rgba(255,255,255,0.06);
    color: var(--accent);
}

@media (max-width: 992px) {
    .mod-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .mod-grid { grid-template-columns: 1fr; }
    .integration-hero h1 { font-size: 1.6rem; }
}
</style>
@endpush

@section('content')
<div class="integration-hero">
    <span class="badge-pill"><i class="bi bi-diagram-3"></i> Cross-Module Integration</span>
    <h1>Integrasi <span class="gradient-text">SAP MM</span> dengan Modul Lain</h1>
    <p>SAP MM tidak berdiri sendiri — modul ini terintegrasi erat dengan Financial Accounting (FI), Sales &amp; Distribution (SD), Production Planning (PP), dan Warehouse Management (WM). Setiap proses bisnis MM memicu posting, pergerakan stok, dan dokumen di modul lain secara real-time.</p>
</div>

{{-- Quick-nav cards --}}
<div class="mod-grid">
    @foreach ($integrations as $key => $mod)
        <a href="#int-{{ $key }}" class="mod-card text-decoration-none" style="color:var(--text);">
            <div class="mod-card-icon" style="background:{{ $mod['gradient'] }}"><i class="bi {{ $mod['icon'] }}"></i></div>
            <h5>{{ $mod['title'] }}</h5>
            <small>{{ count($mod['sections']) }} topik integrasi</small>
        </a>
    @endforeach
</div>

{{-- Integration Sections --}}
@foreach ($integrations as $key => $mod)
    <div class="int-section" id="int-{{ $key }}">
        <div class="int-section-header" style="background:{{ $mod['gradient'] }}">
            <i class="bi {{ $mod['icon'] }}"></i>
            <h2>{{ $mod['title'] }}</h2>
        </div>
        <div class="int-section-body">
            <div class="int-summary" style="border-left-color:{{ $mod['color'] }}">
                <i class="bi bi-info-circle" style="color:{{ $mod['color'] }}"></i>
                {{ $mod['summary'] }}
            </div>

            {{-- SVG Flow berdasarkan key --}}
            <div class="int-svg-wrap">
                @if ($key === 'fi')
                <svg viewBox="0 0 900 170" xmlns="http://www.w3.org/2000/svg">
                    <defs><marker id="arr-fi" markerWidth="8" markerHeight="6" refX="8" refY="3" orient="auto"><polygon points="0 0, 8 3, 0 6" fill="rgba(255,255,255,0.25)"/></marker></defs>
                    <rect x="10" y="10" width="120" height="50" rx="8" fill="rgba(245,158,11,0.15)" stroke="#f59e0b" stroke-width="1.2"/>
                    <text x="70" y="30" text-anchor="middle" fill="#f59e0b" font-size="11" font-weight="700" font-family="JetBrains Mono,monospace">MIGO</text>
                    <text x="70" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">Goods Receipt</text>
                    <line x1="130" y1="35" x2="170" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-fi)"/>

                    <rect x="175" y="10" width="130" height="50" rx="8" fill="rgba(245,158,11,0.12)" stroke="#f97316" stroke-width="1.2"/>
                    <text x="240" y="30" text-anchor="middle" fill="#f97316" font-size="11" font-weight="700" font-family="JetBrains Mono,monospace">GR/IR Clearing</text>
                    <text x="240" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">Persediaan ↑ / Hutang ↑</text>
                    <line x1="305" y1="35" x2="345" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-fi)"/>

                    <rect x="350" y="10" width="120" height="50" rx="8" fill="rgba(245,158,11,0.15)" stroke="#f59e0b" stroke-width="1.2"/>
                    <text x="410" y="30" text-anchor="middle" fill="#f59e0b" font-size="11" font-weight="700" font-family="JetBrains Mono,monospace">MIRO</text>
                    <text x="410" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">Invoice Verification</text>
                    <line x1="470" y1="35" x2="510" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-fi)"/>

                    <rect x="515" y="10" width="130" height="50" rx="8" fill="rgba(245,158,11,0.12)" stroke="#f97316" stroke-width="1.2"/>
                    <text x="580" y="30" text-anchor="middle" fill="#f97316" font-size="11" font-weight="700" font-family="JetBrains Mono,monospace">FI Document</text>
                    <text x="580" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">BSEG / BKPF</text>
                    <line x1="645" y1="35" x2="685" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-fi)"/>

                    <rect x="690" y="10" width="120" height="50" rx="8" fill="rgba(245,158,11,0.15)" stroke="#f59e0b" stroke-width="1.2"/>
                    <text x="750" y="30" text-anchor="middle" fill="#f59e0b" font-size="11" font-weight="700" font-family="JetBrains Mono,monospace">F.13</text>
                    <text x="750" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">Clearing GR/IR</text>

                    <text x="450" y="130" text-anchor="middle" fill="rgba(255,255,255,0.12)" font-size="9" font-family="Inter,sans-serif">MM → FI: Setiap goods movement &amp; invoice menghasilkan FI document secara real-time</text>

                    {{-- Bottom row: Account determination --}}
                    <rect x="250" y="75" width="200" height="34" rx="6" fill="rgba(245,158,11,0.06)" stroke="rgba(245,158,11,0.2)" stroke-width="1" stroke-dasharray="4,2"/>
                    <text x="350" y="96" text-anchor="middle" fill="rgba(245,158,11,0.5)" font-size="9" font-family="JetBrains Mono,monospace">OBYC — Account Determination</text>
                </svg>

                @elseif ($key === 'sd')
                <svg viewBox="0 0 900 170" xmlns="http://www.w3.org/2000/svg">
                    <defs><marker id="arr-sd" markerWidth="8" markerHeight="6" refX="8" refY="3" orient="auto"><polygon points="0 0, 8 3, 0 6" fill="rgba(255,255,255,0.25)"/></marker></defs>
                    <rect x="10" y="10" width="120" height="50" rx="8" fill="rgba(59,130,246,0.15)" stroke="#3b82f6" stroke-width="1.2"/>
                    <text x="70" y="28" text-anchor="middle" fill="#3b82f6" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">VA01</text>
                    <text x="70" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">Sales Order</text>
                    <line x1="130" y1="35" x2="170" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-sd)"/>

                    <rect x="175" y="10" width="120" height="50" rx="8" fill="rgba(99,102,241,0.12)" stroke="#6366f1" stroke-width="1.2"/>
                    <text x="235" y="28" text-anchor="middle" fill="#6366f1" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">ATP Check</text>
                    <text x="235" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">MARD / MD04</text>
                    <line x1="295" y1="35" x2="335" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-sd)"/>

                    <rect x="340" y="10" width="120" height="50" rx="8" fill="rgba(59,130,246,0.15)" stroke="#3b82f6" stroke-width="1.2"/>
                    <text x="400" y="28" text-anchor="middle" fill="#3b82f6" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">VL01N</text>
                    <text x="400" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">Delivery Order</text>
                    <line x1="460" y1="35" x2="500" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-sd)"/>

                    <rect x="505" y="10" width="130" height="50" rx="8" fill="rgba(99,102,241,0.12)" stroke="#6366f1" stroke-width="1.2"/>
                    <text x="570" y="28" text-anchor="middle" fill="#6366f1" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">Goods Issue</text>
                    <text x="570" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">MIGO (mov. 601)</text>
                    <line x1="635" y1="35" x2="675" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-sd)"/>

                    <rect x="680" y="10" width="130" height="50" rx="8" fill="rgba(59,130,246,0.15)" stroke="#3b82f6" stroke-width="1.2"/>
                    <text x="745" y="28" text-anchor="middle" fill="#3b82f6" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">COGS Posting</text>
                    <text x="745" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">FI (BSEG) ↓ Stok</text>

                    <rect x="175" y="90" width="290" height="34" rx="6" fill="rgba(59,130,246,0.06)" stroke="rgba(59,130,246,0.2)" stroke-width="1" stroke-dasharray="4,2"/>
                    <text x="320" y="111" text-anchor="middle" fill="rgba(59,130,246,0.5)" font-size="9" font-family="JetBrains Mono,monospace">MM — Stock Availability (MARD) → SD — Order Fulfillment</text>

                    <text x="450" y="145" text-anchor="middle" fill="rgba(255,255,255,0.12)" font-size="9" font-family="Inter,sans-serif">SD → MM: Sales order memicu delivery → goods issue → stok berkurang</text>
                </svg>

                @elseif ($key === 'pp')
                <svg viewBox="0 0 900 170" xmlns="http://www.w3.org/2000/svg">
                    <defs><marker id="arr-pp" markerWidth="8" markerHeight="6" refX="8" refY="3" orient="auto"><polygon points="0 0, 8 3, 0 6" fill="rgba(255,255,255,0.25)"/></marker></defs>
                    <rect x="10" y="10" width="120" height="50" rx="8" fill="rgba(16,185,129,0.15)" stroke="#10b981" stroke-width="1.2"/>
                    <text x="70" y="28" text-anchor="middle" fill="#10b981" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">MD01/MD02</text>
                    <text x="70" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">MRP Run</text>
                    <line x1="130" y1="35" x2="170" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-pp)"/>

                    <rect x="175" y="10" width="130" height="50" rx="8" fill="rgba(52,211,153,0.12)" stroke="#34d399" stroke-width="1.2"/>
                    <text x="240" y="28" text-anchor="middle" fill="#34d399" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">Proc. Proposal</text>
                    <text x="240" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">MD04 → PR (ME51N)</text>
                    <line x1="305" y1="35" x2="345" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-pp)"/>

                    <rect x="350" y="10" width="120" height="50" rx="8" fill="rgba(16,185,129,0.15)" stroke="#10b981" stroke-width="1.2"/>
                    <text x="410" y="28" text-anchor="middle" fill="#10b981" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">Goods Issue</text>
                    <text x="410" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">MIGO (mov. 261)</text>
                    <line x1="470" y1="35" x2="510" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-pp)"/>

                    <rect x="515" y="10" width="130" height="50" rx="8" fill="rgba(52,211,153,0.12)" stroke="#34d399" stroke-width="1.2"/>
                    <text x="580" y="28" text-anchor="middle" fill="#34d399" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">Prod. Order</text>
                    <text x="580" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">CO01 / CO02</text>
                    <line x1="645" y1="35" x2="685" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-pp)"/>

                    <rect x="690" y="10" width="120" height="50" rx="8" fill="rgba(16,185,129,0.15)" stroke="#10b981" stroke-width="1.2"/>
                    <text x="750" y="28" text-anchor="middle" fill="#10b981" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">GR Produksi</text>
                    <text x="750" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">MIGO (FG)</text>

                    <rect x="175" y="90" width="290" height="34" rx="6" fill="rgba(16,185,129,0.06)" stroke="rgba(16,185,129,0.2)" stroke-width="1" stroke-dasharray="4,2"/>
                    <text x="320" y="111" text-anchor="middle" fill="rgba(16,185,129,0.5)" font-size="9" font-family="JetBrains Mono,monospace">PP — MRP (MD01/MD04) → MM — Procurement / Goods Issue</text>

                    <text x="450" y="145" text-anchor="middle" fill="rgba(255,255,255,0.12)" font-size="9" font-family="Inter,sans-serif">PP → MM: MRP membuat procurement proposal → MM memenuhi kebutuhan material</text>
                </svg>

                @elseif ($key === 'wm')
                <svg viewBox="0 0 900 170" xmlns="http://www.w3.org/2000/svg">
                    <defs><marker id="arr-wm" markerWidth="8" markerHeight="6" refX="8" refY="3" orient="auto"><polygon points="0 0, 8 3, 0 6" fill="rgba(255,255,255,0.25)"/></marker></defs>
                    <rect x="10" y="10" width="130" height="50" rx="8" fill="rgba(139,92,246,0.15)" stroke="#8b5cf6" stroke-width="1.2"/>
                    <text x="75" y="28" text-anchor="middle" fill="#8b5cf6" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">MIGO</text>
                    <text x="75" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">Goods Movement</text>
                    <line x1="140" y1="35" x2="180" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-wm)"/>

                    <rect x="185" y="10" width="130" height="50" rx="8" fill="rgba(217,70,239,0.12)" stroke="#d946ef" stroke-width="1.2"/>
                    <text x="250" y="28" text-anchor="middle" fill="#d946ef" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">TR → TO</text>
                    <text x="250" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">LT01 / LT03</text>
                    <line x1="315" y1="35" x2="355" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-wm)"/>

                    <rect x="360" y="10" width="130" height="50" rx="8" fill="rgba(139,92,246,0.15)" stroke="#8b5cf6" stroke-width="1.2"/>
                    <text x="425" y="28" text-anchor="middle" fill="#8b5cf6" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">Putaway</text>
                    <text x="425" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">Storage Bin</text>
                    <line x1="490" y1="35" x2="530" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-wm)"/>

                    <rect x="535" y="10" width="130" height="50" rx="8" fill="rgba(217,70,239,0.12)" stroke="#d946ef" stroke-width="1.2"/>
                    <text x="600" y="28" text-anchor="middle" fill="#d946ef" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">Picking</text>
                    <text x="600" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">TO Confirmation</text>
                    <line x1="665" y1="35" x2="705" y2="35" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" marker-end="url(#arr-wm)"/>

                    <rect x="710" y="10" width="120" height="50" rx="8" fill="rgba(139,92,246,0.15)" stroke="#8b5cf6" stroke-width="1.2"/>
                    <text x="770" y="28" text-anchor="middle" fill="#8b5cf6" font-size="10" font-weight="700" font-family="JetBrains Mono,monospace">Stock Sync</text>
                    <text x="770" y="46" text-anchor="middle" fill="rgba(255,255,255,0.5)" font-size="8" font-family="Inter,sans-serif">LQUA ↔ MARD</text>

                    <rect x="200" y="90" width="250" height="34" rx="6" fill="rgba(139,92,246,0.06)" stroke="rgba(139,92,246,0.2)" stroke-width="1" stroke-dasharray="4,2"/>
                    <text x="325" y="111" text-anchor="middle" fill="rgba(139,92,246,0.5)" font-size="9" font-family="JetBrains Mono,monospace">MM — MARD (Plant Level) ↔ WM — LQUA (Bin Level)</text>

                    <text x="450" y="145" text-anchor="middle" fill="rgba(255,255,255,0.12)" font-size="9" font-family="Inter,sans-serif">MM → WM: Goods movement memicu TR → TO → update stok di level storage bin</text>
                </svg>
                @endif
            </div>

            {{-- Detail cards --}}
            @foreach ($mod['sections'] as $sec)
                <div class="int-card">
                    <h4><i class="bi bi-arrow-right-circle" style="color:{{ $mod['color'] }}"></i> {{ $sec['title'] }}</h4>
                    <p>{{ $sec['body'] }}</p>
                    <div class="ref-row">
                        <span><strong>🔑 TCode:</strong>
                            @foreach (explode(',', $sec['tcodes']) as $t)
                                @php($t = trim($t))
                                <a href="{{ route('tcodes.show', $t) }}" style="color:var(--accent);text-decoration:none;"><code>{{ $t }}</code></a>
                            @endforeach
                        </span>
                        <span><strong>📊 Tables:</strong>
                            @foreach (explode(',', $sec['tables']) as $t)
                                @php($t = trim($t))
                                <a href="{{ route('tables.show', $t) }}" style="color:var(--accent-3);text-decoration:none;"><code>{{ $t }}</code></a>
                            @endforeach
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endforeach
@endsection
