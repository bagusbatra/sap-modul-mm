<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

/**
 * Demonstrates the per-session data bag (Session::set/get/remove), which is
 * analogous to attributes on a BSP Application/Controller Class that persist
 * across page navigations within the same logon session.
 */
class DemoSessionPage extends BspPage
{
    public string $title = 'Session Data Demo';

    public function onInputProcessing(): void
    {
        switch ($this->ok()) {
            case 'set':
                $key = trim((string) $this->input('skey'));
                $val = trim((string) $this->input('sval'));

                if ($key === '') {
                    $this->messages->addError('Key tidak boleh kosong.', 'ZBSP', '200');

                    return;
                }

                $this->session->set($key, $val);
                $this->messages->addSuccess(
                    sprintf("Session attribute '%s' = '%s' tersimpan.", $key, $val),
                    'ZBSP',
                    '201'
                );
                break;

            case 'clear':
                $this->session->clearData();
                $this->messages->addWarning(
                    'Seluruh session data (selain info logon) telah dihapus.',
                    'ZBSP',
                    '202'
                );
                break;
        }
    }

    public function onLayout(): array
    {
        return [
            'sessionData' => $this->session->all(),
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/demo-session.php';
    }
}
