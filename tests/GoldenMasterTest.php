<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Golden master: every combination of name, sellIn and quality is run for a few days and compared with a
 * reference file. The reference is never regenerated from the current code.
 *
 * - `resources/golden-master.txt` was produced once by the original kata code (commit 77f1b75), before any
 *   refactoring.
 * - `resources/golden-master-conjured.txt` covers the Conjured items, which the original code did not have. It was
 *   produced by the first Conjured implementation (commit 2c5ed76), before the rules were merged.
 */
final class GoldenMasterTest extends TestCase
{
    private const array ORIGINAL_NAMES = [
        '+5 Dexterity Vest',
        'Aged Brie',
        'Sulfuras, Hand of Ragnaros',
        'Backstage passes to a TAFKAL80ETC concert',
    ];

    private const string SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const string CONJURED = 'Conjured Mana Cake';

    private const int LEGENDARY_QUALITY = 80;

    private const int DAYS = 3;

    #[Test]
    public function behaviourMatchesTheOriginalCode(): void
    {
        self::assertSame(self::readReference('golden-master.txt'), self::simulateOriginalItems());
    }

    #[Test]
    public function conjuredBehaviourMatchesTheFirstImplementation(): void
    {
        self::assertSame(
            self::readReference('golden-master-conjured.txt'),
            self::simulateEveryAllowedQuality(self::CONJURED),
        );
    }

    private static function readReference(string $file): string
    {
        $reference = file_get_contents(__DIR__ . '/resources/' . $file);
        self::assertIsString($reference, $file . ' cannot be read');

        return $reference;
    }

    private static function simulateOriginalItems(): string
    {
        $lines = '';
        foreach (self::ORIGINAL_NAMES as $name) {
            $lines .= self::simulateEveryAllowedQuality($name);
        }
        for ($sellIn = -2; $sellIn <= 15; ++$sellIn) {
            $lines .= self::simulateOne(new Item(self::SULFURAS, $sellIn, self::LEGENDARY_QUALITY));
        }

        return $lines;
    }

    private static function simulateEveryAllowedQuality(string $name): string
    {
        $lines = '';
        for ($sellIn = -2; $sellIn <= 15; ++$sellIn) {
            for ($quality = 0; $quality <= 50; ++$quality) {
                $lines .= self::simulateOne(new Item($name, $sellIn, $quality));
            }
        }

        return $lines;
    }

    private static function simulateOne(Item $item): string
    {
        $gildedRose = new GildedRose([$item]);
        $line = (string) $item;
        for ($day = 1; $day <= self::DAYS; ++$day) {
            $gildedRose->updateQuality();
            $line .= " -> {$item->sellIn},{$item->quality}";
        }

        return $line . "\n";
    }
}
