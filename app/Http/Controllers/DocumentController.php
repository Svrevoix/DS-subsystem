<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Mail\DocumentStatusUpdated;
use Illuminate\Support\Facades\Mail;

class DocumentController extends Controller
{
    // ── Get all documents
    public function index()
    {
        return response()->json(Document::all());
    }

    // ── Summary counts
    public function statusCounts()
    {
        return response()->json([
            'pending' => Document::where('status', 'Pending')->count(),
            'verified' => Document::where('status', 'Completed')->count(),
            'rejected' => Document::where('status', 'Rejected')->count(),
        ]);
    }

    // ── Update status and send email
    public function updateStatus(Request $request, $referenceNumber)
    {
        // Validate input
        $request->validate([
            'status' => 'required|in:Completed,Rejected',
        ]);

        // Find the document
        $document = Document::where('reference_number', $referenceNumber)->firstOrFail();

        // Update status
        $document->status = $request->status;
        $document->save();

        // Send status update email
        Mail::to($document->email)->send(new DocumentStatusUpdated(
            $document->reference_number,
            $document->status,
            $document->full_name,
            $document->documentType
        ));

        return response()->json([
            'message' => "Status updated to {$document->status} and email sent successfully",
        ]);
    }

    // ── Send status email by email address
    public function sendStatusEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = $request->email;

        // Find document by email
        $document = Document::where('email', $email)->first();

        if (!$document) {
            return response()->json(['message' => 'Document not found'], 404);
        }

        // Send status update email
        Mail::to($email)->send(new DocumentStatusUpdated(
            $document->reference_number,
            $document->status,
            $document->full_name,
            $document->documentType
        ));

        return response()->json(['message' => 'Email sent successfully']);
    }
}