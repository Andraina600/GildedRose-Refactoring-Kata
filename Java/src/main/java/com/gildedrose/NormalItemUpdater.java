package com.gildedrose;

/** A normal item loses 1 quality per day, twice as fast once expired. */
class NormalItemUpdater extends ItemUpdater {

    @Override
    void update(Item item) {
        decreaseQuality(item);
        decreaseSellIn(item);
        if (isExpired(item)) {
            decreaseQuality(item);
        }
    }
}
