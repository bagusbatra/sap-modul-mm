<?php

namespace BspEngine;

/**
 * Represents the application's navigation tree — analogous to the SAP Easy
 * Access menu tree / a BSP application's page navigation structure.
 *
 * Tree node shape:
 *   [
 *     'id'       => string,
 *     'title'    => string,
 *     'icon'     => string (emoji/icon),
 *     'page'     => string|null  (page id this node links to; null for folders),
 *     'children' => array<node>|null,
 *   ]
 */
class Navigation
{
    /** @var array<int, array<string, mixed>> */
    private array $tree;

    public function __construct(array $tree)
    {
        $this->tree = $tree;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getTree(): array
    {
        return $this->tree;
    }

    /**
     * Returns the chain of nodes (breadcrumb) leading to the node whose
     * 'page' matches $pageId, or null if not found.
     *
     * @return array<int, array<string, mixed>>|null
     */
    public function findPath(string $pageId, ?array $nodes = null): ?array
    {
        $nodes = $nodes ?? $this->tree;

        foreach ($nodes as $node) {
            if (($node['page'] ?? null) === $pageId) {
                return [$node];
            }

            if (!empty($node['children'])) {
                $sub = $this->findPath($pageId, $node['children']);
                if ($sub !== null) {
                    return array_merge([$node], $sub);
                }
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findNode(string $pageId): ?array
    {
        $path = $this->findPath($pageId);

        return $path ? end($path) : null;
    }
}
