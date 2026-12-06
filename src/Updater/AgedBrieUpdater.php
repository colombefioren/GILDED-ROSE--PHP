<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Gains quality every day, twice as fast after the sell date.
 */
final readonly class AgedBrieUpdater implements ItemUpdater
{
    #[\Override]
    public function afterOneDay(ItemState $today): ItemState
    {
        $tomorrow = $today->increaseQuality()->passOneDay();

        return $tomorrow->isPastSellDate() ? $tomorrow->increaseQuality() : $tomorrow;
    }
}
