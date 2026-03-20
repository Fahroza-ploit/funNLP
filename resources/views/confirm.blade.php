<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pengalihan Link</title>
    <!-- Memuat Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Memuat Font Awesome CDN untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Memuat Google Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Menggunakan font Poppins dan Warna Biru Primer */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f9fc; /* Latar belakang sangat terang */
        }
        .bg-primary {
            background-color: #0d6efd; 
        }
        .text-primary {
            color: #0d6efd;
        }
        .hover\:bg-primary-dark:hover {
            background-color: #0b5ed7; /* Biru sedikit lebih gelap untuk hover */
        }
        .card-shadow {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); /* Bayangan sedang untuk card */
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <!-- Card Konfirmasi Redirect -->
    <div class="w-full max-w-lg bg-white p-8 rounded-xl card-shadow border border-gray-100 text-center">
        
        <!-- Header -->
        <h3 class="text-xl sm:text-2xl font-semibold text-gray-700 mb-6">
        Anda akan dialihkan ke:
        </h3>
        
        <!-- Target URL Display -->
        <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mb-8 break-all">
            <p class="text-base text-blue-700 font-medium">
            {{ $data->target_url }}
            </p>
        </div>

        <!-- Tombol Lanjutkan -->
        <!-- Ganti href dengan logika backend yang sesuai (misalnya /{{ $data->short_code }}/go) -->
        <a href="/{{ $data->short_code }}/go" class="inline-flex items-center justify-center bg-primary text-white font-semibold py-3 px-8 rounded-lg hover:bg-primary-dark transition duration-150 text-lg card-shadow">
            <i class="fa-solid fa-arrow-right mr-2"></i> Lanjutkan
        </a>

        <!-- Catatan Keamanan Opsional -->
        <p class="mt-6 text-xs text-gray-500">
            Link ini dibuat oleh s.fahroza.web.id. Harap verifikasi tujuan sebelum melanjutkan.
        </p>
        
    </div>

</body>
</html>