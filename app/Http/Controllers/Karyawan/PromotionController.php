<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromotionController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $promotions = Promotion::latest()->paginate(10);

        return view('karyawan.promotions.index', compact('promotions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'discount_percent' => 'required|integer|min:0|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'code' => 'nullable|string|unique:promotions,code|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('promotions', 'public');
        }

        Promotion::create($validated);
        $this->logActivity('create', 'Promotion', null, "Membuat promo: {$validated['title']}");

        return redirect()->route('karyawan.promotions.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'discount_percent' => 'required|integer|min:0|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'code' => 'nullable|string|unique:promotions,code,' . $promotion->id . '|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($promotion->image) {
                Storage::disk('public')->delete($promotion->image);
            }
            $validated['image'] = $request->file('image')->store('promotions', 'public');
        }

        $promotion->update($validated);
        $this->logActivity('update', 'Promotion', $promotion->id, "Mengupdate promo: {$validated['title']}");

        return redirect()->route('karyawan.promotions.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function toggleStatus(Promotion $promotion)
    {
        $promotion->update(['is_active' => !$promotion->is_active]);
        $this->logActivity('toggle', 'Promotion', $promotion->id, "Mengubah status promo: {$promotion->title}");

        return back()->with('success', 'Status promo berhasil diubah.');
    }

    public function destroy(Promotion $promotion)
    {
        if ($promotion->image) {
            Storage::disk('public')->delete($promotion->image);
        }

        $this->logActivity('delete', 'Promotion', $promotion->id, "Menghapus promo: {$promotion->title}");
        $promotion->delete();

        return redirect()->route('karyawan.promotions.index')->with('success', 'Promo berhasil dihapus.');
    }
}
