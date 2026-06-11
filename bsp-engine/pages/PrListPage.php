<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;
use BspEngine\EbanRepository;

/**
 * Release PR Simulator — List screen.
 *
 * Analogous to a BSP "ALV List" page (e.g. ME54N selection list): a
 * selection/filter area plus a results table, with each row linking to
 * the Detail page.
 */
class PrListPage extends BspPage
{
    public string $title = 'Release Purchase Requisition — List';

    private EbanRepository $repo;

    /** @var array<int, array<string, mixed>> */
    private array $items = [];

    /** @var array{status:string, werks:string, search:string} */
    private array $filters = [];

    /**
     * OnInitialization: build the filter set from the query string and load
     * matching PR items. Runs on every request (GET filter/search uses the
     * query string, so no OnInputProcessing handling is needed).
     */
    public function onInitialization(): void
    {
        $this->repo = new EbanRepository();

        $this->filters = [
            'status' => (string) $this->input('status', ''),
            'werks'  => (string) $this->input('werks', ''),
            'search' => trim((string) $this->input('search', '')),
        ];

        $this->items = $this->repo->findAll($this->filters);
    }

    public function onLayout(): array
    {
        return [
            'items'        => $this->items,
            'filters'      => $this->filters,
            'plants'       => $this->repo->listPlants(),
            'statusLabels' => EbanRepository::STATUS_LABELS,
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/pr-list.php';
    }
}
