<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

/**
 * "Aged Brie" increases in quality the older it gets, twice as fast once expired.
 */
final class AgedBrieUpdater extends AbstractItemUpdater
{
    public function update(Item $item): void
    {
        $this->increaseQuality($item);
        $this->decreaseSellIn($item);
        if ($this->isExpired($item)) {
            $this->increaseQuality($item);
        }
    }
}
