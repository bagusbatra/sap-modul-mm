-- =====================================================================
-- SAP MM Data Simulation
-- PT. Kayu Mebel Indonesia
-- Client (MANDT) : 100
-- Tables         : MARA, MAKT, MARD, EBAN, EKKO, EKPO
-- Engine         : MySQL / MariaDB (InnoDB, utf8mb4)
--
-- Struktur & relasi disederhanakan dari SAP ECC standar agar mudah
-- dipakai untuk pembelajaran/simulasi, namun nama tabel, nama field,
-- dan pola relasi mengikuti konvensi SAP (MANDT sebagai bagian key,
-- key fields PR/PO, dsb). Lihat ERD.md untuk penjelasan lengkap.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS ekpo;
DROP TABLE IF EXISTS ekko;
DROP TABLE IF EXISTS eban;
DROP TABLE IF EXISTS mard;
DROP TABLE IF EXISTS makt;
DROP TABLE IF EXISTS mara;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- MARA — General Material Data
-- =====================================================================
CREATE TABLE mara (
    mandt   CHAR(3)        NOT NULL DEFAULT '100' COMMENT 'Client',
    matnr   VARCHAR(18)    NOT NULL                COMMENT 'Material Number',
    mtart   VARCHAR(4)     NOT NULL                COMMENT 'Material Type (ROH/HALB/FERT)',
    matkl   VARCHAR(9)     NOT NULL                COMMENT 'Material Group',
    meins   VARCHAR(3)     NOT NULL                COMMENT 'Base Unit of Measure',
    brgew   DECIMAL(13,3)  NOT NULL DEFAULT 0      COMMENT 'Gross Weight',
    ntgew   DECIMAL(13,3)  NOT NULL DEFAULT 0      COMMENT 'Net Weight',
    gewei   VARCHAR(3)     NOT NULL DEFAULT 'KG'   COMMENT 'Weight Unit',
    ersda   DATE           NOT NULL                COMMENT 'Created On',
    ernam   VARCHAR(12)    NOT NULL                COMMENT 'Created By',
    laeda   DATE           DEFAULT NULL            COMMENT 'Last Changed On',
    PRIMARY KEY (mandt, matnr)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='General Material Data';

-- =====================================================================
-- MAKT — Material Descriptions
-- =====================================================================
CREATE TABLE makt (
    mandt   CHAR(3)     NOT NULL DEFAULT '100'  COMMENT 'Client',
    matnr   VARCHAR(18) NOT NULL                COMMENT 'Material Number (FK -> MARA)',
    spras   CHAR(2)     NOT NULL                COMMENT 'Language Key (ID/EN)',
    maktx   VARCHAR(40) NOT NULL                COMMENT 'Material Description',
    PRIMARY KEY (mandt, matnr, spras),
    CONSTRAINT fk_makt_mara FOREIGN KEY (mandt, matnr) REFERENCES mara (mandt, matnr)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Material Descriptions';

-- =====================================================================
-- MARD — Storage Location Data for Material
-- =====================================================================
CREATE TABLE mard (
    mandt   CHAR(3)        NOT NULL DEFAULT '100' COMMENT 'Client',
    matnr   VARCHAR(18)    NOT NULL                COMMENT 'Material Number (FK -> MARA)',
    werks   CHAR(4)        NOT NULL                COMMENT 'Plant',
    lgort   CHAR(4)        NOT NULL                COMMENT 'Storage Location',
    labst   DECIMAL(13,3)  NOT NULL DEFAULT 0      COMMENT 'Unrestricted-Use Stock',
    umlme   DECIMAL(13,3)  NOT NULL DEFAULT 0      COMMENT 'Stock in Transfer',
    insme   DECIMAL(13,3)  NOT NULL DEFAULT 0      COMMENT 'Stock in Quality Inspection',
    speme   DECIMAL(13,3)  NOT NULL DEFAULT 0      COMMENT 'Blocked Stock',
    PRIMARY KEY (mandt, matnr, werks, lgort),
    CONSTRAINT fk_mard_mara FOREIGN KEY (mandt, matnr) REFERENCES mara (mandt, matnr)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Storage Location Data for Material';

-- =====================================================================
-- EBAN — Purchase Requisition
-- =====================================================================
CREATE TABLE eban (
    mandt   CHAR(3)        NOT NULL DEFAULT '100' COMMENT 'Client',
    banfn   CHAR(10)       NOT NULL                COMMENT 'Purchase Requisition Number',
    bnfpo   CHAR(5)        NOT NULL                COMMENT 'Item Number of Requisition',
    bsart   CHAR(4)        NOT NULL DEFAULT 'NB'   COMMENT 'Purchase Requisition Type',
    bstyp   CHAR(1)        NOT NULL DEFAULT 'B'    COMMENT 'Purchasing Document Category',
    ernam   VARCHAR(12)    NOT NULL                COMMENT 'Created By',
    badat   DATE           NOT NULL                COMMENT 'Requisition Date',
    ekorg   CHAR(4)        NOT NULL                COMMENT 'Purchasing Organization',
    ekgrp   CHAR(3)        NOT NULL                COMMENT 'Purchasing Group',
    werks   CHAR(4)        NOT NULL                COMMENT 'Plant',
    lgort   CHAR(4)        DEFAULT NULL            COMMENT 'Storage Location',
    matnr   VARCHAR(18)    NOT NULL                COMMENT 'Material Number (FK -> MARA)',
    txz01   VARCHAR(40)    NOT NULL                COMMENT 'Short Text',
    menge   DECIMAL(13,3)  NOT NULL                COMMENT 'Quantity Requested',
    meins   VARCHAR(3)     NOT NULL                COMMENT 'Unit of Measure',
    preis   DECIMAL(11,2)  NOT NULL DEFAULT 0      COMMENT 'Valuation Price',
    peinh   INT            NOT NULL DEFAULT 1      COMMENT 'Price Unit',
    lfdat   DATE           DEFAULT NULL            COMMENT 'Delivery Date',
    knttp   CHAR(1)        DEFAULT NULL            COMMENT 'Account Assignment Category',
    frgkz   CHAR(1)        DEFAULT NULL            COMMENT 'Release Indicator',
    statu   CHAR(1)        NOT NULL DEFAULT 'N'    COMMENT 'Processing Status (N=New, B=PO created)',
    -- Redundant back-reference to the PO item created from this PR
    -- (mirrors SAP's EBAN-EBELN/EBAN-EBELP). Not FK-constrained to
    -- avoid a circular FK with EKPO — see ERD.md.
    ebeln   CHAR(10)       DEFAULT NULL            COMMENT 'Purchasing Document (PO) Number',
    ebelp   CHAR(5)        DEFAULT NULL            COMMENT 'PO Item Number',
    -- Custom (Z) fields for the BSP "Release PR" simulator. Not part of
    -- standard SAP EBAN, but follow SAP's ZZ custom-field convention.
    zzrelstatus CHAR(1)    NOT NULL DEFAULT 'P'    COMMENT 'Custom: Release Status (P=Pending, A=Approved, R=Rejected)',
    zzrelby     VARCHAR(12) DEFAULT NULL           COMMENT 'Custom: Released/Rejected By (sy-uname)',
    zzreldat    DATE        DEFAULT NULL           COMMENT 'Custom: Release/Reject Date',
    zzrelnote   VARCHAR(100) DEFAULT NULL          COMMENT 'Custom: Approval/Rejection Note',
    PRIMARY KEY (mandt, banfn, bnfpo),
    CONSTRAINT fk_eban_mara FOREIGN KEY (mandt, matnr) REFERENCES mara (mandt, matnr)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Purchase Requisition';

-- =====================================================================
-- EKKO — Purchasing Document Header
-- =====================================================================
CREATE TABLE ekko (
    mandt   CHAR(3)     NOT NULL DEFAULT '100'  COMMENT 'Client',
    ebeln   CHAR(10)    NOT NULL                 COMMENT 'Purchasing Document Number',
    bukrs   CHAR(4)     NOT NULL                 COMMENT 'Company Code',
    bstyp   CHAR(1)     NOT NULL DEFAULT 'F'     COMMENT 'Purchasing Document Category (F=PO)',
    bsart   CHAR(4)     NOT NULL DEFAULT 'NB'    COMMENT 'Purchasing Document Type',
    lifnr   CHAR(10)    NOT NULL                 COMMENT 'Vendor Account Number',
    ekorg   CHAR(4)     NOT NULL                 COMMENT 'Purchasing Organization',
    ekgrp   CHAR(3)     NOT NULL                 COMMENT 'Purchasing Group',
    waers   CHAR(5)     NOT NULL DEFAULT 'IDR'   COMMENT 'Currency Key',
    bedat   DATE        NOT NULL                 COMMENT 'Purchasing Document Date',
    ernam   VARCHAR(12) NOT NULL                 COMMENT 'Created By',
    zterm   VARCHAR(4)  DEFAULT NULL             COMMENT 'Payment Terms',
    PRIMARY KEY (mandt, ebeln)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Purchasing Document Header';

-- =====================================================================
-- EKPO — Purchasing Document Item
-- =====================================================================
CREATE TABLE ekpo (
    mandt   CHAR(3)        NOT NULL DEFAULT '100' COMMENT 'Client',
    ebeln   CHAR(10)       NOT NULL                COMMENT 'Purchasing Document Number (FK -> EKKO)',
    ebelp   CHAR(5)        NOT NULL                COMMENT 'Item Number of Purchasing Document',
    matnr   VARCHAR(18)    NOT NULL                COMMENT 'Material Number (FK -> MARA)',
    werks   CHAR(4)        NOT NULL                COMMENT 'Plant',
    lgort   CHAR(4)        DEFAULT NULL            COMMENT 'Storage Location',
    txz01   VARCHAR(40)    NOT NULL                COMMENT 'Short Text',
    menge   DECIMAL(13,3)  NOT NULL                COMMENT 'PO Quantity',
    meins   VARCHAR(3)     NOT NULL                COMMENT 'Unit of Measure',
    netpr   DECIMAL(11,2)  NOT NULL                COMMENT 'Net Price',
    peinh   INT            NOT NULL DEFAULT 1      COMMENT 'Price Unit',
    netwr   DECIMAL(15,2)  NOT NULL                COMMENT 'Net Order Value',
    -- Reference back to the purchase requisition this item was created from
    banfn   CHAR(10)       DEFAULT NULL            COMMENT 'Purchase Requisition Number (FK -> EBAN)',
    bnfpo   CHAR(5)        DEFAULT NULL            COMMENT 'PR Item Number (FK -> EBAN)',
    loekz   CHAR(1)        DEFAULT NULL            COMMENT 'Deletion Indicator',
    elikz   CHAR(1)        NOT NULL DEFAULT ''     COMMENT 'Delivery Completed Indicator',
    PRIMARY KEY (mandt, ebeln, ebelp),
    CONSTRAINT fk_ekpo_ekko FOREIGN KEY (mandt, ebeln) REFERENCES ekko (mandt, ebeln)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_ekpo_mara FOREIGN KEY (mandt, matnr) REFERENCES mara (mandt, matnr)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_ekpo_eban FOREIGN KEY (mandt, banfn, bnfpo) REFERENCES eban (mandt, banfn, bnfpo)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Purchasing Document Item';


-- =====================================================================
-- DUMMY DATA
-- =====================================================================

-- ---------------------------------------------------------------
-- MARA — 10 material (5 raw material, 2 semi-finished, 3 finished)
-- ---------------------------------------------------------------
INSERT INTO mara (mandt, matnr, mtart, matkl, meins, brgew, ntgew, gewei, ersda, ernam, laeda) VALUES
('100', '10000001', 'ROH', 'RM-WOOD',     'M3', 850.000, 850.000, 'KG', '2026-01-05', 'BAGUS', '2026-01-05'),
('100', '10000002', 'ROH', 'RM-WOOD',     'M3', 750.000, 750.000, 'KG', '2026-01-05', 'BAGUS', '2026-01-05'),
('100', '10000003', 'ROH', 'RM-HARDWARE', 'BOX', 5.000,   5.000,  'KG', '2026-01-06', 'BAGUS', '2026-01-06'),
('100', '10000004', 'ROH', 'RM-CHEMICAL', 'KG', 1.000,   1.000,  'KG', '2026-01-06', 'BAGUS', '2026-01-06'),
('100', '10000005', 'ROH', 'RM-CHEMICAL', 'LTR', 1.200,  1.200,  'KG', '2026-01-06', 'BAGUS', '2026-01-06'),
('100', '20000001', 'HALB', 'SFG-FRAME',  'PC', 12.500,  12.500, 'KG', '2026-01-10', 'BAGUS', '2026-01-10'),
('100', '20000002', 'HALB', 'SFG-TOP',    'PC', 18.000,  18.000, 'KG', '2026-01-10', 'BAGUS', '2026-01-10'),
('100', '30000001', 'FERT', 'FG-CHAIR',   'PC', 15.000,  14.500, 'KG', '2026-01-15', 'BAGUS', '2026-01-15'),
('100', '30000002', 'FERT', 'FG-TABLE',   'SET', 65.000, 64.000, 'KG', '2026-01-15', 'BAGUS', '2026-01-15'),
('100', '30000003', 'FERT', 'FG-WARDROBE','PC', 95.000,  93.500, 'KG', '2026-01-15', 'BAGUS', '2026-01-15');

-- ---------------------------------------------------------------
-- MAKT — descriptions in Indonesian (ID) and English (EN)
-- ---------------------------------------------------------------
INSERT INTO makt (mandt, matnr, spras, maktx) VALUES
('100', '10000001', 'ID', 'Kayu Jati Gelondongan Grade A'),
('100', '10000001', 'EN', 'Teak Log Grade A'),
('100', '10000002', 'ID', 'Kayu Mahoni Papan'),
('100', '10000002', 'EN', 'Mahogany Plank'),
('100', '10000003', 'ID', 'Paku Kayu 5 cm (1 Box = 1000 pcs)'),
('100', '10000003', 'EN', 'Wood Nail 5 cm (1 Box = 1000 pcs)'),
('100', '10000004', 'ID', 'Lem Kayu Putih (Wood Glue)'),
('100', '10000004', 'EN', 'White Wood Glue'),
('100', '10000005', 'ID', 'Cat Kayu Melamine Bening'),
('100', '10000005', 'EN', 'Clear Melamine Wood Lacquer'),
('100', '20000001', 'ID', 'Rangka Kursi Jati'),
('100', '20000001', 'EN', 'Teak Chair Frame'),
('100', '20000002', 'ID', 'Daun Meja Mahoni'),
('100', '20000002', 'EN', 'Mahogany Table Top'),
('100', '30000001', 'ID', 'Kursi Makan Jati Klasik'),
('100', '30000001', 'EN', 'Classic Teak Dining Chair'),
('100', '30000002', 'ID', 'Meja Makan Mahoni Set 6 Kursi'),
('100', '30000002', 'EN', 'Mahogany Dining Table Set (6 Chairs)'),
('100', '30000003', 'ID', 'Lemari Pakaian 3 Pintu'),
('100', '30000003', 'EN', '3-Door Wardrobe');

-- ---------------------------------------------------------------
-- MARD — stock per plant/storage location
--   Plant 1000 = Pabrik Jakarta, Plant 2000 = Gudang Distribusi Cirebon
--   LGORT 0001 = Gudang Bahan Baku, 0002 = Gudang WIP, 0003 = Gudang Barang Jadi
-- ---------------------------------------------------------------
INSERT INTO mard (mandt, matnr, werks, lgort, labst, umlme, insme, speme) VALUES
('100', '10000001', '1000', '0001', 120.000, 0.000, 10.000, 0.000),
('100', '10000002', '1000', '0001', 80.000,  0.000, 0.000,  0.000),
('100', '10000003', '1000', '0001', 45.000,  0.000, 0.000,  0.000),
('100', '10000004', '1000', '0001', 200.000, 0.000, 0.000,  5.000),
('100', '10000005', '1000', '0001', 150.000, 0.000, 0.000,  0.000),
('100', '20000001', '1000', '0002', 35.000,  0.000, 5.000,  0.000),
('100', '20000002', '1000', '0002', 20.000,  0.000, 0.000,  0.000),
('100', '30000001', '1000', '0003', 60.000,  10.000, 0.000, 0.000),
('100', '30000002', '1000', '0003', 15.000,  0.000,  0.000, 0.000),
('100', '30000003', '1000', '0003', 8.000,   0.000,  0.000, 1.000),
('100', '30000001', '2000', '0001', 25.000,  0.000,  0.000, 0.000),
('100', '30000002', '2000', '0001', 5.000,   0.000,  0.000, 0.000);

-- ---------------------------------------------------------------
-- EKKO — 2 Purchase Orders
--   Vendor 0000100001 = CV Sumber Kayu Nusantara (kayu)
--   Vendor 0000100002 = PT Hardware Sejahtera (paku/lem/cat)
-- ---------------------------------------------------------------
INSERT INTO ekko (mandt, ebeln, bukrs, bstyp, bsart, lifnr, ekorg, ekgrp, waers, bedat, ernam, zterm) VALUES
('100', '4500000001', '1000', 'F', 'NB', '0000100001', '1000', 'M01', 'IDR', '2026-05-16', 'PROC1', '0030'),
('100', '4500000002', '1000', 'F', 'NB', '0000100002', '1000', 'M02', 'IDR', '2026-05-21', 'PROC2', '0030');

-- ---------------------------------------------------------------
-- EBAN — 5 Purchase Requisitions
--   0010000001/00010 & 00020 -> sudah dikonversi ke PO 4500000001
--   0010000003/00010         -> sudah dikonversi ke PO 4500000002
--   0010000002/00010 & 00020 -> belum dikonversi (statu = 'N')
-- ---------------------------------------------------------------
INSERT INTO eban (mandt, banfn, bnfpo, bsart, bstyp, ernam, badat, ekorg, ekgrp, werks, lgort, matnr, txz01, menge, meins, preis, peinh, lfdat, knttp, frgkz, statu, ebeln, ebelp, zzrelstatus, zzrelby, zzreldat, zzrelnote) VALUES
('100', '0010000001', '00010', 'NB', 'B', 'PPIC1', '2026-05-10', '1000', 'M01', '1000', '0001', '10000001', 'Kayu Jati Gelondongan Grade A', 50.000, 'M3',  3500000.00, 1, '2026-05-25', 'K', 'X', 'B', '4500000001', '00010', 'A', 'PROC1', '2026-05-15', 'Disetujui, lanjut ke pembuatan PO'),
('100', '0010000001', '00020', 'NB', 'B', 'PPIC1', '2026-05-10', '1000', 'M01', '1000', '0001', '10000002', 'Kayu Mahoni Papan',            30.000, 'M3',  2800000.00, 1, '2026-05-25', 'K', 'X', 'B', '4500000001', '00020', 'A', 'PROC1', '2026-05-15', 'Disetujui, lanjut ke pembuatan PO'),
('100', '0010000002', '00010', 'NB', 'B', 'PPIC1', '2026-05-12', '1000', 'M02', '1000', '0001', '10000004', 'Lem Kayu Putih (Wood Glue)',   100.000, 'KG',     45000.00, 1, '2026-05-28', 'K', NULL, 'N', NULL, NULL, 'P', NULL, NULL, NULL),
('100', '0010000002', '00020', 'NB', 'B', 'PPIC1', '2026-05-12', '1000', 'M02', '1000', '0001', '10000005', 'Cat Kayu Melamine Bening',      80.000, 'LTR',    95000.00, 1, '2026-05-28', 'K', NULL, 'N', NULL, NULL, 'P', NULL, NULL, NULL),
('100', '0010000003', '00010', 'NB', 'B', 'PPIC1', '2026-05-14', '1000', 'M02', '1000', '0001', '10000003', 'Paku Kayu 5 cm (1 Box=1000pcs)', 20.000, 'BOX',   150000.00, 1, '2026-05-29', 'K', 'X', 'B', '4500000002', '00010', 'A', 'PROC1', '2026-05-16', 'Disetujui, lanjut ke pembuatan PO'),
('100', '0010000004', '00010', 'NB', 'B', 'PPIC1', '2026-06-02', '1000', 'M01', '1000', '0002', '20000001', 'Rangka Kursi Jati',            25.000, 'PC',    450000.00, 1, '2026-06-16', 'K', NULL, 'N', NULL, NULL, 'P', NULL, NULL, NULL),
('100', '0010000004', '00020', 'NB', 'B', 'PPIC1', '2026-06-02', '1000', 'M01', '1000', '0002', '20000002', 'Daun Meja Mahoni',             15.000, 'PC',    650000.00, 1, '2026-06-16', 'K', NULL, 'N', NULL, NULL, 'P', NULL, NULL, NULL),
('100', '0010000005', '00010', 'NB', 'B', 'PPIC1', '2026-06-03', '1000', 'M01', '1000', '0003', '30000003', 'Lemari Pakaian 3 Pintu',        5.000, 'PC',  3200000.00, 1, '2026-06-17', 'K', NULL, 'N', NULL, NULL, 'R', 'PROC1', '2026-06-05', 'Anggaran belum tersedia, ajukan kembali bulan depan');

-- ---------------------------------------------------------------
-- EKPO — Purchase Order items (linked back to EBAN)
-- ---------------------------------------------------------------
INSERT INTO ekpo (mandt, ebeln, ebelp, matnr, werks, lgort, txz01, menge, meins, netpr, peinh, netwr, banfn, bnfpo, loekz, elikz) VALUES
('100', '4500000001', '00010', '10000001', '1000', '0001', 'Kayu Jati Gelondongan Grade A', 50.000, 'M3', 3500000.00, 1, 175000000.00, '0010000001', '00010', NULL, ''),
('100', '4500000001', '00020', '10000002', '1000', '0001', 'Kayu Mahoni Papan',             30.000, 'M3', 2800000.00, 1,  84000000.00, '0010000001', '00020', NULL, ''),
('100', '4500000002', '00010', '10000003', '1000', '0001', 'Paku Kayu 5 cm (1 Box=1000pcs)', 20.000, 'BOX', 150000.00, 1,   3000000.00, '0010000003', '00010', NULL, 'X');
