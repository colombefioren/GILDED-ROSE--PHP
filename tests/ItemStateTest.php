<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\ItemState;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ItemStateTest extends TestCase
{
    #[Test]
    public function aStateCannotBeModified(): void
    {
        $state = new ItemState(10, 20);

        $this->expectException(\Error::class);
        $this->expectExceptionMessage('Cannot modify readonly property');

        // @phpstan-ignore property.readOnlyAssignOutOfClass
        $state->quality = 0;
    }

    #[Test]
    public function everyChangeReturnsANewStateAndLeavesThePreviousOneAsItWas(): void
    {
        $today = new ItemState(10, 20);

        $tomorrow = $today->increaseQuality()->passOneDay();

        self::assertEquals(new ItemState(9, 21), $tomorrow);
        self::assertEquals(new ItemState(10, 20), $today);
    }
}
