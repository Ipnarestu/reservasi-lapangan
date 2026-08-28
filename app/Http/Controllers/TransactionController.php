<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Transaction;
use App\Models\Field;
use App\Models\Player;
use App\Models\Payment;
use App\Models\FieldType;
use App\Exports\TransactionsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    /**
     * Display customer transactions
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $transactions = Transaction::with(['field.fieldType', 'payment'])
                                   ->where('user_id', Auth::id())
                                   ->orderBy('created_at', 'desc')
                                   ->get();
        
        return view('customer.transactions', compact('transactions'));
    }

 /**
 * Store a new booking
 *
 * @param  \Illuminate\Http\Request  $request
 * @return \Illuminate\Http\Response
 */
public function store(Request $request)
{
    $request->validate([
        'field_type_id' => 'required|exists:field_types,id',
        'field_id' => 'required|exists:fields,id',
        'booking_date' => 'required|date|after_or_equal:today',
        'start_time' => 'required',
        'duration_hours' => 'required|integer|min:1|max:4',
        'payment_method' => 'required|in:qris,cash',
    ]);

    $field = Field::findOrFail($request->field_id);
    $fieldType = FieldType::findOrFail($request->field_type_id);
    
    // =============================================
    // VALIDASI JAM OPERASIONAL (08:00 - 22:00)
    // =============================================
    $startTime = $request->start_time;
    $endTimeCalc = date('H:i:s', strtotime($startTime . ' + ' . $request->duration_hours . ' hours'));
    
    if ($startTime < '08:00' || $startTime > '22:00' || $endTimeCalc > '22:00') {
        return back()->with('error', 'Jam operasional adalah 08:00 - 22:00. Silakan pilih jam yang sesuai.');
    }

    // =============================================
    // CEK DOUBLE BOOKING - LOGIKA YANG BENAR
    // =============================================
    // Cek apakah ada booking di lapangan yang sama, tanggal yang sama,
    // dengan jam yang bentrok (EXCLUSIVE: tidak termasuk batas akhir)
    $existingBooking = Transaction::where('field_id', $request->field_id)
                                  ->where('booking_date', $request->booking_date)
                                  ->whereIn('status', ['pending', 'verified', 'process'])
                                  ->where(function($query) use ($startTime, $endTimeCalc) {
                                      $query->where('start_time', '<', $endTimeCalc)
                                            ->where('end_time', '>', $startTime);
                                  })
                                  ->exists();

    if ($existingBooking) {
        return back()->with('error', 'Maaf, lapangan sudah dibooking pada tanggal dan jam tersebut. Silakan pilih tanggal atau jam lain.');
    }

    // Hitung end time
    $endTime = $endTimeCalc;
    $totalPrice = $fieldType->price * $request->duration_hours;

    DB::beginTransaction();
    try {
        // Buat transaksi
        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'field_id' => $request->field_id,
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'duration_hours' => $request->duration_hours,
            'end_time' => $endTime,
            'status' => 'pending',
            'total_price' => $totalPrice,
        ]);

        // ❌ TIDAK ADA UPDATE STATUS LAPANGAN DISINI!

        // Buat payment
        $payment = Payment::create([
            'user_id' => Auth::id(),
            'transaction_id' => $transaction->id,
            'price' => $totalPrice,
            'bukti' => null,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
        ]);

        // Log activity
        $log = date('YmdHis') . '_customer_create_booking';
        Log::create([
            'transaction_id' => $transaction->id,
            'log' => $log,
            'executor_id' => Auth::id(),
        ]);

        DB::commit();

        return redirect()->route('customer.booking.success', $transaction->id)
                         ->with('success', 'Booking berhasil!');

    } catch (\Exception $e) {
        DB::rollback();
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
    /**
     * Display success page after booking
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function success($id)
    {
        $transaction = Transaction::with(['field.fieldType', 'payment'])
                                   ->where('user_id', Auth::id())
                                   ->findOrFail($id);
        
        return view('customer.success', compact('transaction'));
    }

    /**
     * Upload payment proof
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function transactionPay(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);
        
        // Cek apakah transaksi milik user ini
        if ($transaction->user_id != Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke transaksi ini.');
        }
        
        // Cek apakah transaksi masih pending
        if ($transaction->status != 'pending') {
            return back()->with('error', 'Transaksi sudah tidak dapat diupload buktinya.');
        }
        
        $request->validate([
            'bukti' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload bukti pembayaran
        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $fileName = time() . '_' . Auth::id() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/bukti'), $fileName);
        }

        $payment = Payment::where('transaction_id', $transaction->id)->first();
        if ($payment) {
            $payment->update([
                'bukti' => $fileName ?? null,
                'status' => 'pending',
            ]);
        } else {
            // Jika payment belum ada, buat baru
            Payment::create([
                'user_id' => Auth::id(),
                'transaction_id' => $transaction->id,
                'price' => $transaction->total_price,
                'bukti' => $fileName ?? null,
                'status' => 'pending',
                'payment_method' => 'qris',
            ]);
        }

        // Log activity
        $log = date('YmdHis') . '_customer_upload_proof';
        Log::create([
            'transaction_id' => $transaction->id,
            'log' => $log,
            'executor_id' => Auth::id(),
        ]);

        return redirect()->route('customer.transactions')
                         ->with('success', 'Bukti pembayaran berhasil diupload! Menunggu verifikasi.');
    }

    /**
     * Cancel transaction
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function transactionCancel($id)
    {
        $transaction = Transaction::with('field')->findOrFail($id);
        
        // Cek apakah transaksi milik user ini
        if ($transaction->user_id != Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke transaksi ini.');
        }
        
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Transaksi tidak dapat dibatalkan.');
        }

        DB::beginTransaction();
        try {
            // Kembalikan status lapangan
        
            $transaction->update(['status' => 'failed']);

            // Update payment status
            $payment = Payment::where('transaction_id', $transaction->id)->first();
            if ($payment) {
                $payment->update(['status' => 'rejected']);
            }

            // Log activity
            $log = date('YmdHis') . '_customer_cancel_booking';
            Log::create([
                'transaction_id' => $transaction->id,
                'log' => $log,
                'executor_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('customer.transactions')
                             ->with('success', 'Booking berhasil dibatalkan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal membatalkan booking.');
        }
    }

    /**
     * Display transaction proof
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function transactionProof($id)
    {
        $transaction = Transaction::with(['field.fieldType', 'payment', 'user'])
                                   ->findOrFail($id);
        
        return view('customer.proof', compact('transaction'));
    }

    /**
 * Show upload form for payment proof
 *
 * @param  int  $id
 * @return \Illuminate\Http\Response
 */
public function uploadForm($id)
{
    $transaction = Transaction::with(['field.fieldType', 'payment'])->findOrFail($id);
    
    // Cek apakah transaksi milik user ini
    if ($transaction->user_id != Auth::id()) {
        return redirect()->route('customer.transactions')->with('error', 'Anda tidak memiliki akses ke transaksi ini.');
    }
    
    // Cek apakah transaksi masih pending
    if ($transaction->status != 'pending') {
        return redirect()->route('customer.transactions')->with('error', 'Transaksi ini sudah tidak dapat diupload buktinya.');
    }
    
    // Cek apakah metode pembayaran QRIS
    if (!$transaction->payment || $transaction->payment->payment_method != 'qris') {
        return redirect()->route('customer.transactions')->with('error', 'Transaksi ini tidak menggunakan QRIS.');
    }
    
    return view('customer.upload-form', compact('transaction'));
}

    /**
     * Display logs for admin
     *
     * @return \Illuminate\Http\Response
     */
    public function logs()
    {
        $logs = Log::with('executor')
                   ->orderBy('created_at', 'desc')
                   ->paginate(50);
        
        return view('admin.logs', compact('logs'));
    }

    // ============================================
    // ADMIN FUNCTIONS - Manajemen Transaksi
    // ============================================

    /**
     * Display all transactions for admin with filters
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function adminTransactions(Request $request)
    {
        $query = Transaction::with(['field.fieldType', 'user', 'payment']);
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->whereHas('payment', function($q) use ($request) {
                $q->where('payment_method', $request->payment_method);
            });
        }
        
        // Search by user name or field name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($u) use ($search) {
                    $u->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                })->orWhereHas('field', function($f) use ($search) {
                    $f->where('field_name', 'LIKE', "%{$search}%");
                });
            });
        }
        
        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Display transaction detail for admin
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function adminTransactionDetail($id)
    {
        $transaction = Transaction::with(['field.fieldType', 'user', 'payment', 'player'])
                                  ->findOrFail($id);
        
        return view('admin.transactions.detail', compact('transaction'));
    }

    /**
     * Update transaction status by admin
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function adminUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,verified,process,done,failed,rejected',
        ]);

        $transaction = Transaction::with('field')->findOrFail($id);
        
        // Jika status berubah menjadi done atau failed, kembalikan status lapangan
        

        $transaction->update(['status' => $request->status]);

        // Log activity
        $log = date('YmdHis') . '_admin_update_status';
        Log::create([
            'transaction_id' => $transaction->id,
            'log' => $log,
            'executor_id' => Auth::id(),
        ]);

        return redirect()->route('admin.transactions')
                         ->with('success', 'Status transaksi berhasil diupdate.');
    }

    /**
     * Confirm booking (verify payment)
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function confirmBooking($id)
    {
        $transaction = Transaction::with('field')->findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Update transaction status
            $transaction->update(['status' => 'verified']);
            
            // Update payment status
            $payment = Payment::where('transaction_id', $id)->first();
            if ($payment) {
                $payment->update(['status' => 'verified']);
            }
            
            // Log activity
            $log = date('YmdHis') . '_admin_confirm_booking';
            Log::create([
                'transaction_id' => $transaction->id,
                'log' => $log,
                'executor_id' => Auth::id(),
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.transactions')
                             ->with('success', 'Booking berhasil dikonfirmasi!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal mengkonfirmasi booking: ' . $e->getMessage());
        }
    }

    /**
     * Checkout by admin (complete transaction)
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function adminCheckout($id)
    {
        $transaction = Transaction::with('field')->findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Kembalikan status lapangan
            $transaction->field->update(['status' => 'a']);
            
            // Update transaction status
            $transaction->update(['status' => 'done']);
            
            // Update payment status if needed
            $payment = Payment::where('transaction_id', $id)->first();
            if ($payment && $payment->status != 'verified') {
                $payment->update(['status' => 'verified']);
            }
            
            // Log activity
            $log = date('YmdHis') . '_admin_checkout';
            Log::create([
                'transaction_id' => $transaction->id,
                'log' => $log,
                'executor_id' => Auth::id(),
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.transactions')
                             ->with('success', 'Check-out berhasil! Transaksi selesai.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal melakukan check-out: ' . $e->getMessage());
        }
    }

    /**
     * Delete transaction by admin
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function adminDeleteTransaction($id)
    {
        $transaction = Transaction::with('field')->findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Kembalikan status lapangan jika masih booked
           
            
            // Hapus payment terkait
            Payment::where('transaction_id', $transaction->id)->delete();
            
            // Hapus player terkait
            Player::where('transaction_id', $transaction->id)->delete();
            
            // Hapus log terkait
            Log::where('transaction_id', $transaction->id)->delete();
            
            // Hapus transaksi
            $transaction->delete();
            
            DB::commit();
            
            return redirect()->route('admin.transactions')
                             ->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Export transactions to Excel
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function exportExcel(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        
        return Excel::download(new TransactionsExport($startDate, $endDate), 'transactions-' . date('Y-m-d') . '.xlsx');
    }
}