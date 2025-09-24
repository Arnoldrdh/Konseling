@extends('layouts.admin')

@section('title', 'Kelola Konselor')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Daftar Konselor</h2>

    <div class="bg-white rounded-lg shadow p-6">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                    <th class="p-2">#</th>
                    <th class="p-2">Nama</th>
                    <th class="p-2">Email</th>
                    <th class="p-2">Bergabung</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($konselors as $konselor)
                    <tr class="border-b text-sm">
                        <td class="p-2">{{ $loop->iteration }}</td>
                        <td class="p-2">{{ $konselor->name }}</td>
                        <td class="p-2">{{ $konselor->email }}</td>
                        <td class="p-2">{{ $konselor->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-gray-500 p-4">Tidak ada konselor</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $konselors->links() }}
        </div>
    </div>
@endsection
