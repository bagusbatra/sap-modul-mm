<?php

namespace BspEngine;

/**
 * Resolves a page id (from ?page=...) against the page registry
 * (config/pages.php) — analogous to the BSP runtime resolving a request URL
 * to a specific .htm page within a BSP application.
 */
class Router
{
    /** @var array<string, array{class: string, file: string, auth: bool}> */
    private array $registry;

    /**
     * @param array<string, array{class: string, file: string, auth: bool}> $registry
     */
    public function __construct(array $registry)
    {
        $this->registry = $registry;
    }

    /**
     * @return array{0: string, 1: array{class: string, file: string, auth: bool}}
     */
    public function resolve(string $pageId): array
    {
        $pageId = strtolower($pageId) ?: 'home';

        if (!isset($this->registry[$pageId])) {
            return ['not-found', $this->registry['not-found']];
        }

        return [$pageId, $this->registry[$pageId]];
    }
}
