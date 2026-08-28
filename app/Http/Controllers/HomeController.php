<?php

namespace App\Http\Controllers;

use App\Models\FieldType;
use App\Models\VenueFacility;
use App\Models\Transaction;
use App\Models\Field;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil semua field types dengan relasi fields
        $fieldTypes = FieldType::with('fields')->get();
        $venueFacilities = VenueFacility::where('is_available', true)->get();
        
        return view('landing', compact('fieldTypes', 'venueFacilities'));
    }

    public function admin()
    {
        if (auth()->user()->role != 'admin') {
            return redirect('/home')->with('error', 'Anda tidak memiliki akses sebagai admin.');
        }

        // Statistics
        $totalBookings = Transaction::count();
        $pendingPayments = Transaction::where('status', 'pending')->count();
        $totalRevenue = Transaction::where('status', 'done')->sum('total_price');
        $availableFields = Field::where('status', 'a')->count();
        $totalFieldTypes = FieldType::count();
        $totalFacilities = VenueFacility::count();
        $totalUsers = User::count();
        $completedBookings = Transaction::where('status', 'done')->count();

        // Chart Data - Monthly Revenue
        $monthlyRevenue = Transaction::where('status', 'done')
            ->select(DB::raw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(total_price) as total'))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        $chartLabels = [];
        $chartData = [];
        foreach ($monthlyRevenue as $item) {
            $monthName = date('F', mktime(0, 0, 0, $item->month, 1));
            $chartLabels[] = $monthName . ' ' . $item->year;
            $chartData[] = $item->total;
        }

        // Chart Data - Booking Status
        $statusCounts = Transaction::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        $statusLabels = [];
        $statusData = [];
        $statusColors = [];
        $statusColorMap = [
            'pending' => '#ffc107',
            'verified' => '#0dcaf0',
            'process' => '#0d6efd',
            'done' => '#198754',
            'failed' => '#dc3545',
            'rejected' => '#dc3545'
        ];
        $statusLabelMap = [
            'pending' => 'Menunggu',
            'verified' => 'Diverifikasi',
            'process' => 'Diproses',
            'done' => 'Selesai',
            'failed' => 'Gagal',
            'rejected' => 'Ditolak'
        ];

        foreach ($statusCounts as $item) {
            $statusLabels[] = $statusLabelMap[$item->status] ?? $item->status;
            $statusData[] = $item->total;
            $statusColors[] = $statusColorMap[$item->status] ?? '#6c757d';
        }

        return view('admin.dashboard', compact(
            'totalBookings',
            'pendingPayments',
            'totalRevenue',
            'availableFields',
            'totalFieldTypes',
            'totalFacilities',
            'totalUsers',
            'completedBookings',
            'chartLabels',
            'chartData',
            'statusLabels',
            'statusData',
            'statusColors'
        ));
    }
}