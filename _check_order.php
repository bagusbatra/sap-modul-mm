<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$topics = App\Models\LearningTopic::orderBy('order')->get(['order','category','title']);
foreach ($topics as $t) {
    echo "[{$t->order}] {$t->category} | {$t->title}\n";
}
