<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>UangJajanKu - Kelola Keuangan dengan Bijak</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .simple-card {
            transition: transform 0.2s ease;
        }

        .simple-card:hover {
            transform: translateY(-2px);
        }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        secondary: '#475569',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- Simple Navigation -->
    <nav class="bg-white shadow-sm py-4 px-6">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-coins text-white"></i>
                </div>
                <span class="text-xl font-semibold text-gray-800">UangJajanKu</span>
            </div>

            <div class="flex items-center space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="text-gray-600 hover:text-blue-600 transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-gray-600 hover:text-blue-600 transition-colors">
                            Login
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section - Simple -->
    <main class="flex-grow flex items-center justify-center py-12 px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Kelola Uang dengan
                    <span class="text-blue-600">Mudah</span>
                </h1>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Platform sederhana untuk membantu Anda mengatur uang jajan,
                    mencatat pengeluaran, dan mencapai tujuan keuangan.
                </p>
            </div>

            <!-- Feature Cards - Clean Design -->
            <div class="grid md:grid-cols-2 gap-6 mb-12">
                <div class="simple-card bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-chart-line text-blue-600 text-lg"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Track Pengeluaran</h3>
                    <p class="text-gray-600">
                        Catat setiap pengeluaran dengan mudah dan lihat pola belanja Anda.
                    </p>
                </div>

                <div class="simple-card bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-bullseye text-blue-600 text-lg"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Set Target</h3>
                    <p class="text-gray-600">
                        Tentukan tujuan keuangan dan lacak progres menuju target Anda.
                    </p>
                </div>

                <div class="simple-card bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-lightbulb text-blue-600 text-lg"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Tips Finansial</h3>
                    <p class="text-gray-600">
                        Dapatkan panduan praktis untuk mengelola keuangan sehari-hari.
                    </p>
                </div>

                <div class="simple-card bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-shield-alt text-blue-600 text-lg"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Data Aman</h3>
                    <p class="text-gray-600">
                        Informasi keuangan Anda disimpan dengan aman dan terenkripsi.
                    </p>
                </div>
            </div>

            <!-- Simple Stats -->
            <div class="grid grid-cols-3 gap-4 mb-12">
                <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600">10K+</div>
                    <div class="text-sm text-gray-500">Pengguna</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600">Rp 5M+</div>
                    <div class="text-sm text-gray-500">Ditabung</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600">98%</div>
                    <div class="text-sm text-gray-500">Kepuasan</div>
                </div>
            </div>

            <!-- CTA Section - Clean -->
            <div class="bg-blue-50 rounded-xl p-8 text-center">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">
                    Mulai Kelola Keuangan Anda Hari Ini
                </h2>
                <p class="text-gray-600 mb-6 max-w-md mx-auto">
                    Bergabunglah dengan ribuan orang yang sudah mengatur keuangan dengan lebih baik.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Masuk Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Daftar Gratis
                        </a>
                        <a href="{{ route('login') }}"
                           class="border border-blue-600 text-blue-600 px-8 py-3 rounded-lg hover:bg-blue-50 transition-colors font-medium">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </main>

    <!-- Simple Footer -->
    <footer class="bg-white border-t border-gray-200 py-8">
        <div class="max-w-4xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 bg-blue-600 rounded flex items-center justify-center">
                            <i class="fas fa-coins text-white text-xs"></i>
                        </div>
                        <span class="font-medium text-gray-800">UangJajanKu</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">
                        © {{ date('Y') }} UangJajanKu. All rights reserved.
                    </p>
                </div>

                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Simple animation for cards on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.simple-card');

            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';

                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100 + 200);
            });
        });
    </script>
</body>
</html>
