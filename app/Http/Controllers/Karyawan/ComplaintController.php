<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['user', 'assignedEmployee']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->search . '%')
                    ->orWhereHas('user', function ($q) use ($request) {
                        $q->where('username', 'like', '%' . $request->search . '%');
                    });
            });
        }

        $complaints = $query->latest()->paginate(15);

        return view('karyawan.complaints.index', compact('complaints'));
    }

    public function show(Complaint $complaint)
    {
        // Mark as read
        if ($complaint->status === 'pending') {
            $complaint->update(['status' => 'read']);
        }

        return view('karyawan.complaints.show', compact('complaint'));
    }

    public function reply(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'reply_message' => 'required|string|max:2000',
        ]);

        $complaint->update([
            'reply_message' => $validated['reply_message'],
            'replied_at' => now(),
            'status' => 'replied',
        ]);

        // Send notification to tamu
        Notification::create([
            'user_id' => $complaint->user_id,
            'type' => 'complaint_replied',
            'message' => 'Pengaduan "' . $complaint->subject . '" telah dibalas oleh karyawan.',
            'link' => route('tamu.complaints.show', $complaint),
        ]);

        return redirect()->route('karyawan.complaints.show', $complaint)->with('success', 'Balasan berhasil dikirim.');
    }

    public function close(Complaint $complaint)
    {
        $complaint->update(['status' => 'closed']);

        return redirect()->route('karyawan.complaints.index')->with('success', 'Pengaduan telah ditutup.');
    }

    public function destroy(Complaint $complaint)
    {
        $complaint->delete();

        return redirect()->route('karyawan.complaints.index')->with('success', 'Pengaduan berhasil dihapus.');
    }
}
