<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Legendary item: never sold, never loses quality.
 */
final readonly class SulfurasUpdater implements ItemUpdater
{
    #[\Override]
    public function afterOneDay(ItemState $today): ItemState
    {
        return $today;
    }
}
