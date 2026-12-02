package com.gildedrose;

class GildedRose {
    private static final String AGED_BRIE = "Aged Brie";
    private static final String BACKSTAGE_PASSES = "Backstage passes to a TAFKAL80ETC concert";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";

    // Updaters hold no state, so one shared instance of each is enough.
    private static final ItemUpdater AGED_BRIE_UPDATER = new AgedBrieUpdater();
    private static final ItemUpdater BACKSTAGE_PASSES_UPDATER = new BackstagePassesUpdater();
    private static final ItemUpdater LEGENDARY_ITEM_UPDATER = new LegendaryItemUpdater();
    private static final ItemUpdater NORMAL_ITEM_UPDATER = new NormalItemUpdater();

    Item[] items;

    public GildedRose(Item[] items) {
        this.items = items;
    }

    public void updateQuality() {
        for (Item item : items) {
            updaterFor(item).update(item);
        }
    }

    private static ItemUpdater updaterFor(Item item) {
        switch (item.name) {
            case SULFURAS:
                return LEGENDARY_ITEM_UPDATER;
            case AGED_BRIE:
                return AGED_BRIE_UPDATER;
            case BACKSTAGE_PASSES:
                return BACKSTAGE_PASSES_UPDATER;
            default:
                return NORMAL_ITEM_UPDATER;
        }
    }
}
