<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;
use BspEngine\MessageManager;

/**
 * Lets the user trigger each SAP message type
 * (Success / Error / Warning / Information) on demand.
 */
class DemoMessagesPage extends BspPage
{
    public string $title = 'Message Area Demo';

    public function onInputProcessing(): void
    {
        switch ($this->ok()) {
            case 'msg_s':
                $this->messages->addSuccess(
                    "Ini adalah contoh pesan SUCCESS (MESSAGE TYPE 'S').",
                    'ZBSP',
                    '100'
                );
                break;

            case 'msg_e':
                $this->messages->addError(
                    "Ini adalah contoh pesan ERROR (MESSAGE TYPE 'E').",
                    'ZBSP',
                    '101'
                );
                break;

            case 'msg_w':
                $this->messages->addWarning(
                    "Ini adalah contoh pesan WARNING (MESSAGE TYPE 'W').",
                    'ZBSP',
                    '102'
                );
                break;

            case 'msg_i':
                $this->messages->addInfo(
                    "Ini adalah contoh pesan INFORMATION (MESSAGE TYPE 'I').",
                    'ZBSP',
                    '103'
                );
                break;

            case 'msg_multi':
                $this->messages->addSuccess('Pesan pertama: proses berhasil.', 'ZBSP', '104');
                $this->messages->addWarning('Pesan kedua: ada data yang dilewati.', 'ZBSP', '105');
                $this->messages->addInfo('Pesan ketiga: total 2 dari 3 record diproses.', 'ZBSP', '106');
                break;
        }
    }

    public function onLayout(): array
    {
        return [];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/demo-messages.php';
    }
}
