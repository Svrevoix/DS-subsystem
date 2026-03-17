<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentTransactionsController extends Controller
{
    // Fetch all Barangay ID transactions except rejected ones
    public function index()
{
    $transactions = DB::table('barangay_id_requests')
        ->select(
            'full_name',
            'reference_number as paymentId',
            'created_at as date',
            'payment_status as status', // aliased as "status"
            DB::raw('"Barangay ID" as documentType')
        )
        ->where('status', '!=', 'Rejected') // exclude rejected
        ->orderByDesc('date')
        ->get();

    return response()->json($transactions);
}

    // Mark a Barangay ID transaction as Paid
    public function markPaid($paymentId)
    {
        $updated = DB::table('barangay_id_requests')
            ->where('reference_number', $paymentId)
            ->update(['payment_status' => 'Paid']);

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Transaction marked as Paid'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Transaction not found'
        ], 404);
    }
}