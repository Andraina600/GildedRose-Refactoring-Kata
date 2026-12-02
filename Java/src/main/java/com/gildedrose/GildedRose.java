package com.gildedrose;

class GildedRose {
    private static final String AGED_BRIE = "Aged Brie";
    private static final String BACKSTAGE_PASSES = "Backstage passes to a TAFKAL80ETC concert";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";
    private static final String CONJURED_PREFIX = "Conjured";

    // Updaters hold no state, so one shared instance of each is enough.
    private static final ItemUpdater AGED_BRIE_UPDATER = new AgedBrieUpdater();
    private static final ItemUpdater BACKSTAGE_PASSES_UPDATER = new BackstagePassesUpdater();
    private static final ItemUpdater LEGENDARY_ITEM_UPDATER = new LegendaryItemUpdater();
    private static final ItemUpdater NORMAL_ITEM_UPDATER = new NormalItemUpdater();
    private static final ItemUpdater CONJURED_ITEM_UPDATER = new ConjuredItemUpdater();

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
        // Conjured items are a family ("Conjured Mana Cake", ...), so match on the prefix.
        if (item.name.startsWith(CONJURED_PREFIX)) {
            return CONJURED_ITEM_UPDATER;
        }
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
