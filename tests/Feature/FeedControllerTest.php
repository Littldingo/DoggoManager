<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // Reset the test clock so other tests see the actual date.
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_feed_page_shows_the_plan_ordered_by_weekday(): void
    {
        $dogId = $this->createDog(['name' => 'Bello']);
        $food = $this->createFoodTypes();
        // Insert the days out of order.
        $this->createFeedingDay($dogId, 3, $food);
        $this->createFeedingDay($dogId, 1, $food);
        $this->createFeedingDay($dogId, 2, $food);

        $response = $this->get('/feed/'.$dogId);

        $response->assertOk();
        $response->assertViewIs('feed');
        $response->assertSee('Feeding plan for Bello');
        $response->assertSeeInOrder(['Monday', 'Tuesday', 'Wednesday']);
        $response->assertViewHas('feedingDays', fn ($feedingDays) => $feedingDays->pluck('day_name')->all() === ['Monday', 'Tuesday', 'Wednesday']);
    }

    public function test_feed_page_only_shows_the_requested_dog(): void
    {
        $food = $this->createFoodTypes();
        $bello = $this->createDog(['name' => 'Bello']);
        $luna = $this->createDog(['name' => 'Luna']);
        $this->createFeedingDay($bello, 1, $food);
        $this->createFeedingDay($luna, 2, $food);

        $this->get('/feed/'.$bello)
            ->assertViewHas('feedingDays', fn ($feedingDays) => $feedingDays->pluck('dog_name')->unique()->all() === ['Bello']);
    }

    public function test_feed_page_redirects_when_dog_has_no_feeding_plan(): void
    {
        $dogId = $this->createDog();

        $this->get('/feed/'.$dogId)->assertRedirect('/dogs/feedingPlan');
    }

    public function test_feed_page_returns_404_for_unknown_dog(): void
    {
        $this->get('/feed/9999')->assertNotFound();
    }

    public function test_feed_page_passes_four_week_totals(): void
    {
        $dogId = $this->createDog();
        $food = $this->createFoodTypes();
        $this->createFeedingDay($dogId, 1, $food, ['vegetables_q' => 40, 'fat_q' => 10]);
        $this->createFeedingDay($dogId, 2, $food, ['vegetables_q' => 60, 'fat_q' => 5]);

        $response = $this->get('/feed/'.$dogId);

        // (40 + 60) × 4 weeks = 400 and (10 + 5) × 4 = 60
        $response->assertViewHas('vegetables', 400);
        $response->assertViewHas('fat', 60);
    }

    /**
     * The cycle starts on 31 October 2026 and repeats every 28 days.
     */
    public function test_cycle_day_is_calculated_from_start_date(): void
    {
        $dogId = $this->createDog();
        $this->createFeedingDay($dogId, 1, $this->createFoodTypes());

        $cases = [
            '2026-10-31' => 1,   // Start day
            '2026-11-03' => 4,   // 3 days later
            '2026-11-27' => 28,  // Last day of the first cycle
            '2026-11-28' => 1,   // neuer Zyklus beginnt
            '2026-10-30' => 28,  // One day before the start, on the last day of the previous cycle
            '2026-10-03' => 1,   // 28 days before the start
        ];

        foreach ($cases as $date => $expected) {
            Carbon::setTestNow($date);

            $this->get('/feed/'.$dogId)->assertViewHas('cycleDay', $expected);
        }
    }
}
