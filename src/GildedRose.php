<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const string AGED_BRIE = 'Aged Brie';

    private const string BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const string SULFURAS = 'Sulfuras, Hand of Ragnaros';

    /**
     * With fewer days left than this, a backstage pass gains one more point.
     */
    private const int FIRST_BONUS_BELOW = 11;

    private const int SECOND_BONUS_BELOW = 6;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {}

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $today = new ItemState($item->sellIn, $item->quality);
            $tomorrow = $this->afterOneDay($item->name, $today);
            $this->write($tomorrow, $item);
        }
    }

    private function afterOneDay(string $name, ItemState $today): ItemState
    {
        if ($name === self::SULFURAS) {
            return $today; // Legendary: never sold, never loses quality.
        }

        $tomorrow = $this->changeQualityForTheDay($name, $today)->passOneDay();

        return $tomorrow->isPastSellDate() ? $this->changeQualityOncePastSellDate($name, $tomorrow) : $tomorrow;
    }

    private function changeQualityForTheDay(string $name, ItemState $today): ItemState
    {
        return match ($name) {
            self::AGED_BRIE => $today->increaseQuality(),
            self::BACKSTAGE_PASSES => $this->raiseQualityBeforeConcert($today),
            default => $today->decreaseQuality(),
        };
    }

    private function raiseQualityBeforeConcert(ItemState $today): ItemState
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

    private function changeQualityOncePastSellDate(string $name, ItemState $state): ItemState
    {
        return match ($name) {
            self::AGED_BRIE => $state->increaseQuality(),
            self::BACKSTAGE_PASSES => $state->dropQuality(),
            default => $state->decreaseQuality(),
        };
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
