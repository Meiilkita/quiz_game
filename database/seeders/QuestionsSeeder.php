<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        // Cek atau buat kategori default
        $categories = Category::all();
        if ($categories->isEmpty()) {
            $categories = Category::factory()->count(4)->create([
                'name' => ['Umum', 'Teknologi', 'Matematika', 'Sejarah']
            ]);
        }

        // Data soal yang bermakna
        $questions = [
            // ====================== KATEGORI UMUM ======================
            [
                'category' => 'Umum',
                'question' => 'Ibukota Indonesia adalah?',
                'option_a' => 'Jakarta',
                'option_b' => 'Bandung',
                'option_c' => 'Surabaya',
                'option_d' => 'Medan',
                'correct_answer' => 'a',
                'points' => 10,
                'time_limit' => 30
            ],
            [
                'category' => 'Umum',
                'question' => 'Planet terdekat dengan matahari?',
                'option_a' => 'Venus',
                'option_b' => 'Mars',
                'option_c' => 'Merkurius',
                'option_d' => 'Bumi',
                'correct_answer' => 'c',
                'points' => 15,
                'time_limit' => 25
            ],
            [
                'category' => 'Umum',
                'question' => 'Siapakah Presiden pertama Indonesia?',
                'option_a' => 'Soeharto',
                'option_b' => 'BJ Habibie',
                'option_c' => 'Soekarno',
                'option_d' => 'Megawati',
                'correct_answer' => 'c',
                'points' => 10,
                'time_limit' => 25
            ],
            [
                'category' => 'Umum',
                'question' => 'Bendera Indonesia terdiri dari warna?',
                'option_a' => 'Merah dan Kuning',
                'option_b' => 'Merah dan Putih',
                'option_c' => 'Merah dan Hijau',
                'option_d' => 'Putih dan Hijau',
                'correct_answer' => 'b',
                'points' => 10,
                'time_limit' => 20
            ],
            [
                'category' => 'Umum',
                'question' => 'Lambang negara Indonesia adalah?',
                'option_a' => 'Rajawali',
                'option_b' => 'Garuda Pancasila',
                'option_c' => 'Naga',
                'option_d' => 'Harimau',
                'correct_answer' => 'b',
                'points' => 15,
                'time_limit' => 25
            ],
            [
                'category' => 'Umum',
                'question' => 'Alat pernapasan ikan adalah?',
                'option_a' => 'Paru-paru',
                'option_b' => 'Trakea',
                'option_c' => 'Insang',
                'option_d' => 'Kulit',
                'correct_answer' => 'c',
                'points' => 15,
                'time_limit' => 25
            ],
            [
                'category' => 'Umum',
                'question' => 'Hewan yang dikenal sebagai "raja hutan"?',
                'option_a' => 'Harimau',
                'option_b' => 'Singa',
                'option_c' => 'Beruang',
                'option_d' => 'Gajah',
                'correct_answer' => 'b',
                'points' => 10,
                'time_limit' => 20
            ],
            [
                'category' => 'Umum',
                'question' => 'Mata uang Jepang adalah?',
                'option_a' => 'Dollar',
                'option_b' => 'Euro',
                'option_c' => 'Yen',
                'option_d' => 'Won',
                'correct_answer' => 'c',
                'points' => 10,
                'time_limit' => 20
            ],
            [
                'category' => 'Umum',
                'question' => 'Benua terbesar di dunia?',
                'option_a' => 'Amerika',
                'option_b' => 'Afrika',
                'option_c' => 'Asia',
                'option_d' => 'Eropa',
                'correct_answer' => 'c',
                'points' => 15,
                'time_limit' => 25
            ],

            // ====================== KATEGORI TEKNOLOGI ======================
            [
                'category' => 'Teknologi',
                'question' => 'Apa kepanjangan dari HTML?',
                'option_a' => 'Hyper Text Markup Language',
                'option_b' => 'High Tech Modern Language',
                'option_c' => 'Hyper Transfer Markup Language',
                'option_d' => 'High Text Machine Language',
                'correct_answer' => 'a',
                'points' => 10,
                'time_limit' => 20
            ],
            [
                'category' => 'Teknologi',
                'question' => 'Bahasa pemrograman utama untuk web development di sisi client?',
                'option_a' => 'Python',
                'option_b' => 'JavaScript',
                'option_c' => 'C++',
                'option_d' => 'Java',
                'correct_answer' => 'b',
                'points' => 15,
                'time_limit' => 25
            ],
            [
                'category' => 'Teknologi',
                'question' => 'Apa fungsi utama dari CSS?',
                'option_a' => 'Mengatur struktur halaman web',
                'option_b' => 'Menambahkan interaksi ke halaman web',
                'option_c' => 'Mengatur tampilan dan gaya halaman web',
                'option_d' => 'Menghubungkan ke database',
                'correct_answer' => 'c',
                'points' => 15,
                'time_limit' => 25
            ],
            [
                'category' => 'Teknologi',
                'question' => 'Database relational yang populer?',
                'option_a' => 'MongoDB',
                'option_b' => 'MySQL',
                'option_c' => 'Redis',
                'option_d' => 'Elasticsearch',
                'correct_answer' => 'b',
                'points' => 15,
                'time_limit' => 25
            ],
            [
                'category' => 'Teknologi',
                'question' => 'Framework PHP yang digunakan project ini adalah?',
                'option_a' => 'CodeIgniter',
                'option_b' => 'Laravel',
                'option_c' => 'Symfony',
                'option_d' => 'Yii',
                'correct_answer' => 'b',
                'points' => 20,
                'time_limit' => 30
            ],
            [
                'category' => 'Teknologi',
                'question' => 'Apa kepanjangan dari API?',
                'option_a' => 'Application Programming Interface',
                'option_b' => 'Advanced Programming Interface',
                'option_c' => 'Application Process Integration',
                'option_d' => 'Automated Programming Interface',
                'correct_answer' => 'a',
                'points' => 15,
                'time_limit' => 25
            ],
            [
                'category' => 'Teknologi',
                'question' => 'Protokol yang digunakan untuk mengirim email?',
                'option_a' => 'HTTP',
                'option_b' => 'FTP',
                'option_c' => 'SMTP',
                'option_d' => 'TCP',
                'correct_answer' => 'c',
                'points' => 15,
                'time_limit' => 25
            ],
            [
                'category' => 'Teknologi',
                'question' => 'Apa kepanjangan dari URL?',
                'option_a' => 'Uniform Resource Locator',
                'option_b' => 'Universal Resource Link',
                'option_c' => 'Uniform Resource Link',
                'option_d' => 'Universal Resource Locator',
                'correct_answer' => 'a',
                'points' => 10,
                'time_limit' => 20
            ],
            [
                'category' => 'Teknologi',
                'question' => 'Sistem operasi mobile yang dikembangkan oleh Apple?',
                'option_a' => 'Android',
                'option_b' => 'iOS',
                'option_c' => 'Windows Phone',
                'option_d' => 'Symbian',
                'correct_answer' => 'b',
                'points' => 10,
                'time_limit' => 20
            ],

            // ====================== KATEGORI MATEMATIKA ======================
            [
                'category' => 'Matematika',
                'question' => 'Hasil dari 15 + 27 adalah?',
                'option_a' => '40',
                'option_b' => '41',
                'option_c' => '42',
                'option_d' => '43',
                'correct_answer' => 'c',
                'points' => 10,
                'time_limit' => 15
            ],
            [
                'category' => 'Matematika',
                'question' => 'Bilangan prima terkecil adalah?',
                'option_a' => '0',
                'option_b' => '1',
                'option_c' => '2',
                'option_d' => '3',
                'correct_answer' => 'c',
                'points' => 10,
                'time_limit' => 20
            ],
            [
                'category' => 'Matematika',
                'question' => 'Hasil dari 7 × 8 adalah?',
                'option_a' => '54',
                'option_b' => '56',
                'option_c' => '58',
                'option_d' => '60',
                'correct_answer' => 'b',
                'points' => 10,
                'time_limit' => 15
            ],
            [
                'category' => 'Matematika',
                'question' => 'Nilai dari π (pi) biasanya didekati dengan?',
                'option_a' => '2.14',
                'option_b' => '3.14',
                'option_c' => '4.14',
                'option_d' => '3.41',
                'correct_answer' => 'b',
                'points' => 10,
                'time_limit' => 20
            ],
            [
                'category' => 'Matematika',
                'question' => 'Sudut siku-siku besarnya?',
                'option_a' => '45°',
                'option_b' => '90°',
                'option_c' => '180°',
                'option_d' => '360°',
                'correct_answer' => 'b',
                'points' => 10,
                'time_limit' => 20
            ],
            [
                'category' => 'Matematika',
                'question' => 'Berapakah hasil dari 12²?',
                'option_a' => '120',
                'option_b' => '132',
                'option_c' => '144',
                'option_d' => '156',
                'correct_answer' => 'c',
                'points' => 10,
                'time_limit' => 20
            ],
            [
                'category' => 'Matematika',
                'question' => 'Hasil dari 64 ÷ 8 adalah?',
                'option_a' => '6',
                'option_b' => '7',
                'option_c' => '8',
                'option_d' => '9',
                'correct_answer' => 'c',
                'points' => 10,
                'time_limit' => 15
            ],
            [
                'category' => 'Matematika',
                'question' => 'Bentuk desimal dari 3/4 adalah?',
                'option_a' => '0.25',
                'option_b' => '0.50',
                'option_c' => '0.75',
                'option_d' => '1.25',
                'correct_answer' => 'c',
                'points' => 10,
                'time_limit' => 20
            ],

            // ====================== KATEGORI SEJARAH ======================
            [
                'category' => 'Sejarah',
                'question' => 'Perang Dunia II terjadi pada tahun?',
                'option_a' => '1914-1918',
                'option_b' => '1939-1945',
                'option_c' => '1945-1950',
                'option_d' => '1950-1955',
                'correct_answer' => 'b',
                'points' => 15,
                'time_limit' => 30
            ],
            [
                'category' => 'Sejarah',
                'question' => 'Siapa penemu bola lampu?',
                'option_a' => 'Alexander Graham Bell',
                'option_b' => 'Thomas Edison',
                'option_c' => 'Nikola Tesla',
                'option_d' => 'Albert Einstein',
                'correct_answer' => 'b',
                'points' => 15,
                'time_limit' => 25
            ],
            [
                'category' => 'Sejarah',
                'question' => 'Kerajaan Hindu-Buddha terbesar di Indonesia?',
                'option_a' => 'Singasari',
                'option_b' => 'Majapahit',
                'option_c' => 'Sriwijaya',
                'option_d' => 'Tarumanegara',
                'correct_answer' => 'b',
                'points' => 15,
                'time_limit' => 30
            ],
            [
                'category' => 'Sejarah',
                'question' => 'Proklamasi Kemerdekaan Indonesia dibacakan pada tanggal?',
                'option_a' => '16 Agustus 1945',
                'option_b' => '17 Agustus 1945',
                'option_c' => '18 Agustus 1945',
                'option_d' => '19 Agustus 1945',
                'correct_answer' => 'b',
                'points' => 10,
                'time_limit' => 20
            ],
            [
                'category' => 'Sejarah',
                'question' => 'Siapa yang menemukan benua Amerika?',
                'option_a' => 'Vasco da Gama',
                'option_b' => 'Christopher Columbus',
                'option_c' => 'Ferdinand Magellan',
                'option_d' => 'James Cook',
                'correct_answer' => 'b',
                'points' => 15,
                'time_limit' => 25
            ],
            [
                'category' => 'Sejarah',
                'question' => 'Candi Borobudur dibangun pada masa pemerintahan?',
                'option_a' => 'Kerajaan Majapahit',
                'option_b' => 'Kerajaan Sriwijaya',
                'option_c' => 'Kerajaan Sailendra',
                'option_d' => 'Kerajaan Mataram',
                'correct_answer' => 'c',
                'points' => 15,
                'time_limit' => 30
            ],
            [
                'category' => 'Sejarah',
                'question' => 'Sumpah Pemuda diikrarkan pada tanggal?',
                'option_a' => '20 Mei 1908',
                'option_b' => '28 Oktober 1928',
                'option_c' => '10 November 1945',
                'option_d' => '1 Juni 1945',
                'correct_answer' => 'b',
                'points' => 10,
                'time_limit' => 25
            ],
        ];

        // Sisipkan soal manual ke database dengan mapping kategori yang benar
        foreach ($questions as $questionData) {
            // Cari kategori berdasarkan nama
            $category = $categories->firstWhere('name', $questionData['category']);
            
            if (!$category) {
                // Jika kategori tidak ditemukan, buat baru
                $category = Category::create(['name' => $questionData['category']]);
                $categories->push($category);
            }
            
            Question::create([
                'category_id' => $category->id,
                'question' => $questionData['question'],
                'option_a' => $questionData['option_a'],
                'option_b' => $questionData['option_b'],
                'option_c' => $questionData['option_c'],
                'option_d' => $questionData['option_d'],
                'correct_answer' => $questionData['correct_answer'],
                'points' => $questionData['points'],
                'time_limit' => $questionData['time_limit']
            ]);
        }

        // Data untuk soal dummy tambahan
        $dummyQuestions = [
            // Matematika
            [
                'question' => 'Berapakah hasil dari √144?',
                'options' => ['10', '11', '12', '13'],
                'answer' => 'c',
                'category' => 'Matematika'
            ],
            [
                'question' => 'Jika x + 5 = 12, berapakah nilai x?',
                'options' => ['5', '6', '7', '8'],
                'answer' => 'c',
                'category' => 'Matematika'
            ],
            [
                'question' => 'Berapakah 25% dari 200?',
                'options' => ['25', '50', '75', '100'],
                'answer' => 'b',
                'category' => 'Matematika'
            ],
            
            // Sains/Umum
            [
                'question' => 'Air terdiri dari unsur apa saja?',
                'options' => ['Oksigen dan Nitrogen', 'Hidrogen dan Oksigen', 'Karbon dan Hidrogen', 'Oksigen dan Karbon'],
                'answer' => 'b',
                'category' => 'Umum'
            ],
            [
                'question' => 'Planet manakah yang memiliki cincin yang paling terlihat?',
                'options' => ['Jupiter', 'Saturnus', 'Uranus', 'Neptunus'],
                'answer' => 'b',
                'category' => 'Umum'
            ],
            [
                'question' => 'Berapakah jumlah tulang dalam tubuh manusia dewasa?',
                'options' => ['196', '206', '216', '226'],
                'answer' => 'b',
                'category' => 'Umum'
            ],
            [
                'question' => 'Hewan apa yang memiliki kemampuan mengubah warna kulit?',
                'options' => ['Bunglon', 'Ular', 'Katak', 'Kadal'],
                'answer' => 'a',
                'category' => 'Umum'
            ],
            
            // Teknologi
            [
                'question' => 'Apa yang dimaksud dengan algoritma?',
                'options' => ['Bahasa pemrograman', 'Urutan langkah penyelesaian masalah', 'Jenis database', 'Perangkat keras komputer'],
                'answer' => 'b',
                'category' => 'Teknologi'
            ],
            [
                'question' => 'Bahasa pemrograman manakah yang dikembangkan oleh Microsoft?',
                'options' => ['Java', 'Python', 'C#', 'PHP'],
                'answer' => 'c',
                'category' => 'Teknologi'
            ],
            [
                'question' => 'Apa fungsi dari command "git clone"?',
                'options' => ['Mengupload kode ke repository', 'Mendownload repository ke lokal', 'Membuat branch baru', 'Merge branch'],
                'answer' => 'b',
                'category' => 'Teknologi'
            ],
        ];

        // Buat soal dummy tambahan
        foreach ($dummyQuestions as $dummy) {
            $category = $categories->firstWhere('name', $dummy['category']);
            
            if ($category) {
                Question::create([
                    'category_id' => $category->id,
                    'question' => $dummy['question'],
                    'option_a' => $dummy['options'][0],
                    'option_b' => $dummy['options'][1],
                    'option_c' => $dummy['options'][2],
                    'option_d' => $dummy['options'][3],
                    'correct_answer' => $dummy['answer'],
                    'points' => rand(10, 20),
                    'time_limit' => rand(15, 35)
                ]);
            }
        }

        $this->command->info(count($questions) . ' soal manual dan ' . count($dummyQuestions) . ' soal dummy berhasil dibuat!');
        $this->command->info('Total soal: ' . (count($questions) + count($dummyQuestions)));
    }
}