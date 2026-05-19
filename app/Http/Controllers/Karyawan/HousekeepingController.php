<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Housekeeping;
use App\Models\Room;
use App\Models\User;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;

class HousekeepingController extends Controller
{
    use LogsActivity;

    public function index(Request $request)
    {
        $query = Housekeeping::with(['room', 'assignedTo']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $housekeeping = $query->latest()->paginate(15);
        $employees = User::karyawan()->get();

        return view('karyawan.housekeeping.index', compact('housekeeping', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'status' => 'required|in:bersih,kotor,sedang_dibersihkan,perlu_perbaikan',
            'assigned_to' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:500',
        ]);

        Housekeeping::updateOrCreate(
            ['room_id' => $validated['room_id']],
            $validated
        );

        $this->logActivity('update', 'Housekeeping', $validated['room_id'], "Update housekeeping kamar");

        return back()->with('success', 'Status housekeeping berhasil diperbarui.');
    }

    public function destroy(Housekeeping $housekeeping)
    {
        $this->logActivity('delete', 'Housekeeping', $housekeeping->room_id, "Hapus housekeeping");
        $housekeeping->delete();

        return back()->with('success', 'Data housekeeping dihapus.');
    }
}
