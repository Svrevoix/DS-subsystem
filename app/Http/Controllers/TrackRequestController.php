<?php

namespace App\Http\Controllers;
use App\Models\BarangayIdRequest; // replace with your actual model

class TrackRequestController extends Controller
{
    public function show($refNumber)
    {
        $request = BarangayIdRequest::where('reference_number', $refNumber)->first();

        if (!$request) {
            return response()->json(['message' => 'Reference number not found'], 404);
        }

        return response()->json([
            'status' => $request->status,
            'full_name' => $request->full_name,
            'document_type' => $request->document_type,
            'date_submitted' => $request->created_at->format('Y-m-d H:i:s'),
        ]);
    }
}