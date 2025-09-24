@extends('layouts.admin')

@section('title', 'Kelola Konselor-requests')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Daftar Konselor Request</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                    <th class="p-2">#</th>
                    <th class="p-2">Nama</th>
                    <th class="p-2">Email</th>
                    <th class="p-2">Bergabung</th>
                    <th class="p-2">Berkas</th>
                    <th class="p-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($konselors as $konselor)
                    <tr class="border-b text-sm">
                        <td class="p-2">{{ $loop->iteration }}</td>
                        <td class="p-2">{{ $konselor->user->name ?? '-' }}</td>
                        <td class="p-2">{{ $konselor->user->email ?? '-' }}</td>
                        <td class="p-2">{{ $konselor->user->created_at->format('d M Y') ?? '-' }}</td>
                        <td>
                            @if ($konselor->berkas_pendukung)
                                <a href="{{ route('admin.konselor-requests.download', $konselor->id) }}" class="text-blue-600 underline">Download Berkas</a>
                            @else
                                Tidak ada
                            @endif
                        </td>
                        <td class="p-2 flex gap-2">
                            <form action="{{ route('admin.konselor-requests.status', $konselor->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" name="status" value="accepted" class="px-2 py-1 bg-green-500 text-white rounded text-xs">Terima</button>
                            </form>
                            <form action="{{ route('admin.konselor-requests.status', $konselor->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" name="status" value="rejected" class="px-2 py-1 bg-red-500 text-white rounded text-xs">Tolak</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 p-4">Tidak ada konselor</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $konselors->links() }}
        </div>
    </div>
@endsection
