<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Vitae - Arya Rizki</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* === VARIABLES & GLOBAL STYLE === */
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --secondary: #475569;
            --light: #f8fafc;
            --dark: #1e293b;
            --accent: #3b82f6;
            --background: #f1f5f9;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: var(--background);
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 45px;
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        /* === HEADER === */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--border);
        }

        .header-text {
            flex: 2;
        }

        header h1 {
            font-size: 36px;
            color: var(--primary-dark);
            font-weight: 800;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }

        header .title {
            font-size: 18px;
            color: var(--secondary);
            font-weight: 500;
            margin-bottom: 15px;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: var(--secondary);
        }

        .contact-item i {
            color: var(--primary);
            width: 16px;
        }

        /* === LAYOUT === */
        .two-column {
            display: grid;
            grid-template-columns: 1fr 1px 1fr;
            gap: 30px;
        }

        .vertical-divider {
            background: var(--border);
            height: 100%;
            width: 1px;
            margin: 0 auto;
        }

        /* === SECTION === */
        .section {
            margin-top: 30px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--accent);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            font-size: 18px;
        }

        /* === EXPERIENCE & EDUCATION === */
        .timeline-item {
            position: relative;
            padding-left: 25px;
            margin-bottom: 25px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 8px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary);
        }

        .timeline-item::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 25px;
            width: 2px;
            height: calc(100% + 5px);
            background: var(--border);
        }

        .timeline-item:last-child::after {
            display: none;
        }

        .job-title {
            font-weight: 700;
            font-size: 17px;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .job-company {
            font-size: 15px;
            color: var(--primary);
            margin-bottom: 4px;
            font-weight: 500;
        }

        .job-duration {
            font-size: 13px;
            color: var(--secondary);
            margin-bottom: 10px;
            display: inline-block;
            background: var(--light);
            padding: 3px 10px;
            border-radius: 20px;
        }

        .timeline-item ul {
            margin: 10px 0 0 20px;
        }

        .timeline-item li {
            margin-bottom: 6px;
            font-size: 14.5px;
        }

        /* === SKILL BADGES === */
        .skills-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .skill {
            background: var(--light);
            color: var(--primary-dark);
            padding: 8px 16px;
            font-size: 14px;
            border-radius: 30px;
            font-weight: 500;
            border: 1px solid var(--border);
            transition: 0.3s;
        }

        .skill:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .skill-html {
            background-color: #fff3e0;
            color: #e65100;
            border-color: #ffcc80;
        }

        .skill-css {
            background-color: #e3f2fd;
            color: #1565c0;
            border-color: #90caf9;
        }

        .skill-js {
            background-color: #fff9c4;
            color: #f57f17;
            border-color: #fff59d;
        }

        .skill-php {
            background-color: #e8eaf6;
            color: #283593;
            border-color: #9fa8da;
        }

        .skill-laravel {
            background-color: #fbe9e7;
            color: #d84315;
            border-color: #ffab91;
        }

        .skill-git {
            background-color: #e0f2f1;
            color: #00695c;
            border-color: #80cbc4;
        }

        .skill-design {
            background-color: #f3e5f5;
            color: #7b1fa2;
            border-color: #ce93d8;
        }

        .skill-problem {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-color: #a5d6a7;
        }

        /* === LANGUAGES & INTERESTS === */
        .language-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .language-name {
            font-size: 15px;
            font-weight: 500;
        }

        .language-level {
            font-size: 14px;
            color: var(--secondary);
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: var(--light);
            border-radius: 3px;
            margin-top: 5px;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            background: var(--primary);
            border-radius: 3px;
        }

        /* === FOOTER === */
        footer {
            text-align: center;
            font-size: 13px;
            color: var(--secondary);
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        /* === RESPONSIVE DESIGN === */
        @media (max-width: 900px) {
            .two-column {
                grid-template-columns: 1fr;
            }

            .vertical-divider {
                display: none;
            }

            header {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            .contact-info {
                align-items: center;
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
                margin: 20px auto;
            }

            header h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="header-text">
                <h1>Arya Rizki</h1>
                <div class="title">Web Developer & IT Support</div>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>aryarizki442@gmail.com</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+62 838-4954-6024</span>
                    </div>
                    <div class="contact-item">
                        <i class="fab fa-linkedin"></i>
                        <span>linkedin.com/in/arya-rizqi</span>
                    </div>
                </div>
            </div>
        </header>

        <div class="two-column">
            <div class="left-column">
                <section class="section">
                    <div class="section-title" style="margin-top: -20px;">
                        <i class="fas fa-briefcase"></i>
                        <span>Experience</span>
                    </div>

                    <div class="timeline-item">
                        <div class="job-title">Web Development Intern</div>
                        <div class="job-company">PT. Focus Consulting Group</div>
                        <div class="job-duration">May 2025 - Sep 2025</div>
                        <ul>
                            <li>Developed training registration and company profile websites using Laravel 11.</li>
                            <li>Created Laz Persis Bogor Regency's website for Zakat, Donations, Qurban calculation, and
                                company profile using Laravel 12.</li>
                        </ul>
                    </div>

                    <div class="timeline-item">
                        <div class="job-title">Programming Bootcamp Participant</div>
                        <div class="job-company">Robust Pd. Hasan Tajur Bogor</div>
                        <div class="job-duration">Sep 2023 - Mar 2025</div>
                        <ul>
                            <li>Learned HTML, CSS, JS, PHP, Laravel, GitHub.</li>
                            <li>Contributed to Outsourcing and POS Cashier projects.</li>
                        </ul>
                    </div>

                    <div class="timeline-item">
                        <div class="job-title">Data Entry Operator</div>
                        <div class="job-company">Badan Pusat Statistik Kabupaten Bogor</div>
                        <div class="job-duration">2022 - 2023</div>
                        <ul>
                            <li>Entering data for the Population Census (Regsosek).</li>
                            <li>Entering data for the Agricultural Census.</li>
                        </ul>
                    </div>
                </section>

                <section class="section">
                    <div class="section-title">
                        <i class="fas fa-certificate"></i>
                        <span>Skills</span>
                    </div>
                    <div class="skills-list">
                        <div class="skill skill-html">HTML</div>
                        <div class="skill skill-css">CSS</div>
                        <div class="skill skill-js">JavaScript</div>
                        <div class="skill skill-php">PHP</div>
                        <div class="skill skill-laravel">Laravel</div>
                        <div class="skill skill-git">Git & GitHub</div>
                        <div class="skill skill-design">Responsive Web Design</div>
                        <div class="skill skill-design">UI/UX Basics</div>
                        <div class="skill skill-problem">Problem Solving</div>
                    </div>
                </section>
            </div>

            <div class="vertical-divider"></div>

            <div class="right-column">
                <section class="section">
                    <div class="section-title">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Education</span>
                    </div>

                    <div class="timeline-item">
                        <div class="job-title">Bachelor's Degree in Informatics Engineering</div>
                        <div class="job-company">University Ibn Khaldun Bogor</div>
                        <div class="job-duration">2022 - 2026 (Ongoing)</div>
                    </div>

                    <div class="timeline-item">
                        <div class="job-title">Diploma in Computer and Network Engineering</div>
                        <div class="job-company">SMK Negeri 4 Bogor</div>
                        <div class="job-duration">2018 - 2021</div>
                    </div>
                </section>

                <section class="section" style="margin-left: 20px;">
                    <div class="section-title">
                        <i class="fas fa-language"></i>
                        <span>Languages</span>
                    </div>
                    <div class="language-item">
                        <div>
                            <div class="language-name">Indonesian</div>
                            <div class="language-level">Native</div>
                        </div>
                        <div class="progress-bar">
                            <div class="progress" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="language-item">
                        <div>
                            <div class="language-name">English</div>
                            <div class="language-level">Basic</div>
                        </div>
                        <div class="progress-bar">
                            <div class="progress" style="width: 30%"></div>
                        </div>
                    </div>
                </section>

                <section class="section">
                    <div class="section-title">
                        <i class="fas fa-heart"></i>
                        <span>Interests</span>
                    </div>
                    <div class="skills-list">
                        <div class="skill">Web Development</div>
                        <div class="skill">UI/UX Design</div>
                        <div class="skill">Networking</div>
                        <div class="skill">Technology</div>
                    </div>
                </section>

                <section class="section">
                    <div class="section-title">
                        <i class="fas fa-tasks"></i>
                        <span>Additional Experience</span>
                    </div>
                    <div class="timeline-item">
                        <div class="job-title">IT Support & Graphic Designer</div>
                        <div class="job-company">Amaliah Junior High School Ciawi</div>
                        <div class="job-duration">2021 - 2022</div>
                        <ul>
                            <li>Network installation for the school's computer lab.</li>
                            <li>Designing banners, posters, logos, T-shirts, and more.</li>
                        </ul>
                    </div>

                    <div class="timeline-item">
                        <div class="job-title">IT Support Intern</div>
                        <div class="job-company">PT. Maritime and Logistics Education Indonesia</div>
                        <div class="job-duration">2020 - 2021</div>
                        <ul>
                            <li>Troubleshooting Access Points, Computers, Printers.</li>
                            <li>Cable Crimping, Switch Server Maintenance.</li>
                            <li>Crane Machine Maintenance.</li>
                        </ul>
                    </div>
                </section>
            </div>
        </div>

        <footer>
            © 2025 Arya Rizki - Curriculum Vitae
        </footer>
    </div>
</body>

</html>
