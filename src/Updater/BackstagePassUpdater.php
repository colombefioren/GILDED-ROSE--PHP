<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * Gains quality faster as the concert approaches, and is worth nothing after it.
 */
final readonly class BackstagePassUpdater implements ItemUpdater
{
    /**
     * With fewer days left than this, a pass gains one more point.
     */
    private const int FIRST_BONUS_BELOW = 11;

    private const int SECOND_BONUS_BELOW = 6;

    #[\Override]
    public function afterOneDay(ItemState $today): ItemState
    {
        $tomorrow = $this->raiseQuality($today)->passOneDay();

        return $tomorrow->isPastSellDate() ? $tomorrow->dropQuality() : $tomorrow;
    }

    private function raiseQuality(ItemState $today): ItemState
    {
        $raised = $today->increaseQuality();
        if ($today->sellIn < self::FIRST_BONUS_BELOW) {
            $raised = $raised->increaseQuality();
        }
        if ($today->sellIn < self::SECOND_BONUS_BELOW) {
            $raised = $raised->increaseQuality();
        }

        return $raised;
    }
}
