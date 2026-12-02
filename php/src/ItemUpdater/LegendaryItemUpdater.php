<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

/**
 * A legendary item ("Sulfuras") is never sold and never changes in quality.
 */
final class LegendaryItemUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        // nothing changes
    }
}
