<?php

declare(strict_types=1);

namespace App;

use Danil\ChocolateFactory\Snack;

/**
 * Шоколадный трюфель.
 */
final class TruffleSnack extends Snack
{
    /**
     * @param list<string> $toppings
     */
    public function __construct(string $chocolate = 'тёмный', array $toppings = [])
    {
        parent::__construct('Шоколадный трюфель', $chocolate, $toppings);
    }

    protected function getCutShape(): string
    {
        return 'кубиками';
    }
}
