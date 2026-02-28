<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CORRequest;

class CORRequestController extends Controller
{
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'full_name' => 'required|string|max:255',
                'contact_number' => 'required|string|max:20',
                'date_of_birth' => 'required|date',
                'civil_status' => 'required|string|max:50',
                'email_address' => 'nullable|email|max:255',
                'purok_zone' => 'required|string|max:100',
                'street_address' => 'required|string|max:255',
                'purpose_of_request' => 'required|string|max:255',
                'years_of_residency' => 'required|numeric|min:0',
                'uploaded_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ]);

            // Handle file upload
            if ($request->hasFile('uploaded_file')) {
                $path = $request->file('uploaded_file')
                                ->store('cor_uploads', 'public');

                $validated['uploaded_file'] = $path;
            }

            $cor = CORRequest::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'COR request submitted successfully!',
                'data' => $cor
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        return response()->json(CORRequest::latest()->get());
    }
}