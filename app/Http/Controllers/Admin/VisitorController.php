<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\Student;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        $query = Visitor::with('student')->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('visitor_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('relation', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('student_id', 'like', "%{$search}%");
                    });
            });
        }

        $visitors = $query->paginate(10)->withQueryString();

        return view('admin.visitors.index', compact('visitors'));
    }

    public function create()
    {
        $students = Student::where('status', 'Active')->orderBy('full_name')->get();
        return view('admin.visitors.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'visitor_name' => 'required|string|max:100',
            'relation' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'visit_date' => 'required|date',
            'entry_time' => 'required',
            'exit_time' => 'nullable',
        ]);

        Visitor::create($request->only([
            'student_id', 'visitor_name', 'relation', 'phone',
            'visit_date', 'entry_time', 'exit_time',
        ]));

        return redirect()->route('admin.visitors.index')->with('success', 'Visitor added successfully!');
    }

    public function edit($id)
    {
        $visitor = Visitor::findOrFail($id);
        $students = Student::where('status', 'Active')->orderBy('full_name')->get();
        return view('admin.visitors.edit', compact('visitor', 'students'));
    }

    public function update(Request $request, $id)
    {
        $visitor = Visitor::findOrFail($id);

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'visitor_name' => 'required|string|max:100',
            'relation' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'visit_date' => 'required|date',
            'entry_time' => 'required',
            'exit_time' => 'nullable',
        ]);

        $visitor->update($request->only([
            'student_id', 'visitor_name', 'relation', 'phone',
            'visit_date', 'entry_time', 'exit_time',
        ]));

        return redirect()->route('admin.visitors.index')->with('success', 'Visitor updated successfully!');
    }

    public function destroy($id)
    {
        Visitor::findOrFail($id)->delete();
        return redirect()->route('admin.visitors.index')->with('success', 'Visitor deleted successfully!');
    }
}
