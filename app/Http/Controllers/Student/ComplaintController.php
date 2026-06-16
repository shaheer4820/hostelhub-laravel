<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Check if student exists
        if (!$user->student) {
            return view('student.complaints.index', ['complaints' => collect([])]);
        }
        
        $studentId = $user->student->id;
        $complaints = Complaint::where('student_id', $studentId)->orderBy('id', 'desc')->get();
        return view('student.complaints.index', compact('complaints'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $user = auth()->user();
        
        if (!$user->student) {
            return redirect()->back()->with('error', 'Student profile not found. Contact admin.');
        }

        Complaint::create([
            'student_id' => $user->student->id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'Pending',
            'created_at' => now(),
        ]);

        return redirect()->route('student.complaints.index')->with('success', 'Complaint submitted successfully!');
    }
}