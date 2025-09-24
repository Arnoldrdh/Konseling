@extends('layouts.konselor')

@section('title', 'Edit Profil')

@section('content')
<div class="max-w-3xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6 text-green-600">Edit Profil Konselor</h1>

    @if (session('success'))
        <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('konselor.profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:border-green-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:border-green-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold">No. Telepon</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:border-green-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold">Usia</label>
            <input type="number" name="usia" value="{{ old('usia', $user->usia) }}" required min="0"
                   class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:border-green-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold">Deskripsi</label>
            <textarea name="deskripsi" rows="5"
                      class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:border-green-500"
                      placeholder="Tuliskan deskripsi singkat tentang diri Anda...">{{ old('deskripsi', $user->deskripsi) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold">Foto Profil</label>
            <input type="file" name="photo" class="mt-2">
            @if ($user->photo_path)
                <div class="mt-3">
                    <img src="{{ $user->photo_url }}" alt="Foto Profil" class="w-24 h-24 rounded-full border">
                </div>
            @endif
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
