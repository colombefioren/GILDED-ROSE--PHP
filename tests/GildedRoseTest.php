<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Characterization tests: they record what updateQuality() does today, whether that behaviour is right or
 * wrong, so that a refactoring cannot change it unnoticed.
 *
 * Every provider row reads: sellIn, quality, then the sellIn and quality expected after one day.
 */
final class GildedRoseTest extends TestCase
{
    private const string NORMAL = '+5 Dexterity Vest';

    private const string BRIE = 'Aged Brie';

    private const string PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const string SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const string CONJURED = 'Conjured Mana Cake';

    /**
     * @return iterable<string, array{int, int, int, int}>
     */
    public static function normalItemDays(): iterable
    {
        yield 'before the sell date it loses 1' => [10, 20, 9, 19];
        yield 'on the last day before the sell date it still loses 1' => [1, 20, 0, 19];
        yield 'once the sell date has passed it loses 2' => [0, 20, -1, 18];
        yield 'long after the sell date it still loses 2' => [-5, 20, -6, 18];
        yield 'it never goes below 0' => [10, 0, 9, 0];
        yield 'with 1 left after the sell date it stops at 0' => [0, 1, -1, 0];
        yield 'with nothing left after the sell date it stays at 0' => [0, 0, -1, 0];
        yield 'the last point is lost' => [10, 1, 9, 0];
        yield 'it loses exactly the 2 left' => [0, 2, -1, 0];
    }

    /**
     * @return iterable<string, array{int, int, int, int}>
     */
    public static function agedBrieDays(): iterable
    {
        yield 'it gains 1' => [2, 0, 1, 1];
        yield 'on the last day before the sell date it gains 1' => [1, 0, 0, 1];
        yield 'once the sell date has passed it gains 2' => [0, 0, -1, 2];
        yield 'a gain of 2 reaches 50 exactly' => [0, 48, -1, 50];
        yield 'long after the sell date it still gains 2' => [-5, 10, -6, 12];
        yield 'it reaches 50' => [5, 49, 4, 50];
        yield 'it never goes above 50' => [5, 50, 4, 50];
        yield 'after the sell date it stops at 50' => [0, 49, -1, 50];
        yield 'after the sell date it stays at 50' => [0, 50, -1, 50];
    }

    /**
     * @return iterable<string, array{int, int, int, int}>
     */
    public static function backstagePassDays(): iterable
    {
        yield 'far from the concert it gains 1' => [15, 20, 14, 21];
        yield '11 days before it still gains 1' => [11, 20, 10, 21];
        yield '10 days before it gains 2' => [10, 20, 9, 22];
        yield '6 days before it still gains 2' => [6, 20, 5, 22];
        yield '5 days before it gains 3' => [5, 20, 4, 23];
        yield 'on the last day it gains 3' => [1, 20, 0, 23];
        yield 'once the concert is over it is worth nothing' => [0, 20, -1, 0];
        yield 'long after the concert it is still worth nothing' => [-1, 20, -2, 0];
        yield 'far from the concert it never goes above 50' => [15, 50, 14, 50];
        yield 'a gain of 2 is cut at 50' => [10, 49, 9, 50];
        yield 'a gain of 2 reaches 50 exactly' => [10, 48, 9, 50];
        yield 'a gain of 3 is cut at 50' => [5, 49, 4, 50];
        yield 'a gain of 3 is cut at 50 from 48' => [5, 48, 4, 50];
        yield 'a gain of 3 reaches 50 exactly' => [5, 47, 4, 50];
    }

