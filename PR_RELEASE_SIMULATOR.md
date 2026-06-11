# BSP Simulator — Release Purchase Requisition (Release PR)

Simulasi BSP (mengikuti tampilan & pola "Page with Flow Logic" SAP ECC) untuk
proses **Release/Approval Purchase Requisition (PR)**, dibangun di atas
[BSP Engine](bsp-engine/README.md) dan tabel `EBAN`/`MARA`/`MAKT` dari
[ERD.md](ERD.md).

> Akses: login ke BSP Engine → menu navigasi **Release PR (MM) ▸ Purchase
> Requisition List** (`?page=pr-list`).

## Fitur

| Fitur | Implementasi |
|---|---|
| List Purchase Requisition | `?page=pr-list` — tabel ALV-style dari `EBAN` join `MAKT`/`MARA` |
| Detail PR | `?page=pr-detail&banfn=...&bnfpo=...` — header + item + status release |
| Approve | OK-Code `approve` pada halaman detail → `ZZRELSTATUS = 'A'` |
| Reject | OK-Code `reject` (+ `rejectnote` wajib) → `ZZRELSTATUS = 'R'` |
| Filter | Selection bar: Release Status, Plant (`WERKS`) |
| Search | Pencarian bebas pada No. PR, No. Material, dan Deskripsi Material |

## Komponen Baru

| File | Peran |
|---|---|
| `bsp-engine/core/Database.php` | Koneksi PDO ke `sap_mm_portal` (baca konfigurasi dari `.env`) |
| `bsp-engine/core/EbanRepository.php` | Query `EBAN`/`MAKT`/`MARA` + update status release |
| `bsp-engine/pages/PrListPage.php` | Page class — List screen |
| `bsp-engine/pages/PrDetailPage.php` | Page class — Detail screen + Approve/Reject |
| `bsp-engine/pages/templates/pr-list.php` | Template List |
| `bsp-engine/pages/templates/pr-detail.php` | Template Detail |

## Field Custom (Z) pada EBAN

Karena tabel `EBAN` standar SAP tidak memiliki status approval workflow
generik yang sederhana, simulator ini menambahkan 4 field custom (konvensi
`ZZ` SAP) — lihat `database.sql`:

| Field | Tipe | Keterangan |
|---|---|---|
| `ZZRELSTATUS` | `CHAR(1)` | `P` = Pending, `A` = Approved, `R` = Rejected (default `P`) |
| `ZZRELBY` | `VARCHAR(12)` | `sy-uname` user yang melakukan Approve/Reject |
| `ZZRELDAT` | `DATE` | Tanggal Approve/Reject (`CURDATE()`) |
| `ZZRELNOTE` | `VARCHAR(100)` | Catatan approval / alasan reject |

PR dengan `ZZRELSTATUS = 'A'` atau `'R'` dianggap sudah final — tombol
Approve/Reject tidak lagi ditampilkan di halaman detail.

---

## Flow End-to-End

```
User
 │
 ▼
Open BSP  ──────────────►  GET /bsp-engine/public/?page=pr-list
 │                           (auth guard: redirect ke 'login' jika belum logon)
 ▼
Load PR  ───────────────►  PrListPage::onInitialization()
 │                           - baca filter dari query string (status, werks, search)
 │                           - EbanRepository::findAll($filters)
 │                           - render pr-list.php (tabel + selection bar)
 ▼
User klik salah satu baris ─► GET ?page=pr-detail&banfn=...&bnfpo=...
 │                           - PrDetailPage::onInitialization()
 │                           - EbanRepository::find($banfn, $bnfpo)
 │                           - render pr-detail.php (header, item, status)
 ▼
Approve (atau Reject) ────►  POST ?page=pr-detail&banfn=...&bnfpo=...
 │                            okcode = 'approve' / 'reject'
 │                           - PrDetailPage::onInputProcessing()
 ▼
Update Status  ───────────►  EbanRepository::updateReleaseStatus(...)
                              UPDATE eban SET ZZRELSTATUS=..., ZZRELBY=sy-uname,
                                              ZZRELDAT=CURDATE(), ZZRELNOTE=...
                              → MessageManager::addSuccess/addWarning (S/W)
                              → reload data, render ulang pr-detail.php
                                dengan badge status & message area terupdate
```

---

## Dokumentasi Event per Halaman

### 1. `pr-list` — Purchase Requisition List

