<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CORRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CORRequestController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validate request
            $validated = $request->validate([
                'full_name' => 'required|string|max:255',
                'age'          => 'required|string',
                'gender'          => 'required|string',
                'contact_number' => 'required|string|max:50',
                'date_of_birth' => 'required|date',
                'civil_status' => 'required|string|max:50',
                'email_address' => 'nullable|email|max:255',
                'purok_zone' => 'required|string|max:100',
                'street_address' => 'required|string|max:255',
                'purpose_of_request' => 'required|string|max:255',
                'years_of_residency' => 'required|integer|min:0',
                'uploaded_file' => 'nullable|file|mimes:jpeg,jpg,png,pdf|max:5120',
            ]);

            // Handle file upload
            $filePath = null;
            if ($request->hasFile('uploaded_file')) {
                $filePath = $request->file('uploaded_file')->store('cor_uploads', 'public');
            }

            // Save to database
            $corRequest = CORRequest::create([
                'full_name' => $validated['full_name'],
                'age'          => $validated['age'],
                'gender'       => $validated['gender'],
                'contact_number' => $validated['contact_number'],
                'date_of_birth' => $validated['date_of_birth'],
                'civil_status' => $validated['civil_status'],
                'email_address' => $validated['email_address'] ?? null,
                'purok_zone' => $validated['purok_zone'],
                'street_address' => $validated['street_address'],
                'purpose_of_request' => $validated['purpose_of_request'],
                'years_of_residency' => $validated['years_of_residency'],
                'uploaded_file' => $filePath,
                'status' => 'pending', // mimic BID logic
            ]);

            // Send email notification if email is provided
            if ($corRequest->email_address) {
                try {
                    Mail::send('emails.cor_request_submitted', ['corRequest' => $corRequest], function ($message) use ($corRequest) {
                        $message->to($corRequest->email_address)
                                ->subject('Your Certificate of Residency Request has been submitted');
                    });
                    Log::info('COR request email sent to: ' . $corRequest->email_address);
                } catch (\Exception $e) {
                    Log::error('Failed to send COR request email: ' . $e->getMessage());
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'COR request submitted successfully!',
                'data' => $corRequest
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('COR Request Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }
}