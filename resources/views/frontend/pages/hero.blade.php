@extends('app')
@section('title', 'Portofolio')

@push('styles')
    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            overflow-x: hidden;
            overflow-y: scroll;
            scrollbar-width: none;
        }

        body::-webkit-scrollbar {
            display: none;
        }

        .section-hero {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            background-image: url('{{ asset('images/bg-hero.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 100px 2rem 0;
        }

        .model-viewer-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 800px;
            width: 100%;
            height: 90vh;
            margin-top: -200px;
        }

        model-viewer {
            width: 50%;
            height: 50%;
            cursor: grab;
        }

        .model-viewer-animate.animate {
            opacity: 0;
            transform: translateY(50px);
            animation: slideUp 2s ease-out forwards;
        }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .robot-title {
            position: absolute;
            top: 300px;
            font-family: 'Orbitron';
            font-size: 6rem;
            color: #fff;
            text-shadow: 0 0 10px #fff, 0 0 20px #ffffff;
            z-index: 10;

        }

        .robot-title::before,
        .robot-title::after,
        .robot-title::marker {
            content: "";
            position: absolute;
            left: 0;
            width: 80%;
            height: 3px;
            background: white;
            border-radius: 4px;
            opacity: 0;
            animation: none;
            z-index: 1;
            filter: drop-shadow(0 0 10px #ffffff) drop-shadow(0 0 20px #ffffff);
            transform: scale(1.2);
        }

        .robot-title:hover::before {
            top: 0%;
            opacity: 1;
            animation: moveRect 2s ease-in-out infinite;
            transition: opacity 1s ease, transform 1s ease;
        }

        .robot-title:hover::after {
            top: 100%;
            opacity: 1;
            animation: moveRect 2s ease-in-out infinite 0.3s;
            transition: opacity 1s ease, transform 1s ease;

        }

        .robot-title:hover::marker {
            top: 75%;
            opacity: 1;
            animation: moveRect 2s ease-in-out infinite 0.6s;
            transition: opacity 1s ease, transform 1s ease;
        }

        @keyframes moveRect {
            0% {
                transform: translateX(0%);
            }

            50% {
                transform: translateX(27%);
            }

            100% {
                transform: translateX(0%);
            }
        }

        .robot-title:hover~.hover-who img,
        .robot-title:hover~.hover-approach img,
        .robot-title:hover~.marquee-wrapper {
            opacity: 40%;
        }

        .robot-title:hover~.hover-who .text-overlay-who {
            opacity: 1;
        }

        .robot-title:hover~.hover-approach .text-overlay-approach {
            opacity: 1;
        }



        .robot-title-animate.animate {
            opacity: 0;
            transform: translateY(-30px);
            animation: fadeInTitle 2s ease-out forwards;
        }

        @keyframes fadeInTitle {
            to {
                opacity: 1;
                transform: translateY(50px);
            }
        }

        .hover-who {
            position: relative;
            width: 0;
            height: 0;
        }

        .hover-who img {
            width: 600px;
            margin-left: -300px;
            opacity: 0;
            transition: opacity 1s ease, transform 1s ease;
            display: block;
        }

        .text-overlay-who {
            position: absolute;
            margin-top: -130px;
            left: 55%;
            width: 550px;
            transform: translate(-50%, -50%);
            color: #ffffff;
            text-align: end;
            z-index: 2;
            pointer-events: none;
            transition: opacity 1s ease, transform 1s ease;
            opacity: 0;
        }

        .text-overlay-who h3 {
            font-size: 2rem;
            margin-left: 50px;
            color: #ffffff;
        }

        .text-overlay-who p {
            font-size: 1rem;
            color: #ffffff;
        }


        .hover-approach {
            position: relative;
            width: 0;
            height: 0;
        }

        .hover-approach img {
            width: 600px;
            margin-left: 500px;
            opacity: 0;
            transform: scaleX(-1);
            transition: opacity 1s ease, transform 1s ease;
        }

        .text-overlay-approach {
            position: absolute;
            margin-top: -130px;
            left: 50%;
            width: 500px;
            margin-left: 770px;
            transform: translate(-50%, -50%);
            color: #ffffff;
            text-align: start;
            z-index: 2;
            pointer-events: none;
            transition: opacity 1s ease, transform 1s ease;
            opacity: 0;
        }

        .text-overlay-approach h3 {
            font-size: 2rem;
            color: #ffffff;

        }

        .text-overlay-approach p {
            font-size: 1rem;
            color: #ffffff;
        }

        /* MARQUEE */
        .marquee-wrapper {
            width: 0;
            opacity: 0;
        }

        .marquee-wrapper-two {
            overflow: hidden;
            white-space: nowrap;
            width: 100%;
            position: relative;
            margin-top: 500px;
            margin-left: -300px;
            display: inline-block;
            white-space: nowrap;
            animation: scroll-left 20s linear infinite;
            font-size: 3.5rem;
            font-weight: 800;
            font-family: 'Orbitron', sans-serif;
        }

        .word-white {
            color: white;
        }

        .word-bordered {
            color: black;
            -webkit-text-stroke: 2px white;
            text-stroke: 2px white;
        }

        @keyframes scroll-left {
            0% {
                transform: translateX(0%);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .icon-container {
            display: flex;
            position: relative;
            gap: 20px;
            justify-content: center;
            align-items: center;
            width: 0;
        }

        .icon-container-animate.animate {
            opacity: 0;
            transform: translateY(-30px);
            animation: fadeInTitle 2s ease-out forwards;
        }


        .icon-wrapper {
            position: relative;
            z-index: 10;
        }

        .icon-wrapper:nth-child(1) {
            top: 400px;
            right: 400px;
        }

        .icon-wrapper:nth-child(2) {
            top: 400px;
            right: 400px;

        }

        .icon-wrapper svg {
            filter: drop-shadow(0 0 5px #fff) drop-shadow(0 0 10px #fff);
            transition: filter 0.3s ease;
            cursor: pointer;
        }

        .icon-wrapper svg:hover {
            transition: transform 0.3s ease, filter 0.3s ease;
            transform: scale(1.2) rotate(5deg);

        }

        /* Responsive */
        @media screen and (max-width: 1280px) {

            .robot-title:hover~.hover-who img,
            .robot-title:hover~.hover-approach img,
            .robot-title:hover~.marquee-wrapper {
                opacity: 40%;
            }

            .robot-title:hover~.hover-who .text-overlay-who {
                opacity: 1;
            }

            .robot-title:hover~.hover-approach .text-overlay-approach {
                opacity: 1;
            }



            @keyframes fadeInTitle {
                0% {
                    opacity: 0;
                    transform: translateY(-30px);
                }

                100% {
                    opacity: 1;
                    transform: translateY(50px);
                }
            }

            .hover-who {
                position: relative;
                width: 0;
                height: 0;
            }

            .hover-who img {
                width: 500px;
                margin-left: -190px;
                opacity: 0;
                transition: opacity 1s ease, transform 1s ease;
                display: block;
            }

            .text-overlay-who {
                position: absolute;
                margin-top: -90px;
                margin-left: 40px;
                width: 450px;
                transform: translate(-50%, -50%);
                color: #ffffff;
                text-align: end;
                z-index: 2;
                pointer-events: none;
                transition: opacity 1s ease, transform 1s ease;
                opacity: 0;
            }

            .text-overlay-who h3 {
                font-size: 2rem;
                margin-left: 50px;
                color: #ffffff;
            }

            .text-overlay-who p {
                font-size: 1rem;
                color: #ffffff;
            }


            .hover-approach {
                position: relative;
                width: 0;
                height: 0;
            }

            .hover-approach img {
                width: 500px;
                margin-left: 500px;
                opacity: 0;
                transform: scaleX(-1);
                transition: opacity 1s ease, transform 1s ease;
            }

            .text-overlay-approach {
                position: absolute;
                margin-top: -90px;
                left: 50%;
                width: 450px;
                margin-left: 770px;
                transform: translate(-50%, -50%);
                color: #ffffff;
                text-align: start;
                z-index: 2;
                pointer-events: none;
                transition: opacity 1s ease, transform 1s ease;
                opacity: 0;
            }

            .text-overlay-approach h3 {
                font-size: 2rem;
                color: #ffffff;

            }

            .text-overlay-approach p {
                font-size: 1rem;
                color: #ffffff;
            }

        }

        @media screen and (min-width: 830px) and (max-width: 1000px) {
            .robot-title {
                margin-top: 50px;
                font-size: 3rem;
            }
        }


        @media screen and (min-width: 320px) and (max-width: 800px) {
            .model-viewer-wrapper {
                margin-top: -50%;
            }

            .robot-title {
                margin-top: 100px;
                font-size: 3rem;
            }

            .hover-who img {
                margin-top: -75px;
                width: 150px;
                margin-left: 0px;
                height: 450px;
            }

            .text-overlay-who {
                margin-top: -210px;
                width: 120px;
                margin-left: 65px;
                font-size: 8px;


            }

            .hover-approach img {
                width: 150px;
                margin-left: 150px;
                height: 450px;
                margin-top: -75px;

            }

            .text-overlay-approach {
                margin-top: -220px;
                width: 110px;
                margin-left: 230px;
            }

            .marquee-wrapper-two {
                margin-top: 480px;
            }

            .icon-wrapper:nth-child(1),
            .icon-wrapper:nth-child(2) {
                top: 380px;
                right: 150px;
            }

        }

        @media screen and (min-width: 481px) and (max-width: 1024px) {
            .model-viewer-wrapper {
                width: 50%;
                margin-top: -20%;
            }

            .robot-title {
                margin-top: 300px;
            }

            .hover-who img {
                top: 500px;
                width: 400px;
                margin-left: -225px;
                height: 200px;
            }

            .text-overlay-who {
                margin-top: -90px;
                width: 300px;
                margin-left: -50px;
            }

            .hover-approach img {
                width: 400px;
                margin-left: 175px;
                height: 200px;
            }

            .text-overlay-approach {
                margin-top: -90px;
                width: 300px;
                margin-left: 400px;
            }

            .marquee-wrapper-two {
                margin-top: 700px;
            }

            .icon-wrapper:nth-child(1),
            .icon-wrapper:nth-child(2) {
                top: 600px;
                right: 170px;
            }

        }


        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap');
    </style>
@endpush



@section('content')
    <section id="section-hero" class="section-hero">
        <h1 class="robot-title animatable robot-title-animate">ARYA RIZQI</h1>
        <div class="hover-who">
            <img src="../images/card.png" alt="">
            <div class="text-overlay-who">
                <h5>Who I Am</h5>
                <p>
                    I am a web developer who combines creativity and technology. <br>
                    My goal is to create solutions that are both functional and visually appealing.
                </p>
            </div>
        </div>
        <div class="hover-approach">
            <img src="../images/card.png" alt="">
            <div class="text-overlay-approach">
                <h5>My Approach</h5>
                <p>
                    I start each project by understanding the user's needs. <br>
                    Then, I design an intuitive interface and build it with efficient code.
                </p>

            </div>
        </div>
        <!-- Model 3D -->
        <div class="model-viewer-wrapper animatable model-viewer-animate">
            <model-viewer id="viewer" src="{{ asset('models/hood.glb') }}" alt="Model 3D" camera-controls ar
                min-camera-orbit="-30deg 75deg auto" max-camera-orbit="30deg 105deg auto" interaction-prompt="none">
            </model-viewer>
        </div>
        <div class="icon-container animatable icon-container-animate">
            <a href="https://github.com/aryarizki442" target="_blank" class="icon-wrapper">
                <!-- GitHub -->
                <svg role="img" aria-label="GitHub" height="60" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <title>GitHub</title>
                    <path fill="#fff"
                        d="M12 .297C5.373.297 0 5.67 0 12.297c0 5.295 3.438
                                                                                                        9.793 8.205 11.387.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04
                                                                                                        -3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.757-1.333
                                                                                                        -1.757-1.089-.744.083-.729.083-.729 1.205.085 1.84 1.236 1.84
                                                                                                        1.236 1.07 1.835 2.809 1.305 3.495.998.108-.775.418-1.305.762
                                                                                                        -1.605-2.665-.303-5.466-1.334-5.466-5.93 0-1.31.468-2.381
                                                                                                        1.235-3.221-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322
                                                                                                        3.3 1.23a11.52 11.52 0 013.003-.403c1.02.005 2.045.138
                                                                                                        3.003.403 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24
                                                                                                        2.873.12 3.176.765.84 1.23 1.911 1.23 3.221 0 4.61-2.805
                                                                                                        5.625-5.475 5.92.435.372.81 1.102.81 2.222 0 1.605-.015
                                                                                                        2.898-.015 3.293 0 .319.21.694.825.576C20.565 22.09
                                                                                                        24 17.592 24 12.297 24 5.67 18.627.297 12 .297z" />
                </svg>
            </a>

            <a href="https://www.instagram.com/aryaaarzkiii/" target="_blank" class="icon-wrapper">
                <!-- Instagram -->
                <svg role="img" aria-label="Instagram" height="60" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <title>Instagram</title>
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5" fill="none"
                        stroke="#fff" stroke-width="2" />
                    <circle cx="12" cy="12" r="4" fill="none" stroke="#fff" stroke-width="2" />
                    <circle cx="17.5" cy="6.5" r="0.9" fill="#fff" />
                </svg>
            </a>
        </div>

        <div class="marquee-wrapper">
            <div class="marquee-track">
                <div class="marquee-wrapper-two">

                    <span class="word-white">I</span>
                    <span class="word-bordered">build</span>
                    <span class="word-white">with</span>
                    <span class="word-bordered">passion</span> —
                    <span class="word-white">You</span>
                    <span class="word-bordered">bring</span>
                    <span class="word-white">the</span>
                    <span class="word-bordered">vision</span> —
                    <span class="word-white">We</span>
                    <span class="word-bordered">make</span>
                    <span class="word-white">it</span>
                    <span class="word-bordered">real</span> —

                    <!-- Duplikasi untuk looping seamless -->
                    <span class="word-white">I</span>
                    <span class="word-bordered">build</span>
                    <span class="word-white">with</span>
                    <span class="word-bordered">passion</span> —
                    <span class="word-white">You</span>
                    <span class="word-bordered">bring</span>
                    <span class="word-white">the</span>
                    <span class="word-bordered">vision</span> —
                    <span class="word-white">We</span>
                    <span class="word-bordered">make</span>
                    <span class="word-white">it</span>
                    <span class="word-bordered">real</span> —
                </div>
            </div>
        </div>
    </section>
    @include('frontend.components.section-projects')
    @include('frontend.components.section-skills')
    @include('frontend.components.section-about')
    @include('frontend.components.section-achievements')
    @include('frontend.components.footer')
@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const animElements = document.querySelectorAll('.animatable');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate');
                    } else {
                        entry.target.classList.remove('animate');
                    }
                });
            }, {
                threshold: 0.1
            });

            animElements.forEach(el => observer.observe(el));
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            function setupTypewriter(containerSelector, triggerSelector) {
                const container = document.querySelector(containerSelector);
                const trigger = document.querySelector(triggerSelector);

                if (!container || !trigger) return;

                const textElements = Array.from(container.querySelectorAll("*"));
                const originalTexts = textElements.map(el => el.textContent); // ambil text, termasuk enter

                let timeouts = [];

                function startTyping() {
                    textElements.forEach((el, idx) => {
                        el.innerHTML = ""; // kosongkan

                        const chars = [...originalTexts[idx]];

                        chars.forEach((char, i) => {
                            const timeoutId = setTimeout(() => {
                                if (char === "\n") {
                                    el.innerHTML += "<br>"; // ganti newline dengan <br>
                                } else {
                                    el.innerHTML += char;
                                }
                            }, (i + idx * 10) * 50);
                            timeouts.push(timeoutId);
                        });
                    });
                }

                function resetTyping() {
                    timeouts.forEach(id => clearTimeout(id));
                    timeouts = [];

                    textElements.forEach((el, idx) => {
                        const placeholder = originalTexts[idx].replace(/./g, " ");
                        el.innerHTML = `<span style="visibility:hidden">${placeholder}</span>`;
                    });
                }

                trigger.addEventListener("mouseenter", startTyping);
                trigger.addEventListener("mouseleave", resetTyping);

                resetTyping();
            }

            setupTypewriter(".text-overlay-who", ".robot-title");
            setupTypewriter(".text-overlay-approach", ".robot-title");
        });
    </script>

    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <script>
        const modelViewer = document.getElementById('viewer');

        function clamp(value, min, max) {
            return Math.max(min, Math.min(max, value));
        }

        const minYaw = -30;
        const maxYaw = 30;
        const minPitch = 75;
        const maxPitch = 95;

        window.addEventListener('mousemove', (event) => {
            const percentX = event.clientX / window.innerWidth;
            const percentY = event.clientY / window.innerHeight;

            const yaw = clamp((percentX - 0.5) * 2 * -30, minYaw, maxYaw);
            const pitch = clamp(90 - (percentY - 0.5) * 2 * 15, minPitch, maxPitch);

            modelViewer.cameraOrbit = `${yaw.toFixed(2)}deg ${pitch.toFixed(2)}deg auto`;
        });
    </script>
    @push('scripts')
    @endpush
@endpush
