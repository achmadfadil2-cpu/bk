<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi BK') - {{ config('app.name') }}</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .sidebar-active {
            background: linear-gradient(90deg, #059669 0%, #10b981 100%);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="hidden md:flex md:flex-col md:w-64 bg-white border-r border-gray-200">
            <div class="flex items-center justify-center h-16 bg-gradient-to-r from-primary-600 to-primary-500">
                <h1 class="text-white text-xl font-bold">
                    <i class="fas fa-graduation-cap mr-2"></i>SISTEM BK
                </h1>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors {{ request()->routeIs('dashboard') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-home w-5 mr-3"></i>
                    Dashboard
                </a>
                
                <a href="{{ route('siswas.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors {{ request()->routeIs('siswas.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-users w-5 mr-3"></i>
                    Data Siswa
                </a>
                
                <a href="{{ route('layanan-bk.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors {{ request()->routeIs('layanan-bk.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-hands-helping w-5 mr-3"></i>
                    Layanan BK
                </a>
                
                <a href="{{ route('buku-tamu-ortu.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors {{ request()->routeIs('buku-tamu-ortu.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-book w-5 mr-3"></i>
                    Buku Tamu Ortu
                </a>
                
                <a href="{{ route('izin-siswa.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors {{ request()->routeIs('izin-siswa.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-file-alt w-5 mr-3"></i>
                    Izin Siswa
                </a>
                
                <a href="{{ route('absensi.index') }}" 
                   class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors {{ request()->routeIs('absensi.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-clipboard-check w-5 mr-3"></i>
                    Absensi
                </a>
            </nav>
            
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                        <i class="fas fa-user text-primary-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-700">Admin BK</p>
                        <p class="text-xs text-gray-500">admin@bk.sch.id</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header Mobile -->
            <header class="md:hidden bg-white border-b border-gray-200 p-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-lg font-bold text-primary-600">
                        <i class="fas fa-graduation-cap mr-2"></i>SISTEM BK
                    </h1>
                    <button id="mobile-menu-btn" class="text-gray-600 hover:text-primary-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </header>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-gray-200">
                <nav class="px-4 py-2 space-y-1">
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-primary-50 rounded">Dashboard</a>
                    <a href="{{ route('siswas.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-primary-50 rounded">Data Siswa</a>
                    <a href="{{ route('layanan-bk.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-primary-50 rounded">Layanan BK</a>
                    <a href="{{ route('buku-tamu-ortu.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-primary-50 rounded">Buku Tamu</a>
                    <a href="{{ route('izin-siswa.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-primary-50 rounded">Izin Siswa</a>
                    <a href="{{ route('absensi.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-primary-50 rounded">Absensi</a>
                </nav>
            </div>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-4 md:p-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded" role="alert">
                        <p><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</p>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded" role="alert">
                        <p><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</p>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>