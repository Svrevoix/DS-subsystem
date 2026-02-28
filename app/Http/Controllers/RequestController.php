<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequestController extends Controller
{
    public function getRequestStats()
    {
        // Count rows in each table
        $bidCount = DB::table('barangay_id_requests')->count();
        $corCount = DB::table('cor_requests')->count();
        $coiCount = DB::table('coi_requests')->count();

        return response()->json([
            'BID' => $bidCount,
            'COR' => $corCount,
            'COI' => $coiCount,
        ]);
    }
}