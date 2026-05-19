<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::with('assignedEmployee')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('tamu.complaints.index', compact('complaints'));
    }

    public function create()
    {
        $employees = User::karyawan()->where('is_active', true)->latest()->get();

        return view('tamu.complaints.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        $complaint = Complaint::create($validated);

        // Send notification to assigned employee
        Notification::create([
            'user_id' => $validated['assigned_to'],
            'type' => 'new_complaint',
            'message' => 'Pengaduan baru dari ' . Auth::user()->username . ': ' . $complaint->subject,
            'link' => route('karyawan.complaints.show', $complaint),
        ]);

        return redirect()->route('tamu.complaints.index')->with('success', 'Pengaduan berhasil dikirim.');
    }

    public function show(Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403);
        }

        // Mark as read if replied
        if ($complaint->status === 'replied') {
            $complaint->update(['status' => 'read']);
        }

        return view('tamu.complaints.show', compact('complaint'));
    }

    public function close(Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403);
        }

        $complaint->update(['status' => 'closed']);

        return redirect()->route('tamu.complaints.index')->with('success', 'Pengaduan telah ditutup.');
    }

    public function destroy(Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403);
        }

        $complaint->delete();

        return redirect()->route('tamu.complaints.index')->with('success', 'Pengaduan berhasil dihapus.');
    }
}
