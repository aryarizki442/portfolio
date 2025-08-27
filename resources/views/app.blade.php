<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Arya Rizqi') }} | @yield('title')</title>
    {{-- <link rel="shortcut icon" href="images/logo/logo-arya-hitam.png" type="image/png"> --}}
    <link rel="shortcut icon" href="@yield('favicon', asset('images/logo/logo-arya-hitam.png'))" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />


    <meta name="csrf-token" content="{{ csrf_token() }}">

    @stack('styles')

    <style>
        * {
            font-family: 'Orbitron';

        }

        :root {
            --color-white: #DDDDDD;
            --color-black: #222831;
            --color-gray: #30475E;
            --color-red: #F05454;
        }

        body {
            color: var(--color-black);
        }

        /* NAVBAR */
        #rotateOnScroll {
            position: fixed;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            color: white;
            cursor: pointer;
            transition: color 0.3s ease;
            z-index: 1000;
        }

        #rotateOnScroll:hover {
            color: #F05454;
        }

        /* Navbar kecil */
        /* Floating Menu */
        .floating-menu {
            position: fixed;
            right: 70px;
            top: 50%;
            transform: translateY(-50%) scale(0.95);
            background: rgba(51, 51, 51, 0.1);
            backdrop-filter: blur(2px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 12px;
            padding: 15px 18px;
            display: none;
            flex-direction: column;
            gap: 14px;
            z-index: 999;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .floating-menu a {
            color: #ddd;
            text-decoration: none;
            font-family: 'Orbitron';
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 8px;
            border-radius: 6px;
            transition: all 0.25s ease;
        }

        .floating-menu a:hover {
            background-color: #F05454;
            color: white;
            transform: translateX(5px);
            box-shadow: 0 0 8px rgba(240, 84, 84, 0.4);
        }
    </style>
</head>

<body>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="rotateOnScroll">
        <path fill="currentColor"
            d="M16 20h4v-4h-4m0-2h4v-4h-4m-6-2h4V4h-4m6 4h4V4h-4m-6 10h4v-4h-4m-6 4h4v-4H4m0 10h4v-4H4m6 4h4v-4h-4M4 8h4V4H4z" />
    </svg>

    <!-- Hidden Floating Menu -->
    <div class="floating-menu" id="floatingMenu">
        <a href="/#section-hero"><i class="fas fa-house-chimney"></i> Home</a>
        <a href="/#section-projects"><i class="fas fa-folder-open"></i> Projects</a>
        <a href="/#section-skills"><i class="fas fa-wrench"></i> Skills</a>
        <a href="/#section-about"><i class="fas fa-envelope"></i> About Me</a>
        <a href="/#section-achievement"><i class="fas fa-trophy"></i> Achievement</a>

    </div>
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script>
        const svgIcon = document.getElementById("rotateOnScroll");
        const menu = document.getElementById("floatingMenu");

        // Scroll rotation
        window.addEventListener("scroll", () => {
            const deg = window.scrollY % 360;
            svgIcon.style.transform = `translateY(-50%) rotate(${deg}deg)`;
        });

        // Toggle menu on hover or click
        svgIcon.addEventListener("mouseenter", () => {
            menu.style.display = "flex";
        });

        svgIcon.addEventListener("mouseleave", () => {
            setTimeout(() => {
                if (!menu.matches(':hover')) {
                    menu.style.display = "none";
                }
            }, 200);
        });

        menu.addEventListener("mouseleave", () => {
            menu.style.display = "none";
        });
    </script>
</body>

</html>
