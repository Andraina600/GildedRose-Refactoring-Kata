<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

/**
 * A "Conjured" item degrades twice as fast as a normal item.
 */
final class ConjuredItemUpdater extends AbstractItemUpdater
{
    public function update(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
        $this->decreaseSellIn($item);
        if ($this->isExpired($item)) {
            $this->decreaseQuality($item);
            $this->decreaseQuality($item);
        }
    }
}
