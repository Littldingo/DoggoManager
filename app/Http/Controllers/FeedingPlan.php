<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;

class FeedingPlan extends Controller
{

    public function load(Request $request)
    {
        
        return view('feedingPlan');
        }
        
        public function store(Request $request){
            
            dd($request->all());
            $daten= $request->validate([
                'tage' => 'required|array|size:7',
                'tage.*.flesh_q' => 'required|numeric|min: 0',
                'tage.*.bone_q' => 'required|numeric|min: 0',
                'tage.*.offal_q' => 'required|numeric|min: 0',
                'tage.*.fat_q' => 'required|numeric|min: 0',
                'tage.*.vegetables_q' => 'required|numeric|min: 0'

                ]);
                
                return $daten;
                }

               
}