<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHORTNETUN | Powerful Shortlink Service</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    },
                    animation: {
                        fadeInUp: 'fadeInUp 0.6s ease-out forwards',
                    }
                }
            }
        }
    </script>

    <style>
        /* Menghilangkan semua rounding secara global */
        * {
            border-radius: 0 !important;
        }
        body {
            background-color: #ffffff;
            color: #000000;
        }
        .brutal-border {
            border: 2px solid #000000;
        }
        .brutal-shadow {
            box-shadow: 6px 6px 0px 0px #000000;
        }
        .btn-brutal-black {
            background-color: #000000;
            color: #ffffff;
            transition: all 0.15s ease;
            border: 2px solid #000000;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-brutal-black:hover {
            background-color: #ffffff;
            color: #000000;
            transform: translate(-2px, -2px);
            box-shadow: 4px 4px 0px #000000;
        }
        .input-brutal {
            border: 2px solid #000000;
            background-color: #ffffff;
            transition: all 0.1s ease;
            padding: 1.25rem 1.5rem; 
        }
        .input-brutal:focus {
            box-shadow: 4px 4px 0px #000000;
            outline: none;
            background-color: #f9fafb;
        }
        
        /* Filter Hitam untuk Logo */
        .logo-black-filter {
            filter: grayscale(100%) brightness(0);
            transition: filter 0.3s ease;
        }
        .logo-black-filter:hover {
            filter: grayscale(0%) brightness(1);
        }

        /* Animasi Delays */
        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }

        /* Smooth scroll untuk navigasi id */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col font-sans">

    <!-- Navbar Sticky -->
    <header class="border-b-2 border-black sticky top-0 bg-white z-[100]">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <!-- Logo dari Asset Folder dengan Ukuran Lebih Besar & Filter Hitam -->
            <a href="/" class="flex items-center space-x-4 group">
                <div class="flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('assets/images/netunex-logo.png') }}" alt="Logo SHORTNETUN" 
                         class="h-12 md:h-14 w-auto object-contain logo-black-filter">
                </div>
                <span class="text-2xl md:text-3xl font-black uppercase tracking-tighter">SHORTNETUN</span>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden md:flex space-x-8 items-center">
                <a href="#api-docs" class="text-sm font-bold uppercase tracking-widest hover:underline decoration-2 underline-offset-4 text-black">API Docs</a>
                <a href="#" class="text-sm font-bold uppercase tracking-widest hover:underline decoration-2 underline-offset-4 text-gray-400">Shop</a>
                <a href="https://dash.netunex.web.id" class="btn-brutal-black px-6 py-2 text-xs font-black uppercase tracking-widest">Masuk</a>
            </nav>

            <!-- Mobile Menu Toggle -->
            <button id="mobile-btn" class="md:hidden text-2xl relative z-[110]">
                <i id="menu-icon" class="fa-solid fa-bars-staggered"></i>
            </button>
        </div>
    </header>

    <!-- Mobile Menu Overlay (Fixed) -->
    <div id="mobile-menu" class="hidden fixed inset-0 bg-white z-[105] md:hidden flex flex-col pt-24 px-6 border-b-2 border-black">
        <div class="flex flex-col space-y-6">
            <a href="#api-docs" class="mobile-link text-3xl font-black uppercase italic border-b-2 border-black pb-2">API Docs</a>
            <a href="#" class="mobile-link text-3xl font-black uppercase italic text-gray-300 border-b-2 border-black pb-2">Shop</a>
            <a href="https://dash.netunex.web.id" class="btn-brutal-black w-full py-6 text-center text-xl font-black uppercase tracking-widest mt-4">Masuk / Daftar</a>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col items-center px-6 py-12 md:py-24">
        
        <!-- Header Section with Animation -->
        <div class="max-w-4xl w-full text-center mb-12">
            <div class="inline-block bg-black text-white px-4 py-1 text-xs font-bold uppercase tracking-[0.2em] mb-6 animate-pulse">
                System Online
            </div>
            <h1 class="text-5xl md:text-8xl font-black uppercase leading-[0.85] tracking-tighter mb-8 italic">
                <span class="inline-block opacity-0 animate-fadeInUp delay-1">Sederhana.</span> <br> 
                <span class="inline-block opacity-0 animate-fadeInUp delay-2 text-white bg-black px-2">Kuat.</span> 
                <span class="inline-block opacity-0 animate-fadeInUp delay-3">Aman.</span>
            </h1>
            <p class="text-lg md:text-xl font-bold uppercase tracking-tight text-gray-500 max-w-2xl mx-auto">
                Kelola semua kebutuhan kampanye digitalmu dengan kendali penuh. Tanpa basa-basi.
            </p>
        </div>

        <!-- Shortener Form -->
        <div class="w-full max-w-4xl bg-white border-2 border-black p-6 md:p-10 brutal-shadow mb-24">
            <form action="/create" method="POST" class="space-y-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                    <!-- Target URL -->
                    <div class="md:col-span-6">
                        <label class="block text-[10px] font-black uppercase mb-3 text-black tracking-widest">Target URL (Wajib)</label>
                        <div class="relative">
                            <input type="url" name="target_url" required placeholder="https://domain-tujuan.com/path" 
                                class="input-brutal w-full font-bold text-black placeholder:text-gray-300">
                        </div>
                    </div>

                    <!-- Custom Code -->
                    <div class="md:col-span-3">
                        <label class="block text-[10px] font-black uppercase mb-3 text-black tracking-widest">Kustom (Opsional)</label>
                        <input type="text" name="custom_code" placeholder="slug-anda" 
                            class="input-brutal w-full font-bold text-black placeholder:text-gray-300 uppercase">
                    </div>

                    <!-- Expired -->
                    <div class="md:col-span-3">
                        <label class="block text-[10px] font-black uppercase mb-3 text-black tracking-widest">Durasi (Hari)</label>
                        <input type="number" name="expired_days" placeholder="Permanen" 
                            class="input-brutal w-full font-bold text-black placeholder:text-gray-300">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-brutal-black w-full py-6 text-xl font-black uppercase italic tracking-tighter flex items-center justify-center group">
                    Generate Shortlink 
                </button>
            </form>

            <div class="mt-8 flex flex-wrap items-center gap-6 text-[10px] font-bold uppercase text-gray-400">
                <span class="flex items-center text-black"><i class="fa-solid fa-check mr-2"></i> No Tracking</span>
                <span class="flex items-center text-black"><i class="fa-solid fa-check mr-2"></i> Safe Confirmation</span>
                <span class="flex items-center text-black"><i class="fa-solid fa-check mr-2"></i> Fast Redirect</span>
            </div>
        </div>

        <!-- API DOCUMENTATION SECTION -->
        <div id="api-docs" class="w-full max-w-4xl border-t-4 border-black pt-20">
            <div class="flex items-center space-x-4 mb-8">
                <div class="bg-black text-white px-4 py-2 text-xl font-black uppercase italic tracking-tighter">
                    API v1.0
                </div>
                <h2 class="text-3xl font-black uppercase italic tracking-tighter">Dokumentasi API</h2>
            </div>

            <div class="space-y-12">
                <section>
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                        <h3 class="flex items-center text-lg font-black uppercase tracking-tight">
                            <span class="bg-green-500 text-white px-2 py-1 mr-3 text-xs">GET</span>
                            Membuat Shortlink
                        </h3>
                    </div>
                    
                    <p class="text-[10px] font-black uppercase text-gray-400 mb-2">Endpoint URL:</p>
                    <div class="bg-gray-100 p-4 border-2 border-black font-mono text-[10px] md:text-sm flex items-center overflow-x-auto mb-8 brutal-shadow">
                        <span class="whitespace-nowrap text-black font-bold">https://short.netunex.web.id/api/create<span class="text-blue-600">?link=...&short_url=...</span></span>
                        <i class="fa-solid fa-link ml-auto text-gray-400 pl-4"></i>
                    </div>

                    <p class="text-sm font-bold text-gray-600 uppercase mb-4 tracking-tighter">Query Parameters:</p>
                    <div class="overflow-x-auto border-2 border-black mb-8">
                        <table class="w-full text-left text-[10px] md:text-xs uppercase font-bold">
                            <thead class="bg-black text-white">
                                <tr>
                                    <th class="p-3">Parameter</th>
                                    <th class="p-3">Wajib</th>
                                    <th class="p-3">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black">
                                <tr>
                                    <td class="p-3 text-blue-600">link</td>
                                    <td class="p-3 text-red-600">YA</td>
                                    <td class="p-3 text-black">URL tujuan lengkap (contoh: https://youtube.com)</td>
                                </tr>
                                <tr>
                                    <td class="p-3 text-blue-600">short_url</td>
                                    <td class="p-3 text-gray-400">TIDAK</td>
                                    <td class="p-3 text-black">Custom slug unik (contoh: yt-sayaaa)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="text-sm font-bold text-gray-600 uppercase mb-4 tracking-tighter">Contoh JSON Response:</p>
                    <div class="bg-black text-green-400 p-6 font-mono text-[10px] md:text-xs leading-relaxed overflow-x-auto border-r-8 border-b-8 border-gray-300 mb-20">
<pre>{
  "status": "success",
  "message": "Link berhasil dibuat",
  "short_url": "https://short.netunex.web.id/yt-sayaaa",
  "confirm_url": "https://short.netunex.web.id/yt-sayaaa/confirm",
  "target_url": "https://youtube.com",
  "expired_info": "Permanen (Tidak ada batas waktu)",
  "expired_at": null
}</pre>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t-2 border-black py-12 px-6 bg-white">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start gap-8">
            <div class="max-w-sm">
                <div class="text-2xl font-black uppercase mb-4 tracking-tighter italic">SHORTNETUN.</div>
                <p class="text-xs font-bold text-gray-500 uppercase leading-loose">
                    Infrastruktur tautan modern untuk para profesional yang menghargai kecepatan dan keamanan maksimal.
                </p>
            </div>
            
            <div class="grid grid-cols-2 gap-12">
                <div>
                    <h4 class="text-xs font-black uppercase mb-4 italic">Sosial</h4>
                    <ul class="text-xs font-bold space-y-2 uppercase">
                        <li><a href="https://tiktok.com/@lipaved" target="_blank" class="hover:underline">Tiktok</a></li>
                        <li><a href="https://instagram.com/lipaved" target="_blank" class="hover:underline">Instagram</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-black uppercase mb-4 italic">Bantuan</h4>
                    <ul class="text-xs font-bold space-y-2 uppercase">
                        <li><a href="https://wa.me/6281234567890" class="hover:underline text-green-600">WhatsApp</a></li>
                        <li><a href="#" class="hover:underline text-gray-400">Terms</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="max-w-7xl mx-auto mt-12 pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                &copy; {{ date('Y') }} shortnetun.web.id // Powered by <a href="https://fahroza.web.id" target="_blank" class="text-black underline decoration-2 underline-offset-2 hover:bg-black hover:text-white transition-colors">Lipaved Dev</a>
            </p>
            <div class="flex space-x-6">
                <i class="fa-solid fa-shield-virus text-black"></i>
                <i class="fa-solid fa-fingerprint text-black"></i>
                <i class="fa-solid fa-code text-black"></i>
            </div>
        </div>
    </footer>

    <script>
        const btn = document.getElementById('mobile-btn');
        const menu = document.getElementById('mobile-menu');
        const icon = document.getElementById('menu-icon');
        const links = document.querySelectorAll('.mobile-link');

        function toggleMenu() {
            menu.classList.toggle('hidden');
            if (menu.classList.contains('hidden')) {
                icon.classList.replace('fa-xmark', 'fa-bars-staggered');
                document.body.style.overflow = 'auto';
            } else {
                icon.classList.replace('fa-bars-staggered', 'fa-xmark');
                document.body.style.overflow = 'hidden';
            }
        }

        if (btn && menu) {
            btn.addEventListener('click', toggleMenu);
        }

        links.forEach(link => {
            link.addEventListener('click', toggleMenu);
        });
    </script>
</body>
</html>