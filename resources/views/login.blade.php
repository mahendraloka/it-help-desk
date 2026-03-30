<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo2.png')}}"/>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen px-4">
    <div class="w-full max-w-sm sm:max-w-md md:max-w-lg lg:max-w-md bg-white rounded-lg shadow-lg p-6">
        <div class="text-center text-gray-700 mb-6">
            <svg class="w-12 h-12 mx-auto pb-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <h2 class="text-xl font-semibold">Login Admin Only</h2>
        </div>
        <form id="loginForm" action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf 
            <div>
                <input type="text" name="nik" id="nik" class="w-full py-3 px-4 bg-gray-100 placeholder-gray-600 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none border border-gray-300" placeholder="Nomor Induk Kepegawaian" required>
            </div>
            
            <!-- Password input -->
            <div class="relative">
                <input type="password" name="password" id="password" class="w-full py-3 px-4 pr-12 bg-gray-100 placeholder-gray-600 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none border border-gray-300" placeholder="Password" required>
                <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-600">
                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
        
            <div>
                <button type="submit" id="loginButton" class="w-full py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600 transition duration-300">LOGIN</button>
            </div>
        </form>        
        <div class="mt-4">
            <button onclick="window.location.href='/';" class="w-full py-3 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition duration-300">KEMBALI</button>
        </div>
    </div>

    <script>
        // Validasi NIK
        document.getElementById("loginForm").addEventListener("submit", function(event) {
            const nikInput = document.getElementById("nik").value;
            if (nikInput.length !== 6 || isNaN(nikInput)) {
                event.preventDefault();
                Swal.fire({
                    title: 'Error!',
                    text: 'NIK harus 6 digit angka!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
        });

        document.getElementById("nik").addEventListener("keyup", function() {
            const nikInput = this.value;
            if (nikInput.length !== 6 || isNaN(nikInput)) {
                this.classList.add("border-red-500");
            } else {
                this.classList.remove("border-red-500");
            }
        });

        // SweetAlert untuk error dari session
        window.addEventListener("DOMContentLoaded", function() {
            @if(session('error'))
                Swal.fire({
                    title: 'Error!',
                    text: '{{ session("error") }}',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            @endif
        });

        // Toggle password visibility
        document.getElementById("togglePassword").addEventListener("click", function () {
            const passwordInput = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";

                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.269-2.943-9.543-7a9.956 9.956 0 012.482-4.134M6.423 6.423A9.956 9.956 0 0112 5c4.478 0 8.269 2.943 9.543 7a9.969 9.969 0 01-4.11 5.138M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3l18 18" />
                `;
            } else {
                passwordInput.type = "password";

                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        });
    </script>
</body>
</html>
