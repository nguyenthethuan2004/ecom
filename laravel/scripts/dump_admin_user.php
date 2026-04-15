<?php

declare(strict_types=1);
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$email = $argv[1] ?? 'admin@ecom.com';

$u = User::query()->where('email', $email)->first();

if (! $u) {
    fwrite(STDERR, "NOT_FOUND\n");
    exit(1);
}

$out = [
    'id' => $u->id,
    'email' => $u->email,
    'name' => $u->name,
];

foreach (['is_admin', 'role_id', 'type', 'status'] as $k) {
    if (isset($u->{$k})) {
        $out[$k] = $u->{$k};
    }
}

echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT).PHP_EOL;
