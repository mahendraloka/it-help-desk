<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tribun Service Desk</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo2.png')}}"/>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 m-0 flex flex-col min-h-screen">
    <header class="bg-blue-600 text-white p-4 shadow-md fixed top-0 left-0 w-full z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-3">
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

    <div class="pt-16 flex-grow">
        @yield('content')
    </div>

    <footer class="bg-blue-600 text-white p-4 text-center">
        <div class="container mx-auto">
            <p>&copy; {{ date('Y') }} Tribun Service Desk - Created by ADA dev</p>
        </div>
    </footer>
</body>
</html>
