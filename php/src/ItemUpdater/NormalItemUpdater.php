<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

/**
 * A normal item loses 1 quality per day, twice as fast once expired.
 */
final class NormalItemUpdater extends AbstractItemUpdater
{
    public function update(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseSellIn($item);
        if ($this->isExpired($item)) {
            $this->decreaseQuality($item);
        }
    }
}
