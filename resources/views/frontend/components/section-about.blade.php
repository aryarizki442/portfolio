    <style>
        .section-about {
            background-image: url('{{ asset('images/bg-project.png') }}');
            background-position: center top;
            background-repeat: no-repeat;
            background-size: cover;
            background-size: 100% auto;
            width: 100%;
            margin-top: -25px;
            min-height: 750px;
            padding: 50px 50px;
            padding-bottom: 100px;
            z-index: 12;
        }

        /* Kondisi awal elemen tersembunyi */
        .section-about .animate {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 1s ease-out;
        }

        /* Saat muncul */
        .section-about .animate.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Draggable card styling */
        #draggable-card {
            cursor: grab;
            transition: transform 0.2s ease;
            user-select: none;
        }


        .about-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            gap: 50px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* Card gambar */
        .about-card {
            flex: 0 0 320px;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 0 30px rgb(255 255 255 / 0.15);
            border: 2px solid #fff;
            cursor: grab;
            background: #000;
            transition: box-shadow 0.4s ease, transform 0.3s ease;
        }

        .about-card:active {
            cursor: grabbing;
        }

        .about-card:hover {
            box-shadow: 0 20px 60px rgb(255 255 255 / 0.4);
            transform: scale(1.05);
        }

        .about-card img {
            display: block;
            width: 100%;
            height: auto;
            transition: transform 0.5s ease;
        }

        .about-card:hover img {
            transform: scale(1.15);
        }

        /* Konten teks & tombol */
        .about-content {
            flex: 1;
            min-width: 280px;
        }

        .about-content h2 {
            font-size: 2.5rem;
            line-height: 1.2;
            margin-bottom: 1rem;
            color: #fff;
        }

        .about-content p {
            font-size: 1.15rem;
            line-height: 1.6;
            color: #ddd;
        }

        /* Grid tombol */
        .about-buttons {
            margin-top: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 18px;
        }

        /* Style tombol */
        .about-buttons button {
            background: transparent;
            color: #fff;
            border: 2px solid #fff;
            padding: 12px 0;
            border-radius: 40px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: color 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease, transform 0.2s ease;
        }

        .about-buttons button span {
            position: relative;
            z-index: 2;
        }

        .about-buttons button::before {
            content: '';
            position: absolute;
            inset: 0;
            background: #fff;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.35s ease;
            z-index: 1;
        }

        .about-buttons button:hover::before {
            transform: scaleX(1);
            transform-origin: left;
        }

        .about-buttons button:hover {
            color: #121212;
            box-shadow: 0 8px 20px rgb(255 255 255 / 0.3);
            transform: scale(1.07);
        }

        /* Modal style ala Metronic hitam putih */
        .fancy-modal .modal-content {
            background: #121212;
            color: #eee;
            border-radius: 1rem;
            border: 1px solid #444;
            box-shadow: 0 10px 40px rgb(255 255 255 / 0.15);
            transition: all 0.35s ease;
        }

        .fancy-modal .modal-header {
            background: #000;
            border-bottom: 1px solid #444;
            color: #fff;
            padding: 1.3rem 1.6rem;
            font-weight: 500;
            font-size: 1.25rem;
        }

        .fancy-modal .modal-title {
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .fancy-modal .modal-body {
            padding: 1.6rem 1.6rem 2rem;
            color: #ccc;
            font-size: 1rem;
            line-height: 1.5;
        }

        .fancy-modal .btn-close {
            filter: invert(1);
            opacity: 0.75;
            transition: opacity 0.2s ease;
        }

        .fancy-modal .btn-close:hover {
            opacity: 1;
        }

        .fancy-modal .btn-dark {
            background-color: #fff;
            color: #121212;
            border: none;
            font-weight: 600;
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
        }

        .fancy-modal .btn-dark:hover {
            background-color: #e1e1e1;
            color: #000;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .about-container {
                flex-direction: column;
                gap: 30px;
                text-align: center;
            }

            .about-content {
                min-width: auto;
            }

            .about-buttons {
                grid-template-columns: 1fr 1fr;
            }
        }

        .experience-item {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .experience-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .fancy-modal .modal-body {
            font-size: 16px;
            color: #fff;
        }

        .fancy-modal .education-item h6 {
            font-weight: 600;
            color: #fff;
        }

        .fancy-modal .education-item p {
            font-size: 14px;
            color: #fff;

        }

        .fancy-modal .education-item small {
            font-size: 13px;
        }

        .social-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
            font-size: 18px;

        }

        .social-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            /* hitam */
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .social-item:hover {
            color: #0d6efd;
            /* highlight warna biru Bootstrap */
            text-decoration: none;

        }

        .social-icon {
            stroke: currentColor;
            flex-shrink: 0;
            width: 32px;
            height: 32px;
        }

        /* ===== Fancy Modal Style - Metronic Black & White Theme ===== */
        .fancy-modal .modal-content {
            background: #121212;
            color: #eee;
            border-radius: 1rem;
            border: 1px solid #444;
            box-shadow: 0 10px 40px rgba(255 255 255 / 0.15);
            transform: scale(0.9) translateY(20px);
            opacity: 0;
            transition: all 0.35s ease;
        }

        .fancy-modal.show .modal-content {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        .fancy-modal .modal-header {
            background: #000;
            border-bottom: 1px solid #444;
            color: #fff;
            padding: 1.2rem 1.5rem;
            font-weight: 700;
            font-size: 1.25rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }

        .fancy-modal .modal-title {
            margin: 0;
            color: #ffffff;
        }

        .fancy-modal .modal-body {
            padding: 1.8rem 1.5rem 2rem;
            color: #ccc;
            font-size: 1rem;
            line-height: 1.5;
        }

        .fancy-modal .btn-close {
            filter: invert(1);
            opacity: 0.75;
            transition: opacity 0.2s ease;
        }

        .fancy-modal .btn-close:hover {
            opacity: 1;
        }

        .fancy-modal .btn-dark {
            background-color: #fff;
            color: #121212;
            border: none;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 40px;
            min-width: 120px;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 15px rgba(255 255 255 / 0.3);
        }

        .fancy-modal .btn-dark:hover {
            background-color: #e1e1e1;
            color: #000;
            transform: translateY(-2px);
        }

        /* Form label & inputs */
        .fancy-modal .form-label {
            color: #ddd;
            font-weight: 600;
        }

        .fancy-modal .form-control {
            background-color: #222;
            border: 1px solid #444;
            color: #eee;
            border-radius: 0.5rem;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        .fancy-modal .form-control:focus {
            background-color: #111;
            border-color: #fff;
            color: #fff;
            box-shadow: 0 0 6px #fff;
            outline: none;
        }

        .contact-form {
            margin-top: 20px;
            font-size: 14px;
            max-width: 500px;
        }

        .contact-form h3 {
            margin-bottom: 12px;
            font-size: 18px;
            font-weight: 600;
            color: #fff;
        }

        .contact-form form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .contact-form .form-row {
            display: flex;
            gap: 10px;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #fff;
            border-radius: 5px;
            background: transparent;
            color: #fff;
            font-size: 13px;
        }

        .contact-form input::placeholder,
        .contact-form textarea::placeholder {
            color: #ccc;
        }

        .contact-form textarea {
            resize: none;
        }

        .contact-form .submit-btn {
            background: #fff;
            color: #000;
            padding: 8px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .contact-form .submit-btn:hover {
            background: #ccc;
            color: #000;
        }

        /* Responsive */
        @media screen and (min-width: 320px) and (max-width: 800px) {
            .section-about {
                background-image: url('{{ asset('images/bg-project.png') }}');
                background-position: center top;
                background-repeat: no-repeat;
                background-size: cover;
                background-size: 100% 100%;
                width: 100%;
                padding: 50px 50px;
                padding-bottom: 150px;
                z-index: 12;
                margin-top: -40px;
            }

            .about-card img {
                display: block;
                width: 60%;
                height: auto;
                transition: traooprm 0.5s ease;
                margin-left: 50px;
            }
        }

        @media screen and (max-width: 1280px) {
            .section-about {
                background-image: url('{{ asset('images/bg-project.png') }}');
                background-position: center top;
                background-repeat: no-repeat;
                background-size: cover;
                background-size: 100% 100%;
                width: 100%;
                padding: 50px 50px;
                padding-bottom: 150px;
                z-index: 12;
            }
        }
    </style>

    <section id="section-about" class="section-about">
        <h2 class="section-title animate" style="font-size: 2rem;">About Me</h2>
        <div class="about-container">
            <div class="about-card animate" id="draggable-card" aria-label="About Image Card" tabindex="0">
                <img src="images/arya/foto-arya.png" alt="Photo of Arya Rizki">
            </div>

            <div class="about-content animate">
                <p>
                    Hi, I'm <strong>Arya</strong> — a passionate web developer dedicated to crafting elegant, efficient,
                    and maintainable code. I thrive on turning complex problems into seamless digital experiences that
                    delight users and empower businesses.
                </p>

                <div class="about-buttons">
                    <button data-bs-toggle="modal" data-bs-target="#modalEducation"><span>Education</span></button>
                    <button data-bs-toggle="modal" data-bs-target="#modalExperience"><span>Experience</span></button>
                    <button data-bs-toggle="modal" data-bs-target="#modalCV"><span>Download CV</span></button>
                    <button data-bs-toggle="modal" data-bs-target="#modalSocialMedia"><span>Social Media</span></button>
                </div>
                <div class="contact-form">
                    <h3>Contact Me Now!</h3>
                    <form id="createContactForm">
                        <div class="form-row">
                            <input type="text" name="name" placeholder="Your Name">
                            <input type="email" name="email" placeholder="Your Email">
                        </div>
                        <div class="form-row">
                            <input type="text" name="phone" placeholder="Phone Number">
                            <input type="text" name="company" placeholder="Company or Agency">
                        </div>
                        <textarea name="subject" rows="5" placeholder="Your Message"></textarea>
                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>

            </div>
        </div>
    </section>
    <!-- ===== Education Modal ===== -->
    <div class="modal fade fancy-modal" id="modalEducation" tabindex="-1" aria-labelledby="modalEducationLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title" id="modalEducationLabel">🎓 Education</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="education-item mb-4">
                        <h6 class="mb-1">SMK NEGERI 4 BOGOR</h6>
                        <p class="mb-0 fst-italic">~ Computer and Network Engineering ~</p>
                        <small class="text-secondary">2018 - 2021</small>
                    </div>
                    <div class="education-item">
                        <h6 class="mb-1">UNIVERSITY IBN KHALDUN BOGOR</h6>
                        <p class="mb-0 fst-italic">~ Bachelor of Informatics Engineering ~</p>
                        <small class="text-secondary">2022 - 2026 (Ongoing)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== Experience Modal ===== -->
    <div class="modal fade fancy-modal" id="modalExperience" tabindex="-1" aria-labelledby="modalExperienceLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title" id="modalExperienceLabel">💼 Experience</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="experience-list d-flex flex-column gap-3">
                        <div class="experience-item p-3 border rounded shadow-sm bg-light">
                            <h6 class="mb-1 text-dark">~ IT Support Intern ~</h6>
                            <small class="text-dark">PT. Maritime and Logistics Education Indonesia | 2020 -
                                2021</small>
                            <p class="mb-0 mt-2 text-secondary">
                                Troubleshooting Access Points, Computers, Printers.<br>
                                Cable Crimping, Switch Server Maintenance.<br>
                                Crane Machine Maintenance.
                            </p>
                        </div>
                        <div class="experience-item p-3 border rounded shadow-sm bg-light">
                            <h6 class="mb-1 text-dark">~ IT Support & Graphic Designer ~</h6>
                            <small class="text-dark">Amaliah Junior High School Ciawi | 2021 - 2022</small>
                            <p class="mb-0 mt-2 text-secondary">
                                Network installation for the school's computer lab.<br>
                                Designing banners, posters, logos, T-shirts, and more.
                            </p>
                        </div>

                        <div class="experience-item p-3 border rounded shadow-sm bg-light">
                            <h6 class="mb-1 text-dark">~ Data Entry Operator ~</h6>
                            <small class="text-dark">Central Statistics Agency, Bogor Regency | 2022 - 2023</small>
                            <p class="mb-0 mt-2 text-secondary">
                                Entering data for the Population Census (Regsosek).<br>
                                Entering data for the Agricultural Census.
                            </p>
                        </div>

                        <div class="experience-item p-3 border rounded shadow-sm bg-light">
                            <h6 class="mb-1 text-dark">~ Programming Language Bootcamp ~</h6>
                            <small class="text-dark">Robust Pd. Hasan Tajur Bogor | Sep 2023 - Mar 2025</small>
                            <p class="mb-0 mt-2 text-secondary">
                                HTML, CSS, JS, PHP, Laravel, GitHub.<br>
                                Participated in developing outsourcing projects.<br>
                                Participated in developing POS Cashier projects.<br>
                                Created a dynamic website for a tour and travel agency.
                            </p>
                        </div>

                        <div class="experience-item p-3 border rounded shadow-sm bg-light">
                            <h6 class="mb-1 text-dark">~ PT. Focus Consulting Group ~</h6>
                            <small class="text-dark">Web Development Intern | May 2025 - Sep 2025</small>
                            <p class="mb-0 mt-2 text-secondary">
                                Developed a training registration website and company profile using Laravel 11.<br>
                                Developed Laz Persis Bogor Regency’s website for Zakat, Donations, Qurban calculations,
                                and company profile using Laravel 12.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <!-- ===== CV Modal ===== -->
    <div class="modal fade fancy-modal" id="modalCV" tabindex="-1" aria-labelledby="modalCVLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCVLabel">📄 Download CV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Klik tombol di bawah untuk mengunduh CV Anda.</p>
                    <a href="/card" class="btn btn-dark btn-lg rounded-pill w-100" download>Download CV</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== Social Media Modal ===== -->
    <div class="modal fade fancy-modal" id="modalSocialMedia" tabindex="-1" aria-labelledby="modalSocialMediaLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalSocialMediaLabel">Social Media</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="social-list">
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/aryaaarzkiii/" target="_blank" rel="noopener noreferrer"
                            class="social-item">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="social-icon">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5">
                                </rect>
                                <circle cx="12" cy="12" r="4"></circle>
                                <line x1="17.5" y1="6.5" x2="17.5" y2="6.5"></line>
                            </svg>
                            <span>Instagram | @aryarzkii442</span>
                        </a>

                        <!-- Facebook -->
                        <a href="https://www.facebook.com/arya.rzki.9" target="_blank" rel="noopener noreferrer"
                            class="social-item">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="social-icon">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                            </svg>
                            <span>Facebook | Arya Rzki</span>
                        </a>

                        <!-- LinkedIn -->
                        <a href="https://www.linkedin.com/in/arya-rizqi-377abb219/" target="_blank"
                            rel="noopener noreferrer" class="social-item">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="social-icon">
                                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"></path>
                                <rect x="2" y="9" width="4" height="12"></rect>
                                <circle cx="4" cy="4" r="2"></circle>
                            </svg>
                            <span>LinkedIn | Arya Rizqi</span>
                        </a>

                        <!-- GitHub -->
                        <a href="https://github.com/aryarizki442" target="_blank" rel="noopener noreferrer"
                            class="social-item">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="social-icon">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12a10 10 0 0 0 6.84 9.54c.5.1.68-.22.68-.48v-1.7c-2.78.6-3.37-1.34-3.37-1.34a2.66 2.66 0 0 0-1.12-1.48c-.92-.62.07-.6.07-.6a2.1 2.1 0 0 1 1.53 1.03 2.13 2.13 0 0 0 2.91.83 2.13 2.13 0 0 1 .64-1.34c-2.22-.26-4.56-1.11-4.56-4.94a3.87 3.87 0 0 1 1.03-2.7 3.6 3.6 0 0 1 .1-2.66s.84-.27 2.75 1.02a9.5 9.5 0 0 1 5 0c1.9-1.3 2.75-1.02 2.75-1.02a3.6 3.6 0 0 1 .1 2.66 3.87 3.87 0 0 1 1.02 2.7c0 3.84-2.34 4.68-4.57 4.93a2.39 2.39 0 0 1 .68 1.86v2.76c0 .27.18.59.69.49A10 10 0 0 0 22 12c0-5.52-4.48-10-10-10z">
                                </path>
                            </svg>
                            <span>Github | Arya Rizqi</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Container Alert -->
    <div id="alertContainer"
        style="position: fixed; top: 20px; right: 20px;
     z-index: 1055; min-width: 250px; display: none; border-radius: 0.5rem;
     padding: 1rem; font-weight: 500; box-shadow: 0 4px 12px rgba(0,0,0,0.3); transition: opacity 0.5s;">
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const createContactForm = document.getElementById("createContactForm");
            const alertContainer = document.getElementById("alertContainer");

            function showAlert(message, type = "success") {
                alertContainer.style.backgroundColor = type === "success" ? "#fff" : "#000";
                alertContainer.style.color = type === "success" ? "#000" : "#fff";
                alertContainer.style.border = type === "success" ? "1px solid #000" : "1px solid #fff";
                alertContainer.style.opacity = 0;
                alertContainer.innerText = message;
                alertContainer.style.display = "block";

                setTimeout(() => {
                    alertContainer.style.opacity = 1;
                }, 50);

                setTimeout(() => {
                    alertContainer.style.opacity = 0;
                    setTimeout(() => {
                        alertContainer.style.display = "none";
                    }, 500);
                }, 3000);
            }

            // Validasi manual sebelum submit
            function validateForm(data) {
                if (!data.get("name") || data.get("name").length > 255)
                    return "Please enter Your Name";
                if (!data.get("email") || !/^\S+@\S+\.\S+$/.test(data.get("email")))
                    return "Invalid email format.";
                if (!data.get("phone") || data.get("phone").length < 10 || data.get("phone").length > 15)
                    return "Phone number must be 10-15 digits.";
                if (data.get("company") && data.get("company").length > 255)
                    return "Please fill in the Company Name.";
                if (!data.get("subject") || data.get("subject").length > 255)
                    return "Message for Arya is required .";
                return null; // valid
            }


            createContactForm.addEventListener("submit", function(event) {
                event.preventDefault();
                const formData = new FormData(createContactForm);

                const errorMsg = validateForm(formData);
                if (errorMsg) {
                    showAlert(errorMsg, "danger");
                    return;
                }

                fetch("/api/contacts", {
                        method: "POST",
                        body: formData
                    })
                    .then(async response => {
                        const data = await response.json();
                        if (response.ok) {
                            showAlert(data.message || "Pesan berhasil dikirim!", "success");
                            createContactForm.reset();
                        } else {
                            const errorText = Object.values(data.errors || {}).flat().join(", ") ||
                                data.message || "Terjadi kesalahan.";
                            showAlert(errorText, "danger");
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                        showAlert("Terjadi kesalahan saat mengirim pesan.", "danger");
                    });
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Animasi scroll
            const animElements = document.querySelectorAll('.section-about .animate');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                    } else {
                        entry.target.classList.remove('show'); // reset animasi
                    }
                });
            }, {
                threshold: 0.2
            });
            animElements.forEach(el => observer.observe(el));

            // Draggable card
            const card = document.getElementById('draggable-card');
            let isDragging = false;
            let startX, startY;

            card.addEventListener('mousedown', e => {
                isDragging = true;
                startX = e.clientX - card.offsetLeft;
                startY = e.clientY - card.offsetTop;
                card.style.cursor = 'grabbing';
            });

            document.addEventListener('mousemove', e => {
                if (!isDragging) return;
                let x = e.clientX - startX;
                let y = e.clientY - startY;
                card.style.transform = `translate(${x}px, ${y}px)`;
            });

            document.addEventListener('mouseup', () => {
                isDragging = false;
                card.style.cursor = 'grab';
            });
        });
    </script>
