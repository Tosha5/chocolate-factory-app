<?php

declare(strict_types=1);

namespace App;

use Danil\ChocolateFactory\ChocolateFactory;
use Danil\ChocolateFactory\Snack;
use InvalidArgumentException;

/**
 * Конкретная фабрика, которая выпускает плитки, трюфели и конфеты.
 */
final class CandyShopFactory extends ChocolateFactory
{
    protected function createSnack(string $type): Snack
    {
        return match ($type) {
            'bar' => new ChocolateBarSnack(),
            'truffle' => new TruffleSnack(),
            'candy' => new CandySnack(),
            default => throw new InvalidArgumentException("Неизвестный тип сладости: {$type}"),
        };
    }
}
