<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

class SourceCodeAnalysisPage extends BspPage
{
    public string $title = 'Source Code Analysis — SAP MM ABAP Patterns';

    private static ?array $TOPICS = null;

    private static function getTopics(): array
    {
        if (self::$TOPICS !== null) {
            return self::$TOPICS;
        }

        self::$TOPICS = [
            'bapi' => [
                'title' => 'BAPI (Business Application Programming Interface)',
                'icon' => '🔌',
                'description' => 'BAPI adalah method standard SAP yang menyediakan akses ke business object SAP. Di MM, BAPI digunakan untuk membuat/mengubah data purchasing, material, inventory, dan invoice.',
                'examples' => [
                    [
                        'name' => 'BAPI_PR_CREATE — Create Purchase Requisition',
                        'code' => "DATA: ls_header  TYPE bapimereqheader,\n      lt_items   TYPE TABLE OF bapimereqitem,\n      lt_return  TYPE TABLE OF bapiret2.\n\nls_header-doc_type   = 'ZBAN'.\nls_header-purch_org  = '1000'.\nls_header-pur_group  = '001'.\n\nAPPEND VALUE #(\n  material  = 'MAT-001'\n  quantity  = 100\n  unit      = 'PC'\n  plant     = '1000'\n  deliv_date = '20251231'\n) TO lt_items.\n\nCALL FUNCTION 'BAPI_PR_CREATE'\n  EXPORTING\n    PRHEADER       = ls_header\n  TABLES\n    PRITEM         = lt_items\n    RETURN         = lt_return.\n\nLOOP AT lt_return INTO DATA(ls_return)\n  WHERE type CA 'EAX'.\n  WRITE: / ls_return-message.\nENDLOOP.\n\nIF sy-subrc <> 0.\n  CALL FUNCTION 'BAPI_TRANSACTION_COMMIT'.\nENDIF.",
                        'explanation' => 'Membuat PR dengan BAPI. Pertama setup header (doc type, purchasing org/group), lalu isi item (material, quantity, plant). Setelah BAPI dipanggil, cek return untuk error. Jika sukses, panggil BAPI_TRANSACTION_COMMIT untuk commit data.',
                        'tcode' => 'ME51N',
                        'table' => 'EBAN',
                    ],
                    [
                        'name' => 'BAPI_PO_CREATE1 — Create Purchase Order',
                        'code' => "DATA: ls_header  TYPE bapimepoheader,\n      ls_headerx TYPE bapimepoheaderx,\n      lt_items   TYPE TABLE OF bapimepoitem,\n      lt_itemsx  TYPE TABLE OF bapimepoitemx,\n      lt_return  TYPE TABLE OF bapiret2.\n\nls_header-doc_type  = 'NB'.\nls_header-vendor    = 'V001'.\nls_header-purch_org = '1000'.\nls_header-pur_group = '001'.\nls_header-comp_code = '1000'.\n\nls_headerx-doc_type  = 'X'.\nls_headerx-vendor    = 'X'.\nls_headerx-purch_org = 'X'.\nls_headerx-pur_group = 'X'.\nls_headerx-comp_code = 'X'.\n\nAPPEND VALUE #(\n  po_item   = 10\n  material  = 'MAT-001'\n  quantity  = 100\n  plant     = '1000'\n  net_price = 50000\n  price_unit = 1\n) TO lt_items.\n\nAPPEND VALUE #(\n  po_item   = 10\n  material  = 'X'\n  quantity  = 'X'\n  plant     = 'X'\n  net_price = 'X'\n  price_unit = 'X'\n) TO lt_itemsx.\n\nCALL FUNCTION 'BAPI_PO_CREATE1'\n  EXPORTING\n    POHEADER       = ls_header\n    POHEADERX      = ls_headerx\n  TABLES\n    RETURN         = lt_return\n    POITEM         = lt_items\n    POITEMX        = lt_itemsx.\n\nIF sy-subrc <> 0.\n  CALL FUNCTION 'BAPI_TRANSACTION_COMMIT'.\nENDIF.",
                        'explanation' => 'Membuat PO menggunakan BAPI. Perhatikan pola X-structure (ls_headerx/lt_itemsx) — field dengan nilai "X" menandakan field tersebut akan diupdate. Ini adalah pola penting di hampir semua BAPI SAP.',
                        'tcode' => 'ME21N',
                        'table' => 'EKKO, EKPO',
                    ],
                    [
                        'name' => 'BAPI_GOODSMVT_CREATE — Goods Movement',
                        'code' => "DATA: ls_header  TYPE bapi2017_gm_head_01,\n      ls_code    TYPE bapi2017_gm_code,\n      lt_items   TYPE TABLE OF bapi2017_gm_item_create,\n      lt_return  TYPE TABLE OF bapiret2.\n\nls_header-pstng_date = sy-datum.\nls_header-doc_date   = sy-datum.\nls_header-pr_uname   = sy-uname.\n\nls_code-gm_code = '01'. \" 01=GR, 02=GI, 03=Transfer\n\nAPPEND VALUE #(\n  material  = 'MAT-001'\n  plant     = '1000'\n  stge_loc  = '0001'\n  move_type = '101'\n  entry_qnt = 100\n  entry_uom = 'PC'\n  po_number = '4500000001'\n  po_item   = '10'\n) TO lt_items.\n\nCALL FUNCTION 'BAPI_GOODSMVT_CREATE'\n  EXPORTING\n    GOODSMVT_HEADER = ls_header\n    GOODSMVT_CODE   = ls_code\n  TABLES\n    GOODSMVT_ITEM   = lt_items\n    RETURN          = lt_return.\n\nIF sy-subrc <> 0.\n  CALL FUNCTION 'BAPI_TRANSACTION_COMMIT'.\nENDIF.",
                        'explanation' => 'Goods movement menggunakan BAPI_GOODSMVT_CREATE. Parameter GOODSMVT_CODE menentukan jenis movement. Movement type 101 = Goods Receipt terhadap PO.',
                        'tcode' => 'MIGO',
                        'table' => 'MKPF, MSEG',
                    ],
                    [
                        'name' => 'BAPI_MATERIAL_SAVEDATA — Create Material Master',
                        'code' => "DATA: ls_headdata TYPE bapimathead,\n      ls_plantdata TYPE bapi_marc,\n      ls_plantdatax TYPE bapi_marcx,\n      lt_return TYPE TABLE OF bapiret2.\n\nls_headdata-material = 'MAT-001'.\nls_headdata-industry_sector = 'M'.\nls_headdata-matl_type = 'ROHR'.\n\nls_plantdata-plant = '1000'.\nls_plantdata-pur_status = 'X'.\nls_plantdata-abc_indicator = 'A'.\n\nls_plantdatax-plant = '1000'.\nls_plantdatax-pur_status = 'X'.\nls_plantdatax-abc_indicator = 'X'.\n\nCALL FUNCTION 'BAPI_MATERIAL_SAVEDATA'\n  EXPORTING\n    HEADDATA       = ls_headdata\n    PLANTDATA      = ls_plantdata\n    PLANTDATAX     = ls_plantdatax\n  TABLES\n    RETURN         = lt_return.",
                        'explanation' => 'Membuat material master menggunakan BAPI_MATERIAL_SAVEDATA. Material type (ROHR=Raw Material) menentukan view yang muncul. Industry sector M=Manufacturing.',
                        'tcode' => 'MM01',
                        'table' => 'MARA, MARC, MARD, MBEW',
                    ],
                ],
            ],
            'function_module' => [
                'title' => 'Function Module',
                'icon' => '📦',
                'description' => 'Function module adalah fungsi reusable di SAP yang dapat dipanggil dari program ABAP. Modul MM memiliki banyak function module untuk membaca data, validasi, dan kalkulasi.',
                'examples' => [
                    [
                        'name' => 'CONVERSION_EXIT_MATN1_INPUT — Konversi Material Number',
                        'code' => "DATA: lv_matnr TYPE matnr.\nCALL FUNCTION 'CONVERSION_EXIT_MATN1_INPUT'\n  EXPORTING\n    input  = '1000'\n  IMPORTING\n    output = lv_matnr.\nWRITE: / lv_matnr.",
                        'explanation' => 'Conversion exit untuk material number. Input "1000" akan dikonversi menjadi 18 digit dengan leading zero.',
                        'tcode' => '-',
                        'table' => '-',
                    ],
                    [
                        'name' => 'ME_EKKO_SINGLE_READ — Baca PO Header',
                        'code' => "DATA: ls_ekko TYPE ekko.\nCALL FUNCTION 'ME_EKKO_SINGLE_READ'\n  EXPORTING\n    i_ebeln = '4500000001'\n  IMPORTING\n    e_ekko  = ls_ekko.\n\nIF sy-subrc = 0.\n  WRITE: / 'PO:', ls_ekko-ebeln,\n         / 'Vendor:', ls_ekko-lifnr,\n         / 'Org:', ls_ekko-ekorg.\nENDIF.",
                        'explanation' => 'Function module untuk membaca satu record PO header dari buffer SAP. Lebih efisien daripada SELECT langsung karena menggunakan buffer.',
                        'tcode' => 'ME23N',
                        'table' => 'EKKO',
                    ],
                    [
                        'name' => 'MB_POST_GOODS_MOVEMENT — Post Goods Movement (Legacy)',
                        'code' => "DATA: ls_mseg TYPE mseg,\n      lt_mseg TYPE TABLE OF mseg.\n\nls_mseg-matnr = 'MAT-001'.\nls_mseg-menge = 100.\nls_mseg-meins = 'PC'.\nls_mseg-werks = '1000'.\nls_mseg-lgort = '0001'.\nls_mseg-bwart = '101'.\nls_mseg-ebeln = '4500000001'.\nls_mseg-ebelp = '00010'.\nAPPEND ls_mseg TO lt_mseg.\n\nCALL FUNCTION 'MB_POST_GOODS_MOVEMENT'\n  EXPORTING\n    mblnr  = lv_mblnr\n    mjahr  = lv_mjahr\n  TABLES\n    mseg   = lt_mseg.\n\nIF sy-subrc = 0.\n  WRITE: / 'Material doc:', lv_mblnr.\nENDIF.",
                        'explanation' => 'Function module legacy untuk goods movement (sebelum BAPI). Masih digunakan di banyak program SAP.',
                        'tcode' => 'MIGO',
                        'table' => 'MSEG',
                    ],
                ],
            ],
            'badi_enhancement' => [
                'title' => 'BADI & Enhancement Points',
                'icon' => '🔧',
                'description' => 'BADI (Business Add-In) adalah mekanisme enhancement di SAP yang memungkinkan custom logic tanpa mengubah source code standard.',
                'examples' => [
                    [
                        'name' => 'ME_PROCESS_PO_CUST — BADI for PO Custom Fields',
                        'code' => "* Implementation for BADI ME_PROCESS_PO_CUST\n* Method: PROCESS_ITEM\n\nMETHOD if_ex_me_process_po_cust~process_item.\n\n  \" Validasi custom field ZZ_APPROVAL\n  IF im_item-zz_approval IS INITIAL.\n    e_messages[] = VALUE #(\n      ( msgty = 'E'\n        msgid = 'ZMM'\n        msgno = '001'\n        msgv1 = 'Approval field required' )\n    ).\n    RETURN.\n  ENDIF.\n\n  \" Set default purchasing group dari plant\n  IF im_item-ekgrp IS INITIAL.\n    SELECT SINGLE ekgrp INTO im_item-ekgrp\n      FROM marc\n      WHERE matnr = im_item-matnr\n        AND werks = im_item-werks.\n  ENDIF.\n\nENDMETHOD.",
                        'explanation' => 'BADI ME_PROCESS_PO_CUST digunakan untuk validasi dan modifikasi data saat PO dibuat/diubah.',
                        'tcode' => 'ME21N',
                        'table' => 'EKKO, EKPO',
                    ],
                    [
                        'name' => 'ME_PROCESS_REQ_CUST — BADI for PR Validation',
                        'code' => "* Implementation for BADI ME_PROCESS_REQ_CUST\n* Method: PROCESS_ITEM\n\nMETHOD if_ex_me_process_req_cust~process_item.\n\n  \" Pastikan material memiliki info record\n  DATA: lv_infnr TYPE einr.\n\n  SELECT SINGLE infnr INTO lv_infnr\n    FROM eine\n    WHERE matnr = im_item-matnr.\n\n  IF sy-subrc <> 0.\n    e_messages[] = VALUE #(\n      ( msgty = 'W'\n        msgid = 'ZMM'\n        msgno = '002'\n        msgv1 = |No info record for { im_item-matnr }|\n        msgv2 = 'Create via ME11' )\n    ).\n  ENDIF.\n\nENDMETHOD.",
                        'explanation' => 'BADI untuk validasi PR. Method PROCESS_ITEM memeriksa apakah material memiliki info record.',
                        'tcode' => 'ME51N',
                        'table' => 'EBAN',
                    ],
                    [
                        'name' => 'WORKFLOW — Release Strategy BADI (CEPP0001)',
                        'code' => "* BADI: CEPP0001\n* Method: CHANGE_RELEASE_DATA\n\nMETHOD if_ex_cepp0001~change_release_data.\n\n  \" Custom release logic\n  IF im_frgrl_old-frgrl_neu IS INITIAL.\n    DATA: lv_value TYPE wrbtr.\n\n    SELECT SUM( netpr * menge )\n      INTO lv_value\n      FROM ekpo\n      WHERE ebeln = im_ekko-ebeln.\n\n    IF lv_value > 1000000000.\n      APPEND INITIAL LINE TO ex_new_levels ASSIGNING\n        FIELD-SYMBOL(<ls_level>).\n      <ls_level>-rel_code = '03'.\n      <ls_level>-rel_text = 'CEO Approval'.\n    ENDIF.\n  ENDIF.\n\nENDMETHOD.",
                        'explanation' => 'BADI untuk release strategy. Method CHANGE_RELEASE_DATA memungkinkan custom logic saat menentukan release level.',
                        'tcode' => 'ME28 / ME55',
                        'table' => 'CEPP*',
                    ],
                ],
            ],
            'reporting' => [
                'title' => 'ABAP Reporting for MM',
                'icon' => '📊',
                'description' => 'Reporting di SAP MM biasanya menggunakan ABAP query, SAP Query (SQ01), atau report custom.',
                'examples' => [
                    [
                        'name' => 'Stock Report dengan ALV',
                        'code' => "TYPES: BEGIN OF ty_stock,\n         matnr TYPE mard-matnr,\n         werks TYPE mard-werks,\n         lgort TYPE mard-lgort,\n         labst TYPE mard-labst,\n         meins TYPE mara-meins,\n       END OF ty_stock.\n\nSELECT mard~matnr, mard~werks, mard~lgort,\n       mard~labst, mara~meins\n  FROM mard\n  INNER JOIN mara ON mara~matnr = mard~matnr\n  WHERE mard~matnr IN s_matnr\n    AND mard~werks IN s_werks\n  INTO TABLE @DATA(lt_data).\n\nCALL FUNCTION 'REUSE_ALV_GRID_DISPLAY'\n  EXPORTING\n    i_callback_program = sy-repid\n    it_fieldcat        = lt_fieldcat\n  TABLES\n    t_outtab           = lt_data.\n\nIF sy-subrc <> 0.\n  MESSAGE 'No data found' TYPE 'S' DISPLAY LIKE 'W'.\nENDIF.",
                        'explanation' => 'Report stock dengan ALV. Select dari MARD (stock) join MARA (unit of measure). Ditampilkan dengan REUSE_ALV_GRID_DISPLAY.',
                        'tcode' => 'MB5B / MMBE',
                        'table' => 'MARD, MARA',
                    ],
                    [
                        'name' => 'PO History Report',
                        'code' => "SELECT ekko~ebeln, ekko~lifnr, ekko~waers,\n       ekpo~ebelp, ekpo~matnr, ekpo~menge,\n       ekpo~netpr, ekbe~belnr AS gr_belnr,\n       ekbe~budat AS gr_date,\n       ekbe~menge AS gr_qty\n  FROM ekko\n  INNER JOIN ekpo ON ekpo~ebeln = ekko~ebeln\n  LEFT JOIN ekbe ON ekbe~ebeln = ekko~ebeln\n                 AND ekbe~ebelp = ekpo~ebelp\n                 AND ekbe~vgabe = '1'\n  WHERE ekko~ebeln IN s_ebeln\n  ORDER BY ekko~ebeln, ekpo~ebelp\n  INTO TABLE @DATA(lt_po_history).\n\nIF lt_po_history IS INITIAL.\n  MESSAGE 'No PO found' TYPE 'E'.\nELSE.\n  cl_salv_table=>factory(\n    IMPORTING r_salv_table = DATA(gr_alv)\n    CHANGING t_table = lt_po_history ).\n  gr_alv->display( ).\nENDIF.",
                        'explanation' => 'Report PO history menggunakan SALV (New ALV). Menampilkan PO header + item + histori goods receipt.',
                        'tcode' => 'ME2L / ME2M',
                        'table' => 'EKKO, EKPO, EKBE',
                    ],
                ],
            ],
            'cds_view' => [
                'title' => 'CDS View (Core Data Services) for MM',
                'icon' => '💠',
                'description' => 'CDS View adalah cara modern mendefinisikan model data di SAP S/4HANA.',
                'examples' => [
                    [
                        'name' => 'CDS View: Material Stock',
                        'code' => "@AbapCatalog.sqlViewName: 'ZMMSTOCK'\n@AbapCatalog.compiler.compareFilter: true\n@EndUserText.label: 'Material Stock Overview'\n@VDM.viewType: #BASIC\n@Analytics.dataCategory: #FACT\n\ndefine view ZMM_Stock\n  as select from mard\n  inner join   mara on mara.matnr = mard.matnr\n  left outer join makt on makt.matnr = mard.matnr\n                      and makt.spras = \$session.system_language\n{\n  key mard.matnr    as MaterialNumber,\n  key mard.werks    as Plant,\n  key mard.lgort    as StorageLocation,\n      mard.labst    as UnrestrictedStock,\n      mard.insme    as InspectionStock,\n      mard.einme    as TotalReceived,\n      mara.meins    as BaseUnit,\n      mara.mtart    as MaterialType,\n      makt.maktx    as MaterialDescription\n}",
                        'explanation' => 'CDS View untuk data stock. Key field: matnr, werks, lgort.',
                        'tcode' => '-',
                        'table' => 'MARD, MARA, MAKT',
                    ],
                    [
                        'name' => 'CDS View: Purchasing Document',
                        'code' => "@AbapCatalog.sqlViewName: 'ZMMPURDOC'\n@EndUserText.label: 'Purchasing Document Overview'\n\n@ObjectModel.usageType:\n  serviceQuality: #X\n  sizeCategory: #M\n  dataClass: #TRANSACTIONAL\n\ndefine view ZMM_PurchasingDocument\n  as select from ekko\n  inner join ekpo on ekpo.ebeln = ekko.ebeln\n  left outer join ekbe on ekbe.ebeln = ekko.ebeln\n                      and ekbe.ebelp = ekpo.ebelp\n{\n  key ekko.ebeln         as PurchasingDocument,\n  key ekpo.ebelp         as ItemNumber,\n      ekko.lifnr         as Vendor,\n      ekko.bukrs         as CompanyCode,\n      ekpo.matnr         as Material,\n      ekpo.menge         as OrderQuantity,\n      ekpo.netpr         as NetPrice,\n      ekpo.werks         as Plant,\n      ekko.aedat         as CreatedOn,\n      ekbe.belnr         as GRDocument\n}",
                        'explanation' => 'CDS View untuk dokumen pembelian. Key compound: EBELN + EBELP.',
                        'tcode' => '-',
                        'table' => 'EKKO, EKPO, EKBE',
                    ],
                ],
            ],
        ];

        return self::$TOPICS;
    }

    private string $activeTopic = 'bapi';

    public function onInitialization(): void
    {
        $topic = (string) $this->input('topic', 'bapi');
        if (isset(self::getTopics()[$topic])) {
            $this->activeTopic = $topic;
        }
    }

    public function onLayout(): array
    {
        $topics = self::getTopics();
        return [
            'topics' => $topics,
            'activeTopic' => $this->activeTopic,
            'current' => $topics[$this->activeTopic],
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/source-code-analysis.php';
    }
}
