<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - Andfi Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --theme-teal: #164b43;
            --theme-teal-dark: #103832;
            --theme-sage: #7db7b0;
            --theme-cream: #f3f2ee;
            --theme-orange: #ff6600;
            --theme-orange-hover: #e65c00;
            --theme-text: #1e293b;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--theme-cream);
            color: var(--theme-text);
            overflow-x: hidden;
        }

        /* Top Header Bar */
        .top-header {
            height: 76px;
            background: var(--theme-cream);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem 0 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }
        .brand-area {
            width: 260px;
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-logo-wrap {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .brand-title {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--theme-teal);
            letter-spacing: -0.3px;
        }
        .search-bar-drive {
            background-color: #ffffff;
            border-radius: 50px;
            padding: 0.45rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            max-width: 460px;
            border: 1.5px solid #e2e0d8;
            transition: 0.2s;
        }
        .search-bar-drive:focus-within {
            border-color: var(--theme-orange);
            box-shadow: 0 4px 14px rgba(255, 102, 0, 0.12);
        }
        .search-bar-drive input {
            border: none;
            background: transparent;
            width: 100%;
            font-size: 0.9rem;
            outline: none;
            color: var(--theme-text);
        }
        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            padding: 0.35rem 0.5rem 0.35rem 1rem;
            border-radius: 50px;
            border: 1px solid #e2e0d8;
        }
        .user-avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--theme-teal);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Sidebar Hijau Teal Tua Melengkung */
        .sidebar-drive {
            width: 260px;
            background: var(--theme-teal);
            color: #ffffff;
            position: fixed;
            top: 76px;
            bottom: 0;
            left: 0;
            border-top-right-radius: 36px;
            padding: 1.75rem 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 1020;
            box-shadow: 4px 0 24px rgba(22, 75, 67, 0.18);
        }
        .btn-quick-pill {
            background: var(--theme-orange);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.88rem;
            border-radius: 50px;
            padding: 0.72rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 6px 16px rgba(255, 102, 0, 0.28);
            transition: 0.2s;
            margin-bottom: 1.5rem;
        }
        .btn-quick-pill:hover {
            background: var(--theme-orange-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }
        .nav-drive .nav-link {
            color: rgba(255, 255, 255, 0.78);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.7rem 1rem;
            border-radius: 14px;
            margin-bottom: 0.3rem;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.2s;
        }
        .nav-drive .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
        }
        .nav-drive .nav-link.active {
            background: var(--theme-sage);
            color: #103832;
            font-weight: 700;
        }
        .sidebar-footer-info {
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            padding-top: 1rem;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.85);
        }

        /* Main Area */
        .main-drive {
            margin-left: 260px;
            margin-top: 76px;
            padding: 1.5rem 2.5rem 3rem;
            min-height: calc(100vh - 76px);
            background-color: #ffffff;
            border-top-left-radius: 28px;
        }
        .page-heading-title {
            color: var(--theme-teal);
            letter-spacing: -0.4px;
        }
        .page-heading-badge {
            background-color: var(--theme-orange);
            color: #ffffff;
        }

        /* Kartu & Form CRUD */
        .card-modern {
            background: #f9f8f6;
            border: 1px solid #e6e4dd;
            border-radius: 18px;
            box-shadow: none;
        }
        .form-label-sm {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #164b43;
        }
        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid #d5d2c8;
            background-color: #ffffff;
            padding: 0.65rem 0.95rem;
            font-size: 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--theme-teal);
            box-shadow: 0 0 0 3px rgba(22, 75, 67, 0.14);
        }
        .btn-primary-modern {
            background-color: var(--theme-orange);
            border: none;
            border-radius: 50px;
            padding: 0.65rem 1.4rem;
            font-weight: 700;
            color: #fff;
            transition: 0.2s;
        }
        .btn-primary-modern:hover {
            background-color: var(--theme-orange-hover);
            color: #fff;
        }
        .table-modern th {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #164b43;
            border-bottom: 1px solid #e2e0d8;
            padding: 0.9rem 1rem;
            background: transparent;
        }
        .table-modern td {
            padding: 0.95rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f0eb;
            font-size: 0.9rem;
        }
        .table-modern tbody tr:hover {
            background-color: #f3f8f7;
        }

        /* Custom Modal Logout + Animasi Geser */
        .logout-overlay {
            position: fixed;
            inset: 0;
            background: rgba(16, 56, 50, 0.55);
            backdrop-filter: blur(5px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 1.5rem;
            animation: fadeInOverlay 0.25s ease;
        }
        .logout-overlay.show {
            display: flex;
        }
        .logout-modal-box {
            background: #f3f2ee;
            border: 3px solid #164b43;
            border-radius: 28px;
            width: 100%;
            max-width: 400px;
            padding: 2.4rem 2.15rem 2.35rem;
            text-align: center;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.25);
            animation: popModal 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .logout-icon-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #164b43;
            color: #ff6600;
            font-size: 1.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            box-shadow: 0 8px 20px rgba(22, 75, 67, 0.22);
            transition: transform 0.35s ease;
        }
        .btn-cancel-round {
            background: #e2e0d8;
            color: #1e293b;
            border: none;
            border-radius: 50px;
            padding: 0.72rem 1.5rem;
            font-weight: 700;
            font-size: 0.9rem;
            transition: 0.2s;
        }
        .btn-cancel-round:hover {
            background: #d4d1c7;
        }
        .btn-confirm-round {
            background: #ff6600;
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 0.72rem 1.5rem;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 6px 16px rgba(255, 102, 0, 0.28);
            transition: 0.2s;
        }
        .btn-confirm-round:hover {
            background: #e65c00;
            transform: translateY(-1px);
        }

        /* Track Animasi Geser (Slide to Exit) */
        .slide-track {
            position: relative;
            width: 100%;
            height: 56px;
            background: #164b43;
            border-radius: 50px;
            padding: 5px;
            margin-top: 0.75rem;
            display: none;
            align-items: center;
            overflow: hidden;
            user-select: none;
            box-shadow: inset 0 3px 8px rgba(0, 0, 0, 0.25);
        }
        .slide-track.active {
            display: flex;
            animation: popModal 0.25s ease;
        }
        .slide-fill {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 56px;
            background: linear-gradient(90deg, #ff6600, #ff8533);
            border-radius: 50px;
            z-index: 1;
            pointer-events: none;
        }
        .slide-thumb {
            width: 46px;
            height: 46px;
            background: #ffffff;
            color: #ff6600;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 800;
            cursor: grab;
            position: relative;
            z-index: 3;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            touch-action: none;
        }
        .slide-thumb:active {
            cursor: grabbing;
            transform: scale(1.06);
        }
        .slide-label {
            position: absolute;
            width: 100%;
            text-align: center;
            color: rgba(255, 255, 255, 0.88);
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            padding-left: 30px;
            z-index: 2;
            pointer-events: none;
        }

        @keyframes fadeInOverlay {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes popModal {
            from { opacity: 0; transform: scale(0.88) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        @media print {
            .sidebar-drive, .top-header, .d-print-none, .logout-overlay { display: none !important; }
            .main-drive { margin: 0 !important; padding: 0 !important; }
        }
    </style>
</head>
<body>

<!-- TOP NAVBAR -->
<header class="top-header d-print-none">
    <div class="d-flex align-items-center flex-grow-1">
        <div class="brand-area">
            <div class="brand-logo-wrap">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" style="width: 36px; height: 36px; object-fit: contain;">
            </div>
            <span class="brand-title">Andfi Library</span>
        </div>

        <form action="{{ route('books.index') }}" method="GET" class="search-bar-drive d-none d-md-flex">
            <i class="bi bi-search text-muted"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul buku, pengarang, atau kode...">
        </form>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge rounded-pill text-bg-light border px-3 py-2 text-muted d-none d-lg-inline-block">
            <i class="bi bi-calendar3 me-1" style="color: var(--theme-orange);"></i> {{ now()->format('d M Y') }}
        </span>

        @auth
        <div class="user-pill">
            <div class="text-end lh-1">
                <div class="fw-bold small text-dark">{{ auth()->user()->name }}</div>
                <small class="fw-semibold text-uppercase" style="font-size: 0.65rem; color: var(--theme-orange);">{{ auth()->user()->role }}</small>
            </div>
            <div class="user-avatar-circle">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
        @endauth
    </div>
</header>

<!-- SIDEBAR HIJAU TEAL MELENGKUNG -->
<aside class="sidebar-drive d-print-none">
    <div>
        <a href="{{ route('borrowings.index') }}" class="btn-quick-pill">
            <i class="bi bi-plus-circle-fill"></i>
            <span>Pinjam Buku Baru</span>
        </a>

        <ul class="nav flex-column nav-drive">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Beranda Utama
                </a>
            </li>

            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'petugas']))
            <li class="nav-item">
                <a href="{{ route('members.index') }}" class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Kelola Anggota
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-folder-fill"></i> Kategori Buku
                </a>
            </li>
            @endif

            <li class="nav-item">
                <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                    <i class="bi bi-book-fill"></i> Katalog Buku
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('borrowings.index') }}" class="nav-link {{ request()->routeIs('borrowings.index') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i> Transaksi
                </a>
            </li>

            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'petugas']))
            <li class="nav-item">
                <a href="{{ route('borrowings.report') }}" class="nav-link {{ request()->routeIs('borrowings.report') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan
                </a>
            </li>
            @endif
        </ul>
    </div>

    <div class="sidebar-footer-info">
        <div class="d-flex justify-content-between mb-1">
            <span>Tarif Denda</span>
            <span class="fw-bold">Rp 5.000/hari</span>
        </div>
        <div class="progress mb-3" style="height: 5px; background: rgba(255,255,255,0.2);">
            <div class="progress-bar" style="width: 75%; background-color: var(--theme-orange);"></div>
        </div>

        <button type="button" onclick="confirmLogout()" class="btn btn-sm w-100 text-white fw-semibold d-flex align-items-center justify-content-center gap-2 py-2 rounded-pill" style="background: rgba(255,255,255,0.14);">
            <i class="bi bi-box-arrow-right"></i> Keluar Aplikasi
        </button>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</aside>

