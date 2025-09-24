@extends('layouts.admin')

@section('title', 'Kelola Jadwal Konseling')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Daftar Jadwal Konseling</h2>

    <div class="bg-white rounded-lg shadow p-6">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                    <th class="p-2">#</th>
                    <th class="p-2">User</th>
                    <th class="p-2">Konselor</th>
                    <th class="p-2">Topik</th>
                    <th class="p-2">Waktu</th>
                    <th class="p-2">Media</th>
                    <th class="p-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($schedules as $schedule)
                    <tr class="border-b text-sm">
                        <td class="p-2">{{ $loop->iteration }}</td>
                        <td class="p-2">{{ $schedule->user->name }}</td>
                        <td class="p-2">{{ $schedule->konselor->name }}</td>
                        <td class="p-2">{{ $schedule->topik }}</td>
                        <td class="p-2">
                            {{ $schedule->waktu_mulai->format('d M Y H:i') }} -
                            {{ $schedule->waktu_selesai->format('H:i') }}
                        </td>
                        <td class="p-2">{{ ucfirst($schedule->media) }}</td>
                        <td class="p-2">
                            <span class="text-xs px-2 py-1 rounded-full
                                @if($schedule->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($schedule->status === 'confirmed') bg-blue-100 text-blue-800
                                @elseif($schedule->status === 'completed') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif
                            ">
                                {{ ucfirst($schedule->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-gray-500 p-4">Tidak ada sesi konseling</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $schedules->links() }}
        </div>
    </div>
@endsection
