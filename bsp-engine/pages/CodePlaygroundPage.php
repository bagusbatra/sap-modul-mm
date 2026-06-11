<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

class CodePlaygroundPage extends BspPage
{
    public string $title = 'ABAP Code Playground — SAP MM';

    private array $samples = [];
    private string $inputCode = '';
    private array $output = [];

    private const SAMPLES = [
        'select_eban' => [
            'name' => 'Read Purchase Requisition (EBAN)',
            'code' => "SELECT banfn bnfpo matnr werks menge
  FROM eban
  WHERE mandt = sy-mandt
  AND banfn = '0010000001'
  ORDER BY banfn bnfpo
  INTO TABLE @DATA(lt_eban).

IF sy-subrc = 0.
  WRITE: / |Found { lines( lt_eban ) } PR item(s)|.
  LOOP AT lt_eban INTO DATA(ls_eban).
    WRITE: / ls_eban-banfn, ls_eban-bnfpo, ls_eban-matnr.
  ENDLOOP.
ELSE.
  WRITE: / 'No PR items found'(001).
ENDIF.",
        ],
        'select_ekpo' => [
            'name' => 'Read PO Item (EKPO)',
            'code' => "SELECT ebeln ebelp matnr menge netpr werks
  FROM ekpo
  WHERE mandt = sy-mandt
  AND ebeln = '4500000001'
  INTO TABLE @DATA(lt_ekpo).

WRITE: / |Purchase Order Items:|.
LOOP AT lt_ekpo INTO DATA(ls_ekpo).
  WRITE: / ls_ekpo-ebeln, ls_ekpo-ebelp,
           ls_ekpo-matnr, ls_ekpo-menge.
ENDLOOP.",
        ],
        'call_bapi_po' => [
            'name' => 'Create PO via BAPI',
            'code' => "DATA: ls_header    TYPE bapimepoheader,
      lt_item      TYPE TABLE OF bapimepoitem,
      lt_return    TYPE TABLE OF bapiret2,
      lv_po_number TYPE ebeln.

ls_header-doc_type  = 'NB'.
ls_header-vendor    = '0000001000'.
ls_header-purch_org = '1000'.
ls_header-pur_group = '001'.

APPEND VALUE #( matnr = 'R-1000'
                quantity = '10'
                unit    = 'EA'
                plant   = '1000' ) TO lt_item.

CALL FUNCTION 'BAPI_PO_CREATE1'
  EXPORTING
    poheader   = ls_header
  IMPORTING
    po_number  = lv_po_number
  TABLES
    poitem     = lt_item
    return     = lt_return.

IF sy-subrc = 0.
  COMMIT WORK AND WAIT.
  WRITE: / |PO { lv_po_number } created|.
ELSE.
  ROLLBACK WORK.
  LOOP AT lt_return INTO DATA(ls_return).
    WRITE: / ls_return-type, ls_return-message.
  ENDLOOP.
ENDIF.",
        ],
        'release_strategy' => [
            'name' => 'Release Strategy Check',
            'code' => "DATA: ls_frg    TYPE frg_info,
      lt_steps TYPE TABLE OF frg_step,
      lv_rel   TYPE char1.

CALL FUNCTION 'ME_RELEASE_STRATEGY_GET'
  EXPORTING
    ebeln           = '4500000001'
  IMPORTING
    release_ind     = lv_rel
    info            = ls_frg
  TABLES
    steps           = lt_steps.

WRITE: / |Release Indicator: { lv_rel }|.
WRITE: / |Strategy ID:       { ls_frg-frgst }|.

LOOP AT lt_steps INTO DATA(ls_step).
  IF ls_step-approval = 'X'.
    WRITE: / |✅ Step { ls_step-step_no } approved by { ls_step-approver }|.
  ELSE.
    WRITE: / |⏳ Step { ls_step-step_no } pending → approver: { ls_step-approver }|.
  ENDIF.
ENDLOOP.",
        ],
    ];

    public function onInitialization(): void
    {
        $this->samples = self::SAMPLES;

        $action = $this->input('action', '');
        $this->inputCode = stripslashes((string) $this->input('code', ''));

        if ($action === 'run' && $this->inputCode !== '') {
            $this->output = $this->simulateAbap($this->inputCode);
        } elseif ($action === 'clear') {
            $this->inputCode = '';
            $this->output = [];
        } elseif ($action === 'sample' && $this->input('sample', '') !== '') {
            $sampleKey = $this->input('sample', '');
            if (isset($this->samples[$sampleKey])) {
                $this->inputCode = $this->samples[$sampleKey]['code'];
                $this->output = $this->simulateAbap($this->inputCode);
            }
        }
    }

    public function onLayout(): array
    {
        return [
            'samples' => $this->samples,
            'inputCode' => $this->inputCode,
            'output' => $this->output,
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/code-playground.php';
    }

    private function simulateAbap(string $code): array
    {
        $lines = [];
        $output = [];
        $variables = [];
        $linesIn = explode("\n", $code);
        $selectActive = false;

        // ABAP keyword-based simulation
        foreach ($linesIn as $raw) {
            $line = trim($raw);
            $lines[] = $line;

            // Comment
            if (str_starts_with($line, '*') || str_starts_with($line, '"')) {
                continue;
            }

            // DATA declaration
            if (preg_match('/^\s*DATA(?::\s*)?(.*)/i', $line, $m)) {
                $output[] = ['type' => 'info', 'text' => "→ Declaration: {$m[1]}"];
                continue;
            }

            // WRITE statement
            if (preg_match('/WRITE:\s*\/(.*)/i', $line, $m)) {
                $text = trim($m[1]);
                $text = preg_replace('/\([^)]+\)/', '', $text);
                $text = str_replace(['|', "'", '"'], '', $text);
                $text = str_replace(['sy-subrc', 'sy-mandt', 'sy-datum', 'sy-uzeit', 'sy-uname'], ['0', '100', '20260101', '120000', 'MM_USER'], $text);
                $text = preg_replace_callback('/\{([^}]+)\}/', function($m2) use ($variables) {
                    $key = trim($m2[1]);
                    $val = $variables[$key] ?? null;
                    if ($val === null) return $m2[1];
                    if (is_scalar($val)) return (string) $val;
                    if (is_array($val)) return '[' . count($val) . ' records]';
                    return $m2[1];
                }, $text);
                $output[] = ['type' => 'success', 'text' => $text];
                continue;
            }
            if (preg_match('/^\s*WRITE\s+(.*)/i', $line, $m)) {
                $text = trim($m[1]);
                $text = str_replace(['|', "'", '"'], '', $text);
                $text = str_replace(['sy-subrc', 'sy-mandt', 'sy-datum', 'sy-uzeit', 'sy-uname'], ['0', '100', '20260101', '120000', 'MM_USER'], $text);
                $text = preg_replace_callback('/\{([^}]+)\}/', function($m2) use ($variables) {
                    $key = trim($m2[1]);
                    $val = $variables[$key] ?? null;
                    if ($val === null) return $m2[1];
                    if (is_scalar($val)) return (string) $val;
                    if (is_array($val)) return '[' . count($val) . ' records]';
                    return $m2[1];
                }, $text);
                $output[] = ['type' => 'success', 'text' => $text];
                continue;
            }

            // SELECT ... FROM ... INTO TABLE
            if (preg_match('/^\s*SELECT\s+(.*?)\s+FROM\s+(\w+)/i', $line, $m)) {
                $selectActive = true;
                $fields = $m[1];
                $table = strtoupper($m[2]);
                $mockData = $this->getMockData($table);
                $output[] = ['type' => 'info', 'text' => "🔍 SELECT {$fields} FROM {$table}"];

                // Simulate INTO TABLE @DATA
                if (preg_match('/INTO\s+TABLE\s+\@DATA\((\w+)\)/i', $line, $v)) {
                    $variables[$v[1]] = $mockData;
                }
                continue;
            }

            // LOOP AT … INTO DATA(…)
            if (preg_match('/LOOP\s+AT\s+(\w+)\s+INTO\s+(?:DATA\s*\(\s*(\w+)\s*\)|(\w+))/i', $line, $m)) {
                $tableName = $m[1];
                $structName = $m[2] !== '' ? $m[2] : ($m[3] ?? 'wa');
                $loopData = $variables[$tableName] ?? [];
                $recordCount = is_array($loopData) ? count($loopData) : 0;
                $output[] = ['type' => 'info', 'text' => "→ LOOP over {$tableName} ({$recordCount} records)"];
                if (is_array($loopData)) {
                    foreach ($loopData as $idx => $rec) {
                        $variables[$structName] = $rec;
                        $fields = is_array($rec) ? implode(' | ', array_map(fn($k, $v) => "$k=$v", array_keys($rec), $rec)) : (string) $rec;
                        $output[] = ['type' => 'output', 'text' => "  [{$idx}] {$fields}"];
                    }
                }
                continue;
            }

            // IF / ELSE / ENDIF
            if (preg_match('/^\s*IF\s+(.*)/i', $line, $m)) {
                $cond = $m[1];
                $result = $this->evaluateCondition($cond, $variables);
                $output[] = ['type' => 'info', 'text' => "→ IF {$cond} → " . ($result ? 'TRUE' : 'FALSE')];
                continue;
            }
            if (preg_match('/^\s*ELSEIF?\s+(.*)/i', $line, $m)) {
                continue;
            }
            if (preg_match('/^\s*ELSE/i', $line)) {
                continue;
            }
            if (preg_match('/^\s*ENDIF/i', $line)) {
                continue;
            }

            // CALL FUNCTION
            if (preg_match('/CALL\s+FUNCTION\s+[\'"]([^\'"]+)[\'"]/i', $line, $m)) {
                $func = $m[1];
                $output[] = ['type' => 'info', 'text' => "📞 CALL FUNCTION '{$func}'"];
                if (str_contains($func, 'BAPI_PO_CREATE')) {
                    $variables['lv_po_number'] = '45000000' . rand(10, 99);
                    $output[] = ['type' => 'success', 'text' => "PO {$variables['lv_po_number']} created successfully"];
                    $output[] = ['type' => 'info', 'text' => "COMMIT WORK AND WAIT."];
                }
                if (str_contains($func, 'BAPI_TRANSACTION_COMMIT')) {
                    $output[] = ['type' => 'info', 'text' => "✓ Commit successful"];
                }
                if (str_contains($func, 'ME_RELEASE_STRATEGY_GET')) {
                    $output[] = ['type' => 'success', 'text' => "Release strategy retrieved."];
                    $mockRelease = [
                        ['step_no' => 1, 'approver' => 'John Manager', 'approval' => 'X'],
                        ['step_no' => 2, 'approver' => 'Jane Director', 'approval' => ''],
                    ];
                    $variables['lt_steps'] = $mockRelease;
                    $output[] = ['type' => 'success', 'text' => "✅ Step 1 approved by John Manager"];
                    $output[] = ['type' => 'warning', 'text' => "⏳ Step 2 pending → approver: Jane Director"];
                }
                continue;
            }

            // COMMIT / ROLLBACK
            if (preg_match('/COMMIT/i', $line)) {
                $output[] = ['type' => 'info', 'text' => "✓ Database commit executed."];
                continue;
            }
            if (preg_match('/ROLLBACK/i', $line)) {
                $output[] = ['type' => 'warning', 'text' => "✗ Database rollback executed."];
                continue;
            }

            // APPEND
            if (preg_match('/APPEND\s+(.*?)\s+TO\s+(\w+)/i', $line, $m)) {
                $output[] = ['type' => 'info', 'text' => "→ APPEND to {$m[2]}"];
                continue;
            }

            // MOVE / =
            if (preg_match('/(\w+)\s*=\s*(.+)/i', $line, $m)) {
                $var = trim($m[1]);
                $val = trim($m[2]);
                $val = str_replace(["'", '"', 'sy-mandt'], ['', '', '100'], $val);
                $variables[$var] = $val;
                continue;
            }
        }

        if (empty($output)) {
            $output[] = ['type' => 'info', 'text' => "✓ Program syntax check passed. No output statements executed."];
        }

        return $output;
    }

    private function getMockData(string $table): array
    {
        $mock = [
            'EBAN' => [
                ['BANFN' => '0010000001', 'BNFPO' => '00010', 'MATNR' => 'R-1000', 'WERKS' => '1000', 'MENGE' => '10', 'MEINS' => 'EA', 'BSART' => 'NB', 'AFNAM' => 'John'],
                ['BANFN' => '0010000001', 'BNFPO' => '00020', 'MATNR' => 'R-2000', 'WERKS' => '1000', 'MENGE' => '5', 'MEINS' => 'EA', 'BSART' => 'NB', 'AFNAM' => 'John'],
                ['BANFN' => '0010000002', 'BNFPO' => '00010', 'MATNR' => 'RM-500', 'WERKS' => '2000', 'MENGE' => '100', 'MEINS' => 'KG', 'BSART' => 'NB', 'AFNAM' => 'Jane'],
            ],
            'EKKO' => [
                ['EBELN' => '4500000001', 'BUKRS' => '1000', 'BSART' => 'NB', 'LIFNR' => '0000001000', 'EKORG' => '1000', 'EKGRP' => '001', 'WAERS' => 'USD'],
                ['EBELN' => '4500000002', 'BUKRS' => '1000', 'BSART' => 'NB', 'LIFNR' => '0000002000', 'EKORG' => '1000', 'EKGRP' => '002', 'WAERS' => 'USD'],
            ],
            'EKPO' => [
                ['EBELN' => '4500000001', 'EBELP' => '00010', 'MATNR' => 'R-1000', 'MENGE' => '10', 'NETPR' => '150.00', 'WERKS' => '1000'],
                ['EBELN' => '4500000001', 'EBELP' => '00020', 'MATNR' => 'R-2000', 'MENGE' => '5', 'NETPR' => '250.00', 'WERKS' => '1000'],
            ],
        ];

        if (isset($mock[$table])) {
            return $mock[$table];
        }

        return [['field' => 'value']];
    }

    private function evaluateCondition(string $cond, array &$vars): bool
    {
        if (str_contains($cond, 'sy-subrc = 0') || str_contains($cond, 'sy-subrc EQ 0')) {
            return true;
        }
        if (str_contains($cond, 'sy-subrc <> 0') || str_contains($cond, 'sy-subrc NE 0')) {
            return false;
        }
        return true;
    }
}
