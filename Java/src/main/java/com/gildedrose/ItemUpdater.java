package com.gildedrose;

/**
 * Updates one item at the end of a day.
 * Subclasses implement the rules of one item category;
 * this base class holds the rules shared by every category.
 */
abstract class ItemUpdater {
    static final int MAX_QUALITY = 50;
    static final int MIN_QUALITY = 0;

    abstract void update(Item item);

    static void increaseQuality(Item item) {
        if (item.quality < MAX_QUALITY) {
            item.quality = item.quality + 1;
        }
    }

    static void decreaseQuality(Item item) {
        if (item.quality > MIN_QUALITY) {
            item.quality = item.quality - 1;
        }
    }

    static void decreaseSellIn(Item item) {
        item.sellIn = item.sellIn - 1;
    }

    static boolean isExpired(Item item) {
        return item.sellIn < 0;
    }
}
