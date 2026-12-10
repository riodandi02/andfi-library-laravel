<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Andfi Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            /* Background terbelah 2 warna persis seperti referensi */
            background: linear-gradient(90deg, #f3f2ee 50%, #7db7b0 50%);
            position: relative;
            overflow-x: hidden;
        }

        /* Dekorasi 3x3 titik bulat oranye di pojok kiri atas */
        .dots-grid {
            position: fixed;
            top: 28px;
            left: 32px;
            display: grid;
            grid-template-columns: repeat(3, 28px);
            gap: 18px;
            z-index: 1;
            pointer-events: none;
        }
        .dots-grid span {
            width: 28px;
            height: 28px;
            background-color: #ff6600;
            border-radius: 50%;
            display: block;
        }

        /* Kartu Utama Split-Screen */
        .split-card {
            width: 100%;
            max-width: 820px;
            min-height: 470px;
            display: flex;
            border-radius: 26px;
            overflow: hidden;
            border: 4px solid #164b43;
            box-shadow: 0 24px 50px rgba(15, 35, 32, 0.22);
            position: relative;
            z-index: 2;
            background: #f3f2ee;
        }

        /* Panel Kiri: Area Logo Andfi Library */
        .split-left {
            flex: 1;
            background-color: #f3f2ee;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 2rem;
            text-align: center;
        }
        .split-left img {
            width: 220px;
            max-width: 85%;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.06));
        }

        /* Panel Kanan: Form Login Hijau Teal Tua */
        .split-right {
            flex: 1;
            background-color: #164b43;
            color: #ffffff;
            padding: 3rem 2.75rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Input Outline Bergaya Minimalis seperti di Gambar */
        .input-colorshift {
            width: 100%;
            background-color: rgba(255, 255, 255, 0.04);
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            border-radius: 8px;
            padding: 0.72rem 1rem;
            color: #ffffff;
            font-size: 0.9rem;
            outline: none;
            transition: 0.2s;
        }
        .input-colorshift::placeholder {
            color: rgba(255, 255, 255, 0.65);
        }
        .input-colorshift:focus {
            border-color: #ff6600;
            background-color: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(255, 102, 0, 0.22);
        }

        /* Tombol Oranye */
        .btn-colorshift {
            background-color: #ff6600;
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.25rem;
            font-weight: 700;
            font-size: 0.92rem;
            color: #ffffff;
            width: 100%;
            transition: 0.2s;
            cursor: pointer;
        }
        .btn-colorshift:hover {
            background-color: #e65c00;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .link-orange {
            color: #ff7b24;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .link-orange:hover {
            color: #ff9955;
            text-decoration: underline;
        }

        /* Badge Kanan Bawah */
        .presented-pill {
            position: fixed;
            bottom: 20px;
            right: 24px;
            background: #ffffff;
            color: #1e293b;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 3;
        }

        @media (max-width: 768px) {
            body {
                background: #7db7b0;
            }
            .dots-grid {
                display: none;
            }
            .split-card {
                flex-direction: column;
                max-width: 430px;
            }
            .split-left {
                padding: 2rem 1.5rem 1.5rem;
            }
            .split-left img {
                width: 150px;
            }
            .split-right {
                padding: 2rem 1.75rem 2.25rem;
            }
        }
    </style>
</head>
<body>
    <!-- 9 Titik Bulat Oranye Pojok Kiri Atas -->
    <div class="dots-grid">
        <span></span><span></span><span></span>
        <span></span><span></span><span></span>
        <span></span><span></span><span></span>
    </div>

    <!-- Card Split Screen -->
    <div class="split-card">
        <!-- Sisi Kiri: Logo Andfi Library -->
        <div class="split-left">
            <img src="{{ asset('img/logo.png') }}" alt="Logo Andfi Library">
        </div>

        <!-- Sisi Kanan: Form Login / Register -->
        <div class="split-right">
            {{ $slot }}
        </div>
    </div>

    <!-- Watermark Pojok Kanan Bawah -->
    <div class="presented-pill d-none d-sm-flex">
        <span>Andfi Library</span>
        <img src="{{ asset('img/logo.png') }}" alt="Icon" style="width: 18px; height: 18px; object-fit: contain;">
    </div>
</body>
</html>