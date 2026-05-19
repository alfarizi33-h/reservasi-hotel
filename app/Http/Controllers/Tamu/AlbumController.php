<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::with('reservation')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('tamu.albums.index', compact('albums'));
    }

    public function create()
    {
        $reservations = Reservation::where('user_id', Auth::id())
            ->where('status_reservasi', 'selesai')
            ->latest()
            ->get();

        return view('tamu.albums.create', compact('reservations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'reservation_id' => 'nullable|exists:reservations,id',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('albums', 'public');
        }

        $validated['user_id'] = Auth::id();
        $validated['is_public'] = true;

        Album::create($validated);

        return redirect()->route('tamu.albums.index')->with('success', 'Foto berhasil ditambahkan ke album.');
    }

    public function show(Album $album)
    {
        if ($album->user_id !== Auth::id()) {
            abort(403);
        }

        return view('tamu.albums.show', compact('album'));
    }

    public function edit(Album $album)
    {
        if ($album->user_id !== Auth::id()) {
            abort(403);
        }

        $reservations = Reservation::where('user_id', Auth::id())
            ->where('status_reservasi', 'selesai')
            ->latest()
            ->get();

        return view('tamu.albums.edit', compact('album', 'reservations'));
    }

    public function update(Request $request, Album $album)
    {
        if ($album->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'reservation_id' => 'nullable|exists:reservations,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            Storage::disk('public')->delete($album->photo);
            $validated['photo'] = $request->file('photo')->store('albums', 'public');
        }

        $album->update($validated);

        return redirect()->route('tamu.albums.index')->with('success', 'Album berhasil diperbarui.');
    }

    public function destroy(Album $album)
    {
        if ($album->user_id !== Auth::id()) {
            abort(403);
        }

        Storage::disk('public')->delete($album->photo);
        $album->delete();

        return redirect()->route('tamu.albums.index')->with('success', 'Foto berhasil dihapus dari album.');
    }
}
