<?php

use Modular\Infrastructure\Kernel;

require __DIR__ . '/bootstrap.php';

$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();

// @phpstan-ignore method.notFound
return $kernel->getContainer()->get('doctrine')->getManager();
