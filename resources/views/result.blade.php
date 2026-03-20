<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shortlink Berhasil | Netunex</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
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
        .btn-brutal-black {
            background-color: #000000;
            color: #ffffff;
            transition: all 0.2s ease;
            border: 2px solid #000000;
        }
        .btn-brutal-black:hover {
            background-color: #ffffff;
            color: #000000;
            transform: translate(-2px, -2px);
            box-shadow: 4px 4px 0px #000000;
        }
        .btn-brutal-white {
            background-color: #ffffff;
            color: #000000;
            transition: all 0.2s ease;
            border: 2px solid #000000;
        }
        .btn-brutal-white:hover {
            background-color: #f3f4f6;
            transform: translate(-2px, -2px);
            box-shadow: 4px 4px 0px #000000;
        }
        .result-box {
            background-color: #f3f4f6; /* Abu-abu muda */
            border: 1px solid #000000;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <!-- Container Utama -->
    <div class="w-full max-w-xl border-2 border-black p-8 md:p-12 bg-white shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">
        
        <!-- Badge & Header -->
        <div class="text-left mb-8">
            <div class="inline-block bg-black text-white px-3 py-1 text-xs font-bold uppercase tracking-widest mb-4">
                Success Created
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold uppercase leading-none italic">
                Link Siap <br> Digunakan
            </h1>
        </div>

        <div class="space-y-6">
            <!-- Shortlink Output Area -->
            <div class="result-box p-4 md:p-6 break-all relative group">
                <p class="text-xs font-bold uppercase text-gray-500 mb-2 tracking-widest">URL Pendek Anda:</p>
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <a id="shortlink-output" href="{{ url($data->short_code) }}" target="_blank" class="text-lg md:text-xl font-bold text-black font-mono underline decoration-2 underline-offset-4 hover:text-gray-600">
                        {{ url($data->short_code) }}
                    </a>
                    <button id="copy-btn" class="inline-flex items-center justify-center px-4 py-2 bg-black text-white text-xs font-bold uppercase hover:bg-gray-800 transition-colors">
                        <i class="fa-solid fa-copy mr-2"></i> Salin
                    </button>
                </div>
            </div>

            <!-- Stats/Info Area -->
            <div class="grid grid-cols-2 gap-4 border-y border-black py-4">
                <div>
                    <p class="text-[10px] font-bold uppercase text-gray-400">Status</p>
                    <p class="text-xs font-bold uppercase italic text-black">Aktif</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase text-gray-400">Kadaluarsa</p>
                    <p class="text-xs font-bold uppercase italic text-black">
                        {{ $data->expired_at ? \Carbon\Carbon::parse($data->expired_at)->format('d/m/Y') : 'Permanen' }}
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col gap-3 pt-4">
                <!-- Tombol QR Code -->
                <a href="/{{ $data->short_code }}/qr" class="btn-brutal-black w-full inline-flex items-center justify-center py-4 px-8 text-sm font-black uppercase tracking-tighter">
                    <i class="fa-solid fa-qrcode mr-3"></i> Download Kode QR
                </a>
                <!-- Tombol Kembali -->
                <a href="/" class="btn-brutal-white w-full inline-flex items-center justify-center py-4 px-8 text-sm font-black uppercase tracking-tighter">
                    Buat Link Lain
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 pt-6 border-t border-gray-100 flex justify-between items-center">
            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">
                &copy; {{ date('Y') }} netunex.web.id
            </span>
            <div class="flex space-x-4">
                <i class="fa-solid fa-check-double text-black text-xs"></i>
                <i class="fa-solid fa-fingerprint text-black text-xs"></i>
            </div>
        </div>
        
    </div>

    <!-- Script Copy to Clipboard -->
    <script>
        document.getElementById('copy-btn').addEventListener('click', function() {
            const shortlinkText = document.getElementById('shortlink-output').innerText;
            
            const textarea = document.createElement('textarea');
            textarea.value = shortlinkText;
            document.body.appendChild(textarea);
            textarea.select();
            
            try {
                document.execCommand('copy');
                this.innerHTML = '<i class="fa-solid fa-check mr-2"></i> Disalin';
                setTimeout(() => {
                    this.innerHTML = '<i class="fa-solid fa-copy mr-2"></i> Salin';
                }, 2000);
            } catch (err) {
                console.error('Gagal menyalin:', err);
            }
            document.body.removeChild(textarea);
        });
    </script>
</body>
</html>