<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Loses quality twice as fast as a normal item.
 */
final readonly class ConjuredItemUpdater implements ItemUpdater
{
    #[\Override]
    public function afterOneDay(ItemState $today): ItemState
    {
        $tomorrow = $this->loseTwoPoints($today)->passOneDay();

        return $tomorrow->isPastSellDate() ? $this->loseTwoPoints($tomorrow) : $tomorrow;
    }

    private function loseTwoPoints(ItemState $state): ItemState
    {
        return $state->decreaseQuality()->decreaseQuality();
    }
}
