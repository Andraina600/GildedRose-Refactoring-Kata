<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const MAX_QUALITY = 50;

    private const MIN_QUALITY = 0;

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
            return; // legendary item: never sold, never changes
        }

        if ($item->name === self::AGED_BRIE) {
            $this->updateAgedBrie($item);
        } elseif ($item->name === self::BACKSTAGE_PASSES) {
            $this->updateBackstagePasses($item);
        } else {
            $this->updateNormalItem($item);
        }
    }

    private function updateAgedBrie(Item $item): void
    {
        $this->increaseQuality($item);
        $this->decreaseSellIn($item);
        if ($this->isExpired($item)) {
            $this->increaseQuality($item);
        }
    }

    private function updateBackstagePasses(Item $item): void
    {
        $this->increaseQuality($item);
        if ($item->sellIn <= 10) {
            $this->increaseQuality($item);
        }
        if ($item->sellIn <= 5) {
            $this->increaseQuality($item);
        }
        $this->decreaseSellIn($item);
        if ($this->isExpired($item)) {
            $item->quality = self::MIN_QUALITY;
        }
    }

    private function updateNormalItem(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseSellIn($item);
        if ($this->isExpired($item)) {
            $this->decreaseQuality($item);
        }
    }

    private function decreaseSellIn(Item $item): void
    {
        $item->sellIn = $item->sellIn - 1;
    }

    private function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = $item->quality - 1;
        }
    }
}
