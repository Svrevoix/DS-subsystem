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
}