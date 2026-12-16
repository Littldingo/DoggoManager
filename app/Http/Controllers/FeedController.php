<?php

namespace App\Http\Controllers;

use App\Models\FeedingDay;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FeedController extends Controller
{
    public function loadFeeding($id)
    {
        if (! DB::table('raw.dogs')->where('id', $id)->exists()) {
            abort(404);
        }

        if (! DB::table('raw.feeding_day')->where('dog_id', $id)->exists()) {
            return redirect('/dogs/feedingPlan');
        }

        $feeding = new FeedingDay;
        $meatTotals = $feeding->orderTotals($id, 'flesh', 'flesh', 'flesh_q');
        $vegetables = $feeding->fourWeekTotal($id, 'vegetables_q');
        $fat = $feeding->fourWeekTotal($id, 'fat_q');
        $offal = $feeding->orderTotals($id, 'offal', 'offal', 'offal_q');
        $bones = $feeding->orderTotals($id, 'bones', 'bones', 'bones_q');
        $feedingDays = DB::table('raw.feeding_day')
            ->join('raw.bones', 'raw.feeding_day.bones', '=', 'raw.bones.id')
            ->join('raw.flesh', 'raw.feeding_day.flesh', '=', 'raw.flesh.id')
            ->join('raw.offal', 'raw.feeding_day.offal', '=', 'raw.offal.id')
            ->join('raw.dogs', 'raw.feeding_day.dog_id', '=', 'raw.dogs.id')
            ->join('raw.days', 'raw.feeding_day.day', '=', 'raw.days.id')
            ->where('raw.feeding_day.dog_id', $id)
            ->orderBy('raw.days.id')
            ->select(
                'raw.dogs.name as dog_name',
                'raw.days.name as day_name',
                'raw.flesh.name as meat_name',
                'raw.offal.name as offal_name',
                'raw.bones.name as bone_name',
                'raw.feeding_day.bones_q',
                'raw.feeding_day.offal_q',
                'raw.feeding_day.flesh_q',
                'raw.feeding_day.vegetables_q',
                'raw.feeding_day.fat_q',
            )
            ->get();

        $start = Carbon::Parse('2026-10-31');

        $today = Carbon::today();
        // Normalize negative offsets to the same 0–27 range as positive offsets.
        $days = (int) $start->diffInDays($today);
        $cycleDay = (($days % 28) + 28) % 28 + 1;

        return view('feed', [
            'cycleDay' => $cycleDay,
            'feedingDays' => $feedingDays,
            'vegetables' => $vegetables,
            'fat' => $fat,
            'meatTotals' => $meatTotals,
            'offal' => $offal,
            'bones' => $bones,

        ]);
    }
}
