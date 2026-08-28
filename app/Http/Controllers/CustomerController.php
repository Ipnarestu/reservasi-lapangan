<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Payment;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of all customers.
     */
    public function index()
    {
        $customers = User::where('role', 'customer')
            ->withCount(['transactions' => function($query) {
                $query->where('status', 'done');
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Statistik tambahan
        $totalCustomers = User::where('role', 'customer')->count();
        $activeCustomers = User::where('role', 'customer')
            ->whereHas('transactions', function($query) {
                $query->where('created_at', '>=', now()->subDays(30));
            })
            ->count();
        $totalRevenue = Transaction::where('status', 'done')->sum('total_price');
        
        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers',
            'activeCustomers',
            'totalRevenue'
        ));
    }

    /**
     * Display the specified customer details.
     */
    public function show($id)
    {
        $customer = User::with([
            'transactions' => function($query) {
                $query->orderBy('created_at', 'desc')->limit(10);
            },
            'transactions.field',
            'transactions.field.fieldType',
            'transactions.payment'
        ])->findOrFail($id);
        
        // Statistik customer
        $totalBookings = Transaction::where('user_id', $customer->id)->count();
        $completedBookings = Transaction::where('user_id', $customer->id)
            ->where('status', 'done')
            ->count();
        $totalSpent = Transaction::where('user_id', $customer->id)
            ->where('status', 'done')
            ->sum('total_price');
        $pendingBookings = Transaction::where('user_id', $customer->id)
            ->where('status', 'pending')
            ->count();
        
        return view('admin.customers.show', compact(
            'customer',
            'totalBookings',
            'completedBookings',
            'totalSpent',
            'pendingBookings'
        ));
    }

    /**
     * Show the form for editing customer.
     */
    public function edit($id)
    {
        $customer = User::findOrFail($id);
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:15',
        ]);

        $customer = User::findOrFail($id);
        $customer->update($request->all());

        return redirect()->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    /**
     * Remove the specified customer.
     */
    public function destroy($id)
    {
        $customer = User::findOrFail($id);
        
        // Hapus semua data terkait
        Transaction::where('user_id', $customer->id)->delete();
        Payment::where('user_id', $customer->id)->delete();
        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil dihapus!');
    }

    /**
     * Display all transactions of a customer.
     */
    public function transactions($id)
    {
        $customer = User::findOrFail($id);
        $transactions = Transaction::with(['field.fieldType', 'payment'])
            ->where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.customers.transactions', compact('customer', 'transactions'));
    }
}