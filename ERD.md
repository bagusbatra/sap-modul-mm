# ERD — SAP MM Data Simulation (PT. Kayu Mebel Indonesia)

Dokumen ini menjelaskan struktur data simulasi modul **SAP MM (Materials
Management)** yang dibuat pada `database.sql`. Tabel, nama field, dan pola
relasi mengikuti konvensi tabel standar SAP ECC, namun **disederhanakan**
agar mudah dipahami dan dipakai untuk pembelajaran/simulasi (bukan
representasi 1:1 dari struktur SAP yang sebenarnya yang memiliki ratusan
field per tabel).

Client (`MANDT`) yang dipakai konsisten: **`100`** — sama dengan
`Session::CLIENT` pada [BSP Engine](bsp-engine/README.md).

## Cakupan Tabel

| Tabel | Nama SAP | Fungsi |
|---|---|---|
| `MARA` | General Material Data | Data umum material (master data utama) |
| `MAKT` | Material Descriptions | Deskripsi material per bahasa |
| `MARD` | Storage Location Data for Material | Stok material per plant & storage location |
| `EBAN` | Purchase Requisition | Permintaan pembelian (PR) |
| `EKKO` | Purchasing Document Header | Header dokumen pembelian (PO) |
| `EKPO` | Purchasing Document Item | Item dokumen pembelian (PO) |

## ERD (Mermaid)

```mermaid
erDiagram
    MARA ||--o{ MAKT  : "1 material punya banyak deskripsi bahasa"
    MARA ||--o{ MARD  : "1 material punya stok di banyak plant/storage location"
    MARA ||--o{ EBAN  : "1 material direquest di banyak PR"
    MARA ||--o{ EKPO  : "1 material dibeli di banyak item PO"
    EKKO ||--o{ EKPO  : "1 PO header punya banyak item"
    EBAN |o--o| EKPO  : "1 item PR dikonversi menjadi 1 item PO (opsional)"

    MARA {
        char_3   MANDT PK "Client"
        varchar18 MATNR PK "Material Number"
        char_4   MTART "Material Type (ROH/HALB/FERT)"
        varchar9 MATKL "Material Group"
        varchar3 MEINS "Base Unit of Measure"
        decimal  BRGEW "Gross Weight"
        decimal  NTGEW "Net Weight"
        char_3   GEWEI "Weight Unit"
        date     ERSDA "Created On"
        varchar12 ERNAM "Created By"
        date     LAEDA "Last Changed On"
    }

    MAKT {
        char_3   MANDT PK,FK "Client"
        varchar18 MATNR PK,FK "Material Number"
        char_2   SPRAS PK "Language Key"
        varchar40 MAKTX "Material Description"
    }

    MARD {
        char_3   MANDT PK,FK "Client"
        varchar18 MATNR PK,FK "Material Number"
        char_4   WERKS PK "Plant"
        char_4   LGORT PK "Storage Location"
        decimal  LABST "Unrestricted-Use Stock"
        decimal  UMLME "Stock in Transfer"
        decimal  INSME "Stock in QI"
        decimal  SPEME "Blocked Stock"
    }

    EBAN {
        char_3   MANDT PK "Client"
        char_10  BANFN PK "PR Number"
        char_5   BNFPO PK "PR Item"
        char_4   BSART "PR Type"
        char_1   BSTYP "Doc Category"
        varchar12 ERNAM "Created By"
        date     BADAT "Requisition Date"
        char_4   EKORG "Purchasing Org"
        char_3   EKGRP "Purchasing Group"
        char_4   WERKS "Plant"
        char_4   LGORT "Storage Location"
        varchar18 MATNR FK "Material Number"
        varchar40 TXZ01 "Short Text"
        decimal  MENGE "Quantity Requested"
        varchar3 MEINS "Unit of Measure"
        decimal  PREIS "Valuation Price"
        int      PEINH "Price Unit"
        date     LFDAT "Delivery Date"
        char_1   KNTTP "Account Assignment Cat."
        char_1   FRGKZ "Release Indicator"
        char_1   STATU "Status (N=New, B=PO created)"
        char_10  EBELN "PO Number (back-ref, no FK)"
        char_5   EBELP "PO Item (back-ref, no FK)"
    }

    EKKO {
        char_3   MANDT PK "Client"
        char_10  EBELN PK "Purchasing Document Number"
        char_4   BUKRS "Company Code"
        char_1   BSTYP "Doc Category (F=PO)"
        char_4   BSART "Doc Type (NB)"
        char_10  LIFNR "Vendor Number"
        char_4   EKORG "Purchasing Org"
        char_3   EKGRP "Purchasing Group"
        char_5   WAERS "Currency"
        date     BEDAT "Document Date"
        varchar12 ERNAM "Created By"
        char_4   ZTERM "Payment Terms"
    }

    EKPO {
        char_3   MANDT PK,FK "Client"
        char_10  EBELN PK,FK "PO Number"
        char_5   EBELP PK "PO Item Number"
        varchar18 MATNR FK "Material Number"
        char_4   WERKS "Plant"
        char_4   LGORT "Storage Location"
        varchar40 TXZ01 "Short Text"
        decimal  MENGE "PO Quantity"
        varchar3 MEINS "Unit of Measure"
        decimal  NETPR "Net Price"
        int      PEINH "Price Unit"
        decimal  NETWR "Net Order Value"
        char_10  BANFN FK "PR Number"
        char_5   BNFPO FK "PR Item"
        char_1   LOEKZ "Deletion Indicator"
        char_1   ELIKZ "Delivery Completed"
    }
```

