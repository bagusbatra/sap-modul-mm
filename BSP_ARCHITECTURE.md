# BSP Architecture Analysis — ZPR_REL_BSP

> Dokumen ini adalah hasil reverse engineering source code BSP yang ada pada folder
> `ZPR_REL_BSP/Page with FLow Logic/` (`index.htm`, `main.htm`) dan
> `ZPR_REL_BSP/MIMEs/` (`logo.png`, `background.png`, `surabaya.png`, `semarang.png`).
> Tidak ada kode baru yang dibuat — dokumen ini murni dokumentasi sistem yang sudah ada.

---

## 1. BSP Application

| Atribut | Nilai |
|---|---|
| **BSP Application Name** | `ZPR_REL_BSP` |
| **URL Aplikasi** | `/sap/bc/bsp/sap/zpr_rel_bsp/index.htm` |
| **Judul Halaman** | "Release PR ROTO - PT. Kayu Mebel Indonesia" |
| **Bahasa Halaman** | `<%@page language="abap"%>` (Page with Flow Logic, scriptlet ABAP) |
| **Tujuan Bisnis** | Aplikasi web internal untuk **approval / release Purchase Requisition (PR) tipe ROTO ("One Time Off")** oleh BOD (Board of Director), per Plant (Surabaya `1200` & Semarang `1300`) |
| **User yang Berhak Approve** | User dengan `sy-uname = 'KMI-BOD'` (hardcoded di `main.htm`) |
| **Pola Arsitektur** | **SPA (Single Page Application)** ala AJAX — `index.htm` adalah shell HTML+CSS+JS statis, `main.htm` berfungsi sebagai REST/JSON API backend yang dipanggil via `fetch()` |

---

## 2. Pages

### 2.1 `index.htm` — Main Page (UI Shell)

- **Page directive**: `<%@page language="abap"%>` → Page with Flow Logic.
- **Bagian scriptlet ABAP** (di-eksekusi saat page load / `OnInitialization`-equivalent):
  - Mengambil `sy-uname` user yang sedang login.
  - Memanggil `BAPI_USER_GET_DETAIL` untuk mendapatkan `fullname` user dari Address (`bapiaddr3-fullname`).
  - Jika `fullname` kosong, fallback ke `sy-uname`.
  - Hasil (`lv_uname2`, `lv_fullname2`) di-render langsung ke HTML via ABAP expression `<%= ... %>` pada bagian header (avatar inisial & nama user).
- **Bagian HTML/CSS**: Layout dashboard lengkap — header, sidebar (collapsible per-plant), area konten utama, FAB (Floating Action Button) untuk approve/reject massal, modal Approve, modal Reject, overlay loading, toast notification. Semua styling inline (`<style>` di `<head>`), tidak ada file CSS terpisah.
- **Bagian JavaScript** (inline `<script>`): seluruh logic SPA — render sidebar, render daftar PR, render detail PR, render history, pagination, search, expand/collapse, select/deselect, modal, AJAX call ke `main.htm`.
- **Tidak memiliki Event Handler ABAP** (`OnInitialization`/`OnInputProcessing`/`OnLayout`) terpisah secara eksplisit — semuanya digabung dalam satu blok scriptlet di awal page (karena page ini hanya dipakai untuk render shell, bukan untuk memproses form submit).

### 2.2 `main.htm` — Backend Handler / "Controller" Page

- **Page directive**: `<%@page language="abap"%>` → Page with Flow Logic, **tidak memiliki bagian HTML/Layout sama sekali** — murni scriptlet ABAP yang menghasilkan response JSON atau melakukan redirect.
- Difungsikan sebagai **AJAX endpoint / mini-controller** yang dipanggil oleh `index.htm` melalui `fetch('main.htm?...')` (GET) maupun `fetch('main.htm', {method:'POST', ...})`.
- Menentukan respons berdasarkan parameter form `action` (lihat §4 Flow Logic).
- Jika diakses langsung tanpa parameter `action` (misalnya browser membuka `main.htm` langsung), maka:
  ```abap
  IF lv_action IS INITIAL.
    _m_navigation->next_page( 'index.htm' ).
    EXIT.
  ENDIF.
  ```
  → redirect ke `index.htm` (lihat §6 Navigation Flow).

