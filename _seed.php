<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$exists = App\Models\User::where('email', 'admin@sapmm.local')->exists();
if (!$exists) {
    App\Models\User::create([
        'name' => 'Admin',
        'email' => 'admin@sapmm.local',
        'password' => bcrypt('admin123'),
        'is_admin' => true,
    ]);
    echo "Admin user created.\n";
} else {
    echo "Admin user already exists.\n";
}
$u = App\Models\User::where('email', 'admin@sapmm.local')->first();
echo "id={$u->id} name={$u->name} is_admin={$u->is_admin}\n";
