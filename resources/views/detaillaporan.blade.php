@extends('layouts.admin')

@section('content')
<div class="min-h-screen flex items-center justify-center px-6 bg-gray-100">
    <div class="max-w-3xl w-full bg-white rounded-lg shadow-lg p-6">
        <div class="border-b pb-4 mb-4">
            <h2 class="text-2xl font-semibold text-gray-800">Detail Laporan</h2>
            <p class="text-sm text-gray-500">No.: {{ $ticket->invoice_number }}</p>
        </div>

        <div class="space-y-4">
            @foreach ([ 
                'Nama' => $ticket->nama, 
                'Barang' => ucwords($ticket->barang), 
                'Tanggal' => $ticket->tanggal, 
                'Email' => $ticket->email, 
                'Nomor WA' => '<a href="https://wa.me/' . preg_replace('/\D/', '', $ticket->nomor) . '" target="_blank" class="text-green-500 hover:text-green-700 flex items-center space-x-1">
                    <img src="' . asset('images/wa.png') . '" alt="WhatsApp" class="w-7 h-7">
                    <span>WhatsApp</span>
                </a>',
                'Grup' => $ticket->grup, 
                'Teknisi' => $ticket->admin->teknisi ?? 'Belum ditentukan', 
            ] as $label => $value)
                <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg">
                    <span class="text-gray-600 font-medium">{{ $label }}</span>
                    <span class="text-gray-900 font-semibold">{!! $value !!}</span>
                </div>
            @endforeach

            <div class="flex flex-col bg-gray-50 p-3 rounded-lg">
                <span class="text-gray-600 font-medium">Kendala</span>
                <textarea class="text-gray-900 font-semibold bg-white border border-gray-300 rounded-md px-3 py-2 text-sm w-full resize-none" rows="4" readonly>{{ ucwords($ticket->kendala) }}</textarea>
            </div>
        </div>

        <!-- FORM STATUS -->
        <form method="POST" action="{{ route('update.status', $ticket->id) }}" class="mt-6" id="statusForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">

            <!-- FORM TAMBAHAN (di atas status) -->
            <div class="space-y-6 mb-6">
                <div>
                    <label for="analisis" class="block text-gray-700 font-medium">Analisis Penyebab Kerusakan</label>
                    <textarea name="analisis" id="analisis" rows="4" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('analisis', $ticket->analisis) }}</textarea>
                </div>

                <div>
                    <label for="tindakan" class="block text-gray-700 font-medium">Tindakan Perbaikan / Penggantian</label>
                    <textarea name="tindakan" id="tindakan" rows="4" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('tindakan', $ticket->tindakan) }}</textarea>
                </div>

                <div>
                    <label for="rekomendasi" class="block text-gray-700 font-medium">Rekomendasi Teknis</label>
                    <textarea name="rekomendasi" id="rekomendasi" rows="4" class="w-full p-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('rekomendasi', $ticket->rekomendasi) }}</textarea>
                </div>
            </div>

            <!-- Status -->
            <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                <label class="text-gray-600 font-medium">Status</label>
                <select name="status" class="bg-white border border-gray-300 rounded-md px-3 py-2 text-gray-700">
                    <option value="Diterima" {{ $ticket->status === 'Diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="Diproses" {{ $ticket->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Selesai" {{ $ticket->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <!-- Tombol -->
            <div class="mt-6 flex justify-end space-x-3 border-t pt-4">
                <button type="button" class="bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-blue-700" onclick="confirmSubmission()">
                    Simpan
                </button>
                <button 
                    type="button" 
                    class="bg-green-600 text-white font-semibold px-6 py-2 rounded-lg shadow-md hover:bg-green-700 transition" 
                    onclick="submitPrintForm()">
                    🖨 Print
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmSubmission() {
        Swal.fire({
            title: "Apakah Anda yakin?",
            text: "Perubahan status dan laporan akan disimpan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, Simpan!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('statusForm').submit();
            }
        });
    }

    function submitPrintForm() {
        const idAdmin = "{{ $ticket->id_admin }}";
        if (!idAdmin || idAdmin.trim() === '') {
            Swal.fire({
                title: 'Tiket Belum Diambil!',
                text: 'Teknisi belum ditentukan. Masak mau nyetak laporan.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Submit form untuk print preview
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('print.preview') }}";
        form.target = '_blank';

        // Tambahkan CSRF token
        let csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = "{{ csrf_token() }}";
        form.appendChild(csrfToken);

        // Tambahkan ticket_id dan data lain jika perlu
        let ticketId = document.createElement('input');
        ticketId.type = 'hidden';
        ticketId.name = 'ticket_id';
        ticketId.value = "{{ $ticket->id }}";
        form.appendChild(ticketId);

        // Submit form
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endsection
