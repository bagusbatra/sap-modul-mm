<?php

namespace BspEngine;

/**
 * Minimal template renderer.
 *
 * - renderComponent(): includes a reusable UI fragment from /components
 * - renderLayout(): includes a page layout (toolbar + navtree + content + statusbar) from /layouts
 * - renderTemplate(): includes a page-specific content fragment from /bsp-engine/pages/templates
 *
 * All three simply `extract()` the given data array into local scope and
 * `include` a plain PHP/HTML file — equivalent to the "Layout" portion of a
 * BSP Page with Flow Logic.
 */
class View
{
    public static function renderComponent(string $name, array $data = []): string
    {
        $file = COMPONENTS_PATH . '/' . $name . '.php';

        return self::renderFile($file, $data, "component '{$name}'");
    }

    public static function renderLayout(string $name, array $data = []): string
    {
        $file = LAYOUTS_PATH . '/' . $name . '.php';

        return self::renderFile($file, $data, "layout '{$name}'");
    }

    public static function renderTemplate(string $file, array $data = []): string
    {
        return self::renderFile($file, $data, "template '{$file}'");
    }

    private static function renderFile(string $file, array $data, string $label): string
    {
        if (!is_file($file)) {
            return "<!-- {$label} not found: " . htmlspecialchars($file) . " -->";
        }

        extract($data, EXTR_SKIP);

        ob_start();
        include $file;

        return (string) ob_get_clean();
    }
}
