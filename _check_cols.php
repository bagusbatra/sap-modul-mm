<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=sap_mm_portal', 'root', '');
$s = $pdo->query('SHOW COLUMNS FROM users');
foreach ($s as $r) {
    echo $r['Field'] . "\n";
}
