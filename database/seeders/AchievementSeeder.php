<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class AchievementSeeder extends Seeder
{
    /**
     * Jalankan database seeder.
     */
   public function run(): void
{
    DB::table('achievements')->insert([
        [
            'name'        => 'Free Code Camp Javascript',
            'date'        => '2023-11-14',
            'image'       => 'achievement/fc-js.png',
            'description' => 'JavaScript Algorithms and Data Structures Certification from FreeCodeCamp.',
            'tags'        => 'JavaScript,FreeCodeCamp,Launch',
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Free Code Camp Web Design',
            'date'        => '2023-11-14',
            'image'       => 'achievement/fc-css.png',
            'description' => 'Responsive Web Design Certification from FreeCodeCamp.',
            'tags'        => 'Web,Design,FreeCodeCamp',
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Exploring Front-End Developer : Wonders and Opportunities',
            'date'        => '2021-12-15',
            'image'       => 'achievement/coding-fe.png',
            'description' => 'Harisenin.com Certificate Exploring Front-End Development: Wonders and Opportunities.',
            'tags'        => 'Web,Design,Harisenin',
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Workshop Introduction of Front-End Web Developer.',
            'date'        => '2022-08-27',
            'image'       => 'achievement/workshop-fe.png',
            'description' => 'HIMATEK UIKA Bogor Certificate Workshop Introduction of Front-End Web Developer.',
            'tags'        => 'Web,Design,UIKA',
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Top 10 National Champion of Jo Film Poster Design',
            'date'        => '2021-10-16',
            'image'       => 'achievement/design.png',
            'description' => 'Project With Us gave me a certificate on October 16, 2021 for being in the top 10.',
            'tags'        => 'Photoshop,Design,Poster,Film',
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'PT. Pendidikan Maritim dan Logistik Indonesia',
            'date'        => '2020-03-13',
            'image'       => 'achievement/pkl.png',
            'description' => 'Internship Certificate during SMK as IT Support and Facilities.',
            'tags'        => 'Internship,IT Support,Facilities',
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Taaruf and National Insight',
            'date'        => '2022-09-17',
            'image'       => 'achievement/uika.png',
            'description' => 'When I first entered college, I was required to take part in this taaruf activity to get to know each other and one of the requirements for graduation was to have this certificate.',
            'tags'        => 'UIKA,Bogor,Insight',
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Youth Leadership and Partnership Training in the digital era.',
            'date'        => '2025-02-19',
            'image'       => 'achievement/dispora.png',
            'description' => 'I participated because I am one of the young people representing the village where I live.',
            'tags'        => 'Dispora,Bogor,Training',
            'created_at'  => now(),
            'updated_at'  => now(),
        ],
        [
            'name'        => 'Champion Student Training MAHARAJA, Characteristics & Personality Test.',
            'date'        => '2018-11-10',
            'image'       => 'achievement/maharaja.png',
            'description' => 'Champion Student Training, Characteristics & Personality Test, this certificate was given to me when I was in vocational school.',
            'tags'        => 'SMK,Bogor,Maharaja',
            'created_at'  => now(),
            'updated_at'  => now(),
        ],

    ]);
}

}
