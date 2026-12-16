<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('raw.dogs', 'rabies_vaccinated')) {
            Schema::table('raw.dogs', function (Blueprint $table): void {
                $table->renameColumn('tollwut_impfung', 'rabies_vaccinated');
            });
        }

        $translations = [
            'raw.flesh' => [
                'Lamm' => 'Lamb',
                'Rind' => 'Beef',
                'Pute' => 'Turkey',
            ],
            'raw.bones' => [
                'Lammknochenbrei' => 'Ground lamb bones',
                'Kalbsbrustbein' => 'Veal breastbone',
                'Hühnerkarkasse' => 'Chicken carcass',
            ],
            'raw.offal' => [
                'Niere' => 'Kidney',
                'Herz' => 'Heart',
                'Leber' => 'Liver',
                'Milz' => 'Spleen',
            ],
        ];

        foreach ($translations as $table => $names) {
            foreach ($names as $original => $english) {
                DB::table($table)->where('name', $original)->update(['name' => $english]);
            }
        }

        $breeds = [
            'Deutscher Schäferhund' => 'German Shepherd',
            'Berner Sennenhund' => 'Bernese Mountain Dog',
            'German Shepard-Mix' => 'German Shepherd Mix',
            'Mini-Aussi' => 'Mini Aussie',
        ];

        foreach ($breeds as $original => $english) {
            DB::table('raw.dogs')->where('breed', $original)->update(['breed' => $english]);
        }
    }

    public function down(): void
    {
        Schema::table('raw.dogs', function (Blueprint $table): void {
            $table->renameColumn('rabies_vaccinated', 'tollwut_impfung');
        });

        // Keep English names because the original text cannot be distinguished from English entries.
    }
};
