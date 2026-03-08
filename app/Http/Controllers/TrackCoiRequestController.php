<?php

namespace App\Http\Controllers;
use App\Models\COIRequest; // replace with your actual model

class TrackCoiRequestController extends Controller
{
    public function show($refNumber)
    {
        $request = COIRequest::where('reference_number', $refNumber)->first();

        if (!$request) {
            return response()->json(['message' => 'Reference number not found'], 404);
        }

        return response()->json([
            'status' => $request->status,
            'full_name' => $request->full_name,
            'document_type' => 'Certificate of Indigency',
            'date_submitted' => $request->created_at->format('Y-m-d H:i:s'),
        ]);
    }
}