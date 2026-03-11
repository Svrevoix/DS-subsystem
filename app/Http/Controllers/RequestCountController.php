<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequestCountController extends Controller
{   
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

    // --- New method to fetch gender counts ---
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
}