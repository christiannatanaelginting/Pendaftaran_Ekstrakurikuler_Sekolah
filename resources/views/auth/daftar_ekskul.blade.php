<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Ekstrakurikuler</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
        <h2 class="text-xl font-bold text-center text-green-700 mb-6">Pendaftaran Ekstrakurikuler</h2>
        <form method="POST" action="{{ route('ekskul.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-2 font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" value="{{ Auth::user()->name }}" class="w-full mb-4 px-4 py-2 border rounded-lg bg-gray-100" readonly>
            </div>
            <label class="block mb-2 font-medium text-gray-700">Pilih Ekskul</label>
            <select name="ekskul" class="w-full mb-6 px-4 py-2 border rounded-lg" required>
                <option value="">-- Pilih Ekskul --</option>
                <option value="Tahfidz Al-Quran" {{ old('ekskul') == 'Tahfidz Al-Quran' ? 'selected' : '' }}>Tahfidz Al-Quran</option>
                <option value="Qori" {{ old('ekskul') == 'Qori' ? 'selected' : '' }}>Qori</option>
                <option value="Hadroh" {{ old('ekskul') == 'Hadroh' ? 'selected' : '' }}>Hadroh</option>
                <option value="Drumband" {{ old('ekskul') == 'Drumband' ? 'selected' : '' }}>Drumband</option>
                <option value="Kaligrafi" {{ old('ekskul') == 'Kaligrafi' ? 'selected' : '' }}>Kaligrafi</option>
                <option value="Pencak Silat" {{ old('ekskul') == 'Pencak Silat' ? 'selected' : '' }}>Pencak Silat</option>
                <option value="Bola Kaki" {{ old('ekskul') == 'Bola Kaki' ? 'selected' : '' }}>Bola Kaki</option>
                <option value="Badminton" {{ old('ekskul') == 'Badminton' ? 'selected' : '' }}>Badminton</option>
                <option value="Basket" {{ old('ekskul') == 'Basket' ? 'selected' : '' }}>Basket</option>
                <option value="Futsal" {{ old('ekskul') == 'Futsal' ? 'selected' : '' }}>Futsal</option>
                <option value="Volleyball" {{ old('ekskul') == 'Volleyball' ? 'selected' : '' }}>Volleyball</option>
                <option value="Tenis Meja" {{ old('ekskul') == 'Tenis Meja' ? 'selected' : '' }}>Tenis Meja</option>
                <option value="Panahan" {{ old('ekskul') == 'Panahan' ? 'selected' : '' }}>Panahan</option>
                <option value="Pramuka" {{ old('ekskul') == 'Pramuka' ? 'selected' : '' }}>Pramuka</option>
                <option value="Arabic Club" {{ old('ekskul') == 'Arabic Club' ? 'selected' : '' }}>Arabic Club</option>
                <option value="English Club" {{ old('ekskul') == 'English Club' ? 'selected' : '' }}>English Club</option>
                <option value="MIPA Club" {{ old('ekskul') == 'MIPA Club' ? 'selected' : '' }}>MIPA Club</option>
                <option value="Pidato 3 Bahasa" {{ old('ekskul') == 'Pidato 3 Bahasa' ? 'selected' : '' }}>Pidato 3 Bahasa</option>
                <option value="Kitab Kuning" {{ old('ekskul') == 'Kitab Kuning' ? 'selected' : '' }}>Kitab Kuning</option>
                <option value="Organisasi Santri OPPDA / OPDYGA" {{ old('ekskul') == 'Organisasi Santri OPPDA / OPDYGA' ? 'selected' : '' }}>Organisasi Santri OPPDA / OPDYGA</option>
            </select>
            @error('ekskul')
                <div class="text-red-500 text-sm mb-4">{{ $message }}</div>
            @enderror
            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
                Daftar Sekarang
            </button>
        </form>
    </div>

</body>
</html>
