<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=sap_mm_portal', 'root', '');
$s = $pdo->query("SELECT id, name, email, is_admin FROM users WHERE email = 'admin@sapmm.local'");
foreach ($s as $r) {
    echo "id={$r['id']} is_admin={$r['is_admin']} name={$r['name']}\n";
}
