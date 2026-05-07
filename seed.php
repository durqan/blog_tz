<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/autoload.php';

$seeder = new Seeder();
$seeder->run();

echo "Done!\n";
