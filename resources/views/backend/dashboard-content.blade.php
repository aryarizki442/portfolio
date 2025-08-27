@extends('backend.dashboard')


@section('dashboard-content')
    @php
        $breadcrumbs = [['name' => 'Dashboard', 'url' => route('dashboard')], ['name' => 'Dashboard Page']];
    @endphp

    <div class="container-fluid py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light p-2 rounded shadow-sm">
                @foreach ($breadcrumbs as $breadcrumb)
                    @if ($loop->last)
                        <li class="breadcrumb-item active" aria-current="page">
                        </li>
                    @else
                        @if (!empty($breadcrumb['url']))
                            <li class="breadcrumb-item">
                                <a href="{{ $breadcrumb['url'] }}">
                                    {{ $breadcrumb['name'] }}</a>
                            </li>
                        @else
                            <li class="breadcrumb-item">{{ $breadcrumb['name'] }}</li>
                        @endif
                    @endif
                @endforeach
            </ol>
        </nav>
    </div>

    <!-- Enhanced Robotic Cards Section -->
    <div class="row g-4 mt-2">
        <div class="col-lg-3 col-md-6">
            <div class="modern-card card-senyum" data-card="senyum">
                <div class="card-overlay"></div>
                <div class="floating-badge">01</div>
                <div class="card-body text-center p-4">
                    <div class="card-icon mb-3">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h5 class="card-title mb-2">Senyum</h5>
                    <p class="card-description">
                        Automated friendly response
                    </p>
                    <div class="card-stats">
                        <span class="stats-number">98%</span>
                        <span class="stats-label">Efficiency</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="modern-card card-sapa" data-card="sapa">
                <div class="card-overlay"></div>
                <div class="floating-badge">02</div>
                <div class="card-body text-center p-4">
                    <div class="card-icon mb-3">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <h5 class="card-title mb-2">Sapa</h5>
                    <p class="card-description">
                        Advanced communication
                    </p>
                    <div class="card-stats">
                        <span class="stats-number">95%</span>
                        <span class="stats-label">Connection</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="modern-card card-salam" data-card="salam">
                <div class="card-overlay"></div>
                <div class="floating-badge">03</div>
                <div class="card-body text-center p-4">
                    <div class="card-icon mb-3">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h5 class="card-title mb-2">Salam</h5>
                    <p class="card-description">
                        Precision respect algorithm
                    </p>
                    <div class="card-stats">
                        <span class="stats-number">99%</span>
                        <span class="stats-label">Accuracy</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="modern-card card-santuy" data-card="santuy">
                <div class="card-overlay"></div>
                <div class="floating-badge">04</div>
                <div class="card-body text-center p-4">
                    <div class="card-icon mb-3">
                        <i class="fas fa-memory"></i>
                    </div>
                    <h5 class="card-title mb-2">Santuy</h5>
                    <p class="card-description">
                        Adaptive flexibility processor
                    </p>
                    <div class="card-stats">
                        <span class="stats-number">97%</span>
                        <span class="stats-label">Performance</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Enhanced Styles -->
    <style>
        /* Modern Robotic Card Base */
        .modern-card {
            background: linear-gradient(145deg, #1e293b, #334155);
            border: 2px solid #475569;
            border-radius: 16px;
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transform: translateY(0);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            min-height: 250px;
        }

        /* Robotic Circuit Overlay */
        .card-overlay {
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.3), transparent);
            transition: left 0.8s ease;
            z-index: 1;
        }

        .modern-card:hover .card-overlay {
            left: 100%;
        }

        /* Robotic Hover Effects */
        .modern-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow:
                0 25px 50px rgba(0, 0, 0, 0.4),
                0 0 30px rgba(59, 130, 246, 0.3);
            border-color: #3b82f6;
        }

        /* Robotic Card Icons */
        .card-icon {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        /* Robotic Card Themes - Consistent Tech Colors */
        .card-senyum .card-icon {
            background: linear-gradient(135deg, #1f2937, #374151);
            border-color: #6366f1;
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
        }

        .card-sapa .card-icon {
            background: linear-gradient(135deg, #1f2937, #374151);
            border-color: #06b6d4;
            box-shadow: 0 8px 25px rgba(6, 182, 212, 0.4);
        }

        .card-salam .card-icon {
            background: linear-gradient(135deg, #1f2937, #374151);
            border-color: #10b981;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        .card-santuy .card-icon {
            background: linear-gradient(135deg, #1f2937, #374151);
            border-color: #f59e0b;
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
        }

        .modern-card:hover .card-icon {
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }

        /* Robotic Card Titles */
        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f8fafc;
            position: relative;
            z-index: 2;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Consolas', 'Monaco', monospace;
        }

        /* Robotic Card Descriptions */
        .card-description {
            color: #94a3b8;
            font-size: 0.9rem;
            line-height: 1.5;
            position: relative;
            z-index: 2;
            opacity: 0.8;
            transition: opacity 0.3s ease;
            font-family: 'Consolas', 'Monaco', monospace;
        }

        .modern-card:hover .card-description {
            opacity: 1;
            color: #cbd5e1;
        }

        /* Robotic Floating Badges */
        .floating-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #1f2937, #374151);
            border: 2px solid #3b82f6;
            border-radius: 8px;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            color: #3b82f6;
            font-weight: 700;
            z-index: 3;
            transition: all 0.3s ease;
            font-family: 'Consolas', 'Monaco', monospace;
        }

        .modern-card:hover .floating-badge {
            transform: scale(1.1);
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.5);
            color: #60a5fa;
        }

        /* Robotic Card Stats */
        .card-stats {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #475569;
            position: relative;
            z-index: 2;
        }

        .stats-number {
            display: block;
            font-size: 1.25rem;
            font-weight: 700;
            color: #3b82f6;
            margin-bottom: 0.25rem;
            font-family: 'Consolas', 'Monaco', monospace;
        }

        .stats-label {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Consolas', 'Monaco', monospace;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modern-card {
                margin-bottom: 1.5rem;
                min-height: 220px;
            }

            .card-icon {
                width: 60px;
                height: 60px;
                font-size: 1.75rem;
            }

            .card-title {
                font-size: 1.3rem;
            }
        }

        /* Animation Classes */
        .pulse-animation {
            animation: cardPulse 2s infinite;
        }

        @keyframes cardPulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .ripple-effect {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: ripple 0.6s linear;
            z-index: 1;
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* Loading Animation */
        .modern-card {
            opacity: 0;
            transform: translateY(30px);
            animation: slideInUp 0.6s ease forwards;
        }

        .modern-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .modern-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .modern-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .modern-card:nth-child(4) {
            animation-delay: 0.4s;
        }

        @keyframes slideInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <!-- Enhanced JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.modern-card');

            // Add click ripple effect
            cards.forEach(card => {
                card.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;

                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple-effect');

                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });

                // Random pulse animation
                setInterval(() => {
                    if (Math.random() > 0.8) {
                        const icon = card.querySelector('.card-icon');
                        icon.classList.add('pulse-animation');
                        setTimeout(() => {
                            icon.classList.remove('pulse-animation');
                        }, 2000);
                    }
                }, 8000);
            });

            // 3D tilt effect
            cards.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;

                    const rotateX = (y - centerY) / 8;
                    const rotateY = (centerX - x) / 8;

                    card.style.transform =
                        `translateY(-15px) scale(1.02) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0) scale(1) rotateX(0) rotateY(0)';
                });
            });

            // Log card interactions
            cards.forEach(card => {
                card.addEventListener('click', function() {
                    const cardType = this.getAttribute('data-card');
                    console.log(`${cardType} card clicked!`);
                    // You can add analytics or other functionality here
                });
            });
        });
    </script>
@endsection
