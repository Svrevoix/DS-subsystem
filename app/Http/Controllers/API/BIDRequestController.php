<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\BarangayIdRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BIDRequestController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'fullName'               => 'required|string|max:255',
                 'age'          => 'required|string',
                 'gender'          => 'required|string',
                'contactNumber'          => 'required|string',
                'dateOfBirth'            => 'required|date',
                'civilStatus'            => 'required|string',
                'purokZone'              => 'required|string',
                'streetAddress'          => 'required|string',
                'bloodType'              => 'required|string',
                'validIdFile'            => 'required|file|mimes:jpeg,png,jpg,pdf|max:5120',
                'emailAddress'           => 'nullable|email',
                'emergencyContactName'   => 'nullable|string',
                'emergencyContactNumber' => 'nullable|string',
            ]);

            // Handle file upload
            $filePath = null;
            if ($request->hasFile('validIdFile')) {
                $filePath = $request->file('validIdFile')->store('barangay_ids', 'public');
            }

            // Save to database
            $bidRequest = BarangayIdRequest::create([
                'full_name'                => $validated['fullName'],
                'contact_number'           => $validated['contactNumber'],
                'age'                      => $validated['age'],
                'gender'                   => $validated['gender'],
                'date_of_birth'            => $validated['dateOfBirth'],
                'civil_status'             => $validated['civilStatus'],
                'email_address'            => $request->emailAddress,
                'purok_zone'               => $validated['purokZone'],
                'street_address'           => $validated['streetAddress'],
                'emergency_contact_name'   => $request->emergencyContactName,
                'emergency_contact_number' => $request->emergencyContactNumber,
                'blood_type'               => $validated['bloodType'],
                'valid_id_file_path'       => $filePath,
                'status'                   => 'pending',
            ]);

            // Send email notification if email is provided
            if ($bidRequest->email_address) {
                try {
                    Mail::send('emails.bid_request_submitted', ['bidRequest' => $bidRequest], function ($message) use ($bidRequest) {
                        $message->to($bidRequest->email_address)
                                ->subject('Your Barangay ID Request has been submitted');
                    });
                    Log::info('BID request email sent to: ' . $bidRequest->email_address);
                } catch (\Exception $e) {
                    Log::error('Failed to send BID request email: ' . $e->getMessage());
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Barangay ID Request submitted successfully!',
                'data' => $bidRequest
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('BID Request Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }
}