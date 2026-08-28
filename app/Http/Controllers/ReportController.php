<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Payment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Display report page
     */
    public function index()
    {
        $transactions = Transaction::with(['field.fieldType', 'user', 'payment'])
                                   ->orderBy('created_at', 'desc')
                                   ->paginate(20);
        
        return view('admin.reports.index', compact('transactions'));
    }

    /**
     * Generate PDF report for all transactions
     */
    public function generatePDF(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        
        $query = Transaction::with(['field.fieldType', 'user', 'payment']);
        
        if ($startDate && $endDate) {
            $query->whereBetween('booking_date', [$startDate, $endDate]);
        }
        
        $transactions = $query->orderBy('created_at', 'desc')->get();
        
        $totalRevenue = $transactions->where('status', 'done')->sum('total_price');
        $totalBookings = $transactions->count();
        $pendingCount = $transactions->where('status', 'pending')->count();
        $verifiedCount = $transactions->where('status', 'verified')->count();
        $doneCount = $transactions->where('status', 'done')->count();
        
        $data = [
            'transactions' => $transactions,
            'totalRevenue' => $totalRevenue,
            'totalBookings' => $totalBookings,
            'pendingCount' => $pendingCount,
            'verifiedCount' => $verifiedCount,
            'doneCount' => $doneCount,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'generatedAt' => now(),
        ];
        
        $pdf = Pdf::loadView('admin.reports.transaction-pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('laporan-transaksi-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Generate PDF for single transaction
     */
    public function singleTransactionPDF($id)
    {
        $transaction = Transaction::with(['field.fieldType', 'user', 'payment', 'player'])
                                  ->findOrFail($id);
        
        $pdf = Pdf::loadView('admin.reports.transaction-detail-pdf', compact('transaction'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('transaksi-' . $transaction->id . '.pdf');
    }
}