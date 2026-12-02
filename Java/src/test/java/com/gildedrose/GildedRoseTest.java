package com.gildedrose;

import org.junit.jupiter.api.Nested;
import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.assertEquals;

class GildedRoseTest {

    private static final String AGED_BRIE = "Aged Brie";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";
    private static final String BACKSTAGE_PASSES = "Backstage passes to a TAFKAL80ETC concert";
    private static final String CONJURED_MANA_CAKE = "Conjured Mana Cake";

    /** Runs one day of updates on a single item and returns it. */
    private static Item updateOneDay(String name, int sellIn, int quality) {
        Item item = new Item(name, sellIn, quality);
        GildedRose app = new GildedRose(new Item[] { item });
        app.updateQuality();
        return item;
    }

    private static void assertItem(Item item, int expectedSellIn, int expectedQuality) {
        assertEquals(expectedSellIn, item.sellIn, "sellIn");
        assertEquals(expectedQuality, item.quality, "quality");
    }

    @Nested
    class NormalItem {

        @Test
        void decreasesSellInAndQualityByOne() {
            assertItem(updateOneDay("Elixir", 10, 20), 9, 19);
        }

        @Test
        void degradesTwiceAsFastOnceSellByDateHasPassed() {
            assertItem(updateOneDay("Elixir", 0, 20), -1, 18);
        }

        @Test
        void degradesTwiceAsFastWhenAlreadyExpired() {
            assertItem(updateOneDay("Elixir", -5, 20), -6, 18);
        }

        @Test
        void qualityIsNeverNegative() {
            assertItem(updateOneDay("Elixir", 5, 0), 4, 0);
        }

        @Test
        void qualityIsNeverNegativeWhenExpired() {
            assertItem(updateOneDay("Elixir", 0, 1), -1, 0);
        }
    }

    @Nested
    class AgedBrie {

        @Test
        void increasesInQualityWithAge() {
            assertItem(updateOneDay(AGED_BRIE, 5, 10), 4, 11);
        }

        @Test
        void increasesTwiceAsFastOnceSellByDateHasPassed() {
            assertItem(updateOneDay(AGED_BRIE, 0, 10), -1, 12);
        }

        @Test
        void qualityIsNeverMoreThanFifty() {
            assertItem(updateOneDay(AGED_BRIE, 5, 50), 4, 50);
        }

        @Test
        void qualityIsCappedAtFiftyWhenExpired() {
            assertItem(updateOneDay(AGED_BRIE, 0, 49), -1, 50);
        }
    }

    @Nested
    class Sulfuras {

        @Test
        void neverChangesSellInOrQuality() {
            assertItem(updateOneDay(SULFURAS, 5, 80), 5, 80);
        }

        @Test
        void neverChangesEvenWhenExpired() {
            assertItem(updateOneDay(SULFURAS, -1, 80), -1, 80);
        }
    }

    @Nested
    class BackstagePasses {

        @Test
        void increasesByOneWhenMoreThanTenDaysLeft() {
            assertItem(updateOneDay(BACKSTAGE_PASSES, 11, 20), 10, 21);
        }

        @Test
        void increasesByTwoWhenTenDaysLeft() {
            assertItem(updateOneDay(BACKSTAGE_PASSES, 10, 20), 9, 22);
        }

        @Test
        void increasesByTwoWhenSixDaysLeft() {
            assertItem(updateOneDay(BACKSTAGE_PASSES, 6, 20), 5, 22);
        }

        @Test
        void increasesByThreeWhenFiveDaysLeft() {
            assertItem(updateOneDay(BACKSTAGE_PASSES, 5, 20), 4, 23);
        }

        @Test
        void increasesByThreeOnTheLastDay() {
            assertItem(updateOneDay(BACKSTAGE_PASSES, 1, 20), 0, 23);
        }

        @Test
        void qualityDropsToZeroAfterTheConcert() {
            assertItem(updateOneDay(BACKSTAGE_PASSES, 0, 20), -1, 0);
        }

        @Test
        void qualityIsNeverMoreThanFifty() {
            assertItem(updateOneDay(BACKSTAGE_PASSES, 5, 49), 4, 50);
        }

        @Test
        void qualityIsCappedAtFiftyWithDoubleIncrease() {
            assertItem(updateOneDay(BACKSTAGE_PASSES, 10, 49), 9, 50);
        }
    }

    @Nested
    class ConjuredItem {

        @Test
        void degradesTwiceAsFastAsNormalItems() {
            assertItem(updateOneDay(CONJURED_MANA_CAKE, 3, 6), 2, 4);
        }

        @Test
        void degradesFourTimesAsFastOnceSellByDateHasPassed() {
            assertItem(updateOneDay(CONJURED_MANA_CAKE, 0, 6), -1, 2);
        }

        @Test
        void qualityIsNeverNegative() {
            assertItem(updateOneDay(CONJURED_MANA_CAKE, 5, 1), 4, 0);
        }

        @Test
        void qualityIsNeverNegativeWhenExpired() {
            assertItem(updateOneDay(CONJURED_MANA_CAKE, 0, 3), -1, 0);
        }

        @Test
        void appliesToAnyItemWhoseNameStartsWithConjured() {
            assertItem(updateOneDay("Conjured Elixir", 3, 6), 2, 4);
        }
    }

    @Test
    void updatesEveryItemInTheInventory() {
        Item elixir = new Item("Elixir", 10, 20);
        Item brie = new Item(AGED_BRIE, 5, 10);
        GildedRose app = new GildedRose(new Item[] { elixir, brie });

        app.updateQuality();

        assertItem(elixir, 9, 19);
        assertItem(brie, 4, 11);
    }
}
