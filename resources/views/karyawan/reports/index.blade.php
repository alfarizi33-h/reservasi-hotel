@extends('layouts.karyawan')
@section('title', 'Laporan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-heading font-bold text-gray-900">Laporan</h2>
        <p class="text-gray-500 text-sm mt-1">Riwayat pemesanan yang telah selesai</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('karyawan.reports.export-pdf', request()->only('date_from', 'date_to')) }}" class="bg-red-600 text-white px-4 py-2 rounded-xl hover:bg-red-700 transition-colors text-sm font-medium flex items-center gap-2">
            <i class="fas fa-file-pdf"></i>Export PDF
        </a>
        <a href="{{ route('karyawan.reports.export-csv', request()->only('date_from', 'date_to')) }}" class="bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700 transition-colors text-sm font-medium flex items-center gap-2">
            <i class="fas fa-file-csv"></i>Export CSV
        </a>
    </div>
</div>

<div class="card-premium p-4 mb-6">
    <form method="GET" action="{{ route('karyawan.reports.index') }}" class="flex flex-wrap gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="input-premium py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="input-premium py-2 text-sm">
        </div>
        <div class="flex items-end">
            <button type="submit" class="btn-secondary py-2 px-4 text-sm"><i class="fas fa-filter mr-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="card-premium overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Nama Tamu</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Check-in</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Check-out</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Lama</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($reservations as $index => $r)
                <tr class="hover:bg-green-50/50 transition-colors {{ $index % 2 === 0 ? '' : 'bg-gray-50/50' }}">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $r->user->username }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-brand-green">{{ $r->kode_kamar }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $r->room->tipe }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $r->check_in->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $r->check_out->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $r->lama_malam }} malam</td>
                    <td class="px-6 py-4 text-sm font-semibold">Rp {{ number_format($r->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-chart-bar text-3xl mb-2 block"></i>Belum ada laporan</td></tr>
                @endforelse
            </tbody>
            <tfoot class="bg-brand-green/5">
                <tr>
                    <td colspan="7" class="px-6 py-4 text-sm font-semibold text-right text-gray-700">Total Pendapatan:</td>
                    <td class="px-6 py-4 text-sm font-bold text-brand-green">Rp {{ number_format($reservations->sum('total'), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
