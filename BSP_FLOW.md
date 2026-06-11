# BSP Flow Analysis — ZPR_REL_BSP

> Pelengkap dari `BSP_ARCHITECTURE.md`. Berisi diagram alur (flow), diagram event,
> request lifecycle, dan page lifecycle berdasarkan source code `index.htm` dan
> `main.htm` pada `ZPR_REL_BSP/Page with FLow Logic/`.

---

## 1. Flow Diagram

### 1.1 Flow Tingkat Tinggi (sesuai `design.md`)

```
index.htm
   │ (load shell, ambil user info via BAPI_USER_GET_DETAIL)
   ▼
main.htm  (action=GET_SIDEBAR)
   │ Get Data → hitung pending/history count per plant
   ▼
Display PR  (action=GET_LIST → GET_DETAIL saat expand)
   │
   ▼
Approval  (action=PROCESS, pr_action=approve|delete)
```

### 1.2 Flow Detail Komponen

```
┌─────────────────────────────────────────────────────────────────────┐
│ BROWSER                                                               │
│                                                                        │
│  ┌────────────────────┐        fetch (GET/POST)        ┌──────────┐  │
│  │   index.htm (SPA)   │ ─────────────────────────────► │ main.htm │  │
│  │  - Header           │ ◄───────────────────────────── │ (JSON    │  │
│  │  - Sidebar (plant)  │           JSON response        │  API)    │  │
│  │  - Card list / hist │                                 └────┬─────┘  │
│  │  - Modal Approve    │                                      │        │
│  │  - Modal Reject     │                                      │        │
│  │  - FAB              │                                      │        │
│  └─────────────────────┘                                      │        │
└─────────────────────────────────────────────────────────────┼────────┘
                                                                 │
                                          ┌──────────────────────┴───────────────────────┐
                                          │                 SAP BACKEND                    │
                                          │                                                │
                                          │  EBAN  ── PR header & item, status release    │
                                          │  MAKT  ── deskripsi material                  │
                                          │  USR21/ADRP ── nama lengkap user              │
                                          │  ZROTO_APP_HIST ── audit approve              │
                                          │  ZROTO_REJ_HIST ── audit reject               │
                                          │                                                │
                                          │  BAPI_REQUISITION_RELEASE  (approve, P2)      │
                                          │  BAPI_REQUISITION_DELETE   (reject)           │
                                          │  BAPI_USER_GET_DETAIL      (info user)        │
                                          └────────────────────────────────────────────────┘
```

### 1.3 Flow Bisnis Approval PR ROTO

```
PR dibuat (ME51N, di luar scope BSP ini)
   │
   ▼
PR masuk Release Strategy → frgkz = 'X', frgzu = ' '
   │
   ▼
Tampil di "PR One Time Off" (pending) — ZPR_REL_BSP, action=GET_LIST
   │
   ├─── User non-approver: hanya bisa lihat list & detail (read-only)
   │
   └─── User KMI-BOD (approver): pilih PR via checkbox → FAB muncul
            │
            ├── Approve ─► BAPI_REQUISITION_RELEASE (rel_code=P2)
            │                 │
            │                 ├─ sukses ─► COMMIT + simpan ZROTO_APP_HIST
            │                 │              → PR hilang dari pending
            │                 │              → muncul di "History Approve"
            │                 │
            │                 └─ gagal  ─► ROLLBACK, tampil pesan error
            │
            └── Reject  ─► simpan ZROTO_REJ_HIST (reason)
                              │
                              ├─ BAPI_REQUISITION_DELETE sukses
                              │     → PR ter-flag delete (loekz)
                              │     → muncul di "History Reject"
                              │
                              └─ BAPI_REQUISITION_DELETE gagal
                                    → DELETE record ZROTO_REJ_HIST (rollback)
                                    → tampil pesan error, PR tetap pending
```

---

## 2. Event Diagram

Karena `main.htm` adalah **single flow-logic block** (bukan multi-event page seperti
`OnInitialization`/`OnInputProcessing`/`OnLayout`), "event" di sini direpresentasikan
sebagai **action dispatch (`CASE lv_action`)** yang dipicu oleh event JS di `index.htm`.

