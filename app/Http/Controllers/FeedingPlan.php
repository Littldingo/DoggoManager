<?php

namespace App\Http\Controllers;

use App\Models\FeedingDay;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class FeedingPlan extends Controller
{

    public function load(Request $request)
    {
        $flesh = DB::table('raw.flesh')->get();
        $bones = DB::table('raw.bones')->get();
        $offal = DB::table('raw.offal')->get();
        $datenFeed = DB::table("raw.dogs")
            ->leftJoin('raw.feeding_day', 'raw.feeding_day.dog_id', '=', 'raw.dogs.id')
            ->whereNull('raw.feeding_day.dog_id')
            ->select('raw.dogs.name', 'raw.dogs.id')
            ->get();

        return view('feedingPlan', [

            "datenFeed" => $datenFeed,
            "flesh" => $flesh,
            "bones" => $bones,
            "offal" => $offal

        ]);
    }

    public function store(Request $request)
    {



        $daten = $request->validate([
            'hundeOhneFutterplan' => 'required|exists:pgsql.raw.dogs,id',
            'tage' => 'required|array|size:7',
            'tage.*.flesh' => 'required|exists:pgsql.raw.flesh,id',
            'tage.*.flesh_q' => 'required|integer|min:0',
            'tage.*.bones' => 'required|exists:pgsql.raw.bones,id',
            'tage.*.bones_q' => 'required|integer|min:0',
            'tage.*.offal' => 'required|exists:pgsql.raw.offal,id',
            'tage.*.offal_q' => 'required|integer|min:0',
            'tage.*.fat_q' => 'required|integer|min:0',
            'tage.*.vegetables_q' => 'required|integer|min:0',
        ]);

        $dogId = $daten['hundeOhneFutterplan'];

        DB::transaction(function () use ($daten, $dogId) {
            foreach ($daten['tage'] as $tag => $werte) {
                DB::table('raw.feeding_day')->insert([
                    'dog_id' => $dogId,
                    'day' => $tag,
                    'flesh' => $werte['flesh'],
                    'flesh_q' => $werte['flesh_q'],
                    'bones' => $werte['bones'],
                    'bones_q' => $werte['bones_q'],
                    'offal' => $werte['offal'],
                    'offal_q' => $werte['offal_q'],
                    'fat_q' => $werte['fat_q'],
                    'vegetables_q' => $werte['vegetables_q'],
                ]);
            }
        });

        return redirect('/feed/' . $dogId);
    }
}
