<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const string AGED_BRIE = 'Aged Brie';

    private const string BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const string SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const int MIN_QUALITY = 0;

    private const int MAX_QUALITY = 50;

    /**
     * An item whose sellIn goes below this value has passed its sell date.
     */
    private const int SELL_DATE = 0;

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
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($item->name === self::SULFURAS) {
            return; // Legendary: never sold, never loses quality.
        }

        $this->updateQualityForTheDay($item);
        --$item->sellIn;
        if ($item->sellIn < self::SELL_DATE) {
            $this->updateQualityOncePastSellDate($item);
        }
    }

    private function updateQualityForTheDay(Item $item): void
    {
        match ($item->name) {
            self::AGED_BRIE => $this->increaseQuality($item),
            self::BACKSTAGE_PASSES => $this->raiseQualityBeforeConcert($item),
            default => $this->decreaseQuality($item),
        };
    }

    private function raiseQualityBeforeConcert(Item $item): void
    {
        $this->increaseQuality($item);
        if ($item->sellIn < self::FIRST_BONUS_BELOW) {
            $this->increaseQuality($item);
        }
        if ($item->sellIn < self::SECOND_BONUS_BELOW) {
            $this->increaseQuality($item);
        }
    }

    private function updateQualityOncePastSellDate(Item $item): void
    {
        match ($item->name) {
            self::AGED_BRIE => $this->increaseQuality($item),
            self::BACKSTAGE_PASSES => $item->quality = 0,
            default => $this->decreaseQuality($item),
        };
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            ++$item->quality;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            --$item->quality;
        }
    }
}
