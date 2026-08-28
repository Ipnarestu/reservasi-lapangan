<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Field;
use App\Models\FieldType;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $payments = Payment::with(['transaction.field.fieldType'])
                           ->where('user_id', Auth::id())
                           ->orderBy('created_at', 'desc')
                           ->get();
        
        return view('customer.payments', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Generate invoice for payment
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function invoice(Request $request)
    {
        $transaction = Transaction::with(['field.fieldType', 'payment'])
                                   ->where('user_id', Auth::id())
                                   ->where('id', $request->transaction_id)
                                   ->firstOrFail();
        
        $payment = Payment::where('transaction_id', $transaction->id)->first();
        
        // Set payment method details
        $paymentMethod = $request->pay_type ?? 'qris';
        $paymentDetails = $this->getPaymentDetails($paymentMethod);
        
        return view('payment.invoice', compact('transaction', 'payment', 'paymentDetails'));
    }

    /**
     * Get payment method details
     *
     * @param  string  $method
     * @return array
     */
    private function getPaymentDetails($method)
    {
        $methods = [
            'qris' => [
                'name' => 'QRIS',
                'icon' => 'fa-qrcode',
                'color' => 'info',
                'instructions' => 'Scan QR Code menggunakan aplikasi e-wallet atau mobile banking'
            ],
            'cash' => [
                'name' => 'Cash (Tunai)',
                'icon' => 'fa-money-bill-wave',
                'color' => 'success',
                'instructions' => 'Bayar langsung di tempat saat check-in'
            ],
            'dana' => [
                'name' => 'Dana',
                'icon' => 'fa-wallet',
                'color' => 'primary',
                'url' => 'https://link.dana.id',
                'nomor' => '089501157954'
            ],
            'ovo' => [
                'name' => 'OVO',
                'icon' => 'fa-wallet',
                'color' => 'primary',
                'url' => 'https://ovo.id',
                'nomor' => '089501157954'
            ],
            'gopay' => [
                'name' => 'Gopay',
                'icon' => 'fa-wallet',
                'color' => 'success',
                'url' => 'https://www.gojek.com/gopay/',
                'nomor' => '089501157954'
            ],
            'mandiriva' => [
                'name' => 'Mandiri VA',
                'icon' => 'fa-university',
                'color' => 'danger',
                'url' => 'https://ibank.bankmandiri.co.id',
                'nomor' => '8895089501157954'
            ],
            'briva' => [
                'name' => 'BRI VA',
                'icon' => 'fa-university',
                'color' => 'primary',
                'url' => 'https://bri.co.id',
                'nomor' => '8895089501157954'
            ],
            'bcava' => [
                'name' => 'BCA VA',
                'icon' => 'fa-university',
                'color' => 'danger',
                'url' => 'https://bca.co.id',
                'nomor' => '8895089501157954'
            ]
        ];

        return $methods[$method] ?? $methods['qris'];
    }

    /**
     * Upload proof of payment (Customer)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function uploadProof(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload file
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fileName = time() . '_' . Auth::id() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/bukti'), $fileName);
        }

        $payment = Payment::findOrFail($request->payment_id);
        $payment->update([
            'bukti' => $fileName ?? null,
            'status' => 'pending',
        ]);

        // Update transaction status
        $transaction = Transaction::find($payment->transaction_id);
        if ($transaction) {
            $transaction->update(['status' => 'pending']);

            // Log activity
            $log = date('YmdHis') . '_customer_upload_proof';
            Log::create([
                'transaction_id' => $transaction->id,
                'log' => $log,
                'executor_id' => Auth::id(),
            ]);
        }

        return redirect()->route('customer.transactions')
                         ->with('success', 'Bukti pembayaran berhasil diupload! Menunggu verifikasi resepsionis.');
    }

    /**
     * Upload proof of payment (Receptionist)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function receptionisUploadProof(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload file
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fileName = time() . '_receptionis.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/bukti'), $fileName);
        }

        $payment = Payment::findOrFail($request->payment_id);
        $payment->update([
            'bukti' => $fileName ?? null,
            'status' => 'verified',
        ]);

        // Update transaction status
        $transaction = Transaction::find($payment->transaction_id);
        if ($transaction) {
            $transaction->update(['status' => 'verified']);

            // Log activity
            $log = date('YmdHis') . '_receptionist_verify_payment';
            Log::create([
                'transaction_id' => $transaction->id,
                'log' => $log,
                'executor_id' => Auth::id(),
            ]);
        }

        return redirect()->route('receptionis.reservations')
                         ->with('success', 'Bukti pembayaran berhasil diverifikasi!');
    }

    /**
     * Print transaction proof
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function transactionProofPrint($id)
    {
        $transaction = Transaction::with(['field.fieldType', 'payment', 'user'])
                                   ->findOrFail($id);
        
        return view('pdf.print-bukti', compact('transaction'));
    }
}