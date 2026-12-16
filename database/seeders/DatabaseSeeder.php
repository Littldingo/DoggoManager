<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        DB::table('raw.dogs')->insert([
            [
                'name' => 'Bello',
                'birth_date' => '2019-04-12',
                'weight_kg' => 32.5,
                'size_cm' => 62,
                'rabies_vaccinated' => true,
                'breed' => 'Labrador Retriever',
                'description' => '**Food lover.** Always in a good mood.',
            ],
            [
                'name' => 'Luna',
                'birth_date' => '2021-08-03',
                'weight_kg' => 24.0,
                'size_cm' => 55,
                'rabies_vaccinated' => true,
                'breed' => 'Border Collie',
                'description' => '**Active and playful.** Needs plenty of stimulation and loves playing Frisbee.',
            ],
            [
                'name' => 'Rocky',
                'birth_date' => '2017-01-20',
                'weight_kg' => 38.2,
                'size_cm' => 65,
                'rabies_vaccinated' => false,
                'breed' => 'German Shepherd',
                'description' => '**Alert and affectionate.** Keeps an eye on things and loves to cuddle.',
            ],
            [
                'name' => 'Mia',
                'birth_date' => '2022-11-05',
                'weight_kg' => 6.8,
                'size_cm' => 30,
                'rabies_vaccinated' => true,
                'breed' => 'Jack Russell Terrier',
                'description' => '**Small and speedy.** Has a cheeky streak.',
            ],
            [
                'name' => 'Balu',
                'birth_date' => '2020-06-30',
                'weight_kg' => 45.0,
                'size_cm' => 70,
                'rabies_vaccinated' => true,
                'breed' => 'Bernese Mountain Dog',
                'description' => '**Gentle giant.** Loves the snow.',
            ],
        ]);
    }
}
