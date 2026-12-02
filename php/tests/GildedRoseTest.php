<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const AGED_BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED_MANA_CAKE = 'Conjured Mana Cake';

    /**
     * @dataProvider normalItemProvider
     */
    public function testNormalItem(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertItemAfterOneDay('Elixir', $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    /**
     * @return array<string, array{int, int, int, int}> [sellIn, quality, expectedSellIn, expectedQuality]
     */
    public static function normalItemProvider(): array
    {
        return [
            'decreases sellIn and quality by one' => [10, 20, 9, 19],
            'degrades twice as fast once the sell by date has passed' => [0, 20, -1, 18],
            'degrades twice as fast when already expired' => [-5, 20, -6, 18],
            'quality is never negative' => [5, 0, 4, 0],
            'quality is never negative when expired' => [0, 1, -1, 0],
        ];
    }

    /**
     * @dataProvider agedBrieProvider
     */
    public function testAgedBrie(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertItemAfterOneDay(self::AGED_BRIE, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    /**
     * @return array<string, array{int, int, int, int}> [sellIn, quality, expectedSellIn, expectedQuality]
     */
    public static function agedBrieProvider(): array
    {
        return [
            'increases in quality with age' => [5, 10, 4, 11],
            'increases twice as fast once the sell by date has passed' => [0, 10, -1, 12],
            'quality is never more than 50' => [5, 50, 4, 50],
            'quality is capped at 50 when expired' => [0, 49, -1, 50],
        ];
    }

    /**
     * @dataProvider sulfurasProvider
     */
    public function testSulfuras(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertItemAfterOneDay(self::SULFURAS, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    /**
     * @return array<string, array{int, int, int, int}> [sellIn, quality, expectedSellIn, expectedQuality]
     */
    public static function sulfurasProvider(): array
    {
        return [
            'never changes sellIn or quality' => [5, 80, 5, 80],
            'never changes even when expired' => [-1, 80, -1, 80],
        ];
    }

    /**
     * @dataProvider backstagePassesProvider
     */
    public function testBackstagePasses(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertItemAfterOneDay(self::BACKSTAGE_PASSES, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    /**
     * @return array<string, array{int, int, int, int}> [sellIn, quality, expectedSellIn, expectedQuality]
     */
    public static function backstagePassesProvider(): array
    {
        return [
            'increases by 1 when more than 10 days are left' => [11, 20, 10, 21],
            'increases by 2 when 10 days are left' => [10, 20, 9, 22],
            'increases by 2 when 6 days are left' => [6, 20, 5, 22],
            'increases by 3 when 5 days are left' => [5, 20, 4, 23],
            'increases by 3 on the last day' => [1, 20, 0, 23],
            'drops to 0 after the concert' => [0, 20, -1, 0],
            'quality is never more than 50' => [5, 49, 4, 50],
            'quality is capped at 50 with a double increase' => [10, 49, 9, 50],
        ];
    }

    /**
     * @dataProvider conjuredItemProvider
     */
    public function testConjuredItem(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $this->assertItemAfterOneDay($name, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    /**
     * @return array<string, array{string, int, int, int, int}> [name, sellIn, quality, expectedSellIn, expectedQuality]
     */
    public static function conjuredItemProvider(): array
    {
        return [
            'degrades twice as fast as normal items' => [self::CONJURED_MANA_CAKE, 3, 6, 2, 4],
            'degrades four times as fast once the sell by date has passed' => [self::CONJURED_MANA_CAKE, 0, 6, -1, 2],
            'quality is never negative' => [self::CONJURED_MANA_CAKE, 5, 1, 4, 0],
            'quality is never negative when expired' => [self::CONJURED_MANA_CAKE, 0, 3, -1, 0],
            'applies to any item whose name starts with "Conjured"' => ['Conjured Elixir', 3, 6, 2, 4],
        ];
    }

    public function testUpdatesEveryItemInTheInventory(): void
    {
        $elixir = new Item('Elixir', 10, 20);
        $brie = new Item(self::AGED_BRIE, 5, 10);

        (new GildedRose([$elixir, $brie]))->updateQuality();

        $this->assertItem($elixir, 9, 19);
        $this->assertItem($brie, 4, 11);
    }

    private function assertItemAfterOneDay(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $item = new Item($name, $sellIn, $quality);

        (new GildedRose([$item]))->updateQuality();

        $this->assertItem($item, $expectedSellIn, $expectedQuality);
    }

    private function assertItem(Item $item, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertSame($expectedSellIn, $item->sellIn, 'sellIn');
        $this->assertSame($expectedQuality, $item->quality, 'quality');
    }
}
