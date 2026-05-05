<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Tiket - {{ $wisata->nama }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .form-group {
            position: relative;
        }
        .form-input:focus {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        }
        .btn-primary {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }
        .sticky-summary {
            position: sticky;
            top: 2rem;
        }
    </style>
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
                    <a href="{{ route('wisata.show', $wisata->id) }}" class="text-gray-600 hover:text-blue-600 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Form Pemesanan -->
    <section class="py-12">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-8">
                    <h1 class="text-4xl font-bold text-gray-800 mb-4">Form Pemesanan Tiket</h1>
                    <p class="text-lg text-gray-600">Lengkapi data di bawah ini untuk memesan tiket {{ $wisata->nama }}</p>
                </div>

                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white p-8 rounded-lg shadow-lg">
                            @if ($errors->any())
                                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                                    <ul class="list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('pemesanan.store') }}" method="POST" id="bookingForm">
                                @csrf
                                <input type="hidden" name="wisata_id" value="{{ $wisata->id }}">

                                <!-- Data Pribadi -->
                                <div class="mb-8">
                                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Data Pribadi</h3>
                                    <div class="grid md:grid-cols-2 gap-4">
                                        <div class="form-group">
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition duration-200" 
                                                   required>
                                        </div>
                                        <div class="form-group">
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Nomor Identitas</label>
                                            <input type="text" name="nomor_identitas" value="{{ old('nomor_identitas') }}" 
                                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition duration-200" 
                                                   required>
                                        </div>
                                        <div class="form-group">
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Nomor HP</label>
                                            <input type="tel" name="no_hp" value="{{ old('no_hp') }}" 
                                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition duration-200" 
                                                   required>
                                        </div>
                                        <div class="form-group">
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Kunjungan</label>
                                            <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan') }}" 
                                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition duration-200" 
                                                   required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jumlah Pengunjung -->
                                <div class="mb-8">
                                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Jumlah Pengunjung</h3>
                                    <div class="grid md:grid-cols-2 gap-4">
                                        <div class="form-group">
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Pengunjung Dewasa *</label>
                                            <input type="number" name="pengunjung_dewasa" value="{{ old('pengunjung_dewasa', 1) }}" 
                                                   min="1" max="20" id="dewasa"
                                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition duration-200" 
                                                   required onchange="calculateTotal()">
                                        </div>
                                        <div class="form-group">
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Anak-anak (< 12 tahun)</label>
                                            <input type="number" name="pengunjung_anak" value="{{ old('pengunjung_anak', 0) }}" 
                                                   min="0" max="20" id="anak"
                                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition duration-200" 
                                                   onchange="calculateTotal()">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center mt-4">
                                    <input type="checkbox" name="setuju_syarat" id="agreement" required
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <label for="agreement" class="ml-2 text-sm text-gray-700">
                                        Saya dan/atau rombongan telah membaca, memahami, dan setuju berdasarkan syarat dan ketentuan yang telah di tetapkan
                                    </label>
                                </div>

                                <button type="submit" 
                                        class="btn-primary w-full text-white py-4 px-6 rounded-lg font-semibold text-lg shadow-lg">
                                    <i class="fas fa-credit-card mr-2"></i>Pesan Tiket Sekarang
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="lg:col-span-1">
                        <div class="sticky-summary bg-white p-6 rounded-lg shadow-lg border border-gray-200">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-receipt mr-2 text-blue-600"></i>Ringkasan Pesanan
                            </h3>
                            
                            <div class="mb-4">
                                <img src="{{ $wisata->gambar }}" alt="{{ $wisata->nama }}" 
                                     class="w-full h-32 object-cover rounded-lg shadow-md">
                            </div>

                            <h4 class="font-semibold text-gray-800 mb-4 text-lg">{{ $wisata->nama }}</h4>

                            <div class="space-y-3 mb-6 bg-gray-50 p-4 rounded-lg">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Dewasa (<span id="jumlah-dewasa" class="font-medium">1</span> orang)</span>
                                    <span id="harga-dewasa" class="font-semibold text-green-600">Rp {{ number_format($wisata->harga_dewasa, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Anak-anak (<span id="jumlah-anak" class="font-medium">0</span> orang)</span>
                                    <span id="harga-anak" class="font-semibold text-green-600">Rp 0</span>
                                </div>
                                <hr class="border-gray-300">
                                <div class="flex justify-between font-bold text-lg pt-2">
                                    <span class="text-gray-800">Total Bayar</span>
                                    <span id="total-bayar" class="text-green-600 text-xl">Rp {{ number_format($wisata->harga_dewasa, 0, ',', '.') }}</span>
                                </div>
                            </div>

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

    <script>
        const hargaDewasa = {{ $wisata->harga_dewasa }};
        const hargaAnak = {{ $wisata->harga_anak }};

        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(amount).replace('IDR', 'Rp');
        }

        function calculateTotal() {
            const jumlahDewasa = parseInt(document.getElementById('dewasa').value) || 0;
            const jumlahAnak = parseInt(document.getElementById('anak').value) || 0;

            const totalDewasa = jumlahDewasa * hargaDewasa;
            const totalAnak = jumlahAnak * hargaAnak;
            const totalBayar = totalDewasa + totalAnak;

            document.getElementById('jumlah-dewasa').textContent = jumlahDewasa;
            document.getElementById('jumlah-anak').textContent = jumlahAnak;
            document.getElementById('harga-dewasa').textContent = formatRupiah(totalDewasa);
            document.getElementById('harga-anak').textContent = formatRupiah(totalAnak);
            document.getElementById('total-bayar').textContent = formatRupiah(totalBayar);
        }

        // Initialize calculation
        calculateTotal();
    </script>
</body>
</html>
