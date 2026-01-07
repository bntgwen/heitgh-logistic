<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logistic by KITA - @yield('title')</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: #000;
            color: #f5f5f5;
            scroll-behavior: smooth;
            padding-bottom: 120px;
        }

        main {
            padding-top: 60px;
        }

        /* Floating Navbar */
        .navbar-floating {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(16px);
            border-radius: 70px;
            padding: 6px 20px;
            display: flex;
            gap: 8px;
            z-index:2000;
            border: 1px solid rgba(255,255,255,0.35);
            box-shadow: 0 4px 18px rgba(0,0,0,0.15);
        }

        .nav-item {
            padding: 10px 16px;
            border-radius: 12px;
            font-size: .85rem;
            font-weight: 600;
            color: #222;
            text-decoration: none;
            transition: .25s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-item.active,
        .nav-item:hover {
            background: rgba(0,0,0,0.14);
            color: #111;
        }

        /* Icon untuk menu aktif */
        .nav-item.active::before {
            content: "•";
            font-size: 1.2rem;
            color: #000;
        }

        /* Splash Screen */
        #splash {
            position: fixed;
            inset: 0;
            background: #000;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 3000;
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        #splash.hide {
            opacity: 0;
            transform: scale(1.05);
            pointer-events: none;
        }
    </style>

    @yield('style')
</head>

<body>
    <div id="splash">
        <h1 class="text-white">Welcome To HEITGH</h1>
    </div>

    <main class="container">
        @yield('content')
    </main>

    <nav class="navbar-floating">
        <a href="{{ route('home') }}" class="nav-item">
            <span>Home</span>
        </a>
        <a href="{{ route('order.index') }}" class="nav-item">
            <span>Order</span>
        </a>
        <a href="{{ route('track.index') }}" class="nav-item">
            <span>Track</span>
        </a>
        <a href="{{ url('/#contact') }}" class="nav-item">
            <span>Contact</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Konfigurasi waktu splash screen (dalam milidetik)
        const SPLASH_DURATION = 2000; // 2 detik
        
        window.addEventListener("load", () => {
            const splash = document.getElementById("splash");

            if (sessionStorage.getItem("splashShown")) {
                splash.remove();
            } else {
                sessionStorage.setItem("splashShown", "true");
                setTimeout(() => {
                    splash.classList.add("hide");
                    // Hapus elemen dari DOM setelah animasi selesai
                    setTimeout(() => {
                        splash.remove();
                    }, 800);
                }, SPLASH_DURATION);
            }

            // Fungsi untuk menandai menu aktif
            function highlightActiveMenu() {
                const links = document.querySelectorAll(".nav-item");
                const currentPath = window.location.pathname;
                const currentHash = window.location.hash;
                
                // Reset semua link
                links.forEach(link => {
                    link.classList.remove("active");
                });
                
                // Cek setiap link
                links.forEach(link => {
                    const linkHref = link.getAttribute("href");
                    
                    // Untuk Contact (yang menggunakan hash)
                    if (linkHref.includes('#contact')) {
                        if (currentHash === '#contact') {
                            link.classList.add("active");
                        }
                    }
                    // Untuk halaman lainnya
                    else {
                        // Normalisasi URL untuk perbandingan
                        const linkUrl = new URL(linkHref, window.location.origin);
                        const currentUrl = new URL(window.location.href);
                        
                        // Bandingkan pathname
                        if (linkUrl.pathname === currentUrl.pathname) {
                            link.classList.add("active");
                        }
                        
                        // Juga cek jika URL mengandung route tertentu
                        if (currentPath.includes('/order') && linkHref.includes('/order')) {
                            link.classList.add("active");
                        }
                        if (currentPath.includes('/track') && linkHref.includes('/track')) {
                            link.classList.add("active");
                        }
                    }
                });
                
                // Fallback: jika tidak ada yang aktif, aktifkan Home untuk halaman root
                if (currentPath === '/' || currentPath === '/home') {
                    const homeLink = document.querySelector('a[href="{{ route("home") }}"]');
                    if (homeLink) homeLink.classList.add("active");
                }
            }
            
            // Jalankan fungsi highlight
            highlightActiveMenu();
            
            // Tambahkan event listener untuk hash changes (untuk Contact)
            window.addEventListener('hashchange', highlightActiveMenu);
        });
        
        // Opsional: Fungsi untuk skip splash screen
        function skipSplash() {
            const splash = document.getElementById("splash");
            if (splash) {
                splash.classList.add("hide");
                setTimeout(() => {
                    splash.remove();
                }, 800);
            }
        }
    </script>

    @yield('script')
</body>
</html>