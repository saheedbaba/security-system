<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$g = App\Models\Guard::whereNotNull('fingerprint_template')->first();
if (!$g) {
    echo "none\n";
    exit(0);
}
$template = $g->fingerprint_template;
echo strlen($template) . "\n";
echo substr($template, 0, 120) . "\n";
