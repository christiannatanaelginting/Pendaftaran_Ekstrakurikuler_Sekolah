@php
    if (!isset($user)) {
        $user = null;
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ekstrakurikuler - Pesantren Darularafah Raya</title>
    <style>
        /* Modern Profile Dropdown */
        .profile-dropdown-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 18px;
            background: #15803d;
            color: #fff;
            border-radius: 9999px;
            border: none;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: background 0.2s;
        }
        .profile-dropdown-btn:hover {
            background: #166534;
        }
        .profile-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #fff;
            color: #15803d;
            border-radius: 50%;
            font-weight: bold;
            font-size: 1.3rem;
            border: 2px solid #15803d;
        }
        .profile-dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            margin-top: 12px;
            width: 320px;
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.18);
            z-index: 50;
            padding: 32px 28px 24px 28px;
            text-align: center;
            border: none;
        }
        .group:hover .profile-dropdown-menu {
            display: block !important;
        }
        .profile-dropdown-avatar-lg {
            width: 80px;
            height: 80px;
            background: #d1fae5;
            color: #15803d;
            border-radius: 50%;
            font-weight: bold;
            font-size: 2.5rem;
            border: 3px solid #15803d;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px auto;
            box-shadow: 0 2px 12px rgba(21,128,61,0.08);
        }
        .profile-dropdown-username {
            font-weight: bold;
            color: #166534;
            font-size: 1.25rem;
            margin-bottom: 2px;
        }
        .profile-dropdown-email {
            color: #6b7280;
            font-size: 1.05rem;
            margin-bottom: 18px;
        }
        .profile-dropdown-link {
            display: block;
            width: 100%;
            text-align: center;
            padding: 13px 0;
            margin-bottom: 12px;
            border-radius: 10px;
            color: #15803d;
            font-weight: 700;
            text-decoration: none;
            background: #f0fdf4;
            font-size: 1.08rem;
            transition: background 0.2s, color 0.2s;
            box-shadow: 0 1px 4px rgba(21,128,61,0.04);
        }
        .profile-dropdown-link:hover {
            background: #d1fae5;
            color: #166534;
        }
        .profile-dropdown-logout-btn {
            width: 100%;
            padding: 13px 0;
            border-radius: 10px;
            background: #fef2f2;
            color: #b91c1c;
            font-weight: 700;
            border: none;
            font-size: 1.08rem;
            transition: background 0.2s, color 0.2s;
            cursor: pointer;
            box-shadow: 0 1px 4px rgba(185,28,28,0.04);
        }
        .profile-dropdown-logout-btn:hover {
            background: #fee2e2;
            color: #991b1b;
        }
        .profile-dropdown-header {
            margin-bottom: 0;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .header {
            background: linear-gradient(135deg, #2d5016, #4a7c29);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2d5016;
            font-weight: bold;
            font-size: 1.2rem;
            animation: rotate 10s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .search-filter {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .search-box, .filter-select {
            background: rgba(255,255,255,0.2);
            border: none;
            padding: 1rem 2rem;
            border-radius: 28px;
            color: white;
            font-size: 1.15rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            box-shadow: 0 2px 12px rgba(44, 62, 80, 0.08);
        }

        .search-box::placeholder {
            color: rgba(255,255,255,0.8);
        }

        .search-box:focus, .filter-select:focus {
            outline: none;
            background: rgba(255,255,255,0.3);
            transform: scale(1.05);
        }

        .filter-select option {
            background: #2d5016;
            color: white;
        }

        .main-content {
            margin-top: 100px;
            padding: 2rem;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        .page-title {
            text-align: center;
            margin-bottom: 3rem;
            color: #2d5016;
        }

        .page-title h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            animation: fadeInDown 1s ease;
        }

        .page-title p {
            font-size: 1.2rem;
            color: #666;
            animation: fadeInUp 1s ease 0.3s both;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .stat-card {
            color: #fff;
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card.stat-user {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%) !important;
            /* Hapus background-color agar gradasi tidak tertutup */
        }
        .stat-card.stat-ekskul {
            background: linear-gradient(135deg, #ff5f6d, #ffc371) !important;
        }
        .stat-card.stat-pendaftar {
            background: linear-gradient(135deg, #f7971e, #ffd200) !important;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .stat-card:hover::before {
            left: 100%;
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #FFD700;
            margin-bottom: 0.5rem;
            display: block;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        .categories-filter {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .category-btn {
            background: linear-gradient(135deg, #e9ecef, #dee2e6);
            border: none;
            padding: 1.2rem 2.5rem;
            border-radius: 28px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(.4,2,.6,1);
            font-weight: 700;
            color: #2d5016;
            font-size: 1.2rem;
            letter-spacing: 1px;
            box-shadow: 0 4px 16px rgba(44, 62, 80, 0.08);
            position: relative;
            overflow: hidden;
        }

        .category-btn.active {
            background: linear-gradient(135deg, #4a7c29, #2d5016);
            color: #FFD700;
            transform: scale(1.06);
            box-shadow: 0 6px 18px rgba(74, 124, 41, 0.13);
            border: 2px solid #FFD700;
            text-shadow: 0 1px 4px #2d5016;
        }

        .category-btn:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 6px 18px rgba(44, 62, 80, 0.10);
            background: linear-gradient(135deg, #e9ecef 70%, #FFD700 100%);
            color: #2d5016;
        }

        .ekstrakurikuler-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .ekskul-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            position: relative;
            cursor: pointer;
        }

        .ekskul-card:hover {
            transform: translateY(-10px) rotateY(5deg);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .card-header {
            height: 200px;
            background: linear-gradient(135deg, #4a7c29, #2d5016);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="white" opacity="0.1"><animate attributeName="opacity" values="0.1;0.3;0.1" dur="3s" repeatCount="indefinite"/></circle><circle cx="80" cy="30" r="1.5" fill="white" opacity="0.2"><animate attributeName="opacity" values="0.2;0.4;0.2" dur="4s" repeatCount="indefinite"/></circle></svg>');
        }

        .card-icon {
            font-size: 4rem;
            color: #FFD700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            z-index: 2;
            position: relative;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        .card-content {
            padding: 2rem;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #2d5016;
            margin-bottom: 1rem;
        }

        .card-description {
            color: #666;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .card-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: #888;
        }

        .join-btn {
            width: 100%;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            border: none;
            padding: 1rem;
            border-radius: 10px;
            color: #2d5016;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .join-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(255, 215, 0, 0.4);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            position: relative;
            animation: modalSlideIn 0.4s ease;
        }

        @keyframes modalSlideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .close {
            position: absolute;
            right: 2rem;
            top: 1.5rem;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #2d5016;
        }

        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #25D366;
            color: white;
            padding: 1rem;
            border-radius: 50%;
            text-decoration: none;
            font-size: 1.5rem;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.5);
            z-index: 1000;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 30px rgba(37, 211, 102, 0.7);
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .search-filter {
                flex-direction: column;
                width: 100%;
            }
            
            .search-box, .filter-select {
                width: 100%;
            }
            
            .page-title h1 {
                font-size: 2rem;
            }
            
            .ekstrakurikuler-grid {
                grid-template-columns: 1fr;
            }
            
            .categories-filter {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <style>
        /* Dropdown user profile styling */
        .group:hover .group-hover\:block {
            display: block !important;
        }
        .min-w-\[220px\] {
            min-width: 220px;
        }
        .rounded-xl {
            border-radius: 1rem;
        }
        .rounded-full {
            border-radius: 9999px;
        }
        .bg-green-100 {
            background: #d1fae5;
        }
        .text-green-700 {
            color: #2d5016;
        }
        .bg-green-50 {
            background: #f0fdf4;
        }
        .hover\:bg-green-50:hover {
            background: #f0fdf4;
        }
        .bg-red-50 {
            background: #fef2f2;
        }
        .hover\:bg-red-100:hover {
            background: #fee2e2;
        }
        .text-red-700 {
            color: #b91c1c;
        }
    </style>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <div class="logo-icon">🕌</div>
                <div class="logo-text">PESANTREN DARULARAFAH RAYA</div>
            </div>
            <div class="header-actions" style="display: flex; align-items: center; gap: 2rem;">
                <div class="search-filter" style="display: flex; align-items: center; gap: 1rem;">
                    <input type="text" class="search-box" id="searchBox" placeholder="Cari ekstrakurikuler...">
                    <select class="filter-select" id="difficultyFilter">
                        <option value="">Semua Tingkat</option>
                        <option value="pemula">Pemula</option>
                        <option value="menengah">Menengah</option>
                        <option value="lanjutan">Lanjutan</option>
                    </select>
                </div>
                @auth
                <div class="profile-group group" style="position: relative;">
                    <button class="profile-dropdown-btn">
                        <span class="profile-avatar">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</span>
                        <span>{{ Auth::user()->name }}</span>
                        <svg style="width:22px;height:22px;margin-left:6px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="profile-dropdown-menu">
                        <span class="profile-dropdown-avatar-lg">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</span>
                        <div class="profile-dropdown-username">{{ Auth::user()->name }}</div>
                        <div class="profile-dropdown-email">{{ Auth::user()->email }}</div>
                        <a href="{{ route('profile') }}" class="profile-dropdown-link">Profil</a>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="profile-dropdown-logout-btn">Logout</button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="login-register-link login-link">Login</a> 
                <a href="{{ route('register') }}" class="login-register-link register-link">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="main-content">

        <div class="page-title">
            <h1>🎯 Ekstrakurikuler Pesantren</h1>
            <p>Kembangkan Bakat dan Minat dalam Lingkungan Islami</p>
        </div>

        <!-- Tambahkan tombol di sini -->
        <div style="text-align:center; margin-bottom:2rem;">
            <a href="{{ route('daftar.ekskul') }}"
               class="join-btn"
               style="max-width:300px;display:inline-block;">
                Daftar Sekarang
            </a>
        </div>

        <div class="categories-filter">
            <button class="category-btn active"data-category="all">Semua</button>
            <button class="category-btn" data-category="Ilmiah dan Keterampilan">Ilmiah dan Keterampilan</button>
            <button class="category-btn" data-category="seni">Seni</button>
            <button class="category-btn" data-category="olahraga">Olahraga</button>
        </div>
  <!-- Ilmiah dan Keterampilan -->
        <div class="ekstrakurikuler-grid" id="ekskulGrid">
            @foreach($ekskulList as $ekskul)
            <div class="ekskul-card" data-category="{{ $ekskul->category }}" data-level="{{ $ekskul->level }}">
                <div class="card-header">
                    <div class="card-icon">⛺</div> <!-- Optional: ganti icon sesuai kategori/level jika mau -->
                </div>
                <div class="card-content">
                    <h3 class="card-title">{{ $ekskul->name }}</h3>
                    <p class="card-description">{{ $ekskul->description }}</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ {{ $ekskul->schedule_day ?? '-' }}</div>
                        <div class="detail-item">👥 {{ $ekskul->quota ?? '-' }} Santri</div>
                        <div class="detail-item">📊 {{ ucfirst($ekskul->level) }}</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php
                            $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekstrakurikuler_id', $ekskul->id);
                        @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="{{ $ekskul->id }}">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
            @endforeach

            <div class="ekskul-card" data-category="Ilmiah dan Keterampilan" data-level="menengah">
                <div class="card-header">
                    <div class="card-icon">🔊</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Arabic Club</h3>
                    <p class="card-description">Arabic Club.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Selasa-Kamis</div>
                        <div class="detail-item">👥 20 Santri</div>
                        <div class="detail-item">📊 Menengah</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php
                            $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Arabic Club');
                        @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Arabic Club">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>

            <div class="ekskul-card" data-category="Ilmiah dan Keterampilan" data-level="lanjutan">
                <div class="card-header">
                    <div class="card-icon">🔊</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">English Club</h3>
                    <p class="card-description">Memperdalam bahasa Inggris melalui percakapan, penulisan, dan pemahaman teks.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Rabu-Jumat</div>
                        <div class="detail-item">👥 15 Santri</div>
                        <div class="detail-item">📊 Lanjutan</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'English Club'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="English Club">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>

            <div class="ekskul-card" data-category="Ilmiah dan Keterampilan" data-level="pemula">
                <div class="card-header">
                    <div class="card-icon">👨‍🔬</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">MIPA Club</h3>
                    <p class="card-description">MIPA Club.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Senin-Rabu</div>
                        <div class="detail-item">👥 25 Santri</div>
                        <div class="detail-item">📊 Pemula</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'MIPA Club'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="MIPA Club">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>

            <div class="ekskul-card" data-category="Ilmiah dan Keterampilan" data-level="menengah">
                <div class="card-header">
                    <div class="card-icon">💬</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Pidato 3 Bahasa</h3>
                    <p class="card-description">Belajar seni berpidato dalam tiga bahasa: Arab, Inggris, dan Indonesia.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Selasa-Kamis</div>
                        <div class="detail-item">👥 18 Santri</div>
                        <div class="detail-item">📊 Menengah</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Pidato 3 Bahasa'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Pidato 3 Bahasa">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>

            <div class="ekskul-card" data-category="Ilmiah dan Keterampilan" data-level="menengah">
                <div class="card-header">
                    <div class="card-icon">📕</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Kitab Kuning</h3>
                    <p class="card-description">Belajar kitab kuning dan pemahaman teks-teks klasik.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Selasa-Kamis</div>
                        <div class="detail-item">👥 18 Santri</div>
                        <div class="detail-item">📊 Menengah</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Kitab Kuning'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Kitab Kuning">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>

            <div class="ekskul-card" data-category="Ilmiah dan Keterampilan" data-level="pemula">
                <div class="card-header">
                    <div class="card-icon">🉐</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Organisasi Santri OPPDA / OPDYGA</h3>
                    <p class="card-description">Organisasi Santri OPPDA / OPDYGA.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Rabu-Jumat</div>
                        <div class="detail-item">👥 22 Santri</div>
                        <div class="detail-item">📊 Pemula</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Organisasi Santri OPPDA / OPDYGA'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Organisasi Santri OPPDA / OPDYGA">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>

            <!-- Olahraga -->
            <div class="ekskul-card" data-category="olahraga" data-level="pemula">
                <div class="card-header">
                    <div class="card-icon">🥋</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Pencak Silat</h3>
                    <p class="card-description">Bela diri tradisional Indonesia dengan filosofi dan nilai-nilai keislaman yang kuat.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Senin-Jumat</div>
                        <div class="detail-item">👥 30 Santri</div>
                        <div class="detail-item">📊 Pemula</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Pencak Silat'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Pencak Silat">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
            <div class="ekskul-card" data-category="olahraga" data-level="menengah">
                <div class="card-header">
                    <div class="card-icon">⚽</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Bola Kaki</h3>
                    <p class="card-description">Olahraga bola kaki dengan pelatihan teknik dan strategi, serta persiapan kompetisi.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Selasa-Kamis</div>
                        <div class="detail-item">👥 24 Santri</div>
                        <div class="detail-item">📊 Menengah</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Bola Kaki'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Bola Kaki">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
            <div class="ekskul-card" data-category="olahraga" data-level="lanjutan">
                <div class="card-header">
                    <div class="card-icon">⚽</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Futsal</h3>
                    <p class="card-description">Olahraga futsal dengan pelatihan teknik dan strategi, serta persiapan kompetisi.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Rabu-Sabtu</div>
                        <div class="detail-item">👥 20 Santri</div>
                        <div class="detail-item">📊 Lanjutan</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Futsal'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Futsal">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
            <div class="ekskul-card" data-category="olahraga" data-level="pemula">
                <div class="card-header">
                    <div class="card-icon">🏀</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Basket</h3>
                    <p class="card-description">Olahraga basket dengan pelatihan teknik dan strategi, serta persiapan kompetisi.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Senin-Rabu</div>
                        <div class="detail-item">👥 16 Santri</div>
                        <div class="detail-item">📊 Pemula</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Basket'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Basket">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
            <div class="ekskul-card" data-category="olahraga" data-level="menengah">
                <div class="card-header">
                    <div class="card-icon">🏐</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Volleyball</h3>
                    <p class="card-description">Olahraga volleyball dengan pelatihan teknik dan strategi, serta persiapan kompetisi.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Selasa-Kamis</div>
                        <div class="detail-item">👥 20 Santri</div>
                        <div class="detail-item">📊 Menengah</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Volleyball'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Volleyball">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
            <div class="ekskul-card" data-category="olahraga" data-level="lanjutan">
                <div class="card-header">
                    <div class="card-icon">🏸</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Badminton</h3>
                    <p class="card-description">Olahraga badminton dengan pelatihan teknik dan strategi, serta persiapan kompetisi.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Rabu-Jumat</div>
                        <div class="detail-item">👥 12 Santri</div>
                        <div class="detail-item">📊 Lanjutan</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Badminton'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Badminton">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
            <div class="ekskul-card" data-category="olahraga" data-level="pemula">
                <div class="card-header">
                    <div class="card-icon">🏓</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Tenis Meja</h3>
                    <p class="card-description">Olahraga tenis meja dengan pelatihan teknik dan strategi, serta persiapan kompetisi.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Senin-Jumat</div>
                        <div class="detail-item">👥 35 Santri</div>
                        <div class="detail-item">📊 Pemula</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Tenis Meja'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Tenis Meja">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
            <div class="ekskul-card" data-category="olahraga" data-level="menengah">
                <div class="card-header">
                    <div class="card-icon">🏹</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Panahan</h3>
                    <p class="card-description">Olahraga panahan dengan pelatihan teknik dan strategi, serta persiapan kompetisi.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Selasa-Kamis</div>
                        <div class="detail-item">👥 28 Santri</div>
                        <div class="detail-item">📊 Menengah</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Panahan'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Panahan">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>

            <!-- Bahasa -->
            <div class="ekskul-card" data-category="olahraga" data-level="pemula">
                <div class="card-header">
                    <div class="card-icon">🏓</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Tenis Meja</h3>
                    <p class="card-description">Olahraga tenis meja dengan pelatihan teknik dan strategi, serta persiapan kompetisi.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Senin-Jumat</div>
                        <div class="detail-item">👥 35 Santri</div>
                        <div class="detail-item">📊 Pemula</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                            @csrf
                            <input type="hidden" name="ekskul" value="Tenis Meja">
                            <button type="submit" class="join-btn">Bergabung Sekarang</button>
                        </form>
                    @endguest
                </div>
            </div>

            <div class="ekskul-card" data-category="olahraga" data-level="menengah">
                <div class="card-header">
                    <div class="card-icon">🏹</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Panahan</h3>
                    <p class="card-description">Olahraga panahan dengan pelatihan teknik dan strategi, serta persiapan kompetisi.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Selasa-Kamis</div>
                        <div class="detail-item">👥 28 Santri</div>
                        <div class="detail-item">📊 Menengah</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                            @csrf
                            <input type="hidden" name="ekskul" value="Panahan">
                            <button type="submit" class="join-btn">Bergabung Sekarang</button>
                        </form>
                    @endguest
                </div>
            </div>

            <div class="ekskul-card" data-category="Seni" data-level="lanjutan">
                <div class="card-header">
                    <div class="card-icon">📚</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Tahfidz Qur'an</h3>
                    <p class="card-description">Meningkatkan kemampuan membaca, memahami, dan menghayati isi Al-Quran.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Rabu-Jumat</div>
                        <div class="detail-item">👥 15 Santri</div>
                        <div class="detail-item">📊 Lanjutan</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', "Tahfidz Qur'an"); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Tahfidz Qur'an">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>

            <!-- Seni -->
            <div class="ekskul-card" data-category="seni" data-level="pemula">
                <div class="card-header">
                    <div class="card-icon">📖</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Qori</h3>
                    <p class="card-description">Pelatihan dasar membaca Al-Qur'an untuk santri baru dengan pendekatan praktis dan interaktif.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Senin-Rabu</div>
                        <div class="detail-item">👥 40 Santri</div>
                        <div class="detail-item">📊 Pemula</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Qori'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Qori">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>

            <div class="ekskul-card" data-category="seni" data-level="menengah">
                <div class="card-header">
                    <div class="card-icon">🥁</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Hadroh</h3>
                    <p class="card-description">Mengasah keterampilan hadroh tingkat lanjut untuk santri berpengalaman.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Selasa-Kamis</div>
                        <div class="detail-item">👥 25 Santri</div>
                        <div class="detail-item">📊 Menengah</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Hadroh'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Hadroh">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>

            <div class="ekskul-card" data-category="seni" data-level="lanjutan">
                <div class="card-header">
                    <div class="card-icon">🖌️</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Kaligrafi</h3>
                    <p class="card-description">Kajian mendalam tentang seni kaligrafi dalam perspektif Islam.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Jumat</div>
                        <div class="detail-item">👥 10 Santri</div>
                        <div class="detail-item">📊 Lanjutan</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Kaligrafi'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Kaligrafi">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
        
            <div class="ekskul-card" data-category="seni" data-level="menengah">
                <div class="card-header">
                    <div class="card-icon">🥁</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">Drumband</h3>
                    <p class="card-description">Mengasah keterampilan drumband tingkat lanjut untuk santri berpengalaman.</p>
                    <div class="card-details">
                        <div class="detail-item">⏰ Selasa-Kamis</div>
                        <div class="detail-item">👥 25 Santri</div>
                        <div class="detail-item">📊 Menengah</div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="join-btn">Bergabung Sekarang</a>
                    @else
                        @php $sudahDaftar = $user && $user->registrations && $user->registrations->contains('ekskul', 'Drumband'); @endphp
                        @if($sudahDaftar)
                            <button class="join-btn" style="background: #ccc; color: #666; cursor: not-allowed;" disabled>Sudah Terdaftar</button>
                        @else
                            <form action="{{ route('ekskul.store') }}" method="POST" class="ekskul-join-form">
                                @csrf
                                <input type="hidden" name="ekskul" value="Drumband">
                                <button type="submit" class="join-btn">Bergabung Sekarang</button>
                            </form>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </main>
    <div class="modal" id="ekskulModal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Detail Ekstrakurikuler</h2>
            <div id="modalBody">
                <!-- Konten modal akan diisi melalui JavaScript -->
            </div>
        </div>
    </div>

    <!-- Pop up notifikasi sukses daftar ekskul -->
    <div id="successPopup" style="display:none;position:fixed;top:30px;right:30px;z-index:3000;background:#4a7c29;color:white;padding:1.5rem 2.5rem;border-radius:15px;box-shadow:0 8px 32px rgba(0,0,0,0.2);font-size:1.2rem;animation:fadeInDown 0.5s;">
        <span id="successPopupMsg"></span>
    </div>

    <!-- Notifikasi sukses daftar ekskul -->
    <div id="successNotif" style="display:none;position:fixed;top:30px;right:30px;z-index:3000;background:#4a7c29;color:white;padding:1.5rem 2.5rem;border-radius:15px;box-shadow:0 4px 20px rgba(0,0,0,0.2);font-size:1.2rem;animation:fadeInNotif 0.5s;">
        <span id="notifText">Berhasil daftar ekskul!</span>
    </div>
    <style>
    @keyframes fadeInNotif {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    </style>

    <a href="https://wa.me/6281234567890" class="whatsapp-float" target="_blank">
        💬
    </a>

    <script>
        // Script untuk filter kategori ekstrakurikuler
        const categoryBtns = document.querySelectorAll('.category-btn');
        const ekskulCards = document.querySelectorAll('.ekskul-card');

        categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const category = btn.getAttribute('data-category');

                // Update active class for buttons
                categoryBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                // Filter ekskul cards
                ekskulCards.forEach(card => {
                    if (category === 'all' || card.getAttribute('data-category') === category) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Script untuk pencarian ekstrakurikuler
        const searchBox = document.getElementById('searchBox');

        searchBox.addEventListener('input', () => {
            const searchTerm = searchBox.value.toLowerCase();

            ekskulCards.forEach(card => {
                const title = card.querySelector('.card-title').innerText.toLowerCase();
                const description = card.querySelector('.card-description').innerText.toLowerCase();

                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Script untuk membuka dan menutup modal
        function openModal(ekskulName) {
            const modal = document.getElementById('ekskulModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalBody = document.getElementById('modalBody');

            modalTitle.innerText = ekskulName;

            // Tambahkan konten dinamis sesuai dengan nama ekstrakurikuler
            let content = `<p>Informasi detail tentang ${ekskulName} akan ditampilkan di sini.</p>`;
            modalBody.innerHTML = content;

            modal.style.display = 'block';
        }

        function closeModal() {
            const modal = document.getElementById('ekskulModal');
            modal.style.display = 'none';
        }

        // Tutup modal saat mengklik di luar konten modal
        window.onclick = function(event) {
            const modal = document.getElementById('ekskulModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        // AJAX submit untuk form daftar ekskul
        document.querySelectorAll('.ekskul-card form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = form.querySelector('.join-btn');
                btn.disabled = true;
                btn.innerText = 'Memproses...';
                const formData = new FormData(form);
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': form.querySelector('[name=_token]').value
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    // Tampilkan pop up sukses
                    showSuccessPopup('Berhasil daftar di ekskul ' + formData.get('ekskul'));
                    btn.innerText = 'Sudah Terdaftar';
                    btn.classList.add('bg-gray-400');
                    btn.disabled = true;
                })
                .catch(err => {
                    showSuccessPopup('Gagal mendaftar. Silakan coba lagi.');
                    btn.innerText = 'Bergabung Sekarang';
                    btn.disabled = false;
                });
            });
        });

        // Tambahkan AJAX untuk form daftar ekskul
        const ekskulForms = document.querySelectorAll('.ekskul-join-form');
        Array.from(ekskulForms).forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(form);
                const ekskul = formData.get('ekskul');
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
                    },
                    body: formData
                })
                .then(res => {
                    if (res.ok) return res.json();
                    throw new Error('Gagal daftar ekskul');
                })
                .then(data => {
                    showSuccessNotif(ekskul);
                    setButtonToSudahTerdaftar(form);
                })
                .catch(err => {
                    showSuccessNotif(ekskul); // fallback: tetap tampilkan notif walau response bukan json
                    setButtonToSudahTerdaftar(form);
                });
            });
        });

        function showSuccessPopup(msg) {
            const popup = document.getElementById('successPopup');
            const msgSpan = document.getElementById('successPopupMsg');
            msgSpan.innerText = msg;
            popup.style.display = 'block';
            setTimeout(() => {
                popup.style.display = 'none';
            }, 2500);
        }

        function setButtonToSudahTerdaftar(form) {
            const btn = form.querySelector('button[type="submit"]');
            btn.innerText = 'Sudah Terdaftar';
            btn.disabled = true;
            btn.style.background = 'linear-gradient(135deg, #FFD700, #FFA500)';
            btn.style.color = '#2d5016';
            btn.style.cursor = 'not-allowed';
            btn.classList.add('sudah-terdaftar');
        }
    </script>
</body>
</html>

