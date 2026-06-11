# SAP MM Learning Portal

Website dokumentasi & pembelajaran SAP Material Management (MM), dibangun
sesuai [`design.md`](design.md). Iterasi pertama berisi: scaffold Laravel,
modul Learning, TCode Repository, Table Repository, Dashboard, dan Search.

> Catatan: Project ini **bukan** reverse engineering dari source code SAP/BSP
> yang sudah ada — repo awal hanya berisi `README.md` dan `design.md`.
> Web app ini dibangun dari nol berdasarkan design tersebut sebagai *learning
> portal*. Bagian "analisis project lama" pada instruksi awal akan
> diaplikasikan jika source code SAP/BSP yang dimaksud ditambahkan ke repo ini.

## Struktur Project

Struktur mengikuti konvensi Laravel 12:

```
app/
  Http/Controllers/
    HomeController.php       -> halaman Home
    DashboardController.php  -> halaman Dashboard (statistik)
    LearningController.php   -> daftar & detail materi Learning
    TCodeController.php      -> daftar & detail TCode
    SapTableController.php   -> daftar & detail Tabel SAP
    SearchController.php     -> pencarian TCode & Tabel
  Models/
    TCode.php
    SapTable.php
    LearningTopic.php
database/
  migrations/                -> skema tabel t_codes, sap_tables, learning_topics
  seeders/                   -> data awal (TCode ME51N..MIRO, Tabel EBAN..EKBE, materi Learning)
resources/views/
  layouts/app.blade.php      -> layout utama (navbar Bootstrap, footer)
  home.blade.php             -> halaman Home / sitemap
  dashboard.blade.php        -> halaman Dashboard
  learning/                  -> index & show materi Learning
  tcodes/                    -> index & show TCode
  tables/                    -> index & show Tabel SAP
  search/                    -> hasil pencarian
routes/web.php               -> definisi route
```

## Entry Point Aplikasi

* `public/index.php` - front controller standar Laravel.
* `routes/web.php` - mendefinisikan semua route halaman:
  * `/` -> Home
  * `/dashboard` -> Dashboard
  * `/learning`, `/learning/{slug}` -> Learning
  * `/tcodes`, `/tcodes/{code}` -> TCode Repository
  * `/tables`, `/tables/{tableName}` -> Table Repository
  * `/search?q=...` -> Search

## Flow Halaman & Navigasi

```
Home
 ├── Dashboard          (jumlah TCode, Tabel, Project, BSP, progress learning)
 ├── Learning           -> Learning > {category} > {topic}
 ├── TCode Repository   -> TCode > {code} -> link ke Tabel terkait
 ├── Table Repository   -> Tabel > {table_name}
 └── Search             -> hasil pencarian TCode & Tabel
```

Navbar (di `layouts/app.blade.php`) tersedia di semua halaman: Home,
Dashboard, Learning, TCode, Tables, dan form Search.

## Tabel SAP yang Didokumentasikan (data referensi, bukan tabel SAP asli)

Catatan: tabel-tabel berikut adalah **konten/materi** (disimpan di tabel
`sap_tables` milik aplikasi ini), bukan koneksi langsung ke sistem SAP.

| Tabel | Deskripsi |
|-------|-----------|
| EBAN  | Purchase Requisition (item PR) |
| EKKO  | Purchasing Document Header |
| EKPO  | Purchasing Document Item |
| MARA  | General Material Master Data |
| MAKT  | Material Descriptions |
| MARD  | Storage Location Data for Material |
| EKBE  | History per Purchasing Document (GR/IR) |

## TCode yang Didokumentasikan

| TCode | Nama |
|-------|------|
| ME51N | Create Purchase Requisition |
| ME52N | Change Purchase Requisition |
| ME53N | Display Purchase Requisition |
| ME21N | Create Purchase Order |
| ME22N | Change Purchase Order |
| ME23N | Display Purchase Order |
| MIGO  | Goods Movement (Goods Receipt) |
| MIRO  | Enter Incoming Invoice (Invoice Verification) |

## Business Process yang Didokumentasikan

Procurement-to-Invoice flow standar SAP MM (lihat modul Learning > Procurement
Process):

```
Purchase Requisition (ME51N) -> EBAN
        |
Source Determination
        |
RFQ / Quotation
        |
Purchase Order (ME21N) -> EKKO/EKPO
        |
Goods Receipt (MIGO) -> MARD (stok) + EKBE (history)
        |
Invoice Verification (MIRO) -> EKBE (3-way matching)
```

## Database Aplikasi

Tabel database aplikasi ini (MySQL, database `sap_mm_portal`):

* `t_codes` - data TCode (code, name, module, purpose, related_tables, flow, tips, common_error)
* `sap_tables` - data Tabel SAP (table_name, description, key_fields, important_fields, relations, sample_query, business_purpose)
* `learning_topics` - materi Learning (category, title, slug, content, order)
* tabel default Laravel (`users`, `cache`, `jobs`, dst.)

## Setup & Menjalankan

1. `composer install`
2. Copy `.env.example` ke `.env`, sesuaikan kredensial MySQL bila perlu
   (default: host `127.0.0.1`, database `sap_mm_portal`, user `root`, tanpa password)
3. Buat database `sap_mm_portal` di MySQL bila belum ada
4. `php artisan migrate --seed`
5. `php artisan serve`

## Status Implementasi

- [x] Scaffold Laravel + layout Bootstrap + navigasi sesuai sitemap
- [x] Dashboard (statistik TCode, Tabel, Project, BSP, progress)
- [x] Modul Learning (Fundamental, Master Data, Procurement Process,
      Inventory Management, Invoice Verification, Reporting)
- [x] TCode Repository (ME51N - MIRO)
- [x] Table Repository (EBAN, EKKO, EKPO, MARA, MAKT, MARD, EKBE)
- [x] Search Engine (TCode & Tabel)
- [ ] Projects (PR ROTO, Release Strategy, Vendor Management, Inventory)
- [ ] BSP Analysis module
- [ ] Flow Diagram & Documentation pages
- [ ] Glossary
- [ ] Progress Tracking per user (auth)
- [ ] Future Features (AI Assistant, Quiz, Flashcard, dll.)

## Untuk Reverse Engineering Project SAP/BSP yang Sudah Ada

Jika source code SAP ABAP/BSP project sebelumnya ditambahkan ke repo ini,
setiap file baru akan didokumentasikan dengan format:

* Fungsi file
* Hubungan dengan file lain
* Tabel SAP yang terlibat
* Kemungkinan impact jika dilakukan perubahan

dan hasilnya akan dicatat sebagai update pada README ini serta pada modul
"BSP Analysis" / "Projects" di dalam aplikasi.
