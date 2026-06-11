<?php

namespace BspEngine;

use PDO;

/**
 * Data access for EBAN (Purchase Requisition), joined with MAKT (material
 * description) and MARA (material type), scoped to a single client (MANDT).
 *
 * Analogous to a BSP model class wrapping Open SQL SELECT/UPDATE statements
 * against EBAN/MAKT/MARA.
 */
class EbanRepository
{
    public const MANDT = '100';

    /** Custom (Z) release-status values used by the BSP "Release PR" simulator. */
    public const STATUS_PENDING  = 'P';
    public const STATUS_APPROVED = 'A';
    public const STATUS_REJECTED = 'R';

    public const STATUS_LABELS = [
        self::STATUS_PENDING  => 'Pending',
        self::STATUS_APPROVED => 'Approved',
        self::STATUS_REJECTED => 'Rejected',
    ];

    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Returns PR items matching the given filter/search criteria.
     *
     * @param array{status?:string, werks?:string, search?:string} $filters
     * @return array<int, array<string, mixed>>
     */
    public function findAll(array $filters = []): array
    {
        $sql = "SELECT e.banfn, e.bnfpo, e.bsart, e.ernam, e.badat, e.ekorg, e.ekgrp,
                       e.werks, e.lgort, e.matnr, e.txz01, e.menge, e.meins,
                       e.preis, (e.menge * e.preis) AS gesamtwert,
                       e.zzrelstatus, e.zzrelby, e.zzreldat,
                       m.maktx, ma.mtart
                FROM eban e
                LEFT JOIN makt m ON m.mandt = e.mandt AND m.matnr = e.matnr AND m.spras = 'ID'
                LEFT JOIN mara ma ON ma.mandt = e.mandt AND ma.matnr = e.matnr
                WHERE e.mandt = :mandt";

        $params = ['mandt' => self::MANDT];

        if (!empty($filters['status'])) {
            $sql .= ' AND e.zzrelstatus = :status';
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['werks'])) {
            $sql .= ' AND e.werks = :werks';
            $params['werks'] = $filters['werks'];
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (e.banfn LIKE :search OR e.matnr LIKE :search OR e.txz01 LIKE :search OR m.maktx LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= ' ORDER BY e.banfn, e.bnfpo';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Returns a single PR item (header + item, since EBAN is item-level)
     * joined with its material description and master data, or null if not found.
     *
     * @return array<string, mixed>|null
     */
    public function find(string $banfn, string $bnfpo): ?array
    {
        $sql = "SELECT e.*, (e.menge * e.preis) AS gesamtwert,
                       m.maktx, ma.mtart, ma.matkl, ma.meins AS mara_meins
                FROM eban e
                LEFT JOIN makt m ON m.mandt = e.mandt AND m.matnr = e.matnr AND m.spras = 'ID'
                LEFT JOIN mara ma ON ma.mandt = e.mandt AND ma.matnr = e.matnr
                WHERE e.mandt = :mandt AND e.banfn = :banfn AND e.bnfpo = :bnfpo";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['mandt' => self::MANDT, 'banfn' => $banfn, 'bnfpo' => $bnfpo]);

        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /**
     * Updates the custom release-status fields (ZZRELSTATUS/ZZRELBY/ZZRELDAT/ZZRELNOTE).
     * Equivalent to the "Update Status" step of the Release PR flow.
     */
    public function updateReleaseStatus(string $banfn, string $bnfpo, string $status, string $uname, ?string $note = null): bool
    {
        $sql = "UPDATE eban
                SET zzrelstatus = :status, zzrelby = :uname, zzreldat = CURDATE(), zzrelnote = :note
                WHERE mandt = :mandt AND banfn = :banfn AND bnfpo = :bnfpo";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'status' => $status,
            'uname'  => $uname,
            'note'   => $note,
            'mandt'  => self::MANDT,
            'banfn'  => $banfn,
            'bnfpo'  => $bnfpo,
        ]);
    }

    /** @return array<int, string> distinct plants present in EBAN, for the filter dropdown */
    public function listPlants(): array
    {
        $stmt = $this->pdo->prepare('SELECT DISTINCT werks FROM eban WHERE mandt = :mandt ORDER BY werks');
        $stmt->execute(['mandt' => self::MANDT]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
