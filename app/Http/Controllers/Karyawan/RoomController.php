<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_kamar', 'like', '%'.$request->search.'%')
                    ->orWhere('tipe', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rooms = $query->latest()->paginate(10);

        return view('karyawan.rooms.index', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kamar' => 'required|unique:rooms,kode_kamar|max:20',
            'tipe' => 'required|in:Standard,Deluxe,Suite,Family',
            'bed' => 'required|in:Single,Double',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:kosong,terisi',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('rooms', 'public');
        }

        Room::create($validated);

        return redirect()->route('karyawan.rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'kode_kamar' => 'required|unique:rooms,kode_kamar,'.$room->id.'|max:20',
            'tipe' => 'required|in:Standard,Deluxe,Suite,Family',
            'bed' => 'required|in:Single,Double',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:kosong,terisi',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($room->foto) {
                Storage::disk('public')->delete($room->foto);
            }
            $validated['foto'] = $request->file('foto')->store('rooms', 'public');
        }

        $room->update($validated);

        return redirect()->route('karyawan.rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->foto) {
            Storage::disk('public')->delete($room->foto);
        }

        $room->delete();

        return redirect()->route('karyawan.rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }
}
