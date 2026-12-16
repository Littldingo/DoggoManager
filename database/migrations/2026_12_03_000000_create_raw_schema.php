<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Recreate the raw schema for fresh installs and the test database.
 * Existing local databases were created manually and keep their original tables.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('raw.dogs')) {
            return;
        }

        DB::statement('CREATE SCHEMA IF NOT EXISTS raw');

        Schema::create('raw.dogs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 30)->nullable();
            $table->date('birth_date')->nullable();
            $table->decimal('weight_kg')->nullable();
            $table->integer('size_cm')->nullable();
            $table->boolean('tollwut_impfung')->nullable();
            $table->string('breed', 50)->nullable();
            $table->text('description')->nullable();
        });

        Schema::create('raw.dog_files', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('dog_id');
            $table->text('file_path');
            $table->string('file_type', 50);
            $table->timestamp('uploaded_at')->useCurrent();

            $table->foreign('dog_id')->references('id')->on('raw.dogs');
        });

        foreach (['flesh', 'offal', 'bones'] as $name) {
            Schema::create("raw.$name", function (Blueprint $table) {
                $table->increments('id');
                $table->string('name', 50)->nullable();
            });
        }

        Schema::create('raw.days', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 20)->nullable();
        });

        DB::table('raw.days')->insert([
            ['id' => 1, 'name' => 'Monday'],
            ['id' => 2, 'name' => 'Tuesday'],
            ['id' => 3, 'name' => 'Wednesday'],
            ['id' => 4, 'name' => 'Thursday'],
            ['id' => 5, 'name' => 'Friday'],
            ['id' => 6, 'name' => 'Saturday'],
            ['id' => 7, 'name' => 'Sunday'],
        ]);

        Schema::create('raw.feeding_day', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('day')->nullable();
            $table->integer('flesh')->nullable();
            $table->integer('flesh_q')->nullable();
            $table->integer('bones')->nullable();
            $table->integer('bones_q')->nullable();
            $table->integer('offal')->nullable();
            $table->integer('offal_q')->nullable();
            $table->integer('vegetables_q')->nullable();
            $table->integer('fat_q')->nullable();
            $table->integer('dog_id')->nullable();

            $table->foreign('day')->references('id')->on('raw.days');
            $table->foreign('flesh')->references('id')->on('raw.flesh');
            $table->foreign('bones')->references('id')->on('raw.bones');
            $table->foreign('offal')->references('id')->on('raw.offal');
            $table->foreign('dog_id')->references('id')->on('raw.dogs');
        });
    }

    public function down(): void
    {
        DB::statement('DROP SCHEMA IF EXISTS raw CASCADE');
    }
};
