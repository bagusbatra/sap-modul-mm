<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$u = App\Models\User::where('email', 'admin@sapmm.local')->first();
if ($u) {
    $u->update(['is_admin' => true, 'password' => bcrypt('admin123')]);
    echo "Updated: id={$u->id} is_admin={$u->is_admin}\n";
} else {
    $u = App\Models\User::create([
        'name' => 'Admin',
        'email' => 'admin@sapmm.local',
        'password' => bcrypt('admin123'),
        'is_admin' => true,
    ]);
    echo "Created: id={$u->id}\n";
}
