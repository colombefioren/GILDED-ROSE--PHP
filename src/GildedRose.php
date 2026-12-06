<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\ItemUpdaters;

final readonly class GildedRose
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
        // Checked first, so that an invalid entry leaves the whole inventory untouched.
        foreach ($this->items as $item) {
            $this->requireItem($item);
        }

        foreach ($this->items as $item) {
            $today = new ItemState($item->sellIn, $item->quality);
            $tomorrow = $this->updaters->updaterFor($item->name)->afterOneDay($today);
            $this->write($tomorrow, $item);
        }
    }

    private function requireItem(mixed $entry): void
    {
        // The docblock promises Item[], but PHP does not check what an array holds.
        if (! $entry instanceof Item) {
            throw new \InvalidArgumentException('each inventory entry must be an Item');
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
