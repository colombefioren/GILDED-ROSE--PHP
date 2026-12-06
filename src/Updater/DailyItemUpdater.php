<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * The steps of one day, written once: the quality changes, the sell date gets one day closer, then an item past
 * its sell date gets a second quality change. The rule of the category decides what the changes are.
 */
final readonly class DailyItemUpdater implements ItemUpdater
{
    public function __construct(
        private QualityRule $rule,
    ) {}

    #[\Override]
    public function afterOneDay(ItemState $today): ItemState
    {
        $tomorrow = $this->rule->forTheDay($today)->passOneDay();

        return $tomorrow->isPastSellDate() ? $this->rule->oncePastSellDate($tomorrow) : $tomorrow;
    }
}