<!-- MAIN CONTENT -->
<main class="main-drive">
    <div class="d-flex align-items-center gap-3 mb-4 d-print-none">
        <h3 class="fw-bold mb-0 page-heading-title">@yield('page_title', 'Laporan dan Peminjaman')</h3>
        <span class="page-heading-badge rounded-3 px-2 py-1 d-inline-flex align-items-center justify-content-center">
            <i class="bi bi-journal-bookmark-fill"></i>
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<!-- MODAL KONFIRMASI LOGOUT + ANIMASI GESER -->
<div id="logoutOverlay" class="logout-overlay d-print-none" onclick="closeLogoutOutside(event)">
    <div class="logout-modal-box">
        <div id="logoutIconCircle" class="logout-icon-circle">
            <i id="logoutIcon" class="bi bi-door-closed-fill"></i>
        </div>

        <h5 id="logoutTitle" class="fw-bold mb-2" style="color: #164b43;">Yakin ingin keluar?</h5>
        <p id="logoutSubtitle" class="small text-muted mb-4" style="line-height: 1.55;">Apakah Anda yakin ingin keluar dari aplikasi Andfi Library?</p>

        <!-- Tahap 1: Tombol Batal & Ya, Keluar -->
        <div id="logoutStepButtons" class="d-flex justify-content-center gap-3 pt-1">
            <button type="button" onclick="closeLogoutModal()" class="btn-cancel-round flex-fill">Batal</button>
            <button type="button" onclick="activateSlideStep()" class="btn-confirm-round flex-fill">Ya, Keluar</button>
        </div>

        <!-- Tahap 2: Animasi Geser untuk Keluar -->
        <div id="slideTrack" class="slide-track">
            <div id="slideFill" class="slide-fill"></div>
            <div id="slideThumb" class="slide-thumb">
                <i class="bi bi-chevron-double-right"></i>
            </div>
            <span id="slideLabel" class="slide-label">Geser ke kanan untuk keluar</span>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const overlay = document.getElementById('logoutOverlay');
    const stepButtons = document.getElementById('logoutStepButtons');
    const slideTrack = document.getElementById('slideTrack');
    const slideThumb = document.getElementById('slideThumb');
    const slideFill = document.getElementById('slideFill');
    const slideLabel = document.getElementById('slideLabel');
    const logoutTitle = document.getElementById('logoutTitle');
    const logoutSubtitle = document.getElementById('logoutSubtitle');
    const logoutIcon = document.getElementById('logoutIcon');
    const logoutIconCircle = document.getElementById('logoutIconCircle');

    let isDragging = false;
    let startX = 0;
    let currentX = 0;

    function confirmLogout() {
        resetLogoutModal();
        overlay.classList.add('show');
    }

    function closeLogoutModal() {
        overlay.classList.remove('show');
        resetLogoutModal();
    }

    function closeLogoutOutside(e) {
        if (e.target === overlay) {
            closeLogoutModal();
        }
    }

    function resetLogoutModal() {
        stepButtons.classList.remove('d-none');
        slideTrack.classList.remove('active');
        slideThumb.style.transition = 'none';
        slideFill.style.transition = 'none';
        slideThumb.style.transform = 'translateX(0px)';
        slideFill.style.width = '56px';
        slideLabel.textContent = 'Geser ke kanan untuk keluar';
        logoutTitle.textContent = 'Yakin ingin keluar?';
        logoutSubtitle.textContent = 'Apakah Anda yakin ingin keluar dari aplikasi Andfi Library?';
        logoutIcon.className = 'bi bi-door-closed-fill';
        logoutIconCircle.style.transform = 'scale(1)';
        isDragging = false;
        currentX = 0;
    }

    function activateSlideStep() {
        stepButtons.classList.add('d-none');
        slideTrack.classList.add('active');
        logoutTitle.textContent = 'Satu langkah lagi!';
        logoutSubtitle.textContent = 'Geser tombol putih ke ujung kanan untuk mengakhiri sesi.';
    }

    function startDrag(clientX) {
        isDragging = true;
        startX = clientX - currentX;
        slideThumb.style.transition = 'none';
        slideFill.style.transition = 'none';
    }

    function onDrag(clientX) {
        if (!isDragging) return;
        const maxSlide = slideTrack.clientWidth - slideThumb.clientWidth - 10;
        let moveX = clientX - startX;
        if (moveX < 0) moveX = 0;
        if (moveX > maxSlide) moveX = maxSlide;

        currentX = moveX;
        slideThumb.style.transform = `translateX(${moveX}px)`;
        slideFill.style.width = `${moveX + 56}px`;

        if (moveX > maxSlide * 0.65) {
            logoutIcon.className = 'bi bi-door-open-fill';
            logoutIconCircle.style.transform = 'scale(1.1) rotate(-6deg)';
        } else {
            logoutIcon.className = 'bi bi-door-closed-fill';
            logoutIconCircle.style.transform = 'scale(1)';
        }

        if (moveX >= maxSlide * 0.92) {
            isDragging = false;
            slideThumb.style.transform = `translateX(${maxSlide}px)`;
            slideFill.style.width = '100%';
            slideLabel.textContent = 'Berhasil keluar...';
            logoutTitle.textContent = 'Sampai jumpa!';
            logoutSubtitle.textContent = 'Mengalihkan ke halaman login...';

            setTimeout(() => {
                document.getElementById('logout-form').submit();
            }, 450);
        }
    }

    function endDrag() {
        if (!isDragging) return;
        isDragging = false;
        const maxSlide = slideTrack.clientWidth - slideThumb.clientWidth - 10;
        if (currentX < maxSlide * 0.92) {
            currentX = 0;
            slideThumb.style.transition = 'transform 0.3s cubic-bezier(0.22, 1, 0.36, 1)';
            slideFill.style.transition = 'width 0.3s cubic-bezier(0.22, 1, 0.36, 1)';
            slideThumb.style.transform = 'translateX(0px)';
            slideFill.style.width = '56px';
            logoutIcon.className = 'bi bi-door-closed-fill';
            logoutIconCircle.style.transform = 'scale(1)';
        }
    }

    slideThumb.addEventListener('mousedown', (e) => startDrag(e.clientX));
    window.addEventListener('mousemove', (e) => onDrag(e.clientX));
    window.addEventListener('mouseup', endDrag);

    slideThumb.addEventListener('touchstart', (e) => startDrag(e.touches[0].clientX));
    window.addEventListener('touchmove', (e) => onDrag(e.touches[0].clientX));
    window.addEventListener('touchend', endDrag);
</script>
</body>
</html>