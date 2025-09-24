@extends('layouts.admin') {{-- ganti jika kamu pakai layout lain --}}

@section('title', 'Edit Profil')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Edit Profil Admin</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-1 w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Usia</label>
            <input type="number" name="usia" value="{{ old('usia', $user->usia) }}" class="mt-1 w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">No. HP</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1 w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Foto</label>
            <input type="file" name="photo" class="mt-1 w-full">
            @if ($user->photo_path)
                <img src="{{ $user->photo_url }}" alt="Foto Admin" class="mt-2 w-20 h-20 rounded-full">
            @endif
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection
