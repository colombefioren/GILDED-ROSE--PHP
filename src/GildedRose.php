<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\ItemUpdaters;

final class GildedRose
{
    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items,
        private ItemUpdaters $updaters = new ItemUpdaters(),
    ) {}

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $today = new ItemState($item->sellIn, $item->quality);
            $tomorrow = $this->updaters->updaterFor($item->name)->afterOneDay($today);
            $this->write($tomorrow, $item);
        }
    }

    /**
     * The only place that modifies an item.
     */
    private function write(ItemState $state, Item $item): void
    {
        $item->sellIn = $state->sellIn;
        $item->quality = $state->quality;
    }
}
