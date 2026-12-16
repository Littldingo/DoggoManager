<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedingPlanControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Valid form data with the same meal for all seven days.
     */
    private function planData(int $dogId, array $food): array
    {
        $days = [];
        for ($day = 1; $day <= 7; $day++) {
            $days[$day] = [
                'flesh' => $food['flesh'],
                'flesh_q' => 200,
                'bones' => $food['bones'],
                'bones_q' => 50,
                'offal' => $food['offal'],
                'offal_q' => 30,
                'fat_q' => 10,
                'vegetables_q' => 40,
            ];
        }

        return ['dog_id' => $dogId, 'days' => $days];
    }

    // ---------------------------------------------------------------- load

    public function test_page_only_offers_dogs_without_feeding_plan(): void
    {
        $food = $this->createFoodTypes();
        $withPlan = $this->createDog(['name' => 'Bello']);
        $this->createDog(['name' => 'Luna']);
        $this->createFeedingDay($withPlan, 1, $food);

        $response = $this->get('/dogs/feedingPlan');

        $response->assertOk();
        $response->assertViewIs('feedingPlan');
        $response->assertViewHas('eligibleDogs', function ($dogs) {
            return $dogs->pluck('name')->all() === ['Luna'];
        });
    }

    public function test_page_lists_food_types(): void
    {
        $this->createFoodTypes();

        $this->get('/dogs/feedingPlan')
            ->assertOk()
            ->assertSee('Beef')
            ->assertSee('Chicken neck')
            ->assertSee('Liver');
    }

    // ---------------------------------------------------------------- store

    public function test_store_saves_seven_days_and_redirects_to_feed_page(): void
    {
        $dogId = $this->createDog();
        $food = $this->createFoodTypes();

        $response = $this->post('/feeding', $this->planData($dogId, $food));

        $response->assertRedirect('/feed/'.$dogId);
        $this->assertDatabaseCount('raw.feeding_day', 7);
        for ($day = 1; $day <= 7; $day++) {
            $this->assertDatabaseHas('raw.feeding_day', [
                'dog_id' => $dogId,
                'day' => $day,
                'flesh' => $food['flesh'],
                'flesh_q' => 200,
            ]);
        }
    }

    public function test_store_requires_exactly_seven_days(): void
    {
        $dogId = $this->createDog();
        $data = $this->planData($dogId, $this->createFoodTypes());
        unset($data['days'][7]);

        $this->post('/feeding', $data)->assertSessionHasErrors('days');
        $this->assertDatabaseCount('raw.feeding_day', 0);
    }

    public function test_store_rejects_unknown_dog(): void
    {
        $data = $this->planData(9999, $this->createFoodTypes());

        $this->post('/feeding', $data)->assertSessionHasErrors('dog_id');
        $this->assertDatabaseCount('raw.feeding_day', 0);
    }

    public function test_store_rejects_unknown_food_types(): void
    {
        $dogId = $this->createDog();
        $data = $this->planData($dogId, ['flesh' => 9999, 'bones' => 9999, 'offal' => 9999]);

        $this->post('/feeding', $data)->assertSessionHasErrors([
            'days.1.flesh',
            'days.1.bones',
            'days.1.offal',
        ]);
        $this->assertDatabaseCount('raw.feeding_day', 0);
    }

    public function test_store_rejects_negative_quantities(): void
    {
        $dogId = $this->createDog();
        $data = $this->planData($dogId, $this->createFoodTypes());
        $data['days'][3]['flesh_q'] = -5;

        $this->post('/feeding', $data)->assertSessionHasErrors('days.3.flesh_q');
        $this->assertDatabaseCount('raw.feeding_day', 0);
    }
}
