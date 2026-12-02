package com.gildedrose;

/** "Aged Brie" increases in quality the older it gets, twice as fast once expired. */
class AgedBrieUpdater extends ItemUpdater {

    @Override
    void update(Item item) {
        increaseQuality(item);
        decreaseSellIn(item);
        if (isExpired(item)) {
            increaseQuality(item);
        }
    }
}
