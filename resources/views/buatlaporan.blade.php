@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center p-4 sm:p-8">
  <div class="mx-auto w-full max-w-md sm:max-w-2xl bg-white p-6 sm:p-8 rounded-lg shadow-md">
    <form action="{{ route('buatlaporan.store') }}" method="POST" class="grid gap-4" id="laporanForm">
      @csrf

      <div>
        <label for="grup" class="block text-sm sm:text-base font-medium text-[#07074D]">Grup</label>
        <input type="text" name="grup" id="grup" value="{{ $user->grup ?? '' }}"
          class="w-full rounded-md border border-[#e0e0e0] bg-gray-100 py-2 px-4 text-sm sm:text-base text-[#6B7280]" readonly />
      </div>

      <div>
        <label for="nama" class="block text-sm sm:text-base font-medium text-[#07074D]">Nama Lengkap</label>
        <input type="text" name="nama" id="nama" value="{{ $user->nama ?? '' }}"
          class="w-full rounded-md border border-[#e0e0e0] bg-gray-100 py-2 px-4 text-sm sm:text-base text-[#6B7280]" readonly />
      </div>

      <input type="hidden" name="nik" value="{{ session('verified_nik') }}">

      <div>
        <label for="barang" class="block text-sm sm:text-base font-medium text-[#07074D]">Device</label>
        <input type="text" name="barang" id="barang" placeholder="Nama Device"
          class="w-full rounded-md border border-[#e0e0e0] bg-white py-2 px-4 text-sm sm:text-base text-[#6B7280] focus:border-[#6A64F1] focus:shadow-md"
          required />
      </div>

      <div>
        <label for="kendala" class="block text-sm sm:text-base font-medium text-[#07074D]">Kendala</label>
        <textarea rows="4" name="kendala" id="kendala" placeholder="Deskripsi Kendala"
          class="w-full resize-none rounded-md border border-[#e0e0e0] bg-white py-2 px-4 text-sm sm:text-base text-[#6B7280] focus:border-[#6A64F1] focus:shadow-md"
          required></textarea>
      </div>

      <div>
        <label for="tanggal" class="block text-sm sm:text-base font-medium text-[#07074D]">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal"
          class="w-full rounded-md border border-[#e0e0e0] bg-white py-2 px-4 text-sm sm:text-base text-[#6B7280] focus:border-[#6A64F1] focus:shadow-md"
          required />
      </div>

      <div>
        <label for="email" class="block text-sm sm:text-base font-medium text-[#07074D]">Email Address</label>
        <input type="email" name="email" id="email" placeholder="example@domain.com"
          class="w-full rounded-md border border-[#e0e0e0] bg-white py-2 px-4 text-sm sm:text-base text-[#6B7280] focus:border-[#6A64F1] focus:shadow-md"
          required />
      </div>

      <div>
        <label for="nomor" class="block text-sm sm:text-base font-medium text-[#07074D]">Nomor WhatsApp</label>
        <input type="text" name="nomor" id="nomor" value="+62" placeholder="Masukkan nomor WhatsApp"
          class="w-full rounded-md border border-[#e0e0e0] bg-white py-2 px-4 text-sm sm:text-base text-[#6B7280] focus:border-[#6A64F1] focus:shadow-md"
          required />
      </div>

      <div class="text-center pt-2">
        <button type="button"
          class="w-full sm:w-auto hover:shadow-form rounded-md bg-[#6A64F1] py-2 px-6 text-sm sm:text-base font-semibold text-white"
          onclick="confirmSubmit()">
          Submit
        </button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    let today = new Date();
    let day = String(today.getDate()).padStart(2, '0');
    let month = String(today.getMonth() + 1).padStart(2, '0');
    let year = today.getFullYear();
    let formattedDate = year + '-' + month + '-' + day;

    const tanggalInput = document.getElementById("tanggal");
    tanggalInput.setAttribute("min", formattedDate);
    tanggalInput.setAttribute("max", formattedDate);
    tanggalInput.value = formattedDate;

    let nomorInput = document.getElementById("nomor");
    nomorInput.addEventListener("input", function () {
      if (!nomorInput.value.startsWith("+62")) {
        nomorInput.value = "+62";
      }
    });
  });

  function confirmSubmit() {
    let form = document.getElementById('laporanForm');
    if (!form.checkValidity()) {
      Swal.fire({
        title: 'Oops!',
        text: 'Harap isi semua kolom yang wajib diisi!',
        icon: 'error'
      });
      return;
    }
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: 'Pastikan semua data sudah benar sebelum mengirim!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Kirim'
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  }
</script>
@endsection
