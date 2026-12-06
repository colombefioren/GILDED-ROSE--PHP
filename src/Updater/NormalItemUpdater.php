<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Loses quality every day, twice as fast after the sell date.
 */
final readonly class NormalItemUpdater implements ItemUpdater
{
    #[\Override]
    public function afterOneDay(ItemState $today): ItemState
    {
        $tomorrow = $today->decreaseQuality()->passOneDay();

        return $tomorrow->isPastSellDate() ? $tomorrow->decreaseQuality() : $tomorrow;
    }
}
