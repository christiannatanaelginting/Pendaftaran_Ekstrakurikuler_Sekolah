<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Berhasil - Wisata Indonesia</title>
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
            </div>
        </nav>
    </header>

    <!-- Success Message -->
    <section class="py-12">
        <div class="container mx-auto px-6">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                    <div class="mb-6">
                        <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">Pemesanan Berhasil!</h1>
                        <p class="text-gray-600">Terima kasih telah memesan tiket dengan kami</p>
                    </div>

                    <!-- Detail Pemesanan -->
                    <div class="bg-gray-50 p-6 rounded-lg mb-6 text-left">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Detail Pemesanan</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">ID Pemesanan:</span>
                                <span class="font-semibold">#{{ str_pad($pemesanan->id, 6, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Nama:</span>
                                <span class="font-semibold">{{ $pemesanan->nama_lengkap }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Destinasi:</span>
                                <span class="font-semibold">{{ $pemesanan->wisata->nama }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tanggal Kunjungan:</span>
                                <span class="font-semibold">{{ $pemesanan->tanggal_kunjungan->format('d F Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Pengunjung Dewasa:</span>
                                <span class="font-semibold">{{ $pemesanan->pengunjung_dewasa }} orang</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Pengunjung Anak:</span>
                                <span class="font-semibold">{{ $pemesanan->pengunjung_anak }} orang</span>
                            </div>
                            <hr class="my-4">
                            <div class="flex justify-between text-lg">
                                <span class="text-gray-800 font-semibold">Total Bayar:</span>
                                <span class="font-bold text-green-600">Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Instruksi -->
                    <div class="bg-blue-50 p-4 rounded-lg mb-6 text-left">
                        <h4 class="font-semibold text-blue-800 mb-2">Instruksi Penting:</h4>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• Catat ID pemesanan Anda: <strong>#{{ str_pad($pemesanan->id, 6, '0', STR_PAD_LEFT) }}</strong></li>
                            <li>• Bawa dokumen identitas asli saat berkunjung</li>
                            <li>• Datang sesuai tanggal kunjungan yang dipilih</li>
                            <li>• Pembayaran dilakukan di lokasi wisata</li>
                            <li>• Tunjukkan ID pemesanan ini kepada petugas</li>
                        </ul>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('wisata.index') }}" 
                           class="flex-1 bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition text-center">
                            <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                        </a>
                        <button onclick="window.print()" 
                                class="flex-1 bg-gray-600 text-white py-3 px-6 rounded-lg hover:bg-gray-700 transition">
                            <i class="fas fa-print mr-2"></i>Cetak Bukti
                        </button>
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

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .container * {
                visibility: visible;
            }
            .container {
                position: absolute;
                left: 0;
                top: 0;
            }
            header, footer, button {
                display: none !important;
            }
        }
    </style>
</body>
</html>
