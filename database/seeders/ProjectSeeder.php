<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    /**
     * Jalankan database seeder.
     */
    public function run(): void
    {
        $projects = [
            [
                'name'        => 'Focus Consulting Group',
                'url'         => 'https://www.fcgconsulting.co.id/',
                'date'        => '2025-07-15',
                'image_one'   => 'projects/fcg/hero.png',
                'image_two'   => 'projects/fcg/profil.png',
                'image_three' => 'projects/fcg/login.png',
                'desc_one'    => 'FCG Consulting is a leading consulting, training, and research company, specializing in quality, environmental, occupational health and safety (K3), agriculture, and forestry competencies.',
                'desc_two'    => 'Features include Company Profile, Training Registration and Consultation Registration integrated with the CMS system which can be managed by the admin.',
                'desc_three'  => 'Login, Multi-Role, Forgot password authentication, email notifications when someone registers for training, push notifications to WhatsApp, and database access.',
                'tools'       => 'Laravel 12, MySQL, Bootstrap, JavaScript, Rest API, Github',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Laz Persis Kabupaten Bogor',
                'url'         => 'https://lazpersis-bogor.or.id/',
                'date'        => '2025-07-25',
                'image_one'   => 'projects/laz/hero.png',
                'image_two'   => 'projects/laz/program.png',
                'image_three' => 'projects/laz/login.png',
                'desc_one'    => 'Laz Persis Kabupaten Bogor is a modern and responsive website showcasing the organization\'s activities and programs.',
                'desc_two'    => 'Including Zakat Calculation, Waqf, Donations, Content Management System Program, News, Transactions, Upload Transaction Evidence, Rest API Integration, and more.',
                'desc_three'  => 'Login, Multi-Role, push notifications to WhatsApp, and log into the database.',
                'tools'       => 'Laravel 12, HTML, CSS, JavaScript, PHP, Github, Bootstrap 5',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'FCG Creative',
                'url'         => 'https://fcg.co.id/',
                'date'        => '2025-07-10',
                'image_one'   => 'projects/fcg-creative/hero.png',
                'image_two'   => 'projects/fcg-creative/layanan.png',
                'image_three' => 'projects/fcg-creative/footer.png',
                'desc_one'    => 'FCG Creative is a company profile website project for a subsidiary of PT. Focus Consulting Group, aimed at showcasing its business in the IT sector. The website was created to present company information, services, and visual identity in a professional and accessible way.',
                'desc_two'    => 'The website features a clear structure, intuitive navigation, and a responsive layout to ensure optimal viewing across different devices. Its content includes the company profile, services, portfolio, and contact information, all organized to help visitors quickly understand FCG Creative’s focus and offerings.',
                'desc_three'  => 'This project was developed using modern front-end technologies to ensure performance and a smooth user experience. Attention was also given to visual design and brand consistency, making the website a digital representation of the company without being promotional.',
                'tools'       => 'Laravel 11, HTML, CSS, JavaScript, PHP, Github, Bootstrap 5',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Parkir Q',
                'url'         => '',
                'date'        => '2025-02-23',
                'image_one'   => 'projects/parkir/login.png',
                'image_two'   => 'projects/parkir/mobile.png',
                'image_three' => 'projects/parkir/transaction.png',
                'desc_one'    => 'The Smart Parking Application is a digital solution designed to simplify vehicle parking management with modern and secure features. The application provides a multi-role login system that separates access between administrators, parking attendants, and users, ensuring each role gets functions tailored to their responsibilities.',
                'desc_two'    => 'The platform is equipped with a multi-role dashboard that delivers real-time data and insights. Administrators can monitor transactions and overall system performance, attendants can manage daily operations, and users can easily view their parking history. This structured approach improves both efficiency and transparency in parking management.',
                'desc_three'  => 'In addition, the application integrates QR code technology for seamless entry and exit, as well as a QRIS payment system for fast, cashless, and secure transactions. With a modern interface and user-friendly design, the Smart Parking Application provides a practical and innovative solution for both parking operators and customers.',
                'tools'       => 'HTML, CSS, Javascript, Laravel, Tailwind, Github, MySQL',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'SIAKAD UIKA MBKM',
                'url'         => '',
                'date'        => '2025-02-23',
                'image_one'   => 'projects/siakad/login.png',
                'image_two'   => 'projects/siakad/menu.png',
                'image_three' => '',
                'desc_one'    => 'SIAKAD UIKA MBKM is a digital academic information system designed to facilitate the management of student data, course information, and academic activities. The application features a user-friendly interface that allows students, faculty, and administrators to access relevant information easily.',
                'desc_two'    => 'The platform includes a comprehensive dashboard that provides insights into student performance, course enrollment, and academic progress. This data-driven approach enables better decision-making and enhances the overall educational experience.',
                'desc_three'  => 'Additionally, SIAKAD UIKA MBKM supports various academic processes, such as online course registration, grade management, and communication between students and faculty. With its modern design and robust functionality, the system aims to improve the efficiency and effectiveness of academic administration.',
                'tools'       => 'HTML, CSS, Javascript, Laravel, Tailwind, Github, MySQL',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],


        ];

        foreach ($projects as $project) {
            DB::table('projects')->insert($project);
        }
    }
}
