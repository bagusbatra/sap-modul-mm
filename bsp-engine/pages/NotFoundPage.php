<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

/**
 * Fallback page for unknown ?page= ids — analogous to ICF returning a
 * 404 "Page not found" for an unregistered BSP page.
 */
class NotFoundPage extends BspPage
{
    public string $title = 'Page Not Found';

    public function onInitialization(): void
    {
        $requested = (string) ($this->request['page'] ?? '');

        $this->messages->addError(
            'Halaman "' . $requested . '" tidak ditemukan (404 - Page not found).',
            'ICF',
            '404'
        );
    }

    public function onLayout(): array
    {
        return [];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/not-found.php';
    }
}
