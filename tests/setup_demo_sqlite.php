<?php

// Siapkan skema SQLite untuk snapshot demo (dipakai sebelum tests/make_demo_sqlite.php)
$sqlite = __DIR__ . '/../database/demo.sqlite';
if (!is_file($sqlite)) {
    touch($sqlite);
}
putenv('DB_CONNECTION=sqlite');
$_ENV['DB_CONNECTION'] = 'sqlite';
$_SERVER['DB_CONNECTION'] = 'sqlite';
putenv('DB_DATABASE=' . $sqlite);
$_ENV['DB_DATABASE'] = $sqlite;
$_SERVER['DB_DATABASE'] = $sqlite;

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$exit = $kernel->call('migrate', ['--force' => true]);
echo $kernel->output();
echo 'migrate exit: ' . $exit . PHP_EOL;
