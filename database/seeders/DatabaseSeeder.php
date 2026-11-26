<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConferenceSetting;
use App\Models\Track;
use App\Models\TrackTopic;
use App\Models\Speaker;
use App\Models\Timeline;
use App\Models\RegistrationFee;
use App\Models\Committee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@icset2027.unwahas.ac.id'],
            [
                'name' => 'Administrator ICSET 2027',
                'password' => Hash::make('admin12345'),
            ]
        );

        // 2. Conference Settings
        $settings = [
            'edition' => '1st',
            'name' => 'International Conference on Sustainable Economic Transformation',
            'short_name' => 'ICSET 2027',
            'theme' => 'Digital Intelligence, Responsible Business and Inclusive Development for a Sustainable Future',
            'sub_theme' => 'Digital Intelligence, Responsible Business and Inclusive Development',
            'dates' => 'August 3 – 4, 2027',
            'days' => 'Tuesday – Wednesday',
            'city' => 'Semarang',
            'country' => 'Indonesia',
            'venue_main' => 'Auditorium CBT, Faculty of Medicine, Campus 2, Universitas Wahid Hasyim, Semarang, Central Java, Indonesia',
            'venue_track' => 'Auditorium CBT & Faculty of Medicine, Campus 2 Unwahas',
            'host' => 'Universitas Wahid Hasyim (UNWAHAS)',
            'faculty' => 'Faculty of Economics and Business (FEB)',
            'cfp_launch' => 'December 1, 2026',
            'poster_image' => 'posters/poster_icset_2027.jpg',
            'email' => 'icset@unwahas.ac.id',
            'phone' => '+62 822-2111-9279',
            'address' => 'Kampus 2 UNWAHAS, Jl. Raya Manyaran-Gunungpati Km. 15, Nongkosawit, Gunungpati, Kota Semarang, Jawa Tengah 50224',
            'ojs_url' => 'https://icset.unwahas.ac.id',
            'bank_name' => 'Bank Syariah Indonesia (BSI) / Bank Jateng Syariah',
            'bank_account' => 'Panitia ICSET FEB UNWAHAS',
        ];

        foreach ($settings as $key => $value) {
            ConferenceSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // 3. Tracks & Subtopics
        $tracksData = [
            [
                'code' => 'TRACK-01',
                'title' => 'Sustainable Economics and Economic Transformation',
                'icon' => 'trending-up',
                'color' => 'emerald',
                'order' => 1,
                'topics' => [
                    'Sustainable Economic Development',
                    'Green Economy',
                    'Circular Economy',
                    'Environmental Economics',
                    'Development Economics',
                    'Economic Resilience',
                    'Economic Policy',
                    'Sustainable Consumption and Production',
                ],
            ],
            [
                'code' => 'TRACK-02',
                'title' => 'Sustainable Management and Responsible Business',
                'icon' => 'briefcase',
                'color' => 'blue',
                'order' => 2,
                'topics' => [
                    'Sustainable Business Models',
                    'Strategic Management',
                    'Responsible Business',
                    'Corporate Sustainability',
                    'ESG Management',
                    'Sustainable Entrepreneurship',
                    'Organizational Resilience',
                    'Sustainable Supply Chain',
                ],
            ],
            [
                'code' => 'TRACK-03',
                'title' => 'Accounting, Finance and Sustainability',
                'icon' => 'calculator',
                'color' => 'amber',
                'order' => 3,
                'topics' => [
                    'Sustainability Accounting',
                    'ESG Reporting',
                    'Integrated Reporting',
                    'Sustainable Finance',
                    'Green Finance',
                    'Climate Finance',
                    'Corporate Governance',
                ],
            ],
            [
                'code' => 'TRACK-04',
                'title' => 'Islamic Economics, Finance and Halal Economy',
                'icon' => 'landmark',
                'color' => 'teal',
                'order' => 4,
                'topics' => [
                    'Islamic Economics',
                    'Islamic Finance',
                    'Islamic Social Finance',
                    'Halal Economy',
                    'Halal Supply Chain',
                    'Sharia Governance',
                    'Maqasid al-Shariah',
                    'Islamic Business Ethics',
                ],
            ],
            [
                'code' => 'TRACK-05',
                'title' => 'Digital Intelligence and Economic Transformation',
                'icon' => 'cpu',
                'color' => 'indigo',
                'order' => 5,
                'topics' => [
                    'Artificial Intelligence',
                    'Generative AI',
                    'Business Analytics',
                    'Big Data',
                    'Digital Economy',
                    'Digital Business',
                    'FinTech',
                    'Digital Platforms',
                    'Blockchain',
                    'Digital Entrepreneurship',
                ],
            ],
            [
                'code' => 'TRACK-06',
                'title' => 'Inclusive, Resilient and Sustainable Development',
                'icon' => 'globe',
                'color' => 'violet',
                'order' => 6,
                'topics' => [
                    'Inclusive Development',
                    'Financial Inclusion',
                    'Social Entrepreneurship',
                    'SMEs',
                    'Community Development',
                    'Poverty and Inequality',
                    'Social Innovation',
                    'Food Security',
                    'Sustainable Tourism',
                    'Socio-economic Resilience',
                ],
            ],
        ];

        foreach ($tracksData as $tData) {
            $topics = $tData['topics'];
            unset($tData['topics']);

            $track = Track::updateOrCreate(['code' => $tData['code']], $tData);

            $track->topics()->delete();
            foreach ($topics as $index => $topicName) {
                TrackTopic::create([
                    'track_id' => $track->id,
                    'name' => $topicName,
                    'order' => $index + 1,
                ]);
            }
        }

        // 4. Speakers (Official 5 Keynotes from Poster)
        $speakers = [
            [
                'role' => 'Keynote Speaker (Honorary)',
                'name' => 'Head of the National Research and Innovation Agency (BRIN)',
                'title' => null,
                'institution' => 'National Research and Innovation Agency (BRIN)',
                'university' => 'Republic of Indonesia',
                'country' => 'Indonesia',
                'flag' => '🇮🇩',
                'topic' => 'National Research and Innovation Ecosystem for Sustainable Economic Transformation',
                'image' => 'speakers/speaker_brin.jpg',
                'status' => 'Confirmed',
                'order' => 1,
            ],
            [
                'role' => 'Keynote Speaker',
                'name' => 'Dr. Mohamed Syazwan AB Talib',
                'title' => null,
                'institution' => 'School of Business and Economics',
                'university' => 'Universiti Brunei Darussalam',
                'country' => 'Brunei Darussalam',
                'flag' => '🇧🇳',
                'topic' => 'Halal Supply Chain & Sustainable Business Management',
                'image' => 'speakers/speaker_syazwan.jpg',
                'status' => 'Confirmed',
                'order' => 2,
            ],
            [
                'role' => 'Keynote Speaker',
                'name' => 'Prof. Mohamed M. Battour, Ph.D.',
                'title' => 'Deputy Editor-in-Chief, Journal of Islamic Marketing',
                'institution' => 'Effat College of Business',
                'university' => 'Effat University, Saudi Arabia',
                'country' => 'Saudi Arabia',
                'flag' => '🇸🇦',
                'topic' => 'Islamic Marketing, Halal Tourism, and Sharia Governance',
                'image' => 'speakers/speaker_battour.jpg',
                'status' => 'Confirmed',
                'order' => 3,
            ],
            [
                'role' => 'Keynote Speaker',
                'name' => 'Assoc. Prof. Tarek Rana, CA, FCPA, ACMA, CGMA',
                'title' => 'School of Accounting, Information Systems and Supply Chain',
                'institution' => 'College of Business and Law',
                'university' => 'RMIT University, Australia',
                'country' => 'Australia',
                'flag' => '🇦🇺',
                'topic' => 'ESG Reporting, Climate Finance & Sustainability Accounting',
                'image' => 'speakers/speaker_tarek.jpg',
                'status' => 'Confirmed',
                'order' => 4,
            ],
            [
                'role' => 'Keynote Speaker',
                'name' => 'Prof. Kana Miwa',
                'title' => null,
                'institution' => 'Graduate School of Economics',
                'university' => 'Nagasaki University, Japan',
                'country' => 'Japan',
                'flag' => '🇯🇵',
                'topic' => 'Inclusive Development, Circular Economy & Regional Resilience',
                'image' => 'speakers/speaker_kana.jpg',
                'status' => 'Confirmed',
                'order' => 5,
            ],
        ];

        Speaker::truncate();
        foreach ($speakers as $spk) {
            Speaker::create($spk);
        }

        // 5. Timelines (5 Important Dates from Official Poster)
        $timelines = [
            [
                'date_string' => '1 December 2026',
                'title' => 'Submission Opening',
                'description' => 'Online manuscript submission opens via ICSET conference portal.',
                'badge' => 'Opening',
                'status' => 'upcoming',
                'order' => 1,
            ],
            [
                'date_string' => '28 February 2027',
                'title' => 'Batch 1 – Early Submission',
                'description' => 'Early bird paper submission phase for early peer review.',
                'badge' => 'Batch 1',
                'status' => 'future',
                'order' => 2,
            ],
            [
                'date_string' => '30 April 2027',
                'title' => 'Batch 2 – Regular Submission',
                'description' => 'Regular paper submission period for authors.',
                'badge' => 'Batch 2',
                'status' => 'future',
                'order' => 3,
            ],
            [
                'date_string' => '30 June 2027',
                'title' => 'Batch 3 – Final Submission (Hard Deadline)',
                'description' => 'Final hard deadline for all paper submissions.',
                'badge' => 'Hard Deadline',
                'status' => 'future',
                'order' => 4,
            ],
            [
                'date_string' => '3–4 August 2027',
                'title' => 'Conference Dates',
                'description' => 'Hybrid conference: Plenary Keynote Speeches at Auditorium CBT, Faculty of Medicine, Campus 2 Unwahas & Virtual Online Sessions.',
                'badge' => 'Conference Day',
                'status' => 'future',
                'order' => 5,
            ],
        ];

        Timeline::truncate();
        foreach ($timelines as $tm) {
            Timeline::create($tm);
        }

        // 6. Registration Fees
        $fees = [
            [
                'category' => 'Presenter (Indonesian / Local Author)',
                'early_bird' => 'IDR 2.000.000',
                'regular' => 'IDR 2.500.000',
                'is_featured' => false,
                'features' => ['Scopus Proceedings Submission', 'Conference Kit & Certificate', 'Access to Plenary & Parallel Tracks', 'Lunch & Coffee Breaks (2 Days)'],
                'order' => 1,
            ],
            [
                'category' => 'Presenter (International Author)',
                'early_bird' => 'USD 175',
                'regular' => 'USD 225',
                'is_featured' => true,
                'features' => ['Scopus Proceedings Submission', 'International Certificate', 'Full Conference Access', 'Conference Banquet & Networking'],
                'order' => 2,
            ],
            [
                'category' => 'Student Presenter (S1 / S2 / S3)',
                'early_bird' => 'IDR 1.500.000 / USD 120',
                'regular' => 'IDR 1.850.000 / USD 150',
                'is_featured' => false,
                'features' => ['Scopus Proceedings Review', 'Student Certificate', 'All Session Access', 'Conference Material'],
                'order' => 3,
            ],
            [
                'category' => 'Non-Presenter / Participant Only',
                'early_bird' => 'IDR 350.000 / USD 35',
                'regular' => 'IDR 500.000 / USD 50',
                'is_featured' => false,
                'features' => ['Certificate of Participation', 'Plenary & Track Access', 'Seminar Kit', 'Networking Session'],
                'order' => 4,
            ],
        ];

        foreach ($fees as $fee) {
            RegistrationFee::updateOrCreate(['category' => $fee['category']], $fee);
        }

        // 7. Committees
        $committees = [
            ['name' => 'Prof. Dr. H. Hasan', 'role' => 'Dekan Fakultas Ekonomi dan Bisnis UNWAHAS', 'division' => 'patron', 'order' => 1],
            ['name' => 'Atieq Amjadallah Alfie, SE., M.Si', 'role' => 'General Chair (Wakil Dekan FEB UNWAHAS)', 'division' => 'leadership', 'order' => 2],
            ['name' => 'Rosida Dwi Ayuningtyas', 'role' => 'General Co-Chair', 'division' => 'leadership', 'order' => 3],
            ['name' => 'Dr. Fadjar Setiyo Anggraeni, SE., M.Si., Ak., CA.', 'role' => 'Conference Secretary (Sekretaris Prodi S1 Ekonomi Islam)', 'division' => 'leadership', 'order' => 4],
            ['name' => 'Muhammad Alfarizi', 'role' => 'Scientific Committee Chair (Ketua Lab Riset & Bisnis)', 'division' => 'leadership', 'order' => 5],
            ['name' => 'Mochammad Purnomo', 'role' => 'Ketua Program Studi Manajemen', 'division' => 'academic_head', 'order' => 6],
            ['name' => 'Takhim', 'role' => 'Ketua Program Studi Ekonomi Islam', 'division' => 'academic_head', 'order' => 7],
            ['name' => 'Susetyo Darmanto', 'role' => 'Ketua Program Studi S2 Magister Manajemen', 'division' => 'academic_head', 'order' => 8],
        ];

        foreach ($committees as $comm) {
            Committee::updateOrCreate(['name' => $comm['name']], $comm);
        }

        // 8. Dynamic Programme Rundown, FAQs, and Partners
        $this->call(DynamicSectionsSeeder::class);
    }
}