## Penjelasan Relasi

### 1. MARA → MAKT (1 : N)
Satu material (`MATNR`) dapat memiliki beberapa baris deskripsi, satu per
bahasa (`SPRAS`). Pada data dummy disediakan deskripsi `ID` (Indonesia) dan
`EN` (Inggris) untuk setiap material.

### 2. MARA → MARD (1 : N)
Satu material dapat memiliki stok di beberapa kombinasi plant (`WERKS`) +
storage location (`LGORT`). Contoh: barang jadi (`FERT`) disimpan baik di
Plant `1000` (Pabrik Jakarta) maupun Plant `2000` (Gudang Distribusi
Cirebon).

### 3. MARA → EBAN (1 : N)
Satu material bisa diminta (di-request) di banyak baris Purchase
Requisition. `EBAN.MATNR` adalah foreign key ke `MARA`.

### 4. EKKO → EKPO (1 : N)
Satu dokumen pembelian (PO) memiliki header di `EKKO` (`EBELN`) dan satu
atau lebih item di `EKPO` (`EBELN` + `EBELP`). Ini adalah pola
header-item standar SAP untuk semua dokumen pembelian.

### 5. MARA → EKPO (1 : N)
Setiap item PO mengacu ke satu material (`EKPO.MATNR → MARA.MATNR`).

### 6. EBAN ↔ EKPO (PR-to-PO, 1 : 0..1)
Saat sebuah Purchase Requisition di-*assign*/dikonversi menjadi Purchase
Order (proses standar SAP MM: ME21N dengan referensi ke PR), terbentuk
relasi dua arah:

- `EKPO.BANFN` + `EKPO.BNFPO` → menunjuk ke `EBAN.BANFN` + `EBAN.BNFPO`
  (foreign key **diberlakukan** di `database.sql`).
- `EBAN.EBELN` + `EBAN.EBELP` → menunjuk balik ke `EKPO.EBELN` +
  `EKPO.EBELP` (kolom redundan, **tidak** diberi FK constraint untuk
  menghindari *circular foreign key* antara `EBAN` dan `EKPO`, sama seperti
  pada SAP yang menyimpan kedua arah referensi ini sebagai field biasa,
  bukan relasi database).

PR yang `STATU = 'N'` (New) belum memiliki PO — `EBELN`/`EBELP` bernilai
`NULL` dan belum ada baris terkait di `EKPO`.

## Alur Bisnis yang Disimulasikan

```
PPIC buat Purchase Requisition (EBAN, STATU='N')
        │
        ▼
Purchasing setujui & buat Purchase Order dengan referensi PR (ME21N)
        │
        ├─► EKKO  : header PO baru dibuat (EBELN)
        ├─► EKPO  : item PO dibuat, EKPO.BANFN/BNFPO = EBAN.BANFN/BNFPO
        └─► EBAN  : STATU diupdate ke 'B', EBELN/EBELP diisi (back-ref)
```

Stok aktual material (`MARD.LABST`, dst.) dalam simulasi ini diisi sebagai
data awal (saldo gudang saat ini) — proses Goods Receipt (PO → MIGO →
update `MARD`) **belum** dimodelkan pada tahap ini, konsisten dengan fokus
project saat ini yang masih membangun infrastruktur/engine
([lihat catatan BSP Engine](bsp-engine/README.md)).

## Data Dummy yang Disediakan

- **10 material** (`MARA`/`MAKT`):
  - 5 bahan baku (`ROH`): Kayu Jati, Kayu Mahoni, Paku, Lem Kayu, Cat Kayu
  - 2 barang setengah jadi (`HALB`): Rangka Kursi, Daun Meja
  - 3 barang jadi (`FERT`): Kursi Makan, Meja Makan Set, Lemari Pakaian
- **12 baris stok** (`MARD`) tersebar di Plant `1000` (Jakarta) dan Plant
  `2000` (Cirebon), dengan storage location bahan baku (`0001`), WIP
  (`0002`), dan barang jadi (`0003`)
- **5 Purchase Requisition** (`EBAN`) — 3 item sudah dikonversi ke PO,
  2 item masih berstatus `N` (belum diproses)
- **2 Purchase Order** (`EKKO`) dari 2 vendor berbeda
- **3 item PO** (`EKPO`) yang masing-masing terhubung balik ke item PR
  asalnya

## Penyederhanaan vs. SAP ECC Standar

Untuk menjaga skema tetap mudah dipahami, beberapa hal disederhanakan
dibanding SAP ECC asli:

- Hanya field-field kunci & yang paling sering dipakai yang disertakan
  (SAP ECC asli memiliki puluhan–ratusan field per tabel).
- Tabel master vendor (`LFA1`) dan plant (`T001W`) tidak dibuat — `LIFNR`
  dan `WERKS` disimpan sebagai kode polos tanpa tabel referensi terpisah,
  karena belum diminta pada tahap ini.
- Tidak ada tabel pergerakan stok (`MSEG`/`MKPF`) — `MARD` diisi sebagai
  saldo statis awal.
- Semua data menggunakan client tunggal `MANDT = '100'`.
