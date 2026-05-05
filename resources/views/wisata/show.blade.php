<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $wisata->nama }} - Wisata Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <a href="{{ route('wisata.index') }}" class="flex items-center">
                        <i class="fas fa-mountain text-3xl text-blue-600 mr-3"></i>
                        <h1 class="text-2xl font-bold text-gray-800">Wisata Indonesia</h1>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('wisata.index') }}" class="text-gray-600 hover:text-blue-600 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Detail Wisata -->
    <section class="py-12">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Gambar -->
                <div>
                    <img src="{{ $wisata->gambar }}" alt="{{ $wisata->nama }}" 
                         class="w-full h-96 object-cover rounded-lg shadow-lg">
                </div>

                <!-- Informasi -->
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $wisata->nama }}</h1>
                    <p class="text-gray-600 text-lg mb-6">{{ $wisata->deskripsi }}</p>

                    <!-- Harga -->
                    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Harga Tiket</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                <span class="text-gray-700">Pengunjung Dewasa</span>
                                <span class="text-2xl font-bold text-green-600">Rp {{ number_format($wisata->harga_dewasa, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                <span class="text-gray-700">Anak-anak (< 12 tahun)</span>
                                <span class="text-2xl font-bold text-green-600">Rp {{ number_format($wisata->harga_anak, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Pesan -->
                    <a href="{{ route('wisata.pesan', $wisata->id) }}" 
                       class="w-full bg-green-600 text-white text-center py-4 px-6 rounded-lg hover:bg-green-700 transition text-lg font-semibold inline-block">
                        <i class="fas fa-ticket-alt mr-2"></i>Pesan Tiket Sekarang
                    </a>
                </div>
            </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; 2025 Wisata Indonesia. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
