<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Gains quality every day, and one more point once past the sell date.
 */
final readonly class AgedBrieRule implements QualityRule
{
    #[\Override]
    public function forTheDay(ItemState $today): ItemState
    {
        return $today->increaseQuality();
    }

    #[\Override]
    public function oncePastSellDate(ItemState $state): ItemState
    {
        return $state->increaseQuality();
    }
}
