<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

/**
 * Static documentation page mapping engine concepts back to their
 * SAP BSP equivalents.
 */
class AboutPage extends BspPage
{
    public string $title = 'About this Engine';

    public function onLayout(): array
    {
        return [];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/about.php';
    }
}
