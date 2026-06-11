<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

/**
 * Demonstrates HTML form submit + OK-Code dispatch inside
 * onInputProcessing(), including field validation that produces
 * SAP-style messages, and a value persisted in the session.
 */
class DemoFormPage extends BspPage
{
    public string $title = 'Form & OK-Code Demo';

    /** @var array<string, string> */
    private array $data = [
        'matnr' => '',
        'menge' => '',
        'meins' => 'PC',
    ];

    public function onInitialization(): void
    {
        $stored = $this->session->get('demo_form_data');

        if (is_array($stored)) {
            $this->data = array_merge($this->data, $stored);
        }
    }

    public function onInputProcessing(): void
    {
        $this->data['matnr'] = trim((string) $this->input('matnr'));
        $this->data['menge'] = trim((string) $this->input('menge'));
        $this->data['meins'] = trim((string) $this->input('meins')) ?: 'PC';

        switch ($this->ok()) {
            case 'save':
                if ($this->data['matnr'] === '') {
                    $this->messages->addError(
                        'Material harus diisi (field MATNR tidak boleh kosong).',
                        'ZBSP',
                        '010'
                    );

                    return;
                }

                if (!is_numeric($this->data['menge']) || (float) $this->data['menge'] <= 0) {
                    $this->messages->addError(
                        'Quantity harus berupa angka lebih besar dari 0.',
                        'ZBSP',
                        '011'
                    );

                    return;
                }

                $this->session->set('demo_form_data', $this->data);
                $this->messages->addSuccess(
                    sprintf(
                        'Data tersimpan: Material %s, Qty %s %s.',
                        $this->data['matnr'],
                        $this->data['menge'],
                        $this->data['meins']
                    ),
                    'ZBSP',
                    '012'
                );
                break;

            case 'check':
                $this->messages->addInfo(
                    'Pemeriksaan input selesai, tidak ada error ditemukan.',
                    'ZBSP',
                    '020'
                );
                break;

            case 'clear':
                $this->data = ['matnr' => '', 'menge' => '', 'meins' => 'PC'];
                $this->session->remove('demo_form_data');
                $this->messages->addWarning(
                    'Form telah dikosongkan dan data session dihapus.',
                    'ZBSP',
                    '030'
                );
                break;

            case 'back':
                $this->navigate('home');
                break;

            case '':
                // No OK-Code (e.g. plain Enter) — nothing to do.
                break;

            default:
                $this->messages->addInfo(
                    'OK-Code diterima: "' . $this->ok() . '" (tidak ada handler terdaftar).',
                    'ZBSP',
                    '099'
                );
        }
    }

    public function onLayout(): array
    {
        return ['data' => $this->data];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/demo-form.php';
    }
}