```
JS Event (index.htm)              →  HTTP Call               →  ABAP Handler (main.htm, CASE lv_action)
──────────────────────────────────────────────────────────────────────────────────────────────────────
init()                             →  GET ?action=GET_SIDEBAR →  WHEN 'GET_SIDEBAR'
   (page load, sekali)                                            - count pending EBAN per plant
                                                                   - count ZROTO_APP_HIST/ZROTO_REJ_HIST
                                                                   - tentukan is_approver

switchView(plant,'pending')        →  GET ?action=GET_LIST    →  WHEN 'GET_LIST'
   (klik menu sidebar plant)          &werks=..&estkz=..          - SELECT EBAN header+item (filter ROTO,
                                                                     frgkz=X, frgzu=' ', loekz=' ')
                                                                   - resolve nama user (USR21/ADRP)
                                                                   - hitung total & item_count per PR

onEstkzFilter(val)                 →  GET ?action=GET_LIST    →  WHEN 'GET_LIST' (dgn estkz filter)
   (ganti dropdown MRP/Non-MRP)        &werks=..&estkz=MRP|
                                        NONMRP

toggleExpand(banfn) /               →  GET ?action=GET_DETAIL →  WHEN 'GET_DETAIL'
expandAll()                            &banfn=..                  - SELECT EBAN item by banfn
   (klik chevron card / Expand)                                    - SELECT MAKT utk maktx

switchView(plant,'hist_app')       →  GET ?action=GET_HIST_APP→  WHEN 'GET_HIST_APP'
   (klik menu History Approve)         &werks=..                  - SELECT ZROTO_APP_HIST by werks

switchView(plant,'hist_rej')       →  GET ?action=GET_HIST_REJ→  WHEN 'GET_HIST_REJ'
   (klik menu History Reject)          &werks=..                  - SELECT ZROTO_REJ_HIST by werks

toggleSelect(banfn) /               →  (client-side only,        →  -
toggleSelectAll()                       update FAB & checkbox)
   (centang checkbox PR)

showModalApprove() /                →  (client-side only,        →  -
showModalReject()                       buka modal konfirmasi)
   (klik tombol FAB)

confirmApprove()                   →  POST action=PROCESS     →  WHEN 'PROCESS'
   (klik "Ya, Approve" di modal)       &banfn=..                  → IF lv_pr_action = 'approve'
                                        &pr_action=approve            - BAPI_REQUISITION_RELEASE (P2)
                                        &notes=                       - COMMIT + MODIFY ZROTO_APP_HIST
                                   (diulang per banfn — sequential)

confirmReject()                    →  POST action=PROCESS     →  WHEN 'PROCESS'
   (klik "Ya, Reject & Delete")        &banfn=..                  → IF lv_pr_action = 'delete'
                                        &pr_action=delete              - MODIFY ZROTO_REJ_HIST (reason)
                                        &notes=<alasan>                - COMMIT
                                   (diulang per banfn — sequential)     - BAPI_REQUISITION_DELETE
                                                                         - rollback history jika gagal

doLogout()                         →  fetch /sap/public/      →  (ICF logoff service, di luar
   (klik menu user → Logout)           bc/icf/logoff               scope BSP application)
                                        + reload index.htm
```

**Catatan**: tidak ada event `OnInputProcessing` form-submit klasik (tidak ada
`<form>` HTML yang di-submit ke server) — semua interaksi adalah AJAX/JSON via
`fetch()`, sehingga "event handler" sebenarnya adalah kombinasi *JS event listener*
(`onclick`, `oninput`, `onchange`) di `index.htm` + *action dispatcher* di `main.htm`.

---

## 3. Request Lifecycle

### 3.1 Lifecycle Request `index.htm` (Page Render)

```
1. Browser → GET /sap/bc/bsp/sap/zpr_rel_bsp/index.htm
2. ICF Handler → BSP Runtime
3. BSP Runtime mem-parse "Page with Flow Logic":
   a. Eksekusi blok scriptlet ABAP teratas:
      - DATA declaration
      - sy-uname → lv_uname2 / lv_username2
      - CALL FUNCTION BAPI_USER_GET_DETAIL → lv_address2
      - lv_fullname2 = lv_address2-fullname (fallback ke sy-uname jika kosong)
   b. Render HTML:
      - <head> (CSS inline, Google Fonts)
      - <body> (header dgn <%=lv_uname2%> & <%=lv_fullname2%>, sidebar kosong,
        main kosong/empty state, modal, loading overlay)
      - <script> inline (semua fungsi JS + pemanggilan init() di akhir)
4. Response HTML lengkap dikirim ke browser (single round-trip, no further
   server-side flow logic events for this page).
5. Browser mengeksekusi <script> → init() → loadSidebarData()
   → ini memicu request kedua (lihat 3.2).
```

