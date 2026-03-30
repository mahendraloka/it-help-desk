@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow-lg mt-8">
        <h1 class="text-2xl font-semibold text-center mb-6">Form Laporan Tiket</h1>

        <!-- Form untuk input analisis, tindakan, rekomendasi -->
        <form action="{{ route('print.preview') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">

            <div>
                <label for="analisis" class="block text-gray-700 font-medium">Analisis Penyebab Kerusakan</label>
                <textarea name="analisis" id="analisis" rows="4" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('analisis') }}</textarea>
            </div>

            <div>
                <label for="tindakan" class="block text-gray-700 font-medium">Tindakan Perbaikan / Penggantian</label>
                <textarea name="tindakan" id="tindakan" rows="4" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('tindakan') }}</textarea>
            </div>

            <div>
                <label for="rekomendasi" class="block text-gray-700 font-medium">Rekomendasi Teknis</label>
                <textarea name="rekomendasi" id="rekomendasi" rows="4" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('rekomendasi') }}</textarea>
            </div>

            <div class="flex justify-center space-x-4 mt-6">
                <form action="{{ route('print.download') }}" method="POST" target="_blank" class="w-full md:w-auto">
                    @csrf
                    <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                    <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition w-full md:w-auto">
                        ⬇️ Download PDF
                    </button>
                </form>
            </div>
        </form>
    </div>
@endsection