| Event (BSP) | Method | Kapan dijalankan | Apa yang terjadi |
|---|---|---|---|
| `OnInitialization` | `PrListPage::onInitialization()` | Setiap request (GET) | 1. Baca query string `status`, `werks`, `search` ke array `$filters`.<br>2. Panggil `EbanRepository::findAll($filters)` → `SELECT ... FROM eban e LEFT JOIN makt m ... LEFT JOIN mara ma ... WHERE e.mandt='100' [AND filter...]`.<br>3. Panggil `EbanRepository::listPlants()` untuk isi dropdown Plant. |
| `OnInputProcessing` | *(tidak diimplementasikan — list page bersifat read-only)* | — | Filter & Search dikirim sebagai **GET** (selection screen), sehingga tidak memerlukan pemrosesan OK-Code. URL dapat di-bookmark/dibagikan, sama seperti hasil selection screen ALV report di SAP GUI. |
| `OnLayout` | `PrListPage::onLayout()` | Setelah inisialisasi | Menyiapkan variabel `items`, `filters`, `plants`, `statusLabels` untuk template. |
| Render | `pr-list.php` | — | Menampilkan **selection bar** (Release Status, Plant, Search) dan **tabel hasil** (No. PR, Item, Material, Deskripsi, Qty, UoM, Plant, Pur. Group, Tanggal, Nilai, Status badge). Setiap baris bisa diklik untuk membuka Detail. |

**Filter & Search yang didukung:**

- `status` — `P`/`A`/`R`, exact match pada `EBAN.ZZRELSTATUS`
- `werks` — exact match pada `EBAN.WERKS` (Plant)
- `search` — `LIKE '%...%'` terhadap `EBAN.BANFN`, `EBAN.MATNR`, `EBAN.TXZ01`,
  dan `MAKT.MAKTX` (deskripsi material bahasa Indonesia)

---

### 2. `pr-detail` — Purchase Requisition Detail

| Event (BSP) | Method | Kapan dijalankan | Apa yang terjadi |
|---|---|---|---|
| `OnInitialization` | `PrDetailPage::onInitialization()` | Setiap request (GET & POST) | 1. Baca `banfn` dan `bnfpo` dari query string.<br>2. `EbanRepository::find($banfn, $bnfpo)` → `SELECT e.*, ... FROM eban e LEFT JOIN makt m ... LEFT JOIN mara ma ... WHERE mandt/banfn/bnfpo`.<br>3. Jika tidak ditemukan → `MessageManager::addError(..., 'ZBSP', '300')` dan `$pr = null`. |
| `OnInputProcessing` | `PrDetailPage::onInputProcessing()` | Hanya saat POST (klik tombol) | Membaca OK-Code (`okcode`) dan menjalankan salah satu event berikut: |

#### Event: `back` / `cancel` (OK-Code)
- Dicek **paling awal**, terlepas dari apakah PR ditemukan atau tidak.
- Memanggil `navigate('pr-list')` → `Application` melakukan redirect
  `Location: ?page=pr-list` (analog `_m_navigation->next_page('pr-list.htm')`).

#### Event: `approve` (OK-Code)
1. Jika `ZZRELSTATUS` sudah `'A'` → `MessageManager::addInfo(..., 'ZBSP', '301')`
   ("Purchase Requisition ini sudah berstatus Approved."), tidak ada update.
2. Selain itu → `EbanRepository::updateReleaseStatus($banfn, $bnfpo, 'A', sy-uname, 'Disetujui melalui BSP Release PR Simulator')`
   ```sql
   UPDATE eban
   SET ZZRELSTATUS = 'A', ZZRELBY = '<sy-uname>', ZZRELDAT = CURDATE(),
       ZZRELNOTE = 'Disetujui melalui BSP Release PR Simulator'
   WHERE mandt = '100' AND banfn = :banfn AND bnfpo = :bnfpo
   ```
3. `MessageManager::addSuccess(..., 'ZBSP', '302')` — *"Purchase Requisition
   {banfn}/{bnfpo} telah di-Approve."* (pesan tipe **S**, hijau).
4. Data PR di-reload (`find()` lagi) sehingga badge status & info "Diproses
   Oleh"/"Tgl. Proses" langsung ter-refresh tanpa perlu redirect.

#### Event: `reject` (OK-Code)
1. Jika `ZZRELSTATUS` sudah `'R'` → `MessageManager::addInfo(..., 'ZBSP', '303')`
   ("Purchase Requisition ini sudah berstatus Rejected."), tidak ada update.