---

## 3. Flow Logic (Event Handler `main.htm`)

`main.htm` adalah satu blok flow-logic besar yang berperan sebagai **dispatcher/router** berbasis parameter `action`. Strukturnya:

1. **Ambil parameter request** via `request->get_form_field(...)`:
   - `action` — nama operasi (router key)
   - `werks` — kode plant (`1200` / `1300`)
   - `bsart` — document type (tidak banyak dipakai langsung, default konteks `ROTO`)
   - `banfn` — nomor PR (Purchase Requisition number)
   - `pr_action` — sub-aksi untuk `action=PROCESS` (`approve` / `delete`)
   - `notes` — catatan alasan reject
   - `estkz` — filter jenis kebutuhan (Purchasing Requisition Type indicator)
2. **Cek hak akses approver**:
   ```abap
   IF lv_uname = 'KMI-BOD'.
     lv_is_approver = abap_true.
   ELSE.
     lv_is_approver = abap_false.
   ENDIF.
   ```
3. **Macro helper**:
   - `escape_json` — escape karakter khusus (`\`, `"`, `/`, newline, CR/LF, tab) agar string aman dimasukkan ke JSON manual (karena JSON dibangun dengan `CONCATENATE`, bukan library JSON).
   - `fmt_date` — format tanggal `YYYYMMDD` → `DD.MM.YYYY`, atau `-` jika kosong/`00000000`.
4. **Redirect guard**: jika `action` kosong → `_m_navigation->next_page('index.htm')`.
5. **Set response header**: `Content-Type: application/json; charset=utf-8`, `Cache-Control: no-cache`.
6. **`CASE lv_action`** — dispatch ke salah satu handler (lihat §4 Event Handler / Action Handlers di bawah).
7. Setiap branch menghasilkan string `lv_output` (JSON manual via `CONCATENATE`), lalu di-output via `response->append_cdata( lv_output )` dan `_m_navigation->response_complete( )` lalu `EXIT`.

---

## 4. Event Handler (Action Handlers di `main.htm`)

Semua handler berada dalam satu `CASE lv_action.` ... `ENDCASE.` — masing-masing `WHEN` setara dengan satu "event" API:

### 4.1 `GET_SIDEBAR`
- **Trigger**: dipanggil saat `index.htm` load (`init() → loadSidebarData()`).
- **Logic**:
  - Cek apakah user adalah approver (`lv_is_approver`).
  - Hitung jumlah PR pending (status `frgkz='X'`, `frgzu=' '`, `loekz=' '`, `bsart='ROTO'`) per plant `1200` & `1300` dari tabel `EBAN`.
  - Hitung jumlah history reject per plant dari `ZROTO_REJ_HIST`.
  - Hitung jumlah history approve per plant dari `ZROTO_APP_HIST`.
- **Output**: JSON `{"status":"S","is_approver":bool,"pending":{...},"hist_rej":{...},"hist_app":{...}}`.

### 4.2 `GET_LIST`
- **Trigger**: `switchView(plant,'pending')` → `fetchList(estkz)`.
- **Param wajib**: `werks`. Optional: `estkz` (`MRP` / `NONMRP` / kosong).
- **Logic**:
  1. Validasi `werks` tidak kosong → jika kosong, return error JSON.
  2. `SELECT` header PR dari `EBAN` dengan filter `bsart='ROTO'`, `werks=lv_werks`, `frgkz='X'` (sudah masuk approval), `frgzu=' '` (belum di-release), `loekz=' '` (belum dihapus), order by `banfn` descending.
  3. Dedup header per `banfn` (`SORT` + `DELETE ADJACENT DUPLICATES`).
  4. Filter tambahan berdasarkan `estkz` (kolom "Estimated Kennzeichen" / jenis kebutuhan):
     - `MRP` → hanya `estkz = 'B'`.
     - `NONMRP` → hanya `estkz <> 'B'`.
  5. Build range `lt_bn_rng` dari `banfn` header, lalu `SELECT` semua item PR (`EBAN`) yang `banfn IN lt_bn_rng AND loekz=' '`.
  6. `SELECT` deskripsi material dari `MAKT` (filter by `spras = sy-langu`) — namun field `maktx` ini **tidak dipakai di response GET_LIST** (hanya dikumpulkan, dipakai aktual di `GET_DETAIL`).
  7. Resolve nama lengkap pembuat PR (`ernam`) via `USR21` → `ADRP` (`persnumber`, filter `date_from <= sy-datum`, ambil yang terbaru).
  8. Untuk tiap header PR, hitung total nilai (`SUM(menge * preis)` dari item-itemnya), ambil `waers` dari item pertama (default `IDR`), format tanggal `badat`, hitung jumlah item.
  9. Build JSON array manual per PR: `banfn, badat, werks, bsart, txz01, ernam, ernam_full, ekgrp, estkz, item_count, total_value, waers`.
- **Output**: `{"status":"S","message":"OK","data":[ {...PR header...}, ... ]}` atau `{"status":"S","message":"OK","data":[]}` jika kosong, atau `{"status":"E",...}` jika `werks` kosong.

### 4.3 `GET_DETAIL`
- **Trigger**: `loadDetail(banfn)` saat user expand satu card PR.
- **Param wajib**: `banfn`.
- **Logic**:
  1. Validasi `banfn` tidak kosong.
  2. `SELECT` semua item `EBAN` untuk `banfn` tsb (`loekz=' '`), order by `bnfpo`.
  3. `SELECT` `MAKT` untuk semua `matnr` yang muncul (filter `spras = sy-langu`) → dapat deskripsi material (`maktx`); jika tidak ditemukan fallback ke `txz01` (short text PR item).
  4. Build JSON array per item: `bnfpo, matnr, txz01, maktx, menge, meins, preis, peinh, waers, total (menge*preis), lfdat (formatted)`.
- **Output**: `{"status":"S","message":"OK","data":[ {...item...}, ... ]}`.

### 4.4 `GET_HIST_REJ`
- **Trigger**: `switchView(plant,'hist_rej')` → `fetchHistRej()`.
- **Param wajib**: `werks`.
- **Logic**: `SELECT` dari custom table **`ZROTO_REJ_HIST`** where `werks = lv_werks`, order by `del_at DESC, del_tm DESC`. Format tanggal (`erdat`, `del_at`) dan jam `del_tm` (`HHMMSS` → `HH:MM:SS`). Hitung `total = menge * preis` per baris.
- **Output**: `{"status":"S","message":"OK","data":[ {...history reject row...}, ... ]}` termasuk `del_by`, `del_at`, `del_tm`, `reason`.

### 4.5 `GET_HIST_APP`
- **Trigger**: `switchView(plant,'hist_app')` → `fetchHistApp()`.
- **Param wajib**: `werks`.
- **Logic**: Sama seperti `GET_HIST_REJ` tapi dari custom table **`ZROTO_APP_HIST`**, kolom tambahan `app_by`, `app_at`, `app_tm` (bukan `del_*`/`reason`).
- **Output**: `{"status":"S","message":"OK","data":[ {...history approve row...}, ... ]}`.

### 4.6 `PROCESS` — Approve / Reject (Inti Business Logic)
- **Trigger**: `confirmApprove()` → `processAction(banfns,'approve','')` atau `confirmReject()` → `processAction(banfns,'delete',notes)`. Dipanggil **satu PR per request** (sequential loop di JS — lihat §"Process Action" pada `BSP_FLOW.md`).
- **Param**: `banfn`, `pr_action` (`approve`/`delete`), `notes` (untuk reject).
- **Authorization check**: jika `lv_is_approver = abap_false` → return error `"Anda tidak memiliki hak akses"` (403-equivalent).
- **Validasi**: `banfn` tidak boleh kosong; ambil semua item `EBAN` untuk `banfn` tsb (`loekz=' '`) — jika kosong → error "PR ... tidak ditemukan atau sudah diproses".

#### a) `pr_action = 'approve'`
1. Loop semua item PR → panggil `BAPI_REQUISITION_RELEASE` per item dengan `rel_code = 'P2'` (Release Code "PR BOD Approval"), `use_exceptions='X'`, `no_commit_work='X'`.
2. Tangkap exception dan/atau pesan error dari tabel `return`.
3. Jika minimal 1 item berhasil (`lv_ap_ok > 0`):
   - `BAPI_TRANSACTION_COMMIT` (wait).
   - Insert/update record ke custom table **`ZROTO_APP_HIST`** per item (`MODIFY zroto_app_hist FROM ls_zapp`), mencatat `app_by = sy-uname`, `app_at = sy-datum`, `app_tm = sy-uzeit`.
   - `COMMIT WORK AND WAIT`.
   - Return `{"status":"S","message":"PR <banfn> berhasil di-approve (<n> item)"}`.
4. Jika tidak ada yang berhasil → `BAPI_TRANSACTION_ROLLBACK`, return `{"status":"E","message":"<pesan error>"}`.

#### b) `pr_action = 'delete'` (Reject)
1. Loop semua item PR → insert record ke custom table **`ZROTO_REJ_HIST`** (`MODIFY zroto_rej_hist FROM ls_zroto`), mencatat `del_by`, `del_at`, `del_tm`, `reason` (dari `notes`).
2. `COMMIT WORK AND WAIT` (history disimpan **sebelum** delete dieksekusi).
3. Build tabel `lt_delitem` (per item: `preq_item = bnfpo`, `delete_ind = 'L'` → flag delete).
4. Panggil `BAPI_REQUISITION_DELETE` dengan `number = banfn`, `requisition_items_to_delete = lt_delitem`.
5. Jika **tidak ada** error (`type='E'` tidak ditemukan di `return`) → return `{"status":"S","message":"PR <banfn> berhasil di-reject/delete"}`.
6. Jika ada error → **rollback history**: `DELETE FROM zroto_rej_hist WHERE banfn = lv_banfn_e`, `COMMIT WORK AND WAIT`, return `{"status":"E","message":"<pesan error BAPI>"}`.

> Catatan konsistensi: untuk approve, history disimpan **setelah** BAPI sukses; untuk reject, history disimpan **sebelum** BAPI dipanggil lalu di-rollback manual jika BAPI gagal — pola yang sedikit asimetris namun keduanya menjamin history konsisten dengan hasil akhir BAPI.

#### c) `pr_action` selain `approve`/`delete`
- Return `{"status":"E","message":"pr_action tidak valid"}`.

### 4.7 `WHEN OTHERS` (action tidak dikenal)
- Return `{"status":"E","message":"Action tidak dikenal"}`.

---

## 5. Form Processing

| Form Field | Sumber | Dipakai di Action | Keterangan |
|---|---|---|---|
| `action` | query string / POST body | Semua | Router key (`GET_SIDEBAR`, `GET_LIST`, `GET_DETAIL`, `GET_HIST_REJ`, `GET_HIST_APP`, `PROCESS`) |
| `werks` | query string | `GET_LIST`, `GET_HIST_REJ`, `GET_HIST_APP` | Kode plant (`1200`/`1300`) |
| `bsart` | form field (di-declare, tidak di-pakai eksplisit) | - | Kemungkinan sisa/legacy field, konteks selalu `ROTO` (hardcoded di query) |
| `banfn` | query string (`GET_DETAIL`) / POST body (`PROCESS`) | `GET_DETAIL`, `PROCESS` | Nomor PR |
| `pr_action` | POST body | `PROCESS` | `approve` / `delete` |
| `notes` | POST body | `PROCESS` (delete) | Alasan reject, disimpan ke `ZROTO_REJ_HIST.REASON` |
| `estkz` | query string | `GET_LIST` | `MRP` / `NONMRP` / kosong (filter jenis kebutuhan) |

**Cara pengiriman dari `index.htm`**:
- `GET` (query string) untuk semua operasi *read*: `GET_SIDEBAR`, `GET_LIST`, `GET_DETAIL`, `GET_HIST_APP`, `GET_HIST_REJ` — via `fetch(API_URL + '?action=...&...')`.
- `POST` (`application/x-www-form-urlencoded`, helper `postOpts(body)`) untuk operasi *write*: `PROCESS` — body berisi `action=PROCESS&banfn=...&pr_action=...&notes=...`.

---

## 6. Navigation Flow

1. **Browser request `index.htm`** (langsung, atau via redirect dari `main.htm` tanpa `action`):
   - BSP runtime menjalankan scriptlet ABAP (ambil user info), lalu render full HTML/CSS/JS shell.
2. **Client-side (JS) `init()`** dipanggil otomatis saat script di `index.htm` selesai dimuat → memicu `loadSidebarData()` → AJAX `GET main.htm?action=GET_SIDEBAR`.
3. **`main.htm` dipanggil via AJAX** (action selalu terisi dari sini) — tidak pernah melakukan render HTML, hanya:
   - Set response sebagai JSON.
   - Dispatch ke handler sesuai `action`.
   - `response_complete()` → mengakhiri response tanpa lanjut ke fase rendering BSP normal.
4. **`main.htm` tanpa `action`** (akses langsung oleh browser, mis. refresh URL salah / bookmark salah) → `_m_navigation->next_page('index.htm')` → redirect ke shell utama.
5. **Logout flow** (`doLogout()` di `index.htm`):
   - `fetch('/sap/public/bc/icf/logoff', {credentials:'include'})` untuk invalidasi sesi ICF.
   - Lalu `XMLHttpRequest` ke `/sap/bc/bsp/sap/zpr_rel_bsp/index.htm` (memicu re-auth basic/SSO).
   - `window.location.replace('/sap/bc/bsp/sap/zpr_rel_bsp/index.htm')` untuk reload halaman (akan memunculkan prompt login baru).
   - Ada juga handler `pageshow` (untuk kasus back-button setelah logout via bfcache) yang redirect ke `/sap/public/bc/icf/logoff` jika `sessionStorage.logged_out === '1'`.

**Tidak ada navigasi antar-page BSP lain** (hanya 2 page: `index.htm` ↔ `main.htm`, dengan `main.htm` murni sebagai data layer/JSON API, bukan page tujuan navigasi user).

---

## 7. MIME Objects

| File | Lokasi Referensi | Penggunaan |
|---|---|---|
| `logo.png` | `index.htm` baris ~620, tag `<img src="logo.png">` di header (`.hdr-logo`) | Logo perusahaan (PT. Kayu Mebel Indonesia / KMI) di header aplikasi |
| `surabaya.png` | `index.htm` — `renderSidebar()`, array `PLANT_LABELS`/`plants` (`{code:'1200', name:'Surabaya', img:'surabaya.png'}`) | Icon plant Surabaya (1200) di sidebar |
| `semarang.png` | `index.htm` — `renderSidebar()`, (`{code:'1300', name:'Semarang', img:'semarang.png'}`) | Icon plant Semarang (1300) di sidebar |
| `background.png` | **Tidak ditemukan referensi** di `index.htm` maupun `main.htm` | Asset tersedia di folder MIME tetapi **tidak dipakai** pada source saat ini — kemungkinan sisa asset lama/reserved untuk background halaman yang belum (atau tidak jadi) diimplementasikan |

> Semua referensi MIME menggunakan path relatif (`logo.png`, `surabaya.png`, `semarang.png`) — pada runtime BSP, path relatif ini di-resolve oleh framework BSP terhadap MIME repository aplikasi `ZPR_REL_BSP` (umumnya menjadi URL `/sap/public/bc/.../mimes/zpr_rel_bsp/<file>` atau serupa, tergantung konfigurasi).

---

## 8. Business Logic

### 8.1 Konteks Bisnis
Aplikasi ini adalah **simulator/portal approval untuk PR (Purchase Requisition) bertipe `ROTO`** ("PR One Time Off" / pembelian non-rutin) yang sudah masuk tahap *release strategy* (`frgkz='X'`, sudah ada strategi rilis aktif) tetapi **belum di-release sepenuhnya** (`frgzu=' '`). Approver tunggal adalah **BOD** (user `KMI-BOD`), dengan release code `P2` ("PR BOD Approval").

### 8.2 Aturan Filter Data Pending
PR dianggap "pending approval" jika di tabel `EBAN`:
- `bsart = 'ROTO'`
- `werks IN ('1200','1300')` (Surabaya/Semarang)
- `frgkz = 'X'` (release indicator aktif / sudah ada strategi rilis)
- `frgzu = ' '` (belum ada release status — belum di-approve final)
- `loekz = ' '` (belum dihapus/flag delete)

### 8.3 Klasifikasi Jenis Kebutuhan (`ESTKZ`)
Field `estkz` (Purchase Requisition: Indicator: Source of Origin) dipetakan ke label di frontend (`ESTKZ_MAP`):
`B`=MRP, `D`=Direct, `F`=Prod.Order, `G`=Store Order, `R`=Manual, `U`=Planned Order, `V`=SD Doc, `M`=Monthly, `Y`=Annual, `A`=SAP APO, `I`=SAP IBP, `T`=S4CRM, `S`=Self-Svc, `E`=External. Filter UI hanya membedakan `B` (MRP) vs selain `B` (Non-MRP).

### 8.4 Aksi Approve
- Menggunakan `BAPI_REQUISITION_RELEASE` per item PR dengan `rel_code='P2'`.
- Setelah commit sukses, dicatat ke **`ZROTO_APP_HIST`** (audit trail approve: siapa, kapan/jam).
- PR yang berhasil di-approve akan **hilang dari daftar pending** pada reload berikutnya (karena `frgzu` akan terisi oleh BAPI sehingga tidak lagi memenuhi filter `frgzu=' '`).

### 8.5 Aksi Reject (Delete)
- Mencatat audit trail ke **`ZROTO_REJ_HIST`** (siapa, kapan/jam, alasan) **sebelum** menjalankan `BAPI_REQUISITION_DELETE` (set `delete_ind='L'` per item).
- Jika BAPI delete gagal, history reject yang sudah disimpan akan **dihapus kembali** (rollback manual) agar data history tetap konsisten dengan kondisi nyata di SAP.

### 8.6 Audit Trail / Custom Tables
| Tabel | Fungsi |
|---|---|
| `ZROTO_APP_HIST` | Riwayat PR yang di-approve (per item): `banfn, bnfpo, werks, bsart, txz01, ernam, erdat, menge, meins, preis, peinh, waers, ekgrp, app_by, app_at, app_tm` |
| `ZROTO_REJ_HIST` | Riwayat PR yang di-reject/delete (per item): sama seperti di atas + `del_by, del_at, del_tm, reason` |

### 8.7 Tabel Standar SAP yang Digunakan
| Tabel | Fungsi dalam Aplikasi |
|---|---|
| `EBAN` | Sumber data utama PR (header & item), termasuk status release (`frgkz`, `frgzu`), flag delete (`loekz`), jenis kebutuhan (`estkz`) |
| `MAKT` | Deskripsi material (`maktx`) untuk item PR yang punya `matnr` |
| `USR21` / `ADRP` | Resolve `sy-uname`/`ernam` → nama lengkap user (untuk ditampilkan sebagai "Dibuat Oleh") |

### 8.8 BAPI yang Digunakan
| BAPI | Fungsi |
|---|---|
| `BAPI_USER_GET_DETAIL` | Ambil detail user login (untuk nama lengkap di header `index.htm`) |
| `BAPI_REQUISITION_RELEASE` | Release/approve item PR dengan kode `P2` |
| `BAPI_REQUISITION_DELETE` | Hapus (flag delete) item PR saat reject |
| `BAPI_TRANSACTION_COMMIT` / `BAPI_TRANSACTION_ROLLBACK` | Commit/rollback hasil `BAPI_REQUISITION_RELEASE` |

### 8.9 Otorisasi
- Otorisasi approve/reject **hardcoded** berdasarkan `sy-uname = 'KMI-BOD'` — bukan menggunakan PFCG role/authorization object standar. Semua user lain hanya bisa **melihat** (read-only: sidebar, list, detail, history) tetapi tidak bisa approve/reject (checkbox seleksi & FAB tidak tampil karena `isApprover=false`, dan backend `PROCESS` juga menolak dengan pesan "Anda tidak memiliki hak akses").
