<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    view('admin.dashboard', [
        'totalFiles' => 0,
        'published' => 0,
        'drafts' => 0,
        'topicsCovered' => 0,
        'recent' => collect([])
    ])->render();
    echo "OK";
} catch (\Throwable $e) {
    echo $e->getMessage() . "\n" . $e->getFile() . ":" . $e->getLine();
}
