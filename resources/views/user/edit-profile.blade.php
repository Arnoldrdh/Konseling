@extends('layouts.user')

@section('hide_footer',true)

@section('content')
<div class="max-w-xl mx-auto mt-10">
    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="border w-full mb-2">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="border w-full mb-2">

        <label>Usia</label>
        <input type="number" name="usia" value="{{ old('usia', $user->usia) }}" class="border w-full mb-2">

        <label>No HP</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="border w-full mb-2">

        <label>Foto Profil</label>
        <input type="file" name="photo" class="border w-full mb-4">

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
@endsection
