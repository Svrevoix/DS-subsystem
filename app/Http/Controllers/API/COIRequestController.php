<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\COIRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class COIRequestController 
{
    public function store(Request $request)
    {
        $request->validate([
            'fullName' => 'required|string|max:255',
             'age'          => 'required|string',
                 'gender'          => 'required|string',
            'contactNumber' => 'required|string|max:50',
            'dateOfBirth' => 'required|date',
            'civilStatus' => 'required|string|max:50',
            'emailAddress' => 'nullable|email|max:255',
            'purokZone' => 'nullable|string|max:100',
            'streetAddress' => 'nullable|string|max:255',
            'purposeOfRequest' => 'required|string|max:255',
            'specificPurpose' => 'nullable|string|max:255',
            'uploaded_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $coiRequest = new COIRequest();

        // Generate unique reference number
        $coiRequest->reference_number = 'COI-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

        $coiRequest->full_name = $request->fullName;
        $coiRequest->contact_number = $request->contactNumber;
        $coiRequest->date_of_birth = $request->dateOfBirth;
        $coiRequest->civil_status = $request->civilStatus;
        $coiRequest->email_address = $request->emailAddress;
        $coiRequest->purok_zone = $request->purokZone;
        $coiRequest->street_address = $request->streetAddress;
        $coiRequest->purpose_of_request = $request->purposeOfRequest;
        $coiRequest->specific_purpose = $request->specificPurpose;
            $coiRequest->age = $request->age;
            $coiRequest->gender = $request->gender;
        if ($request->hasFile('uploaded_file')) {
            $path = $request->file('uploaded_file')->store('coi_uploads', 'public');
            $coiRequest->uploaded_file = $path;
        }

        $coiRequest->save();

        return response()->json([
            'success' => true,
            'message' => 'COI request submitted successfully!',
            'reference_number' => $coiRequest->reference_number, // return it to frontend
        ]);
    }
    public function index() {
    $requests = COIRequest::all();
    return response()->json($requests);
}
}
