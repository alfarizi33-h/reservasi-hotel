@extends('layouts.karyawan')
@section('title', 'Activity Log')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-heading font-bold text-gray-900">Activity Log</h2>
    <p class="text-gray-500 text-sm mt-1">Riwayat aktivitas semua karyawan</p>
</div>

<div class="card-premium p-4 mb-6">
    <form method="GET" action="{{ route('karyawan.activity-logs.index') }}" class="flex flex-wrap gap-3">
        <select name="user_id" class="input-premium py-2 text-sm">
            <option value="">Semua Karyawan</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->username }}</option>
            @endforeach
        </select>
        <select name="action" class="input-premium py-2 text-sm">
            <option value="">Semua Aksi</option>
            <option value="create" {{ request('action') === 'create' ? 'selected' : '' }}>Create</option>
            <option value="update" {{ request('action') === 'update' ? 'selected' : '' }}>Update</option>
            <option value="delete" {{ request('action') === 'delete' ? 'selected' : '' }}>Delete</option>
            <option value="confirm" {{ request('action') === 'confirm' ? 'selected' : '' }}>Confirm</option>
            <option value="reject" {{ request('action') === 'reject' ? 'selected' : '' }}>Reject</option>
        </select>
        <button type="submit" class="btn-secondary py-2 px-4 text-sm"><i class="fas fa-filter mr-1"></i>Filter</button>
    </form>
</div>

<div class="card-premium overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Waktu</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Karyawan</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Deskripsi</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logs as $log)
                <tr class="hover:bg-green-50/50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-brand-green/10 flex items-center justify-center">
                                <span class="text-xs font-semibold text-brand-green">{{ strtoupper(substr($log->user->username, 0, 1)) }}</span>
                            </div>
                            <span class="text-sm font-medium">{{ $log->user->username }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $colors = ['create' => 'green', 'update' => 'blue', 'delete' => 'red', 'confirm' => 'emerald', 'reject' => 'yellow', 'message' => 'purple', 'toggle' => 'indigo'];
                            $color = $colors[$log->action] ?? 'gray';
                        @endphp
                        <span class="px-2 py-1 text-xs font-semibold bg-{{ $color }}-100 text-{{ $color }}-700 rounded-full uppercase">{{ $log->action }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 hidden md:table-cell max-w-xs truncate">{{ $log->description }}</td>
                    <td class="px-6 py-4 text-sm text-gray-400 font-mono hidden lg:table-cell">{{ $log->ip_address }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-history text-3xl mb-2 block"></i>Belum ada aktivitas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())<div class="p-4 border-t border-gray-100">{{ $logs->links() }}</div>@endif
</div>
@endsection
