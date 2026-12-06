<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * What differs from one category to another in the steps of a day: how the quality changes.
 */
interface QualityRule
{
    /**
     * The quality change of the day, decided from the state before the sell date gets closer.
     */
    public function forTheDay(ItemState $today): ItemState;

    /**
     * The extra quality change of an item that is past its sell date.
     */
    public function oncePastSellDate(ItemState $state): ItemState;
}
