@extends('layouts.karyawan')
@section('title', 'Housekeeping')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-heading font-bold text-gray-900">Housekeeping</h2>
    <p class="text-gray-500 text-sm mt-1">Kelola kebersihan dan status kamar</p>
</div>

<div class="card-premium p-4 mb-6">
    <form method="GET" action="{{ route('karyawan.housekeeping.index') }}" class="flex flex-wrap gap-3">
        <select name="status" class="input-premium py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="bersih" {{ request('status') === 'bersih' ? 'selected' : '' }}>Bersih</option>
            <option value="kotor" {{ request('status') === 'kotor' ? 'selected' : '' }}>Kotor</option>
            <option value="sedang_dibersihkan" {{ request('status') === 'sedang_dibersihkan' ? 'selected' : '' }}>Sedang Dibersihkan</option>
            <option value="perlu_perbaikan" {{ request('status') === 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
        </select>
        <button type="submit" class="btn-secondary py-2 px-4 text-sm"><i class="fas fa-filter mr-1"></i>Filter</button>
    </form>
</div>

<!-- Quick Update Form -->
<div class="card-premium p-6 mb-6">
    <h3 class="text-lg font-heading font-bold text-gray-900 mb-4">Update Status Kamar</h3>
    <form method="POST" action="{{ route('karyawan.housekeeping.store') }}" class="flex flex-wrap gap-4 items-end">
        @csrf
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-medium text-gray-500 mb-1">Pilih Kamar</label>
            <select name="room_id" required class="input-premium py-2 text-sm">
                <option value="">Pilih kamar...</option>
                @foreach(App\Models\Room::all() as $room)
                    <option value="{{ $room->id }}">{{ $room->kode_kamar }} - {{ $room->tipe }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select name="status" required class="input-premium py-2 text-sm">
                <option value="bersih">Bersih</option>
                <option value="kotor">Kotor</option>
                <option value="sedang_dibersihkan">Sedang Dibersihkan</option>
                <option value="perlu_perbaikan">Perlu Perbaikan</option>
            </select>
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-xs font-medium text-gray-500 mb-1">Petugas</label>
            <select name="assigned_to" class="input-premium py-2 text-sm">
                <option value="">Pilih petugas...</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->username }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-medium text-gray-500 mb-1">Catatan</label>
            <input type="text" name="notes" class="input-premium py-2 text-sm" placeholder="Catatan opsional">
        </div>
        <button type="submit" class="btn-primary py-2 px-6 text-sm">Update</button>
    </form>
</div>

<!-- Status Grid -->
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
    @foreach(App\Models\Room::all() as $room)
        @php
            $hk = $room->housekeeping;
            $statusColors = [
                'bersih' => 'bg-green-100 border-green-300 text-green-800',
                'kotor' => 'bg-red-100 border-red-300 text-red-800',
                'sedang_dibersihkan' => 'bg-yellow-100 border-yellow-300 text-yellow-800',
                'perlu_perbaikan' => 'bg-orange-100 border-orange-300 text-orange-800',
            ];
            $statusIcons = [
                'bersih' => 'fa-check-circle',
                'kotor' => 'fa-exclamation-circle',
                'sedang_dibersihkan' => 'fa-broom',
                'perlu_perbaikan' => 'fa-wrench',
            ];
            $currentStatus = $hk?->status ?? 'bersih';
        @endphp
        <div class="card-premium p-4 text-center border-2 {{ $statusColors[$currentStatus] }} cursor-pointer hover:shadow-lg transition-all"
             @click="document.getElementById('hkModal{{ $room->id }}').classList.remove('hidden')">
            <div class="text-2xl mb-2"><i class="fas {{ $statusIcons[$currentStatus] }}"></i></div>
            <p class="font-bold text-sm">{{ $room->kode_kamar }}</p>
            <p class="text-xs mt-1">{{ ucfirst(str_replace('_', ' ', $currentStatus)) }}</p>
        </div>

        <!-- Quick Edit Modal -->
        <div id="hkModal{{ $room->id }}" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm">
                <h3 class="text-lg font-heading font-bold text-gray-900 mb-4">{{ $room->kode_kamar }}</h3>
                <form method="POST" action="{{ route('karyawan.housekeeping.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="input-premium">
                            <option value="bersih" {{ $currentStatus === 'bersih' ? 'selected' : '' }}>Bersih</option>
                            <option value="kotor" {{ $currentStatus === 'kotor' ? 'selected' : '' }}>Kotor</option>
                            <option value="sedang_dibersihkan" {{ $currentStatus === 'sedang_dibersihkan' ? 'selected' : '' }}>Sedang Dibersihkan</option>
                            <option value="perlu_perbaikan" {{ $currentStatus === 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                        </select>
                    </div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label><textarea name="notes" rows="2" class="input-premium resize-none">{{ $hk?->notes }}</textarea></div>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="document.getElementById('hkModal{{ $room->id }}').classList.add('hidden')" class="px-4 py-2 bg-gray-200 rounded-xl">Batal</button>
                        <button type="submit" class="btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
