package com.gildedrose;

/** A "Conjured" item degrades twice as fast as a normal item. */
class ConjuredItemUpdater extends ItemUpdater {

    @Override
    void update(Item item) {
        decreaseQuality(item);
        decreaseQuality(item);
        decreaseSellIn(item);
        if (isExpired(item)) {
            decreaseQuality(item);
            decreaseQuality(item);
        }
    }
}
