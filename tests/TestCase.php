<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Render views without a running Vite server or a frontend build.
        $this->withoutVite();
    }

    /**
     * Create a dog and return its ID.
     */
    protected function createDog(array $overrides = []): int
    {
        return DB::table('raw.dogs')->insertGetId(array_merge([
            'name' => 'Bello',
            'birth_date' => '2020-05-01',
            'weight_kg' => 12.5,
            'size_cm' => 45,
            'rabies_vaccinated' => true,
            'breed' => 'Labrador',
            'description' => 'A gentle dog',
        ], $overrides));
    }

    /**
     * Create one ingredient in each of the meat, bones, and offal categories.
     *
     * @return array{flesh: int, bones: int, offal: int}
     */
    protected function createFoodTypes(): array
    {
        return [
            'flesh' => DB::table('raw.flesh')->insertGetId(['name' => 'Beef']),
            'bones' => DB::table('raw.bones')->insertGetId(['name' => 'Chicken neck']),
            'offal' => DB::table('raw.offal')->insertGetId(['name' => 'Liver']),
        ];
    }

    /**
     * Create one day of a dog's feeding plan.
     */
    protected function createFeedingDay(int $dogId, int $day, array $food, array $overrides = []): void
    {
        DB::table('raw.feeding_day')->insert(array_merge([
            'dog_id' => $dogId,
            'day' => $day,
            'flesh' => $food['flesh'],
            'flesh_q' => 200,
            'bones' => $food['bones'],
            'bones_q' => 50,
            'offal' => $food['offal'],
            'offal_q' => 30,
            'vegetables_q' => 40,
            'fat_q' => 10,
        ], $overrides));
    }
}
