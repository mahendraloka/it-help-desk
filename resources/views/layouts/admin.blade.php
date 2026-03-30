<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tribun Service Desk</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo2.png')}}"/>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .sidebar,
            .headbar,
            .no-print {
                display: none !important;
            }

            main {
                margin-left: 0 !important;
                padding: 0 !important;
            }

            body {
                background: white !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 m-0">
    <div x-data="{ 
        open: true, 
        sortStatus: '', 
        sortGrup: '', 
        sortTeknisi: '', 
        newTicket: false 
    }" class="flex min-h-screen">

        <!-- Sidebar -->
        <div :class="open ? 'w-64 sidebar' : 'w-0 sidebar'" 
             class="fixed top-16 left-0 h-full bg-white text-gray-700 shadow-xl transition-all duration-300 overflow-hidden pt-4 z-40"
        >
            <div class="p-4 flex flex-col items-center relative">
                <div x-show="open" class="flex flex-col items-center mb-4 space-y-2">
                    <div class="w-28 aspect-square rounded-full overflow-hidden bg-gray-300 border-4 border-white shadow-md">
                        <img src="{{ asset('images/monyet.jpeg') }}" alt="Foto Profil" class="w-full h-full object-cover">
                    </div>
                    <div class="text-center">
                        <h5 class="text-lg font-semibold">{{ auth()->user()->teknisi ?? 'Guest' }}</h5>
                        <p class="text-sm text-gray-500">Teknisi</p>
                    </div>
                </div>

                <nav x-show="open" x-transition class="w-full px-2 space-y-1">
                    <a href="/landingadmin" class="block p-3 rounded-lg hover:bg-blue-50 hover:text-blue-900 cursor-pointer">
                        🏠 Home
                    </a>
                    <a href="/dashboard" class="block p-3 rounded-lg hover:bg-blue-50 hover:text-blue-900 cursor-pointer">
                        🗒️ Dashboard
                    </a>
                    <a href="{{ route('cetak-laporan.index') }}" class="block p-3 rounded-lg hover:bg-blue-50 hover:text-blue-900 cursor-pointer">
                        🖨 Cetak Laporan
                    </a>
                    <div x-data="{ openDropdown: false }" class="w-full">
                        <button 
                            @click="openDropdown = !openDropdown"
                            class="w-full flex justify-between items-center p-3 rounded-lg hover:bg-blue-50 hover:text-blue-900 cursor-pointer"
                        >
                            👤 <span>Master Manage</span>
                            <svg 
                                :class="{ 'rotate-180': openDropdown }"
                                class="w-4 h-4 transition-transform ml-auto"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="openDropdown" x-transition class="pl-6 flex flex-col gap-2 mt-2">
                            <a href="/manageuser" class="text-sm text-gray-600 hover:text-blue-600">Manage User</a>
                            <a href="/manageadmin" class="text-sm text-gray-600 hover:text-blue-600">Manage Admin</a>
                        </div>
                    </div>
                </nav>

                <div x-show="open" x-transition class="w-full mt-10 px-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button 
                            type="submit"
                            class="w-full bg-red-500 text-white py-2 px-4 rounded-md hover:bg-red-700 text-sm"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main content area -->
        <div :class="open ? 'ml-64' : 'ml-0'" class="flex-1 min-h-screen transition-all duration-300">

            <!-- Header -->
            <header class="headbar bg-blue-600 text-white p-4 shadow-md fixed top-0 left-0 w-full z-50">
                <div class="container mx-auto flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <button 
                            @click="open = !open" 
                            class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-2 rounded-md shadow"
                        >
                            ☰
                        </button>
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-10">
                        <a href="/">
                            <h1 class="text-2xl font-bold">Tribun Service Desk</h1>
                        </a>
                    </div>
                    <nav>
                        <ul class="flex space-x-4">
                            <li>
                                <a href="/login" class="hover:underline">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-7 h-7">
                                        <path fill-rule="evenodd" d="M12 2a10 10 0 100 20 10 10 0 000-20zM9 8a3 3 0 116 0 3 3 0 01-6 0zm-1.5 9c0-2.21 1.79-4 4-4h1c2.21 0 4 1.79 4 4v1H7.5v-1z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </header>

            <!-- Page Content -->
            <main class="pt-20 px-4">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @yield('scripts')

    <!-- Notifikasi Tiket Baru -->
    <audio id="notifSound" src="{{ asset('sounds/notif2.mp3') }}" preload="auto"></audio>

    <script>
        let previousCount = null;
        let audioUnlocked = false;

        document.addEventListener('click', () => {
            const audio = document.getElementById('notifSound');
            if (audio && !audioUnlocked) {
                audio.play().then(() => {
                    audio.pause();
                    audio.currentTime = 0;
                    audioUnlocked = true;
                }).catch(err => {
                    console.warn('Gagal unlock audio:', err);
                });
            }
        }, { once: true });

        function checkTiketBaru() {
            fetch("{{ url('/tiket/count') }}")
                .then(res => res.json())
                .then(currentCount => {
                    if (previousCount !== null && currentCount > previousCount) {
                        const sound = document.getElementById('notifSound');
                        if (sound && audioUnlocked) {
                            sound.play().catch(err => {
                                console.warn('Suara tidak dapat diputar:', err);
                            });
                        }

                        Swal.fire({
                            icon: 'info',
                            title: 'Tiket Baru Masuk Nyet!',
                            text: `Ada ${currentCount - previousCount} tiket baru.`,
                            position: 'center',
                            showConfirmButton: true,
                            confirmButtonText: 'Tutup',
                            allowOutsideClick: false,
                            allowEscapeKey: true
                        });

                        if (Notification.permission === 'granted') {
                            new Notification('Tiket Baru Masuk Nyet!', {
                                body: `Ada ${currentCount - previousCount} tiket baru.`,
                                icon: '{{ asset('images/logo.png') }}'
                            });
                        } else if (Notification.permission !== 'denied') {
                            Notification.requestPermission().then(permission => {
                                if (permission === 'granted') {
                                    new Notification('Tiket Baru Masuk Nyet!', {
                                        body: `Ada ${currentCount - previousCount} tiket baru.`,
                                        icon: '{{ asset('images/logo.png') }}'
                                    });
                                }
                            });
                        }
                    }
                    previousCount = currentCount;
                })
                .catch(err => console.error('Gagal mengambil data tiket:', err));
        }

        document.addEventListener('DOMContentLoaded', () => {
            checkTiketBaru();
            setInterval(checkTiketBaru, 3000);
        });
    </script>   
    <footer class="bg-blue-600 text-white p-4 text-center">
        <div class="container mx-auto">
            <p>&copy; {{ date('Y') }} Tribun Service Desk - Created by ADA dev</p>
        </div>
    </footer>
</body>
</html>
