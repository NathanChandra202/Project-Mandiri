<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AeroMarket - The Sky is Not The Limit</title>

    {{-- Font Modern (Poppins & Exo 2) dari Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    {{-- Bootstrap & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- CSS Baru untuk Tampilan Modern & Animasi --}}
    <style>
        body {
            background-color: #0a0a0a;
            color: #f0f0f0;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background: rgba(0, 0, 0, 0.6) !important;
            backdrop-filter: blur(10px);
        }
        #hero-video {
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }
        .video-background {
            position: absolute;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            transform: translateX(-50%) translateY(-50%);
            z-index: -1;
            filter: brightness(50%);
        }
        /* Fallback jika video tidak bisa diputar */
        .video-fallback {
             background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{ asset('images/hero_fallback.jpg') }}');
             background-size: cover;
             background-position: center;
        }
        .hero-content {
            animation: fadeInUp 1.2s ease-out;
        }
        .hero-content h1 {
            font-family: 'Exo 2', sans-serif;
            font-size: 4.5rem;
            font-weight: 700;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            letter-spacing: 1px;
        }
        .hero-content p {
            font-size: 1.25rem;
            max-width: 650px;
            margin: 20px auto 30px auto;
            font-weight: 300;
        }
        .btn-primary {
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.4);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(13, 110, 253, 0.5);
        }
        .features-section {
            padding: 100px 0;
            background-color: #0a0a0a;
        }
        .feature-card {
            background: linear-gradient(145deg, #1e1e1e, #181818);
            border: 1px solid #333;
            border-radius: 12px;
            padding: 30px;
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.5);
        }
        .feature-icon-wrapper {
            font-size: 2.5rem;
            color: #0d6efd;
            background: rgba(13, 110, 253, 0.1);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        /* Animasi */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="antialiased">

    @include('layouts.navigation')

    <header id="hero-video" class="video-fallback">
        <video class="video-background" autoplay loop muted playsinline>
            <source src="{{ asset('videos/hero_video.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="container hero-content">
            <h1 class="display-3">The Sky is Your New Domain</h1>
            <p class="lead">Pasar global utama untuk memperoleh dan menjual pesawat paling luar biasa di dunia.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-search me-2"></i>Explore The Hangar
            </a>
        </div>
    </header>

    <section class="features-section">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="feature-card h-100">
                        <div class="feature-icon-wrapper"><i class="bi bi-airplane-engines-fill"></i></div>
                        <h3>Premium Listings</h3>
                        <p class="text-white-50">Explore a curated selection of the finest aircraft, complete with detailed specifications and certified history.</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="feature-card h-100">
                        <div class="feature-icon-wrapper"><i class="bi bi-patch-check-fill"></i></div>
                        <h3>Trusted Sellers</h3>
                        <p class="text-white-50">Connect directly with our network of verified and reputable sellers and brokers from around the world.</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="feature-card h-100">
                        <div class="feature-icon-wrapper"><i class="bi bi-shield-lock-fill"></i></div>
                        <h3>Seamless Transactions</h3>
                        <p class="text-white-50">Our platform facilitates secure communication and inquiries to ensure a smooth and confidential acquisition process.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <footer class="py-4 bg-black text-center text-muted">
        <p class="mb-0">&copy; {{ date('Y') }} AeroMarket. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
