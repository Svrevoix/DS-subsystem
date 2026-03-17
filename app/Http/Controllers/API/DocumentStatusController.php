<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail; // ← for sending email_addresss
use App\Mail\DocumentStatusUpdated;  // ← your Mailable class

class DocumentStatusController extends Controller
{
    // ── Unified counts for summary cards
    public function getStatusCounts()
    {
        $tables = ['barangay_id_requests', 'cor_requests', 'coi_requests'];
        $counts = ['pending' => 0, 'verified' => 0, 'rejected' => 0];

        foreach ($tables as $table) {
            $tableCounts = DB::table($table)
                ->selectRaw("SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) as pending,
                             SUM(CASE WHEN status='Verified' THEN 1 ELSE 0 END) as verified,
                             SUM(CASE WHEN status='Rejected' THEN 1 ELSE 0 END) as rejected")
                ->first();

            $counts['pending'] += $tableCounts->pending;
            $counts['verified'] += $tableCounts->verified;
            $counts['rejected'] += $tableCounts->rejected;
        }

        return response()->json($counts);
    }

    // ── Fetch all documents from all tables
    public function getDocuments()
    {
        $tables = [
            ['name' => 'barangay_id_requests', 'type' => 'Barangay ID'],
            ['name' => 'cor_requests', 'type' => 'Certificate of Residency'],
            ['name' => 'coi_requests', 'type' => 'Certificate of Indigency']
        ];

        $allDocs = [];

        foreach ($tables as $tbl) {
            $rows = DB::table($tbl['name'])->get();
            foreach ($rows as $row) {
                $allDocs[] = [
                    'reference_number' => $row->reference_number,
                    'full_name' => $row->full_name ?? $row->resident_name ?? 'N/A',
                    'documentType' => $tbl['type'],
                    'contact_number' => $row->contact_number ?? 'N/A',
                    'status' => $row->status,
                    'email_address' => $row->email_address ?? null, // include email_address for convenience
                    'dateSubmitted' => $row->created_at ?? $row->date_submitted ?? now(),
                    'purpose_of_request' => $row->purpose_of_request ?? null, // include purpose if available   
                ];
            }
        }

        // Sort by submission date descending
        usort($allDocs, fn($a, $b) => strtotime($b['dateSubmitted']) - strtotime($a['dateSubmitted']));

        return response()->json($allDocs);
    }

    // ── Update status for any document and send email_address
    public function updateStatus($referenceNumber, $action)
    {
        $tables = ['barangay_id_requests', 'cor_requests', 'coi_requests'];
        $status = $action === 'verify' ? 'Verified' : 'Rejected';
        $found = false;
        $email_address = null;
        $full_name = null;
        $documentType = null;

        foreach ($tables as $table) {
            $record = DB::table($table)->where('reference_number', $referenceNumber)->first();
            if ($record) {
                DB::table($table)->where('reference_number', $referenceNumber)->update(['status' => $status]);
                $found = true;

                $email_address = $record->email_address ?? null; // make sure your table has 'email_address' column
                $full_name = $record->full_name ?? $record->resident_name ?? 'Applicant';
                $documentType = match($table) {
                    'barangay_id_requests' => 'Barangay ID',
                    'cor_requests' => 'Certificate of Residency',
                    'coi_requests' => 'Certificate of Indigency',
                };
                break;
            }
        }

        if (!$found) {
            return response()->json(['message' => 'Document not found'], 404);
        }

        // Send email_address notification if email_address exists
        if ($email_address) {
            Mail::to($email_address)->send(new DocumentStatusUpdated(full_name: $full_name, reference_number: $referenceNumber, status: $status, documentType: $documentType));
        }

        return response()->json([
            'full_name' => $full_name,
            'message' => "Status updated to $status successfully",
            'reference_number' => $referenceNumber,
            'new_status' => $status
        ]);
    }
}