@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col items-center justify-center bg-gradient-to-b from-blue-50 to-gray-100 relative">
    <div class="bg-white/70 shadow-xl rounded-3xl p-20 max-w-5xl text-center border border-gray-200">
        <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 leading-tight">
            Selamat Datang di <br><span class="text-blue-600">Tribun Service Desk</span>
        </h1>
        <p class="mt-4 text-lg md:text-l text-gray-700">
            Kelola laporan IT dengan lebih mudah dan cepat. Ajukan tiket layanan, pantau status, dan dapatkan solusi terbaik untuk kendala Anda.
        </p>

        <div class="mt-8 flex flex-col md:flex-row items-center justify-center gap-4">
            <div class="w-full md:w-1/2 p-4 bg-blue-100 rounded-lg shadow-md">
                <p class="text-gray-700 font-medium mb-2">Laporkan kendala IT dengan cepat</p>
                <button id="openReportPopup" class="w-full block px-6 py-3 bg-blue-500 text-white font-semibold rounded-lg shadow-lg hover:bg-blue-600 transition duration-300 transform hover:scale-105">
                    Buat Laporan
                </button>
            </div>
            <div class="w-full md:w-1/2 p-4 bg-blue-100 rounded-lg shadow-md">
                <p class="text-gray-700 font-medium mb-2">Pantau status laporan yang telah dibuat</p>
                <button id="openStatusPopup" class="w-full block px-6 py-3 bg-blue-500 text-white font-semibold rounded-lg shadow-lg hover:bg-blue-600 transition duration-300 transform hover:scale-105">
                    Lihat Laporan
                </button>
            </div>
        </div>
    </div>
    <div id="popupStatusContainer" class="fixed inset-0 flex justify-center items-center bg-black/60 opacity-0 pointer-events-none transition-opacity duration-300 ease-in-out">
        <div class="bg-white p-10 rounded-2xl shadow-2xl w-[480px] min-h-[400px] flex flex-col justify-center items-center text-center border border-gray-300 relative scale-95 transition-transform duration-300">
            <button id="closeStatusPopup" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-blue-500 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 19a8 8 0 100-16 8 8 0 000 16zm10 2l-4.35-4.35" />
            </svg>
            <h2 class="text-2xl font-bold mb-2 text-gray-900">Lihat Laporan</h2>
            <p class="mb-4 text-gray-700 w-4/5">Masukkan Nomor HP Anda untuk melihat status laporan Anda.</p>
            
            <form action="{{ route('cek.status') }}" method="POST" class="w-4/5">
                @csrf
                <input type="text" id="nomorInput" name="nomor" class="w-full p-3 rounded-lg border border-gray-300 mb-4 focus:ring-2 focus:ring-blue-500 focus:outline-none text-center" value="+62" required>


                @if(session('error'))
                    <p class="text-red-500 mb-2">{{ session('error') }}</p>
                @endif

                <button type="submit" class="w-4/5 bg-blue-500 hover:bg-blue-600 text-white px-5 py-3 rounded-lg shadow-md transition-all">
                    Cek Status
                </button>
            </form>

            <p class="text-sm text-gray-500 mt-4">Jika ada masalah, silakan hubungi admin.</p>
        </div>
    </div>
    <script>
        document.getElementById("nomorInput").addEventListener("input", function(event) {
            if (!this.value.startsWith("+62")) {
                this.value = "+62";
            }
        });

        document.getElementById("nomorInput").addEventListener("keydown", function(event) {
            if (this.selectionStart < 3 && (event.key === "Backspace" || event.key === "Delete")) {
                event.preventDefault();
            }
        });

        document.getElementById("nomorInput").addEventListener("paste", function(event) {
        event.preventDefault();
        });
</script>
    <div id="popupReportContainer" class="fixed inset-0 flex justify-center items-center bg-black/60 opacity-0 pointer-events-none transition-opacity duration-300 ease-in-out">
        <div class="bg-white p-10 rounded-2xl shadow-2xl w-[480px] min-h-[400px] flex flex-col justify-center items-center text-center border border-gray-300 relative scale-95 transition-transform duration-300">
            <button id="closeReportPopup" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            <svg class="w-16 h-16 text-blue-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <h2 class="text-2xl font-bold mb-2 text-gray-900">Buat Laporan</h2>
            <p class="mb-4 text-gray-700 w-4/5">Verifikasi Nomor Induk Kepegawaian Anda untuk membuat laporan.</p>
            
            <form id="nikForm" action="{{ route('verifikasi.nik') }}" method="POST" class="w-4/5">
                @csrf
                <input type="text" id="nikInput" name="nik" class="w-full p-3 rounded-lg border border-gray-300 mb-2 focus:ring-2 focus:ring-blue-500 focus:outline-none text-center" placeholder="Nomor Induk Kepegawaian..." required>
                
                @if(session('error'))
                    <p id="errorMessage" class="text-red-500 mb-2">{{ session('error') }}</p>
                @endif

                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-5 py-3 rounded-lg shadow-md transition-all">
                    Verifikasi
                </button>
            </form>
        </div>
    </div>
</div>

@if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            icon: 'success',
            confirmButtonText: 'OK'
        });
    </script>
@endif

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function setupPopup(openBtnId, popupContainerId, closeBtnId) {
        const popupContainer = document.getElementById(popupContainerId);
        const closePopup = document.getElementById(closeBtnId);
        const openPopup = document.getElementById(openBtnId);

        openPopup.addEventListener('click', function() {
            popupContainer.classList.remove('opacity-0', 'pointer-events-none');
            popupContainer.firstElementChild.classList.remove('scale-95');
            popupContainer.firstElementChild.classList.add('scale-100');
        });

        closePopup.addEventListener('click', function() {
            popupContainer.firstElementChild.classList.remove('scale-100');
            popupContainer.firstElementChild.classList.add('scale-95');
            setTimeout(() => {
                popupContainer.classList.add('opacity-0', 'pointer-events-none');
            }, 200);
        });
    }

    setupPopup('openReportPopup', 'popupReportContainer', 'closeReportPopup');
    setupPopup('openStatusPopup', 'popupStatusContainer', 'closeStatusPopup');

    document.getElementById("nikForm").addEventListener("submit", function(event) {
        const nikInput = document.getElementById("nikInput").value;
        if (nikInput.length !== 6) {
            event.preventDefault();
            Swal.fire({
                title: 'Error!',
                text: 'NIK harus 6 digit!',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });

    @if(session('error'))
        Swal.fire({
            title: 'Error!',
            text: '{{ session("error") }}',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    @endif
</script>


@endsection
