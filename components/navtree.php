<?php
/**
 * SAP Easy Access-style navigation tree. Renders the tree from
 * config/navigation.php, expanding folders that contain the active
 * page and highlighting the active leaf node.
 *
 * @var \BspEngine\Navigation $navigation
 * @var string                $currentPage
 */

if (!function_exists('render_navtree_nodes')) {
    function render_navtree_nodes(array $nodes, string $currentPage, \BspEngine\Navigation $navigation, int $depth = 0): void
    {
        echo '<ul class="sap-navtree-list' . ($depth === 0 ? ' sap-navtree-root' : '') . '">';

        foreach ($nodes as $node) {
            $hasChildren = !empty($node['children']);

            if ($hasChildren) {
                $activePath = $navigation->findPath($currentPage) ?? [];
                $isOpen = in_array($node['id'], array_column($activePath, 'id'), true);

                echo '<li class="has-children' . ($isOpen ? ' open' : '') . '">';
                echo '<span class="sap-navtree-folder">';
                echo '<span class="sap-navtree-icon">' . ($isOpen ? '📂' : '📁') . '</span> ';
                echo htmlspecialchars($node['title']);
                echo '</span>';
                render_navtree_nodes($node['children'], $currentPage, $navigation, $depth + 1);
                echo '</li>';
            } else {
                $isActive = ($node['page'] ?? null) === $currentPage;
                echo '<li class="sap-navtree-leaf' . ($isActive ? ' active' : '') . '">';
                echo '<a href="?page=' . htmlspecialchars($node['page']) . '">';
                echo '<span class="sap-navtree-icon">' . htmlspecialchars($node['icon'] ?? '📄') . '</span> ';
                echo htmlspecialchars($node['title']);
                echo '</a>';
                echo '</li>';
            }
        }

        echo '</ul>';
    }
}
?>
<nav class="sap-navtree">
    <div class="sap-navtree-header">📂 Navigation</div>
    <?php render_navtree_nodes($navigation->getTree(), $currentPage, $navigation); ?>
</nav>
