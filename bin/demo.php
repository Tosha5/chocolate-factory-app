<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\CandyShopFactory;

$factory = new CandyShopFactory();

foreach (['bar', 'truffle', 'candy'] as $type) {
    $factory->orderSnack($type);
    echo PHP_EOL;
}
