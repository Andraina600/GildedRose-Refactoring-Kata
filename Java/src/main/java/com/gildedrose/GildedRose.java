package com.gildedrose;

class GildedRose {
    private static final String AGED_BRIE = "Aged Brie";
    private static final String BACKSTAGE_PASSES = "Backstage passes to a TAFKAL80ETC concert";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";

    Item[] items;

    public GildedRose(Item[] items) {
        this.items = items;
    }

    public void updateQuality() {
        for (Item item : items) {
            updateItem(item);
        }
    }

    private static void updateItem(Item item) {
        if (item.name.equals(SULFURAS)) {
            return; // legendary item: never sold, never changes
        }

        if (item.name.equals(AGED_BRIE)) {
            updateAgedBrie(item);
        } else if (item.name.equals(BACKSTAGE_PASSES)) {
            updateBackstagePasses(item);
        } else {
            updateNormalItem(item);
        }
    }

    private static void updateAgedBrie(Item item) {
        ItemUpdater.increaseQuality(item);
        ItemUpdater.decreaseSellIn(item);
        if (ItemUpdater.isExpired(item)) {
            ItemUpdater.increaseQuality(item);
        }
    }

    private static void updateBackstagePasses(Item item) {
        ItemUpdater.increaseQuality(item);
        if (item.sellIn <= 10) {
            ItemUpdater.increaseQuality(item);
        }
        if (item.sellIn <= 5) {
            ItemUpdater.increaseQuality(item);
        }
        ItemUpdater.decreaseSellIn(item);
        if (ItemUpdater.isExpired(item)) {
            item.quality = ItemUpdater.MIN_QUALITY;
        }
    }

    private static void updateNormalItem(Item item) {
        ItemUpdater.decreaseQuality(item);
        ItemUpdater.decreaseSellIn(item);
        if (ItemUpdater.isExpired(item)) {
            ItemUpdater.decreaseQuality(item);
        }
    }
}
