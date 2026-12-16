<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DogControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Use fake storage to keep test uploads out of storage/app/public.
        Storage::fake('public');
    }

    /**
     * Valid dog form data.
     */
    private function dogData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Rex',
            'birth_date' => '2021-03-15',
            'weight_kg' => 20.5,
            'size_cm' => 55,
            'rabies_vaccinated' => 1,
            'breed' => 'German Shepherd',
            'description' => 'Very alert',
        ], $overrides);
    }

    // ---------------------------------------------------------------- load

    public function test_create_page_shows_all_dogs(): void
    {
        $this->createDog(['name' => 'Bello']);
        $this->createDog(['name' => 'Luna']);

        $response = $this->get('/create');

        $response->assertOk();
        $response->assertViewIs('create');
        $response->assertSee('Bello');
        $response->assertSee('Luna');
    }

    public function test_start_page_shows_the_same_page_as_create(): void
    {
        $this->createDog(['name' => 'Bello']);

        $this->get('/')
            ->assertOk()
            ->assertViewIs('create')
            ->assertSee('Bello');
    }

    public function test_create_page_shows_dog_picture(): void
    {
        $dogId = $this->createDog();
        DB::table('raw.dog_files')->insert([
            'dog_id' => $dogId,
            'file_path' => 'dogs/bello.jpg',
            'file_type' => 'image/jpeg',
        ]);

        $this->get('/create')->assertSee('storage/dogs/bello.jpg');
    }

    // ---------------------------------------------------------------- store

    public function test_store_saves_a_new_dog_and_redirects(): void
    {
        $response = $this->post('/dogs', $this->dogData());

        $response->assertRedirect('/create');
        $this->assertDatabaseHas('raw.dogs', [
            'name' => 'Rex',
            'breed' => 'German Shepherd',
            'size_cm' => 55,
            'rabies_vaccinated' => true,
        ]);
        $this->assertDatabaseCount('raw.dog_files', 0);
    }

    public function test_api_creates_and_lists_a_dog_with_rabies_vaccination_status(): void
    {
        $this->postJson('/api/dogs', $this->dogData(['rabies_vaccinated' => false]))
            ->assertCreated()
            ->assertJsonPath('rabies_vaccinated', false);

        $this->getJson('/api/dogs')
            ->assertOk()
            ->assertJsonPath('0.name', 'Rex')
            ->assertJsonPath('0.rabies_vaccinated', false);
    }

    public function test_store_saves_uploaded_picture(): void
    {
        $file = UploadedFile::fake()->image('rex.jpg');

        $this->post('/dogs', $this->dogData(['dog_file' => $file]))
            ->assertRedirect('/create');

        $dogId = DB::table('raw.dogs')->where('name', 'Rex')->value('id');
        $row = DB::table('raw.dog_files')->where('dog_id', $dogId)->first();

        $this->assertNotNull($row);
        $this->assertSame('image/jpeg', $row->file_type);
        Storage::disk('public')->assertExists($row->file_path);
    }

    public function test_store_requires_all_fields(): void
    {
        $response = $this->post('/dogs', []);

        $response->assertSessionHasErrors([
            'name',
            'birth_date',
            'weight_kg',
            'size_cm',
            'rabies_vaccinated',
            'breed',
            'description',
        ]);
        $this->assertDatabaseCount('raw.dogs', 0);
    }

    public function test_store_rejects_invalid_values(): void
    {
        $response = $this->post('/dogs', $this->dogData([
            'birth_date' => 'invalid date',
            'weight_kg' => 'heavy',
            'size_cm' => 55.5,
            'rabies_vaccinated' => 'maybe',
        ]));

        $response->assertSessionHasErrors(['birth_date', 'weight_kg', 'size_cm', 'rabies_vaccinated']);
        $this->assertDatabaseCount('raw.dogs', 0);
    }

    public function test_store_rejects_wrong_file_type(): void
    {
        $file = UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload');

        $this->post('/dogs', $this->dogData(['dog_file' => $file]))
            ->assertSessionHasErrors('dog_file');

        $this->assertDatabaseCount('raw.dogs', 0);
    }

    public function test_store_rejects_files_larger_than_10_mb(): void
    {
        $file = UploadedFile::fake()->image('oversized.jpg')->size(10241);

        $this->post('/dogs', $this->dogData(['dog_file' => $file]))
            ->assertSessionHasErrors('dog_file');

        $this->assertDatabaseCount('raw.dogs', 0);
    }

    // ---------------------------------------------------------------- edit

    public function test_edit_updates_the_dog(): void
    {
        $dogId = $this->createDog(['name' => 'Bello']);
        $otherId = $this->createDog(['name' => 'Luna']);

        $this->post('/dogs/update', $this->dogData(['id' => $dogId, 'name' => 'Bello the Second']))
            ->assertRedirect('/create');

        $this->assertDatabaseHas('raw.dogs', ['id' => $dogId, 'name' => 'Bello the Second']);
        // Other dogs are unaffected.
        $this->assertDatabaseHas('raw.dogs', ['id' => $otherId, 'name' => 'Luna']);
    }

    public function test_edit_with_new_picture_replaces_old_picture_but_keeps_documents(): void
    {
        $dogId = $this->createDog();

        Storage::disk('public')->put('dogs/alt.jpg', 'altes Bild');
        Storage::disk('public')->put('dogs/impfpass.pdf', 'Dokument');
        DB::table('raw.dog_files')->insert([
            ['dog_id' => $dogId, 'file_path' => 'dogs/alt.jpg', 'file_type' => 'image/jpeg'],
            ['dog_id' => $dogId, 'file_path' => 'dogs/impfpass.pdf', 'file_type' => 'application/pdf'],
        ]);

        $this->post('/dogs/update', $this->dogData([
            'id' => $dogId,
            'dog_file' => UploadedFile::fake()->image('neu.png'),
        ]))->assertRedirect('/create');

        // The old image record and file are removed.
        $this->assertDatabaseMissing('raw.dog_files', ['file_path' => 'dogs/alt.jpg']);
        Storage::disk('public')->assertMissing('dogs/alt.jpg');

        // The PDF is kept.
        $this->assertDatabaseHas('raw.dog_files', ['file_path' => 'dogs/impfpass.pdf']);
        Storage::disk('public')->assertExists('dogs/impfpass.pdf');

        // The new image is saved.
        $newPath = DB::table('raw.dog_files')
            ->where('dog_id', $dogId)
            ->where('file_type', 'image/png')
            ->value('file_path');
        $this->assertNotNull($newPath);
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_edit_with_new_document_keeps_old_picture(): void
    {
        $dogId = $this->createDog();

        Storage::disk('public')->put('dogs/foto.jpg', 'Bild');
        DB::table('raw.dog_files')->insert([
            'dog_id' => $dogId, 'file_path' => 'dogs/foto.jpg', 'file_type' => 'image/jpeg',
        ]);

        $this->post('/dogs/update', $this->dogData([
            'id' => $dogId,
            'dog_file' => UploadedFile::fake()->create('impfpass.pdf', 100, 'application/pdf'),
        ]))->assertRedirect('/create');

        $this->assertDatabaseHas('raw.dog_files', ['file_path' => 'dogs/foto.jpg']);
        Storage::disk('public')->assertExists('dogs/foto.jpg');
        $this->assertDatabaseCount('raw.dog_files', 2);
    }

    public function test_edit_requires_an_id(): void
    {
        $this->post('/dogs/update', $this->dogData())
            ->assertSessionHasErrors('id');
    }

    // ---------------------------------------------------------------- delete

    public function test_delete_removes_dog_with_files_and_feeding_plan(): void
    {
        $dogId = $this->createDog();
        $otherId = $this->createDog(['name' => 'Luna']);
        $food = $this->createFoodTypes();
        $this->createFeedingDay($dogId, 1, $food);
        $this->createFeedingDay($otherId, 1, $food);

        Storage::disk('public')->put('dogs/bello.jpg', 'Bild');
        DB::table('raw.dog_files')->insert([
            'dog_id' => $dogId, 'file_path' => 'dogs/bello.jpg', 'file_type' => 'image/jpeg',
        ]);

        $this->post('/dogs/delete', ['id' => $dogId])
            ->assertRedirect('/create');

        $this->assertDatabaseMissing('raw.dogs', ['id' => $dogId]);
        $this->assertDatabaseMissing('raw.dog_files', ['dog_id' => $dogId]);
        $this->assertDatabaseMissing('raw.feeding_day', ['dog_id' => $dogId]);
        Storage::disk('public')->assertMissing('dogs/bello.jpg');

        // The other dog and its feeding plan are kept.
        $this->assertDatabaseHas('raw.dogs', ['id' => $otherId]);
        $this->assertDatabaseHas('raw.feeding_day', ['dog_id' => $otherId]);
    }

    public function test_delete_requires_an_id(): void
    {
        $this->post('/dogs/delete', [])
            ->assertSessionHasErrors('id');
    }
}
