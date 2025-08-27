@extends('app')
@section('title', 'Dashboard')

@push('styles')
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            background-image: url('{{ asset('images/bg-hero.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #f8f9fa;
            padding: 1rem;
            transition: transform 0.3s ease-in-out;
            z-index: 1050;
            display: flex;
            flex-direction: column;
        }

        .sidebar.hidden {
            transform: translateX(-100%);
        }

        .content {
            margin-left: 250px;
            padding: 1rem;
            transition: margin-left 0.3s ease-in-out;
        }

        .content.full {
            margin-left: 0;
        }

        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }

        .overlay.show {
            display: block;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .content {
                margin-left: 0;
            }
        }

        .user-info {
            text-align: center;
            margin-bottom: 1rem;
        }

        .user-info img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;

        }

        .nav-sidebar .nav-link {
            background-color: #f8f9fa;
            /* lebih soft dari #f1f3f5 */
            color: #495057;
            /* abu gelap tapi tidak terlalu kontras */
            margin-bottom: 0.5rem;
            border-radius: 8px;
            /* sudut lebih lembut */
            transition: all 0.3s ease;
            /* smooth untuk semua efek */
            font-size: 0.85rem;
            padding: 0.5rem 1rem;
            position: relative;
        }

        /* Hover efek modern */
        .nav-sidebar .nav-link:hover {
            background: linear-gradient(135deg, #e2e6ea, #f8f9fa);
            /* gradient halus */
            color: #0d6efd;
            /* teks biru */
            transform: translateX(3px);
            /* efek “geser” ringan */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            /* shadow lembut */
        }

        /* Active link */
        .nav-sidebar .nav-link.active {
            background: linear-gradient(135deg, #0d6efd, #3a8dff);
            /* gradient biru estetik */
            color: #fff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
            transform: translateX(2px);
            /* sedikit efek “angkat” */
            transition: all 0.3s ease;
        }

        /* Optional: hover untuk active link */
        .nav-sidebar .nav-link.active:hover {
            background: linear-gradient(135deg, #0b5ed7, #5aa0ff);
            transform: translateX(4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }


        .btn-logout {
            margin-top: auto;
            font-size: 0.8rem;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            /* shadow lebih dalam */
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-logout:hover {
            transform: translateY(-3px);
            /* sedikit terangkat saat hover */
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);

        }

        .breadcrumb {
            display: flex;
            flex-wrap: nowrap;
            font-size: 14px;
        }

        .breadcrumb a,
        .breadcrumb span {
            position: relative;
            display: inline-block;
            padding: 0.5em 1em 0.5em 1.5em;
            margin-right: 10px;
            color: #fff;
            background-color: #0d6efd;
            text-decoration: none;
            clip-path: polygon(0% 0%, 90% 0%, 100% 50%, 90% 100%, 0% 100%, 10% 50%);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .breadcrumb a:hover {
            transform: translateX(10px);
            transition: transform 0.5s ease;
            background-color: #000000;
        }

        .breadcrumb a.active {
            background-color: #0d6efd;
            cursor: default;

        }

        .breadcrumb a:last-child {
            margin-right: 0;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "";

            /* hilangkan garis miring */
        }
    </style>
@endpush

@section('content')

    <div class="d-md-none p-2 bg-light shadow-sm">
        <button class="btn btn-outline-secondary" id="hamburgerBtn">
            &#9776;
        </button>
    </div>

    <div class="overlay" id="overlay"></div>

    <div class="sidebar bg-white shadow" id="sidebar">
        <div class="user-info">
            <img src="/images/logo/logo-arya-hitam.png" alt="User Image" />
            <h5 class="mt-2">Arya Rizqi</h5>
        </div>

        <nav class="nav flex-column nav-sidebar" id="sidebarNav">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                data-name="dashboard">
                Dashboard
            </a>

            <a href="{{ route('viewContact') }}" class="nav-link {{ request()->routeIs('viewContact') ? 'active' : '' }}"
                data-name="contact-me">
                Contact Me
            </a>

            <a href="{{ route('viewProject') }}" class="nav-link {{ request()->routeIs('viewProject') ? 'active' : '' }}"
                data-name="project">
                Project
            </a>
            <a href="{{ route('viewAchievement') }}"
                class="nav-link {{ request()->routeIs('viewAchievement') ? 'active' : '' }}" data-name="achievement">
                Achievement
            </a>
        </nav>


        <button type="button" class="btn btn-danger btn-logout" style="font-size: 0.8rem; margin-top: auto"
            data-bs-toggle="modal" data-bs-target="#logoutModal">
            Logout
        </button>

    </div>

    <div class="content" id="mainContent">
        @yield('dashboard-content')
    </div>



    <!-- Modal Konfirmasi Logout -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Konfirmasi Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin logout?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="confirmLogoutBtn" class="btn btn-danger"
                        style=" font-size: 0.8rem;">Logout</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Logout (disembunyikan, atau bisa di form yang kamu punya) -->
    <form id="logoutForm" action="/logout" method="POST" style="display:none;">
        <!-- jika pakai CSRF token input hidden di form, pastikan sudah ada -->
    </form>

    <div id="alertContainer"
        style="position: fixed; top: 20px; right: 20px;
            z-index: 1055; min-width: 250px; display: none; border-radius: 0.5rem;
            padding: 1rem; font-weight: 500; box-shadow: 0 4px 12px rgba(0,0,0,0.3); transition: opacity 0.5s;">
    </div>
@endsection

@push('scripts')
    <script>
        const sidebar = document.getElementById('sidebar');
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const overlay = document.getElementById('overlay');
        const navLinks = document.querySelectorAll('#sidebarNav .nav-link');

        // Toggle sidebar on small screens
        hamburgerBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        // Close sidebar when overlay clicked
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });

        // Active class toggle
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
    <script>
        const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
        const alertContainer = document.getElementById('alertContainer');
        const logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));

        // Fungsi alert hitam-putih
        function showAlert(message, type = 'success') {
            alertContainer.style.backgroundColor = type === "success" ? "#fff" : "#000";
            alertContainer.style.color = type === "success" ? "#000" : "#fff";
            alertContainer.style.border = type === "success" ? "1px solid #000" : "1px solid #fff";
            alertContainer.innerText = message;
            alertContainer.style.display = "block";
            alertContainer.style.opacity = 0;

            setTimeout(() => {
                alertContainer.style.opacity = 1;
            }, 50);

            setTimeout(() => {
                alertContainer.style.opacity = 0;
                setTimeout(() => alertContainer.style.display = "none", 500);
            }, 3000);
        }

        confirmLogoutBtn.addEventListener('click', async () => {
            confirmLogoutBtn.disabled = true;
            confirmLogoutBtn.textContent = 'Logging out...';

            const token = localStorage.getItem('api_token');

            if (!token) {
                showAlert('Token not found. Please login again.', 'danger');
                setTimeout(() => window.location.href = '/login', 1500);
                return;
            }

            try {
                const response = await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({})
                });

                if (response.ok) {
                    localStorage.removeItem('api_token');
                    logoutModal.hide();
                    showAlert('Logout successful!', 'success');
                    setTimeout(() => window.location.href = '/login', 1500);
                } else {
                    const result = await response.json();
                    showAlert(result.message || 'Logout failed.', 'danger');
                }
            } catch (error) {
                console.error('Logout error:', error);
                showAlert('An error occurred during logout.', 'danger');
            } finally {
                confirmLogoutBtn.disabled = false;
                confirmLogoutBtn.textContent = 'Logout';
            }
        });
    </script>
@endpush
