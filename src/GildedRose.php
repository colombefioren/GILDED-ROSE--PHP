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
            if ($item->name !== self::AGED_BRIE and $item->name !== self::BACKSTAGE_PASSES) {
                if ($item->quality > self::MIN_QUALITY) {
                    if ($item->name !== self::SULFURAS) {
                        --$item->quality;
                    }
                }
            } else {
                if ($item->quality < self::MAX_QUALITY) {
                    ++$item->quality;
                    if ($item->name === self::BACKSTAGE_PASSES) {
                        if ($item->sellIn < self::FIRST_BONUS_BELOW) {
                            if ($item->quality < self::MAX_QUALITY) {
                                ++$item->quality;
                            }
                        }
                        if ($item->sellIn < self::SECOND_BONUS_BELOW) {
                            if ($item->quality < self::MAX_QUALITY) {
                                ++$item->quality;
                            }
                        }
                    }
                }
            }

            if ($item->name !== self::SULFURAS) {
                --$item->sellIn;
            }

            if ($item->sellIn < self::SELL_DATE) {
                if ($item->name !== self::AGED_BRIE) {
                    if ($item->name !== self::BACKSTAGE_PASSES) {
                        if ($item->quality > self::MIN_QUALITY) {
                            if ($item->name !== self::SULFURAS) {
                                --$item->quality;
                            }
                        }
                    } else {
                        $item->quality = $item->quality - $item->quality;
                    }
                } else {
                    if ($item->quality < self::MAX_QUALITY) {
                        ++$item->quality;
                    }
                }
            }
        }
    }
}
