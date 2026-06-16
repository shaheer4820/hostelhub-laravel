<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Room;
use App\Models\Fee;
use App\Models\Complaint;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $totalStudents = Student::count();
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('occupied', '>', 0)->count();
        $availableRooms = Room::where('status', 'Available')->count();
        $pendingComplaints = Complaint::where('status', 'Pending')->count();
        $totalRevenue = Fee::where('status', 'Paid')->sum('amount');

        $recentStudents = Student::with('room')->orderBy('id', 'desc')->take(5)->get();
        $recentComplaints = Complaint::with('student')->orderBy('id', 'desc')->take(5)->get();

        $chartLabels = [];
        $chartData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $chartLabels[] = $date->format('M Y');
            $chartData[] = Fee::where('status', 'Paid')
                ->whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year)
                ->sum('amount');
        }

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalRooms',
            'occupiedRooms',
            'availableRooms',
            'pendingComplaints',
            'totalRevenue',
            'recentStudents',
            'recentComplaints',
            'chartLabels',
            'chartData'
        ));
    }
}
