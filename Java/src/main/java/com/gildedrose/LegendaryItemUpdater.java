package com.gildedrose;

/** A legendary item ("Sulfuras") is never sold and never changes in quality. */
class LegendaryItemUpdater extends ItemUpdater {

    @Override
    void update(Item item) {
        // nothing changes
    }
}
