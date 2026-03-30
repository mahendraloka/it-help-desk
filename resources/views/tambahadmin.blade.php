@extends('layouts.admin')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Tambah Admin</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700">NIK</label>
            <input type="text" name="nik" value="{{ old('nik') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 mt-1" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Nama Teknisi</label>
            <input type="text" name="teknisi" value="{{ old('teknisi') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 mt-1" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Password</label>
            <input type="password" name="password"
                   class="w-full border border-gray-300 rounded px-3 py-2 mt-1" required>
        </div>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            Simpan
        </button>
    </form>
</div>
@endsection