### 3.2 Lifecycle Request `main.htm` (AJAX/JSON API)

```
1. Browser (JS) → fetch('main.htm?action=...&...')  [GET]
                  atau fetch('main.htm', {method:'POST', body:'action=PROCESS&...'})
2. ICF Handler → BSP Runtime → main.htm flow logic
3. Eksekusi scriptlet ABAP main.htm:
   a. Ambil semua form field (action, werks, banfn, pr_action, notes, estkz, ...)
   b. Tentukan lv_is_approver berdasarkan sy-uname
   c. Definisikan macro escape_json & fmt_date
   d. IF action kosong → next_page('index.htm') → EXIT (redirect, lihat 3.3)
   e. Set response header Content-Type=application/json, Cache-Control=no-cache
   f. CASE action → eksekusi 1 handler (SELECT/BAPI/MODIFY sesuai §2 Event Diagram)
   g. response->append_cdata(lv_output)  → tulis body JSON
   h. _m_navigation->response_complete() → hentikan response BSP standar
   i. EXIT
4. Response JSON (Content-Type: application/json) dikirim ke browser
5. Browser (JS) → .then(r => r.json()) → update DOM (render list/detail/history/
   sidebar/toast) tanpa reload halaman.
```

### 3.3 Lifecycle Redirect (`main.htm` tanpa parameter `action`)

```
1. Browser → GET /sap/bc/bsp/sap/zpr_rel_bsp/main.htm   (tanpa query string)
2. main.htm flow logic: lv_action IS INITIAL = true
3. _m_navigation->next_page('index.htm')  → set next page = index.htm
4. EXIT
5. BSP Runtime redirect/forward ke index.htm
6. Lanjut ke lifecycle 3.1
```

### 3.4 Lifecycle Logout

```
1. User klik "Logout" → doLogout() (index.htm)
2. confirm() dialog browser
3. fetch('/sap/public/bc/icf/logoff', {credentials:'include'})  → invalidasi sesi ICF
4. .finally() → XMLHttpRequest GET /sap/bc/bsp/sap/zpr_rel_bsp/index.htm
   (memicu re-authentication, mis. basic auth popup / SSO redirect)
5. window.location.replace('/sap/bc/bsp/sap/zpr_rel_bsp/index.htm')
   → reload halaman → kembali ke lifecycle 3.1 (dengan sesi baru / prompt login)
6. (Edge case) Jika halaman di-restore dari bfcache (event 'pageshow', e.persisted)
   dan sessionStorage 'logged_out'='1' → redirect ke /sap/public/bc/icf/logoff lagi
   untuk memastikan sesi benar-benar invalid, lalu hapus flag tsb.
```

---

## 4. Page Lifecycle

### 4.1 `index.htm` — Page Lifecycle (Client + Server)

