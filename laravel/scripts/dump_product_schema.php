<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Schema;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$columns = Schema::getColumnListing('products');
fwrite(STDOUT, "products columns:\n".implode("\n", $columns)."\n");

$columns = Schema::getColumnListing('product_variants');
fwrite(STDOUT, "\nproduct_variants columns:\n".implode("\n", $columns)."\n");
