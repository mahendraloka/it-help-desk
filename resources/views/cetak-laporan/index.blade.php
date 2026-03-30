@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Cetak Laporan</h2>

    <form method="GET" class="mb-6 flex flex-wrap gap-4">
        <div>
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="p-2 border rounded">
        </div>
        <div>
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="p-2 border rounded">
        </div>
        <div>
            <label>Grup</label>
            <select name="grup" class="p-2 border rounded">
                <option value="">Semua</option>
                <option value="Tribun" {{ request('grup') == 'Tribun' ? 'selected' : '' }}>Tribun</option>
                <option value="Kompas" {{ request('grup') == 'Kompas' ? 'selected' : '' }}>Kompas</option>
                <option value="Grid" {{ request('grup') == 'Grid' ? 'selected' : '' }}>Grid</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button formaction="{{ route('cetak.laporan.preview') }}" formtarget="preview-frame" class="bg-blue-600 text-white px-4 py-2 rounded">
                Preview
            </button>
            <button formaction="{{ route('cetak.laporan.download') }}" class="bg-green-600 text-white px-4 py-2 rounded">
                Download
            </button>
            <a href="{{ route('cetak-laporan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                Reset
            </a>
        </div>
    </form>

    <iframe name="preview-frame" class="w-full h-[600px] border rounded"></iframe>
</div>
@endsection
