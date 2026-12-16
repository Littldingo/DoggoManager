<?php

namespace Tests\Feature;

use App\Models\FeedingDay;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Tests for the calculations in the FeedingDay model.
 *
 * These tests use the database to verify the totals.
 */
class FeedingDayTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_totals_sums_quantity_per_food_type_times_four(): void
    {
        $dogId = $this->createDog();
        $food = $this->createFoodTypes();
        $chicken = DB::table('raw.flesh')->insertGetId(['name' => 'Chicken']);

        $this->createFeedingDay($dogId, 1, $food, ['flesh_q' => 200]);              // Beef
        $this->createFeedingDay($dogId, 2, $food, ['flesh_q' => 100]);              // Beef
        $this->createFeedingDay($dogId, 3, $food, ['flesh' => $chicken, 'flesh_q' => 150]);

        $result = (new FeedingDay)->orderTotals($dogId, 'flesh', 'flesh', 'flesh_q');

        $totals = $result->pluck('total', 'name')->map(fn ($s) => (int) $s)->all();
        $this->assertEquals(['Beef' => 1200, 'Chicken' => 600], $totals);
    }

    public function test_order_totals_ignores_other_dogs(): void
    {
        $food = $this->createFoodTypes();
        $bello = $this->createDog();
        $luna = $this->createDog(['name' => 'Luna']);
        $this->createFeedingDay($bello, 1, $food, ['bones_q' => 50]);
        $this->createFeedingDay($luna, 1, $food, ['bones_q' => 999]);

        $result = (new FeedingDay)->orderTotals($bello, 'bones', 'bones', 'bones_q');

        $this->assertCount(1, $result);
        $this->assertEquals(200, $result->first()->total);
    }

    public function test_order_totals_is_empty_without_feeding_plan(): void
    {
        $dogId = $this->createDog();

        $result = (new FeedingDay)->orderTotals($dogId, 'offal', 'offal', 'offal_q');

        $this->assertCount(0, $result);
    }

    public function test_four_week_total_sums_a_column_times_four(): void
    {
        $dogId = $this->createDog();
        $food = $this->createFoodTypes();
        $this->createFeedingDay($dogId, 1, $food, ['vegetables_q' => 40]);
        $this->createFeedingDay($dogId, 2, $food, ['vegetables_q' => 25]);

        $total = (new FeedingDay)->fourWeekTotal($dogId, 'vegetables_q');

        $this->assertEquals(260, $total);
    }

    public function test_four_week_total_is_null_without_feeding_plan(): void
    {
        $dogId = $this->createDog();

        $this->assertNull((new FeedingDay)->fourWeekTotal($dogId, 'fat_q'));
    }
}
