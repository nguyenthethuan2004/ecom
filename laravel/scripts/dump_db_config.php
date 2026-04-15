<?php

use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$default = config('database.default');
$conn = config('database.connections.'.$default);

fwrite(STDOUT, 'default='.$default.PHP_EOL);
fwrite(STDOUT, 'host='.($conn['host'] ?? '').PHP_EOL);
fwrite(STDOUT, 'port='.($conn['port'] ?? '').PHP_EOL);
fwrite(STDOUT, 'database='.($conn['database'] ?? '').PHP_EOL);
fwrite(STDOUT, 'username='.($conn['username'] ?? '').PHP_EOL);
