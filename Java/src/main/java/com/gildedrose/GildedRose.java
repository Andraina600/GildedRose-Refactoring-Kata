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
            new LegendaryItemUpdater().update(item);
        } else if (item.name.equals(AGED_BRIE)) {
            new AgedBrieUpdater().update(item);
        } else if (item.name.equals(BACKSTAGE_PASSES)) {
            new BackstagePassesUpdater().update(item);
        } else {
            new NormalItemUpdater().update(item);
        }
    }
}
