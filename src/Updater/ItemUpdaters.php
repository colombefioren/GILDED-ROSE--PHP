<?php

declare(strict_types=1);

namespace GildedRose\Updater;

/**
 * Chooses the rule of an item from its name. To add a category, write its updater and register it here.
 */
final readonly class ItemUpdaters
{
    private const string AGED_BRIE = 'Aged Brie';

    private const string BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const string SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const string CONJURED_PREFIX = 'Conjured';

    private const int NORMAL_DAILY_LOSS = 1;

    private const int CONJURED_DAILY_LOSS = 2;

    /**
     * @var array<string, ItemUpdater> the rules of the categories known by their exact name
     */
    private array $byName;

    private ItemUpdater $normal;

    private ItemUpdater $conjured;

    public function __construct()
    {
        $this->byName = [
            self::AGED_BRIE => new DailyItemUpdater(new AgedBrieRule()),
            self::BACKSTAGE_PASSES => new DailyItemUpdater(new BackstagePassRule()),
            self::SULFURAS => new SulfurasUpdater(),
        ];
        $this->normal = new DailyItemUpdater(new DegradingRule(self::NORMAL_DAILY_LOSS));
        $this->conjured = new DailyItemUpdater(new DegradingRule(self::CONJURED_DAILY_LOSS));
    }

    public function updaterFor(string $name): ItemUpdater
    {
        return $this->byName[$name]
            ?? (str_starts_with($name, self::CONJURED_PREFIX) ? $this->conjured : $this->normal);
    }
}
