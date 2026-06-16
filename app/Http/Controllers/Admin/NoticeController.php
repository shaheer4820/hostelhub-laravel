<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::orderBy('id', 'desc')->paginate(10);
        return view('admin.notices.index', compact('notices'));
    }

    public function create()
    {
        return view('admin.notices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string',
        ]);

        Notice::create([
            'title' => $request->title,
            'content' => $request->content,
            'posted_by' => auth()->user()->name ?? 'Admin',
            'created_at' => now(),
        ]);

        return redirect()->route('admin.notices.index')->with('success', 'Notice posted successfully!');
    }

    public function edit($id)
    {
        $notice = Notice::findOrFail($id);
        return view('admin.notices.edit', compact('notice'));
    }

    public function update(Request $request, $id)
    {
        $notice = Notice::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string',
        ]);

        $notice->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.notices.index')->with('success', 'Notice updated successfully!');
    }

    public function destroy($id)
    {
        Notice::findOrFail($id)->delete();
        return redirect()->route('admin.notices.index')->with('success', 'Notice deleted successfully!');
    }
}
