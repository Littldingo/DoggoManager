<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedingPlan extends Controller
{
    public function load(Request $request)
    {
        $flesh = DB::table('raw.flesh')->get();
        $feeding_day = DB::table('raw.feeding_day')->get();
        $bones = DB::table('raw.bones')->get();
        $offal = DB::table('raw.offal')->get();
        $eligibleDogs = DB::table('raw.dogs')
            ->leftJoin('raw.feeding_day', 'raw.feeding_day.dog_id', '=', 'raw.dogs.id')
            ->whereNull('raw.feeding_day.dog_id')
            ->select('raw.dogs.name', 'raw.dogs.id')
            ->get();

        return [

            'eligibleDogs' => $eligibleDogs,
            'flesh' => $flesh,
            'bones' => $bones,
            'offal' => $offal,
            'feeding_day' => $feeding_day
            

        ];
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'dog_id' => 'required|exists:pgsql.raw.dogs,id',
            'days' => 'required|array|size:7',
            'days.*.flesh' => 'required|exists:pgsql.raw.flesh,id',
            'days.*.flesh_q' => 'required|integer|min:0',
            'days.*.bones' => 'required|exists:pgsql.raw.bones,id',
            'days.*.bones_q' => 'required|integer|min:0',
            'days.*.offal' => 'required|exists:pgsql.raw.offal,id',
            'days.*.offal_q' => 'required|integer|min:0',
            'days.*.fat_q' => 'required|integer|min:0',
            'days.*.vegetables_q' => 'required|integer|min:0',
        ]);

        $dogId = $data['dog_id'];

        DB::transaction(function () use ($data, $dogId) {
            foreach ($data['days'] as $day => $amounts) {
                DB::table('raw.feeding_day')->insert([
                    'dog_id' => $dogId,
                    'day' => $day,
                    'flesh' => $amounts['flesh'],
                    'flesh_q' => $amounts['flesh_q'],
                    'bones' => $amounts['bones'],
                    'bones_q' => $amounts['bones_q'],
                    'offal' => $amounts['offal'],
                    'offal_q' => $amounts['offal_q'],
                    'fat_q' => $amounts['fat_q'],
                    'vegetables_q' => $amounts['vegetables_q'],
                ]);
            }
        });

        return redirect('/feed/'.$dogId);
    }
}
