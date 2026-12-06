<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Loses the same amount of quality every day, and the same amount again once past the sell date.
 */
final readonly class DegradingRule implements QualityRule
{
    public function __construct(
        private int $dailyLoss,
    ) {}

    #[\Override]
    public function forTheDay(ItemState $today): ItemState
    {
        return $today->decreaseQuality($this->dailyLoss);
    }

    #[\Override]
    public function oncePastSellDate(ItemState $state): ItemState
    {
        return $state->decreaseQuality($this->dailyLoss);
    }
}