    /**
     * @return iterable<string, array{int, int, int, int}>
     */
    public static function conjuredItemDays(): iterable
    {
        yield 'before the sell date it loses 2' => [3, 6, 2, 4];
        yield 'on the last day before the sell date it still loses 2' => [1, 6, 0, 4];
        yield 'once the sell date has passed it loses 4' => [0, 6, -1, 2];
        yield 'it never goes below 0' => [10, 1, 9, 0];
        yield 'with nothing left it stays at 0' => [10, 0, 9, 0];
        yield 'with 3 left after the sell date it stops at 0' => [0, 3, -1, 0];
        yield 'it loses exactly the 4 left' => [0, 4, -1, 0];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function namesStartingWithConjured(): iterable
    {
        yield 'only the prefix' => ['Conjured'];
        yield 'before another special name' => ['Conjured Aged Brie'];
        yield 'before the legendary name' => ['Conjured Sulfuras, Hand of Ragnaros'];
    }

    /**
     * @return iterable<string, array{int, int, int, int}>
     */
    public static function sulfurasDays(): iterable
    {
        yield 'nothing changes' => [10, 80, 10, 80];
        yield 'nothing changes on the sell date' => [0, 80, 0, 80];
        yield 'nothing changes with a negative sellIn' => [-1, 80, -1, 80];
        yield 'the quality is not forced to 80' => [5, 10, 5, 10];
        yield 'a quality of 0 stays 0' => [-1, 0, -1, 0];
    }

    /**
     * @return iterable<string, array{string, int, int, int, int}>
     */
    public static function qualitiesOutsideTheRange(): iterable
    {
        yield 'normal, already below 0: nothing left to lose' => [self::NORMAL, 10, -1, 9, -1];
        yield 'normal, 51 loses 1' => [self::NORMAL, 10, 51, 9, 50];
        yield 'normal, 60 loses 1' => [self::NORMAL, 10, 60, 9, 59];
        yield 'normal, 60 after the sell date loses 2' => [self::NORMAL, 0, 60, -1, 58];
        yield 'brie, below 0 still gains 1' => [self::BRIE, 10, -10, 9, -9];
        yield 'brie, below 0 after the sell date gains 2' => [self::BRIE, 0, -1, -1, 1];
        yield 'brie, above 50 stays as it is' => [self::BRIE, 10, 60, 9, 60];
        yield 'passes, below 0 gain 2' => [self::PASSES, 10, -10, 9, -8];
        yield 'passes, above 50 stay as they are' => [self::PASSES, 10, 60, 9, 60];
        yield 'passes, above 50 after the concert are worth nothing' => [self::PASSES, 0, 60, -1, 0];
        yield 'sulfuras, 60 stays 60' => [self::SULFURAS, 10, 60, 10, 60];
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function entriesThatAreNotItems(): iterable
    {
        yield 'null' => [null];
        yield 'a string' => ['Aged Brie'];
        yield 'an array' => [['Aged Brie', 10, 20]];
        yield 'an object that is not an Item' => [new \stdClass()];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function namesThatOnlyLookSpecial(): iterable
    {
        yield 'different case' => ['aged brie'];
        yield 'shortened' => ['Sulfuras'];
        yield 'other concert' => ['Backstage passes to another concert'];
        yield 'the word Conjured is only a prefix' => ['Mana Cake Conjured'];
        yield 'Conjured needs its capital letter' => ['conjured Mana Cake'];
        yield 'an empty name' => [''];
    }

    #[Test]
    #[DataProvider('normalItemDays')]
    public function aNormalItemLosesQuality(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertOneDay(self::NORMAL, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    #[Test]
    #[DataProvider('agedBrieDays')]
    public function agedBrieGainsQuality(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertOneDay(self::BRIE, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    #[Test]
    #[DataProvider('backstagePassDays')]
    public function backstagePassesGainQualityUntilTheConcert(
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality,
    ): void {
        $this->assertOneDay(self::PASSES, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    #[Test]
    #[DataProvider('sulfurasDays')]
    public function sulfurasNeverChanges(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertOneDay(self::SULFURAS, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    #[Test]
    #[DataProvider('conjuredItemDays')]
    public function aConjuredItemLosesQualityTwiceAsFast(
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality,
    ): void {
        $this->assertOneDay(self::CONJURED, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    #[Test]
    #[DataProvider('namesStartingWithConjured')]
    public function anyNameStartingWithConjuredIsAConjuredItem(string $name): void
    {
        $this->assertOneDay($name, 5, 10, 4, 8);
    }

    #[Test]
    #[DataProvider('namesThatOnlyLookSpecial')]
    public function aNameThatOnlyLooksSpecialIsANormalItem(string $almostSpecialName): void
    {
        $this->assertOneDay($almostSpecialName, 2, 10, 1, 9);
    }

    /**
     * The rules never check the quality they start from: a value outside 0 to 50 is simply processed.
     */
    #[Test]
    #[DataProvider('qualitiesOutsideTheRange')]
    public function aQualityOutsideTheRangeIsProcessedByTheSameRules(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality,
    ): void {
        $this->assertOneDay($name, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    #[Test]
    public function everyItemIsUpdatedByItsOwnRule(): void
    {
        $items = [
            new Item(self::NORMAL, 10, 20),
            new Item(self::BRIE, 10, 20),
            new Item(self::SULFURAS, 10, 80),
            new Item(self::PASSES, 10, 20),
        ];

        (new GildedRose($items))->updateQuality();

        self::assertEquals([
            new Item(self::NORMAL, 9, 19),
            new Item(self::BRIE, 9, 21),
            new Item(self::SULFURAS, 10, 80),
            new Item(self::PASSES, 9, 22),
        ], $items);
    }

    #[Test]
    public function itemsAreModifiedInPlace(): void
    {
        $item = new Item(self::NORMAL, 10, 20);

        (new GildedRose([$item]))->updateQuality();

        self::assertSame(19, $item->quality);
        self::assertSame(9, $item->sellIn);
    }

    #[Test]
    public function itemsAreUpdatedWhateverTheKeysOfTheArray(): void
    {
        $first = new Item(self::NORMAL, 10, 20);
        $second = new Item(self::BRIE, 10, 20);

        (new GildedRose([
            'b' => $first,
            7 => $second,
        ]))->updateQuality();

        self::assertSame(19, $first->quality);
        self::assertSame(21, $second->quality);
    }

    #[Test]
    #[DataProvider('entriesThatAreNotItems')]
    public function anEntryThatIsNotAnItemIsRejectedAndTheInventoryIsLeftUntouched(mixed $notAnItem): void
    {
        $valid = new Item(self::NORMAL, 10, 20);
        // @phpstan-ignore argument.type
        $gildedRose = new GildedRose([$valid, $notAnItem]);

        try {
            $gildedRose->updateQuality();
            self::fail('An entry that is not an Item should be rejected');
        } catch (\InvalidArgumentException $error) {
            self::assertSame('each inventory entry must be an Item', $error->getMessage());
        }

        self::assertEquals(new Item(self::NORMAL, 10, 20), $valid);
    }

    #[Test]
    public function anInventoryThatIsNotAnArrayIsRejectedAtConstruction(): void
    {
        $this->expectException(\TypeError::class);

        $gildedRose = new GildedRose(null); // @phpstan-ignore argument.type

        self::fail('An inventory that is not an array should not be accepted: ' . $gildedRose::class);
    }

    #[Test]
    public function anEmptyInventoryIsAccepted(): void
    {
        $this->expectNotToPerformAssertions();

        (new GildedRose([]))->updateQuality();
    }

    #[Test]
    public function anItemNeedsAName(): void
    {
        $this->expectException(\TypeError::class);

        $item = new Item(null, 10, 20); // @phpstan-ignore argument.type

        self::fail('An item without a name should not exist: ' . $item);
    }

    private function assertOneDay(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality,
    ): void {
        $item = new Item($name, $sellIn, $quality);

        (new GildedRose([$item]))->updateQuality();

        self::assertEquals(new Item($name, $expectedSellIn, $expectedQuality), $item);
    }
}
