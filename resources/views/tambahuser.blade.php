@extends('layouts.admin')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Tambah Karyawan</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('user.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="nik" class="block text-gray-700">NIK</label>
            <input type="text" name="nik" id="nik" value="{{ old('nik') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 mt-1" required>
        </div>

        <div class="mb-4">
            <label for="nama" class="block text-gray-700">Nama</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 mt-1" required>
        </div>

        <div class="mb-6">
            <label for="grup" class="block text-gray-700">Grup</label>
            <select name="grup" id="grup"
                    class="w-full border border-gray-300 rounded px-3 py-2 mt-1" required>
                <option value="">-- Pilih Grup --</option>
                <option value="Tribun" {{ old('grup') == 'Tribun' ? 'selected' : '' }}>Tribun</option>
                <option value="Grid" {{ old('grup') == 'Grid' ? 'selected' : '' }}>Grid</option>
                <option value="Kompas" {{ old('grup') == 'Kompas' ? 'selected' : '' }}>Kompas</option>
            </select>
        </div>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            Simpan
        </button>
    </form>
</div>
@endsection