```
SERVER (sekali per HTTP request halaman)
  ┌────────────────────────────────────────────┐
  │ Scriptlet ABAP (page-level, di atas <html>) │
  │  - Resolve user info (BAPI_USER_GET_DETAIL) │
  └────────────────────────────────────────────┘
                    │
                    ▼
  ┌────────────────────────────────────────────┐
  │ Render HTML (header, sidebar kosong,        │
  │ main "Pilih plant dari sidebar", modals,    │
  │ loading overlay, <script> inline)           │
  └────────────────────────────────────────────┘
                    │  (response dikirim, request server selesai)
                    ▼
CLIENT (lifecycle SPA, tidak ada reload halaman lagi setelah ini)
  ┌────────────────────────────────────────────┐
  │ DOMContentLoaded (implisit, script di akhir │
  │ body) → init() dipanggil                    │
  └────────────────────────────────────────────┘
                    │
                    ▼
  ┌────────────────────────────────────────────┐
  │ loadSidebarData()                           │
  │  → AJAX GET_SIDEBAR                         │
  │  → set sbCounts, isApprover                 │
  │  → renderSidebar()                          │
  └────────────────────────────────────────────┘
                    │
                    ▼
  ┌────────────────────────────────────────────┐
  │ State: idle, menunggu interaksi user        │
  │  - Sidebar menampilkan 2 plant (Surabaya/   │
  │    Semarang), masing2 3 sub-menu:           │
  │    PR One Time Off, History Approve,        │
  │    History Reject, dengan badge count       │
  └────────────────────────────────────────────┘
                    │  user klik salah satu sub-menu
                    ▼
  ┌────────────────────────────────────────────┐
  │ switchView(plant, mode)                     │
  │  - reset state (curPage, selBanfns,         │
  │    searchKw, allExpanded, curEstkzFilter)   │
  │  - renderSidebar() (highlight aktif)        │
  │  - showLoading()                            │
  │  - dispatch:                                │
  │     mode='pending'  → fetchList('')         │
  │     mode='hist_app' → fetchHistApp()        │
  │     mode='hist_rej' → fetchHistRej()        │
  └────────────────────────────────────────────┘
                    │
        ┌───────────┴───────────────┐
        ▼                            ▼
  ┌───────────────┐          ┌────────────────────┐
  │ renderList()   │          │ renderHistTable()  │
  │  - sticky      │          │  - sticky header   │
  │    header+     │          │  - search box      │
  │    toolbar     │          │  - buildHistTable()│
  │  - card list   │          └────────────────────┘
  │  - pagination  │
  │  - FAB (jika   │
  │    isApprover  │
  │    & total>0)  │
  └───────────────┘
        │
        │ user expand card → toggleExpand(banfn) → loadDetail(banfn)
        │   → AJAX GET_DETAIL → render tabel item PR di dalam card
        │
        │ user search/filter/paging → re-render dari allData/filteredData
        │   (client-side, tanpa request baru kecuali ganti estkz filter)
        │
        │ user (approver) checklist PR → toggleSelect/toggleSelectAll
        │   → updateFabInfo() (FAB menampilkan jumlah PR dipilih)
        │
        │ user klik FAB Approve/Reject → showModalApprove()/showModalReject()
        │   → modal konfirmasi
        │
        │ user konfirmasi → confirmApprove()/confirmReject()
        │   → processAction(banfns, action, notes)
        ▼
  ┌────────────────────────────────────────────┐
  │ processAction (loading overlay tampil)      │
  │  loop sequential per banfn:                 │
  │    POST action=PROCESS                      │
  │    - sukses → fade-out card, ok++           │
  │    - gagal  → push ke errs[]                │
  │  setelah semua selesai:                     │
  │    - tampilkan toast hasil (sukses/error)   │
  │    - reset selBanfns                        │
  │    - loadSidebarData() (refresh badge count)│
  │    - delay 700ms → reload view aktif        │
  │      (fetchList/fetchHistApp/fetchHistRej)  │
  └────────────────────────────────────────────┘
                    │
                    └──► kembali ke "State: idle" dengan data ter-refresh
```

### 4.2 `main.htm` — Page Lifecycle (Server-only, Stateless per Request)

```
Setiap request ke main.htm independen (tidak ada session state BSP yang
dipertahankan antar request — setiap action query ulang ke database):

  Request masuk
       │
       ▼
  Parse form fields
       │
       ▼
  Tentukan is_approver (berdasarkan sy-uname saat ini)
       │
       ▼
  ┌─── action kosong? ──Yes──► next_page('index.htm') → EXIT (lifecycle selesai,
  │                                                       tidak render JSON)
  No
       │
       ▼
  Set header JSON
       │
       ▼
  CASE action → 1 handler dieksekusi (SELECT/BAPI/MODIFY/COMMIT sesuai action)
       │
       ▼
  append_cdata(JSON) + response_complete()
       │
       ▼
  EXIT  (lifecycle selesai — tidak ada fase render Layout BSP standar
         karena response sudah "complete" sebelum BSP lanjut ke layout)
```

---

## 5. Ringkasan Karakteristik Arsitektur

- **2 BSP page saja**: `index.htm` (UI shell, render sekali) dan `main.htm` (JSON API, dipanggil berkali-kali via AJAX).
- **Tidak ada BSP Layout/Event terpisah** (`OnInitialization`/`OnInputProcessing`/`OnLayout`) — keduanya adalah "Page with Flow Logic" dengan satu blok scriptlet.
- **State aplikasi sepenuhnya di client (JS)** — server (`main.htm`) stateless, setiap request query ulang ke `EBAN`/`ZROTO_*`.
- **Otorisasi sederhana berbasis `sy-uname` hardcode** (`KMI-BOD`), bukan PFCG role.
- **Audit trail manual** via custom Z-table (`ZROTO_APP_HIST`, `ZROTO_REJ_HIST`) yang dijaga konsisten dengan hasil BAPI melalui pola commit/rollback eksplisit.
- **MIME `background.png` tidak terpakai** — kandidat cleanup atau fitur yang belum selesai.
