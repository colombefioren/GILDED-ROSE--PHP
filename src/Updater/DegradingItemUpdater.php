<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Loses the same amount of quality every day, and the same amount again once past the sell date.
 */
final readonly class DegradingItemUpdater implements ItemUpdater
{
    public function __construct(
        private int $dailyLoss,
    ) {}

    #[\Override]
    public function afterOneDay(ItemState $today): ItemState
    {
        $tomorrow = $today->decreaseQuality($this->dailyLoss)->passOneDay();

        return $tomorrow->isPastSellDate() ? $tomorrow->decreaseQuality($this->dailyLoss) : $tomorrow;
    }
}
