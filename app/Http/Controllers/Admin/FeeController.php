<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Models\Student;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index()
    {
        $fees = Fee::with('student')->orderBy('id', 'desc')->paginate(10);
        return view('admin.fees.index', compact('fees'));
    }

    public function create()
    {
        $students = Student::where('status', 'Active')->get();
        return view('admin.fees.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric',
            'month' => 'required',
            'year' => 'required|integer',
            'due_date' => 'required|date',
            'status' => 'required',
        ]);

        Fee::create([
            'student_id' => $request->student_id,
            'amount' => $request->amount,
            'month' => $request->month,
            'year' => $request->year,
            'due_date' => $request->due_date,
            'status' => $request->status,
            'payment_date' => $request->status == 'Paid' ? date('Y-m-d') : null,
        ]);

        return redirect()->route('admin.fees.index')->with('success', 'Fee record added successfully!');
    }

    public function edit($id)
    {
        $fee = Fee::findOrFail($id);
        $students = Student::where('status', 'Active')->get();
        return view('admin.fees.edit', compact('fee', 'students'));
    }

    public function update(Request $request, $id)
    {
        $fee = Fee::findOrFail($id);
        
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric',
            'month' => 'required',
            'year' => 'required|integer',
            'due_date' => 'required|date',
            'status' => 'required',
        ]);

        $fee->update([
            'student_id' => $request->student_id,
            'amount' => $request->amount,
            'month' => $request->month,
            'year' => $request->year,
            'due_date' => $request->due_date,
            'status' => $request->status,
            'payment_date' => $request->status == 'Paid' ? date('Y-m-d') : null,
        ]);

        return redirect()->route('admin.fees.index')->with('success', 'Fee record updated successfully!');
    }

    public function destroy($id)
    {
        $fee = Fee::findOrFail($id);
        $fee->delete();
        
        return redirect()->route('admin.fees.index')->with('success', 'Fee record deleted successfully!');
    }
}