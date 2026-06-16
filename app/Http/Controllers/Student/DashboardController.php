<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Fee;
use App\Models\Notice;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'student') {
            abort(403, 'Unauthorized');
        }

        $user = auth()->user();
        $student = $user->student;

        if (!$student) {
            return view('student.dashboard', [
                'student' => null,
                'fees' => collect([]),
                'pendingComplaintsCount' => 0,
                'recentComplaints' => collect([]),
                'latestNotices' => Notice::orderBy('id', 'desc')->take(3)->get(),
            ]);
        }

        $student->load('room');

        $fees = Fee::where('student_id', $student->id)->orderBy('id', 'desc')->get();
        $pendingComplaintsCount = Complaint::where('student_id', $student->id)
            ->where('status', 'Pending')
            ->count();
        $recentComplaints = Complaint::where('student_id', $student->id)
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();
        $latestNotices = Notice::orderBy('id', 'desc')->take(3)->get();

        return view('student.dashboard', compact(
            'student',
            'fees',
            'pendingComplaintsCount',
            'recentComplaints',
            'latestNotices'
        ));
    }
}
