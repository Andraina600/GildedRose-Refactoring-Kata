<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

/**
 * Holds the rules shared by every item category.
 */
abstract class AbstractItemUpdater implements ItemUpdater
{
    protected const MAX_QUALITY = 50;

    protected const MIN_QUALITY = 0;

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
    }

    protected function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = $item->quality - 1;
        }
    }

    protected function decreaseSellIn(Item $item): void
    {
        $item->sellIn = $item->sellIn - 1;
    }

    protected function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}
