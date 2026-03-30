@extends('layouts.app')

@section('content')
<!-- Container utama dengan tinggi minimal layar dan pusatkan konten -->
<div class="min-h-screen flex justify-center p-6 w-full">
    <!-- Card utama untuk daftar laporan -->
    <div class="w-full max-w-4xl bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Daftar Laporan</h2>

        @php
            $statusOrder = ['Belum Diproses', 'Diterima', 'Diproses', 'Selesai'];
            $sortedTickets = $tickets->sortBy(function ($ticket) use ($statusOrder) {
                return array_search($ticket->status ?? 'Belum Diproses', $statusOrder);
            });
        @endphp

        <!-- Looping melalui setiap tiket, mengurutkan agar status 'Selesai' ada di bawah -->
        <div class="space-y-4">
            @foreach ($sortedTickets as $ticket)
            <div class="bg-white p-4 rounded-lg shadow flex flex-col sm:flex-row justify-between items-start sm:items-center border border-gray-300">
                <!-- Bagian Kiri: Deskripsi laporan -->
                <div class="flex-1">
                    <h3 class="text-lg font-semibold">{{ ucwords(strtolower($ticket->barang)) }}</h3>
                    <p class="text-gray-500">Tanggal: {{ $ticket->tanggal }}</p>
                    <p class="text-gray-500">Kendala: {{ ucwords(strtolower($ticket->kendala)) }}</p>
                </div>

                <!-- Bagian Kanan: Status dan Tombol -->
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-2 w-full sm:w-auto mt-4 sm:mt-0">
                    <!-- Badge status dengan warna dinamis sesuai status tiket -->
                    <span class="px-4 py-2 rounded-full text-white font-semibold text-center sm:text-left
                        {{ $ticket->status == 'Selesai' ? 'bg-green-500' : ($ticket->status == 'Diproses' ? 'bg-yellow-500' : ($ticket->status == 'Diterima' ? 'bg-blue-500' : 'bg-gray-500')) }}">
                        {{ $ticket->status ?? 'Belum Diproses' }}
                    </span>
                    <!-- Tombol untuk menampilkan detail tiket -->
                    <button class="bg-blue-500 text-white px-4 py-2 rounded-full shadow-md hover:bg-blue-600"
                        onclick="showDetail('{{ $ticket->grup }}', '{{ $ticket->barang }}', '{{ $ticket->kendala }}', '{{ $ticket->tanggal }}', '{{ $ticket->admin->teknisi ?? 'Belum Ditentukan' }}', '{{ $ticket->status ?? 'Belum Diproses' }}')">
                        Detail
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Load library SweetAlert untuk menampilkan detail laporan dalam popup -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  /**
   * Menampilkan detail laporan dalam modal popup menggunakan SweetAlert
   * @param {string} grup - Grup pemilik tiket
   * @param {string} barang - Nama barang terkait tiket
   * @param {string} kendala - Deskripsi kendala yang dilaporkan
   * @param {string} tanggal - Tanggal laporan dibuat
   * @param {string} id_admin - Nama teknisi/admin yang menangani tiket
   * @param {string} status - Status tiket saat ini
   */
  function showDetail(grup, barang, kendala, tanggal, id_admin, status) {
    Swal.fire({
      title: 'Detail Laporan',
      html: `<table style='width: 100%; border-collapse: collapse; font-size: 16px; text-align: left;'>
                <tr>
                    <td style='padding: 8px; font-weight: bold; width: 120px;'>Barang</td>
                    <td style='padding: 8px;'>:</td>
                    <td style='padding: 8px;'>${barang}</td>
                </tr>
                <tr>
                    <td style='padding: 8px; font-weight: bold;'>Grup</td>
                    <td style='padding: 8px;'>:</td>
                    <td style='padding: 8px;'>${grup}</td>
                </tr>
                <tr>
                    <td style='padding: 8px; font-weight: bold;'>Kendala</td>
                    <td style='padding: 8px;'>:</td>
                    <td style='padding: 8px;'>${kendala}</td>
                </tr>
                <tr>
                    <td style='padding: 8px; font-weight: bold;'>Tanggal</td>
                    <td style='padding: 8px;'>:</td>
                    <td style='padding: 8px;'>${tanggal}</td>
                </tr>
                <tr>
                    <td style='padding: 8px; font-weight: bold;'>Teknisi</td>
                    <td style='padding: 8px;'>:</td>
                    <td style='padding: 8px;'>${id_admin}</td>
                </tr>
                <tr>
                    <td style='padding: 8px; font-weight: bold;'>Status</td>
                    <td style='padding: 8px;'>:</td>
                    <td style='padding: 8px;'>${status}</td>
                </tr>
             </table>`,
      icon: 'info',
      confirmButtonText: 'Tutup'
    });
  }
</script>
@endsection
