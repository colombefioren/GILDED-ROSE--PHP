<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\ItemState;

/**
 * The rule of one item category. It computes the state of the next day and changes nothing.
 */
interface ItemUpdater
{
    public function afterOneDay(ItemState $today): ItemState;
}
