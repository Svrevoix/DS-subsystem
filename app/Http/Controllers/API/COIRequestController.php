<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\COIRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class COIRequestController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fullName' => 'required|string|max:255',
            'contactNumber' => 'required|string|max:20',
            'dateOfBirth' => 'required|date',
            'civilStatus' => 'nullable|string|max:50',
            'emailAddress' => 'nullable|email|max:255',
            'purokZone' => 'nullable|string|max:50',
            'streetAddress' => 'required|string|max:255',
            'purposeOfRequest' => 'required|string|max:255',
            'specificPurpose' => 'nullable|string|max:255',
            'uploaded_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Handle file upload
        if ($request->hasFile('uploaded_file')) {
            $file = $request->file('uploaded_file');
            $path = $file->store('coi_uploads', 'public'); // stored in storage/app/public/coi_uploads
            $data['uploaded_file'] = $path;
        }

        // Map frontend keys to DB columns
        $coiRequest = COIRequest::create([
            'full_name' => $data['fullName'],
            'contact_number' => $data['contactNumber'],
            'date_of_birth' => $data['dateOfBirth'],
            'civil_status' => $data['civilStatus'] ?? null,
            'email_address' => $data['emailAddress'] ?? null,
            'purok_zone' => $data['purokZone'] ?? null,
            'street_address' => $data['streetAddress'],
            'purpose_of_request' => $data['purposeOfRequest'],
            'specific_purpose' => $data['specificPurpose'] ?? null,
            'uploaded_file' => $data['uploaded_file'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'COI request submitted successfully',
            'data' => $coiRequest,
        ]);
    }
}