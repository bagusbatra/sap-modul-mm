<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=sap_mm_portal', 'root', '');
$stmt = $pdo->prepare("UPDATE users SET is_admin = 1, password = ? WHERE email = 'admin@sapmm.local'");
$stmt->execute([password_hash('admin123', PASSWORD_BCRYPT)]);
echo "Rows affected: " . $stmt->rowCount() . "\n";

$s = $pdo->query("SELECT id, name, email, is_admin FROM users WHERE email = 'admin@sapmm.local'");
foreach ($s as $r) {
    echo "id={$r['id']} is_admin={$r['is_admin']}\n";
}
