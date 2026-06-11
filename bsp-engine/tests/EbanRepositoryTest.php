<?php

namespace Tests;

use BspEngine\EbanRepository;
use PHPUnit\Framework\TestCase;
use PDO;

class EbanRepositoryTest extends TestCase
{
    private PDO $pdo;
    private EbanRepository $repo;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        $this->pdo->exec("
            CREATE TABLE eban (
                mandt TEXT DEFAULT '100',
                banfn TEXT,
                bnfpo TEXT,
                bsart TEXT,
                ernam TEXT,
                badat TEXT,
                ekorg TEXT,
                ekgrp TEXT,
                werks TEXT,
                lgort TEXT,
                matnr TEXT,
                txz01 TEXT,
                menge REAL,
                meins TEXT,
                preis REAL,
                zzrelstatus TEXT,
                zzrelby TEXT,
                zzreldat TEXT,
                zzrelnote TEXT
            )
        ");

        $this->pdo->exec("
            CREATE TABLE makt (
                mandt TEXT DEFAULT '100',
                matnr TEXT,
                spras TEXT DEFAULT 'ID',
                maktx TEXT
            )
        ");

        $this->pdo->exec("
            CREATE TABLE mara (
                mandt TEXT DEFAULT '100',
                matnr TEXT,
                mtart TEXT,
                matkl TEXT,
                meins TEXT
            )
        ");

        // Register CURDATE() for SQLite compatibility with the MySQL-style query
        $this->pdo->sqliteCreateFunction('CURDATE', fn() => date('Y-m-d'));

        $insertMakt = $this->pdo->prepare("INSERT INTO makt (mandt, matnr, spras, maktx) VALUES ('100', :matnr, 'ID', :maktx)");
        $insertMakt->execute(['matnr' => 'R-1000', 'maktx' => 'Raw Material A']);
        $insertMakt->execute(['matnr' => 'R-2000', 'maktx' => 'Raw Material B']);
        $insertMakt->execute(['matnr' => 'RM-500', 'maktx' => 'Chemical C']);

        $insertMara = $this->pdo->prepare("INSERT INTO mara (mandt, matnr, mtart) VALUES ('100', :matnr, :mtart)");
        $insertMara->execute(['matnr' => 'R-1000', 'mtart' => 'ROH']);
        $insertMara->execute(['matnr' => 'R-2000', 'mtart' => 'ROH']);
        $insertMara->execute(['matnr' => 'RM-500', 'mtart' => 'ROH']);

        $stmt = $this->pdo->prepare("
            INSERT INTO eban (mandt, banfn, bnfpo, bsart, ernam, badat, ekorg, ekgrp, werks, matnr, txz01, menge, meins, preis, zzrelstatus)
            VALUES ('100', :banfn, :bnfpo, 'NB', 'USER', '20260101', '1000', '001', :werks, :matnr, :txz01, :menge, 'EA', :preis, :status)
        ");

        $stmt->execute(['banfn' => '0010000001', 'bnfpo' => '00010', 'werks' => '1000', 'matnr' => 'R-1000', 'txz01' => 'Raw Material A', 'menge' => 10, 'preis' => 150.00, 'status' => 'P']);
        $stmt->execute(['banfn' => '0010000001', 'bnfpo' => '00020', 'werks' => '1000', 'matnr' => 'R-2000', 'txz01' => 'Raw Material B', 'menge' => 5, 'preis' => 250.00, 'status' => 'A']);
        $stmt->execute(['banfn' => '0010000002', 'bnfpo' => '00010', 'werks' => '2000', 'matnr' => 'RM-500', 'txz01' => 'Chemical C', 'menge' => 100, 'preis' => 12.50, 'status' => 'P']);

        $this->repo = new EbanRepository($this->pdo);
    }

    public function testFindAllReturnsAllRecords(): void
    {
        $items = $this->repo->findAll();
        $this->assertCount(3, $items);
    }

    public function testFindAllWithStatusFilter(): void
    {
        $items = $this->repo->findAll(['status' => 'P']);
        $this->assertCount(2, $items);

        $items = $this->repo->findAll(['status' => 'A']);
        $this->assertCount(1, $items);
    }

    public function testFindAllWithPlantFilter(): void
    {
        $items = $this->repo->findAll(['werks' => '1000']);
        $this->assertCount(2, $items);

        $items = $this->repo->findAll(['werks' => '2000']);
        $this->assertCount(1, $items);
    }

    public function testFindAllWithSearchFilter(): void
    {
        $items = $this->repo->findAll(['search' => 'R-1000']);
        $this->assertCount(1, $items);
    }

    public function testFindExistingRecord(): void
    {
        $item = $this->repo->find('0010000001', '00010');
        $this->assertNotNull($item);
        $this->assertSame('R-1000', $item['matnr']);
        $this->assertSame('Raw Material A', $item['txz01']);
    }

    public function testFindNonExistingRecord(): void
    {
        $item = $this->repo->find('9999999999', '00010');
        $this->assertNull($item);
    }

    public function testUpdateReleaseStatus(): void
    {
        $result = $this->repo->updateReleaseStatus('0010000001', '00010', 'A', 'APPROVER', 'Approved by Manager');
        $this->assertTrue($result);

        $item = $this->repo->find('0010000001', '00010');
        $this->assertSame('A', $item['zzrelstatus']);
        $this->assertSame('APPROVER', $item['zzrelby']);
    }

    public function testListPlants(): void
    {
        $plants = $this->repo->listPlants();
        $this->assertCount(2, $plants);
        $this->assertContains('1000', $plants);
        $this->assertContains('2000', $plants);
    }
}
