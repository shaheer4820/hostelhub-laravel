<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        // FIXED: changed from latest() to orderBy('id', 'desc')
        $students = Student::with(['user', 'room'])->orderBy('id', 'desc')->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $rooms = Room::where('status', 'Available')->orWhere('status', 'Full')->get();
        return view('admin.students.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email|unique:users',
            'father_name' => 'required',
            'phone' => 'required',
            'admission_date' => 'required',
        ]);

        $user = User::create([
            'name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make('student123'),
            'role' => 'student',
        ]);

        $year = date('Y');
        $lastStudent = Student::whereYear('admission_date', $year)->count();
        $studentId = 'STU-' . $year . '-' . str_pad($lastStudent + 1, 3, '0', STR_PAD_LEFT);

        Student::create([
            'user_id' => $user->id,
            'room_id' => $request->room_id,
            'student_id' => $studentId,
            'full_name' => $request->full_name,
            'father_name' => $request->father_name,
            'cnic' => $request->cnic,
            'phone' => $request->phone,
            'address' => $request->address,
            'admission_date' => $request->admission_date,
            'status' => 'Active',
        ]);

        if ($request->room_id) {
            $room = Room::find($request->room_id);
            $room->occupied += 1;
            if (method_exists($room, 'updateStatus')) {
                $room->updateStatus();
            }
            $room->save();
        }

        return redirect()->route('admin.students.index')->with('success', 'Student added successfully!');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $rooms = Room::all();
        return view('admin.students.edit', compact('student', 'rooms'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        
        $student->update([
            'full_name' => $request->full_name,
            'father_name' => $request->father_name,
            'cnic' => $request->cnic,
            'phone' => $request->phone,
            'address' => $request->address,
            'admission_date' => $request->admission_date,
            'status' => $request->status,
        ]);

        if ($student->room_id != $request->room_id) {
            if ($student->room_id) {
                $oldRoom = Room::find($student->room_id);
                $oldRoom->occupied -= 1;
                if (method_exists($oldRoom, 'updateStatus')) {
                    $oldRoom->updateStatus();
                }
                $oldRoom->save();
            }
            
            if ($request->room_id) {
                $newRoom = Room::find($request->room_id);
                $newRoom->occupied += 1;
                if (method_exists($newRoom, 'updateStatus')) {
                    $newRoom->updateStatus();
                }
                $newRoom->save();
            }
            
            $student->room_id = $request->room_id;
            $student->save();
        }

        $student->user->update(['name' => $request->full_name]);

        return redirect()->route('admin.students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        
        if ($student->room_id) {
            $room = Room::find($student->room_id);
            $room->occupied -= 1;
            if (method_exists($room, 'updateStatus')) {
                $room->updateStatus();
            }
            $room->save();
        }
        
        $student->user->delete();
        
        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully!');
    }
}