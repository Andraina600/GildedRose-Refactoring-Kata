<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\ItemUpdater\AgedBrieUpdater;
use GildedRose\ItemUpdater\BackstagePassesUpdater;
use GildedRose\ItemUpdater\ConjuredItemUpdater;
use GildedRose\ItemUpdater\ItemUpdater;
use GildedRose\ItemUpdater\LegendaryItemUpdater;
use GildedRose\ItemUpdater\NormalItemUpdater;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const CONJURED_PREFIX = 'Conjured';

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updaterFor($item)->update($item);
        }
    }

    private function updaterFor(Item $item): ItemUpdater
    {
        // Conjured items are a family ("Conjured Mana Cake", ...), so match on the prefix.
        if (str_starts_with($item->name, self::CONJURED_PREFIX)) {
            return new ConjuredItemUpdater();
        }

        return match ($item->name) {
            self::SULFURAS => new LegendaryItemUpdater(),
            self::AGED_BRIE => new AgedBrieUpdater(),
            self::BACKSTAGE_PASSES => new BackstagePassesUpdater(),
            default => new NormalItemUpdater(),
        };
    }
}
