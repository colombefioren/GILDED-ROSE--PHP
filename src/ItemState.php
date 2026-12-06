<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * The values of an item on a given day. Immutable: every change returns a new state.
 */
final readonly class ItemState
{
    private const int MIN_QUALITY = 0;

    private const int MAX_QUALITY = 50;

    /**
     * An item whose sellIn goes below this value has passed its sell date.
     */
    private const int SELL_DATE = 0;

    public function __construct(
        public int $sellIn,
        public int $quality,
    ) {}

    public function increaseQuality(): self
    {
        return $this->quality < self::MAX_QUALITY ? new self($this->sellIn, $this->quality + 1) : $this;
    }

    public function decreaseQuality(int $amount = 1): self
    {
        return $this->quality > self::MIN_QUALITY
            ? new self($this->sellIn, max(self::MIN_QUALITY, $this->quality - $amount))
            : $this;
    }

    public function dropQuality(): self
    {
        return new self($this->sellIn, self::MIN_QUALITY);
    }

    public function passOneDay(): self
    {
        return new self($this->sellIn - 1, $this->quality);
    }

    public function isPastSellDate(): bool
    {
        return $this->sellIn < self::SELL_DATE;
    }
}
