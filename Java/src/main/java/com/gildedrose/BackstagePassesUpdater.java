package com.gildedrose;

/**
 * "Backstage passes" increase in quality as the concert approaches
 * (+2 at 10 days or less, +3 at 5 days or less) and drop to 0 after it.
 */
class BackstagePassesUpdater extends ItemUpdater {
    private static final int DOUBLE_INCREASE_DAYS = 10;
    private static final int TRIPLE_INCREASE_DAYS = 5;

    @Override
    void update(Item item) {
        increaseQuality(item);
        if (item.sellIn <= DOUBLE_INCREASE_DAYS) {
            increaseQuality(item);
        }
        if (item.sellIn <= TRIPLE_INCREASE_DAYS) {
            increaseQuality(item);
        }
        decreaseSellIn(item);
        if (isExpired(item)) {
            item.quality = MIN_QUALITY;
        }
    }
}
