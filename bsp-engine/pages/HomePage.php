<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

/**
 * Landing page after logon. Demonstrates a session attribute that persists
 * across requests (visit counter), analogous to a value stored on the BSP
 * Application Class.
 */
class HomePage extends BspPage
{
    public string $title = 'Home';

    public function onInitialization(): void
    {
        $this->session->set('visit_count', (int) $this->session->get('visit_count', 0) + 1);
    }

    public function onLayout(): array
    {
        return [
            'session'    => $this->session,
            'visitCount' => $this->session->get('visit_count', 1),
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/home.php';
    }
}