2. Validasi: field `rejectnote` (Reject Reason) **wajib diisi**. Jika kosong →
   `MessageManager::addError(..., 'ZBSP', '304')` — *"Alasan penolakan (Reject
   Reason) wajib diisi."* (pesan tipe **E**, merah), tidak ada update.
3. Jika valid → `EbanRepository::updateReleaseStatus($banfn, $bnfpo, 'R', sy-uname, $rejectnote)`
   ```sql
   UPDATE eban
   SET ZZRELSTATUS = 'R', ZZRELBY = '<sy-uname>', ZZRELDAT = CURDATE(),
       ZZRELNOTE = '<rejectnote>'
   WHERE mandt = '100' AND banfn = :banfn AND bnfpo = :bnfpo
   ```
4. `MessageManager::addWarning(..., 'ZBSP', '305')` — *"Purchase Requisition
   {banfn}/{bnfpo} telah di-Reject."* (pesan tipe **W**, kuning).
5. Data PR di-reload, badge berubah menjadi **Rejected** dan catatan
   ditampilkan di kolom "Catatan".

| Event (BSP) | Method | Kapan dijalankan | Apa yang terjadi |
|---|---|---|---|
| `OnLayout` | `PrDetailPage::onLayout()` | Setelah input processing | Menyiapkan variabel `pr`, `banfn`, `bnfpo`, `statusLabels` untuk template. |
| Render | `pr-detail.php` | — | Menampilkan header PR, detail material, status release (badge + audit info), dan: <br>• jika `ZZRELSTATUS = 'P'` → form **Approve** dan form **Reject** (dengan input Reject Reason)<br>• jika sudah `'A'`/`'R'` → pesan info bahwa PR sudah final<br>• tombol **Back to List** (OK-Code `back`) |

---

## Daftar Pesan SAP (Message Class `ZBSP`)

| ID | Tipe | Teks | Dipicu Saat |
|---|---|---|---|
| `ZBSP300` | E (Error) | PR `{banfn}/{bnfpo}` tidak ditemukan | `pr-detail` dibuka dengan `banfn`/`bnfpo` yang tidak ada di `EBAN` |
| `ZBSP301` | I (Info) | PR ini sudah berstatus Approved | OK-Code `approve` pada PR yang `ZZRELSTATUS='A'` |
| `ZBSP302` | S (Success) | PR `{banfn}/{bnfpo}` telah di-Approve | OK-Code `approve` berhasil |
| `ZBSP303` | I (Info) | PR ini sudah berstatus Rejected | OK-Code `reject` pada PR yang `ZZRELSTATUS='R'` |
| `ZBSP304` | E (Error) | Alasan penolakan (Reject Reason) wajib diisi | OK-Code `reject` tanpa `rejectnote` |
| `ZBSP305` | W (Warning) | PR `{banfn}/{bnfpo}` telah di-Reject | OK-Code `reject` berhasil |

---

## Contoh Skenario Uji (Data Dummy)

| No. PR / Item | Material | Status Awal | Skenario |
|---|---|---|---|
| `0010000001/00010`, `00020`, `0010000003/00010` | Kayu Jati, Kayu Mahoni, Paku | `A` (Approved) | Sudah final — tombol Approve/Reject tidak tampil |
| `0010000002/00010`, `00020` | Lem Kayu, Cat Kayu | `P` (Pending) | Coba **Approve** salah satu, **Reject** (dengan alasan) yang lain |
| `0010000004/00010`, `00020` | Rangka Kursi Jati, Daun Meja Mahoni | `P` (Pending) | Uji filter Status = Pending, lalu Search "jati" |
| `0010000005/00010` | Lemari Pakaian 3 Pintu | `R` (Rejected) | Sudah final dengan catatan *"Anggaran belum tersedia, ajukan kembali bulan depan"* |

---

## Catatan Implementasi

- Status `ZZRELSTATUS` adalah field **custom (Z)** — tidak mengubah arti
  field standar `EBAN-FRGKZ`/`EBAN-STATU` agar relasi PR→PO pada
  [ERD.md](ERD.md) tetap konsisten.
- Approve/Reject **tidak** membuat baris baru di `EKKO`/`EKPO` — proses
  konversi PR→PO tetap merupakan langkah terpisah (di luar scope simulator
  ini), sesuai data dummy yang sudah ada (PR `0010000001`/`0010000003`
  yang berstatus `A` memang sudah memiliki PO terkait sejak awal).
- Tidak ada fitur MM lain (Goods Receipt, Invoice, dsb.) yang ditambahkan —
  fokus tetap pada simulasi BSP Release PR sesuai permintaan.
