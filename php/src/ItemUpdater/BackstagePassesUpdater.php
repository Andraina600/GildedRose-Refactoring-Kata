<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

/**
 * "Backstage passes" increase in quality as the concert approaches
 * (+2 at 10 days or less, +3 at 5 days or less) and drop to 0 after it.
 */
final class BackstagePassesUpdater extends AbstractItemUpdater
{
    private const DOUBLE_INCREASE_DAYS = 10;

    private const TRIPLE_INCREASE_DAYS = 5;

    public function update(Item $item): void
    {
        $this->increaseQuality($item);
        if ($item->sellIn <= self::DOUBLE_INCREASE_DAYS) {
            $this->increaseQuality($item);
        }
        if ($item->sellIn <= self::TRIPLE_INCREASE_DAYS) {
            $this->increaseQuality($item);
        }
        $this->decreaseSellIn($item);
        if ($this->isExpired($item)) {
            $item->quality = self::MIN_QUALITY;
        }
    }
}
