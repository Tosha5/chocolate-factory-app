<?php

declare(strict_types=1);

namespace App;

use Danil\ChocolateFactory\Snack;

/**
 * Шоколадная конфета с начинкой.
 */
final class CandySnack extends Snack
{
    /**
     * @param list<string> $toppings
     */
    public function __construct(string $chocolate = 'белый', array $toppings = ['карамель'])
    {
        parent::__construct('Шоколадная конфета', $chocolate, $toppings);
    }

    protected function getCutShape(): string
    {
        return 'кусочками';
    }
}
