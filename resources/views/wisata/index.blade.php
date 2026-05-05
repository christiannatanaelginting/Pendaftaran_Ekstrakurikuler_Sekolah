<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wisata Indonesia - Pemesanan Tiket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <i class="fas fa-mountain text-3xl text-blue-600 mr-3"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Wisata Indonesia</h1>
                </div>
                <div class="hidden md:flex space-x-6">
                    <a href="#home" class="text-gray-600 hover:text-blue-600 transition">Beranda</a>
                    <a href="#destinasi" class="text-gray-600 hover:text-blue-600 transition">Destinasi</a>
                    <a href="#kontak" class="text-gray-600 hover:text-blue-600 transition">Kontak</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="bg-gradient-to-r from-blue-600 to-purple-700 text-white py-20">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-5xl font-bold mb-6">Jelajahi Keindahan Indonesia</h1>
            <p class="text-xl mb-8">Nikmati pengalaman tak terlupakan di destinasi wisata terbaik Indonesia</p>
            <a href="#destinasi" class="bg-white text-blue-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
                Mulai Petualangan
            </a>
        </div>
    </section>

    <!-- Destinasi Wisata -->
    <section id="destinasi" class="py-16">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Destinasi Wisata Populer</h2>
                <p class="text-gray-600 text-lg">Pilih destinasi impian Anda dan pesan tiket sekarang juga</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($wisataList as $wisata)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <img src="{{ $wisata->gambar }}" alt="{{ $wisata->nama }}" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">{{ $wisata->nama }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($wisata->deskripsi, 120) }}</p>
                        
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-500">Dewasa:</span>
                                <span class="font-semibold text-green-600">Rp {{ number_format($wisata->harga_dewasa, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">Anak-anak (<12 tahun):</span>
                                <span class="font-semibold text-green-600">Rp {{ number_format($wisata->harga_anak, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex space-x-3">
                            <a href="{{ route('wisata.show', $wisata->id) }}" 
                               class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-info-circle mr-2"></i>Detail
                            </a>
                            <a href="{{ route('wisata.pesan', $wisata->id) }}" 
                               class="flex-1 bg-green-600 text-white text-center py-2 px-4 rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-ticket-alt mr-2"></i>Pesan Tiket
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-mountain text-2xl text-blue-400 mr-2"></i>
                        <h3 class="text-xl font-bold">Wisata Indonesia</h3>
                    </div>
                    <p class="text-gray-400">Platform terbaik untuk memesan tiket wisata di seluruh Indonesia.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Destinasi</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Pantai Kuta Bali</a></li>
                        <li><a href="#" class="hover:text-white transition">Candi Borobudur</a></li>
                        <li><a href="#" class="hover:text-white transition">Raja Ampat Papua</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Layanan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Pemesanan Tiket</a></li>
                        <li><a href="#" class="hover:text-white transition">Tour Guide</a></li>
                        <li><a href="#" class="hover:text-white transition">Akomodasi</a></li>
                    </ul>
                </div>
                <div id="kontak">
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-phone mr-2"></i>+62 21 1234 5678</li>
                        <li><i class="fas fa-envelope mr-2"></i>info@wisataindonesia.com</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Wisata Indonesia. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Smooth Scrolling -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
