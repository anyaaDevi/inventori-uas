@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold">Activity Logs</h1>
        <a href="{{ route('admin.dashboard') }}"
           class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
            ⬅ Kembali
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">User</th>
                    <th class="px-6 py-3 text-left">Aktivitas</th>
                    <th class="px-6 py-3 text-left">Objek</th>
                    <th class="px-6 py-3 text-left">Deskripsi</th>
                    <th class="px-6 py-3 text-center">Waktu</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50">

                    {{-- User --}}
                    <td class="px-6 py-4 flex items-center gap-3">
                        <img
                            src="https://ui-avatars.com/api/?name={{ optional($log->causer)->name ?? 'System' }}"
                            class="w-9 h-9 rounded-full"
                        >
                        <span>
                            {{ optional($log->causer)->name ?? 'System' }}
                        </span>
                    </td>

                    {{-- Action --}}
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs rounded-full
                            @if(str_contains(strtolower($log->description), 'menambahkan'))
                                bg-green-100 text-green-700
                            @elseif(str_contains(strtolower($log->description), 'mengubah'))
                                bg-yellow-100 text-yellow-700
                            @elseif(str_contains(strtolower($log->description), 'menghapus'))
                                bg-red-100 text-red-700
                            @else
                                bg-gray-100 text-gray-700
                            @endif
                        ">
                            {{ strtoupper(explode(' ', $log->description)[0]) }}
                        </span>
                    </td>

                    {{-- Object --}}
                    <td class="px-6 py-4">
                        {{ class_basename($log->subject_type) ?? '-' }}
                    </td>

                    {{-- Description --}}
                    <td class="px-6 py-4 text-gray-700">
                        {{ $log->description }}
                    </td>

                    {{-- Time --}}
                    <td class="px-6 py-4 text-center text-gray-500">
                        {{ $log->created_at->format('d M Y H:i') }}
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        Belum ada activity logs
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div>
        {{ $logs->links() }}
    </div>

</div>
@endsection
