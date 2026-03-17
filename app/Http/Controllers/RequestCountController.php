<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequestCountController extends Controller
{   
    // ==============================
    // TOTAL REQUEST COUNTS
    // ==============================
    public function index()
    {
        $bidCount = DB::table('barangay_id_requests')->count();
        $coiCount = DB::table('coi_requests')->count();
        $corCount = DB::table('cor_requests')->count();

        return response()->json([
            'bid' => $bidCount,
            'coi' => $coiCount,
            'cor' => $corCount,
        ]);
    }


    // ==============================
    // GENDER COUNTS
    // ==============================
    public function genderCounts()
    {
        $bidMale = DB::table('barangay_id_requests')->where('gender', 'Male')->count();
        $bidFemale = DB::table('barangay_id_requests')->where('gender', 'Female')->count();

        $coiMale = DB::table('coi_requests')->where('gender', 'Male')->count();
        $coiFemale = DB::table('coi_requests')->where('gender', 'Female')->count();

        $corMale = DB::table('cor_requests')->where('gender', 'Male')->count();
        $corFemale = DB::table('cor_requests')->where('gender', 'Female')->count();

        return response()->json([
            'Male' => $bidMale + $coiMale + $corMale,
            'Female' => $bidFemale + $coiFemale + $corFemale,
        ]);
    }


    // ==============================
    // AGE DISTRIBUTION
    // ==============================
    public function ageCounts()
    {

        // Collect ages from all tables
        $bidAges = DB::table('barangay_id_requests')->pluck('age');
        $coiAges = DB::table('coi_requests')->pluck('age');
        $corAges = DB::table('cor_requests')->pluck('age');

        // Merge all ages
        $ages = $bidAges->merge($coiAges)->merge($corAges);

        // Age groups
        $ageGroups = [
            "18-25" => 0,
            "26-35" => 0,
            "36-45" => 0,
            "46-60" => 0,
            "60+" => 0
        ];

        foreach ($ages as $age) {

            if ($age >= 18 && $age <= 25) {
                $ageGroups["18-25"]++;
            } 
            elseif ($age >= 26 && $age <= 35) {
                $ageGroups["26-35"]++;
            } 
            elseif ($age >= 36 && $age <= 45) {
                $ageGroups["36-45"]++;
            } 
            elseif ($age >= 46 && $age <= 60) {
                $ageGroups["46-60"]++;
            } 
            elseif ($age >= 61) {
                $ageGroups["60+"]++;
            }

        }

        return response()->json($ageGroups);
    }

}