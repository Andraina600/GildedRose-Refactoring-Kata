<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\ItemUpdater\AgedBrieUpdater;
use GildedRose\ItemUpdater\BackstagePassesUpdater;
use GildedRose\ItemUpdater\LegendaryItemUpdater;
use GildedRose\ItemUpdater\NormalItemUpdater;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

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
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($item->name === self::SULFURAS) {
            (new LegendaryItemUpdater())->update($item);
        } elseif ($item->name === self::AGED_BRIE) {
            (new AgedBrieUpdater())->update($item);
        } elseif ($item->name === self::BACKSTAGE_PASSES) {
            (new BackstagePassesUpdater())->update($item);
        } else {
            (new NormalItemUpdater())->update($item);
        }
    }
}
