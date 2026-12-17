<?php

declare(strict_types=1);

namespace App;

use Danil\ChocolateFactory\Snack;

/**
 * Шоколадная плитка.
 */
final class ChocolateBarSnack extends Snack
{
    /**
     * @param list<string> $toppings
     */
    public function __construct(string $chocolate = 'молочный', array $toppings = [])
    {
        parent::__construct('Шоколадная плитка', $chocolate, $toppings);
    }

    protected function getCutShape(): string
    {
        return 'плитками';
    }
}
