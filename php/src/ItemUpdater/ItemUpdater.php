<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

/**
 * Updates one item at the end of a day, following the rules of its category.
 */
interface ItemUpdater
{
    public function update(Item $item): void;
}
