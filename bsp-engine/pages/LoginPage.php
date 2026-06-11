<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

/**
 * Logon screen — analogous to the SAP GUI logon screen.
 * No real authentication: any non-empty username "logs on".
 */
class LoginPage extends BspPage
{
    public string $title = 'Logon';

    public function onInputProcessing(): void
    {
        $uname = trim((string) $this->input('uname'));

        if ($uname === '') {
            $this->messages->addError(
                'Benutzername darf nicht initial sein (User ID tidak boleh kosong).',
                'ZBSP',
                '000'
            );

            return;
        }

        $this->session->login($uname);
        $this->messages->addSuccess(
            'Logon erfolgreich. Willkommen, ' . strtoupper($uname) . '!',
            'ZBSP',
            '001'
        );
        $this->navigate('home');
    }

    public function onLayout(): array
    {
        return [
            'session' => $this->session,
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/login.php';
    }
}
