<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Subject;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        {
    $this->call([
        TeamMemberSeeder::class,
    ]);
}
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@quiz.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Regular User
        User::create([
            'name' => 'John Doe',
            'email' => 'user@quiz.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create Subjects
        $subjects = [
            [
                'name' => 'Matematika',
                'slug' => 'matematika',
                'description' => 'Pelajaran tentang angka, rumus, dan logika matematika',
                'icon' => '🔢',
                'color' => '#3B82F6',
                'order' => 1,
            ],
            [
                'name' => 'Ilmu Pengetahuan Alam',
                'slug' => 'ipa',
                'description' => 'Pelajaran tentang fisika, kimia, dan fenomena alam',
                'icon' => '🔬',
                'color' => '#10B981',
                'order' => 2,
            ],
            [
                'name' => 'Biologi',
                'slug' => 'biologi',
                'description' => 'Pelajaran tentang makhluk hidup dan ekosistem',
                'icon' => '🧬',
                'color' => '#8B5CF6',
                'order' => 3,
            ],
            [
                'name' => 'Komputer',
                'slug' => 'komputer',
                'description' => 'Pelajaran tentang teknologi informasi dan pemrograman',
                'icon' => '💻',
                'color' => '#F59E0B',
                'order' => 4,
            ],
            [
                'name' => 'Geologi',
                'slug' => 'geologi',
                'description' => 'Pelajaran tentang bumi, batuan, dan mineral',
                'icon' => '🌍',
                'color' => '#EF4444',
                'order' => 5,
            ],
            [
                'name' => 'Bahasa Inggris',
                'slug' => 'bahasa-inggris',
                'description' => 'Pelajaran tentang grammar, vocabulary, dan conversation',
                'icon' => '📖',
                'color' => '#EC4899',
                'order' => 6,
            ],
        ];

        foreach ($subjects as $subjectData) {
            $subject = Subject::create($subjectData);

            // Create 2 quizzes for each subject
            for ($i = 1; $i <= 2; $i++) {
                $quizTitle = "{$subject->name} - Quiz {$i}";
                
                $quiz = Quiz::create([
                    'subject_id' => $subject->id,
                    'title' => $quizTitle,
                    'slug' => Str::slug($quizTitle) . '-' . time() . '-' . $i,
                    'description' => "Test your knowledge in {$subject->name}",
                    'duration' => 15,
                    'passing_score' => 70,
                    'is_active' => true,
                ]);

                // Create 5 questions for each quiz
                $questions = $this->getQuestionsBySubject($subject->slug);
                
                foreach ($questions as $index => $questionData) {
                    Question::create([
                        'quiz_id' => $quiz->id,
                        'question' => $questionData['question'],
                        'options' => $questionData['options'], // ✅ FIXED: Hapus json_encode
                        'correct_answer' => $questionData['correct_answer'],
                        'explanation' => $questionData['explanation'],
                        'points' => 10,
                        'order' => $index + 1,


                    ]);
                }
            }
        }
    }

    private function getQuestionsBySubject($slug)
    {
        $allQuestions = [
            'matematika' => [
                [
                    'question' => 'Berapakah hasil dari 15 × 8?',
                    'options' => ['A' => '100', 'B' => '120', 'C' => '125', 'D' => '130'],
                    'correct_answer' => 'B',
                    'explanation' => '15 × 8 = 120',
                ],
                [
                    'question' => 'Jika x + 5 = 12, berapakah nilai x?',
                    'options' => ['A' => '5', 'B' => '6', 'C' => '7', 'D' => '8'],
                    'correct_answer' => 'C',
                    'explanation' => 'x = 12 - 5 = 7',
                ],
                [
                    'question' => 'Berapa akar kuadrat dari 144?',
                    'options' => ['A' => '10', 'B' => '11', 'C' => '12', 'D' => '13'],
                    'correct_answer' => 'C',
                    'explanation' => '√144 = 12 karena 12 × 12 = 144',
                ],
                [
                    'question' => 'Luas persegi dengan sisi 8 cm adalah?',
                    'options' => ['A' => '32 cm²', 'B' => '48 cm²', 'C' => '64 cm²', 'D' => '72 cm²'],
                    'correct_answer' => 'C',
                    'explanation' => 'Luas = sisi × sisi = 8 × 8 = 64 cm²',
                ],
                [
                    'question' => 'Hasil dari 3² + 4² adalah?',
                    'options' => ['A' => '20', 'B' => '25', 'C' => '30', 'D' => '35'],
                    'correct_answer' => 'B',
                    'explanation' => '3² + 4² = 9 + 16 = 25',
                ],
            ],
            'ipa' => [
                [
                    'question' => 'Apa rumus kimia air?',
                    'options' => ['A' => 'H₂O', 'B' => 'CO₂', 'C' => 'O₂', 'D' => 'NaCl'],
                    'correct_answer' => 'A',
                    'explanation' => 'Air terdiri dari 2 atom Hidrogen dan 1 atom Oksigen (H₂O)',
                ],
                [
                    'question' => 'Satuan kuat arus listrik adalah?',
                    'options' => ['A' => 'Volt', 'B' => 'Watt', 'C' => 'Ampere', 'D' => 'Ohm'],
                    'correct_answer' => 'C',
                    'explanation' => 'Satuan kuat arus listrik adalah Ampere (A)',
                ],
                [
                    'question' => 'Percepatan gravitasi bumi adalah?',
                    'options' => ['A' => '8.8 m/s²', 'B' => '9.8 m/s²', 'C' => '10.8 m/s²', 'D' => '11.8 m/s²'],
                    'correct_answer' => 'B',
                    'explanation' => 'Percepatan gravitasi bumi sekitar 9.8 m/s²',
                ],
                [
                    'question' => 'Hukum Newton I menyatakan tentang?',
                    'options' => ['A' => 'Aksi-Reaksi', 'B' => 'Inersia', 'C' => 'Gaya', 'D' => 'Momentum'],
                    'correct_answer' => 'B',
                    'explanation' => 'Hukum Newton I adalah hukum inersia (kelembaman)',
                ],
                [
                    'question' => 'Proses perubahan wujud dari padat ke gas disebut?',
                    'options' => ['A' => 'Mencair', 'B' => 'Menguap', 'C' => 'Menyublim', 'D' => 'Mengembun'],
                    'correct_answer' => 'C',
                    'explanation' => 'Sublimasi adalah perubahan wujud dari padat langsung ke gas',
                ],
            ],
            'biologi' => [
                [
                    'question' => 'Organel sel yang berfungsi sebagai pusat kendali sel adalah?',
                    'options' => ['A' => 'Mitokondria', 'B' => 'Nukleus', 'C' => 'Ribosom', 'D' => 'Lisosom'],
                    'correct_answer' => 'B',
                    'explanation' => 'Nukleus (inti sel) adalah pusat kendali sel',
                ],
                [
                    'question' => 'Proses fotosintesis terjadi pada organel?',
                    'options' => ['A' => 'Mitokondria', 'B' => 'Kloroplas', 'C' => 'Ribosom', 'D' => 'Vakuola'],
                    'correct_answer' => 'B',
                    'explanation' => 'Fotosintesis terjadi di kloroplas',
                ],
                [
                    'question' => 'Berapa jumlah kromosom manusia normal?',
                    'options' => ['A' => '23 pasang', 'B' => '24 pasang', 'C' => '25 pasang', 'D' => '26 pasang'],
                    'correct_answer' => 'A',
                    'explanation' => 'Manusia memiliki 23 pasang kromosom (46 kromosom)',
                ],
                [
                    'question' => 'Golongan darah universal donor adalah?',
                    'options' => ['A' => 'A', 'B' => 'B', 'C' => 'AB', 'D' => 'O'],
                    'correct_answer' => 'D',
                    'explanation' => 'Golongan darah O adalah universal donor',
                ],
                [
                    'question' => 'Paru-paru manusia berjumlah?',
                    'options' => ['A' => '1', 'B' => '2', 'C' => '3', 'D' => '4'],
                    'correct_answer' => 'B',
                    'explanation' => 'Manusia memiliki 2 paru-paru (kanan dan kiri)',
                ],
            ],
            'komputer' => [
                [
                    'question' => 'Apa kepanjangan dari CPU?',
                    'options' => ['A' => 'Central Processing Unit', 'B' => 'Computer Personal Unit', 'C' => 'Central Program Unit', 'D' => 'Computer Processing Unit'],
                    'correct_answer' => 'A',
                    'explanation' => 'CPU adalah Central Processing Unit',
                ],
                [
                    'question' => 'Bahasa pemrograman yang digunakan untuk web adalah?',
                    'options' => ['A' => 'C++', 'B' => 'Java', 'C' => 'JavaScript', 'D' => 'Pascal'],
                    'correct_answer' => 'C',
                    'explanation' => 'JavaScript adalah bahasa pemrograman utama untuk web',
                ],
                [
                    'question' => 'Berapa byte dalam 1 kilobyte?',
                    'options' => ['A' => '100 byte', 'B' => '512 byte', 'C' => '1000 byte', 'D' => '1024 byte'],
                    'correct_answer' => 'D',
                    'explanation' => '1 kilobyte = 1024 byte',
                ],
                [
                    'question' => 'Apa fungsi dari RAM?',
                    'options' => ['A' => 'Penyimpanan permanen', 'B' => 'Penyimpanan sementara', 'C' => 'Pemrosesan data', 'D' => 'Menampilkan gambar'],
                    'correct_answer' => 'B',
                    'explanation' => 'RAM adalah memori penyimpanan sementara',
                ],
                [
                    'question' => 'HTML adalah singkatan dari?',
                    'options' => ['A' => 'Hyper Text Markup Language', 'B' => 'High Tech Modern Language', 'C' => 'Home Tool Markup Language', 'D' => 'Hyperlinks Text Mark Language'],
                    'correct_answer' => 'A',
                    'explanation' => 'HTML adalah Hyper Text Markup Language',
                ],
            ],
            'geologi' => [
                [
                    'question' => 'Lapisan terluar bumi disebut?',
                    'options' => ['A' => 'Mantel', 'B' => 'Inti', 'C' => 'Kerak', 'D' => 'Litosfer'],
                    'correct_answer' => 'C',
                    'explanation' => 'Kerak bumi adalah lapisan terluar bumi',
                ],
                [
                    'question' => 'Batuan yang terbentuk dari magma disebut?',
                    'options' => ['A' => 'Batuan Sedimen', 'B' => 'Batuan Beku', 'C' => 'Batuan Metamorf', 'D' => 'Batuan Malihan'],
                    'correct_answer' => 'B',
                    'explanation' => 'Batuan beku terbentuk dari pembekuan magma',
                ],
                [
                    'question' => 'Alat untuk mengukur gempa bumi adalah?',
                    'options' => ['A' => 'Termometer', 'B' => 'Barometer', 'C' => 'Seismograf', 'D' => 'Anemometer'],
                    'correct_answer' => 'C',
                    'explanation' => 'Seismograf digunakan untuk mengukur gempa bumi',
                ],
                [
                    'question' => 'Gunung berapi yang masih aktif di Indonesia adalah?',
                    'options' => ['A' => 'Gunung Bromo', 'B' => 'Gunung Merapi', 'C' => 'Gunung Semeru', 'D' => 'Semua benar'],
                    'correct_answer' => 'D',
                    'explanation' => 'Ketiga gunung tersebut masih aktif',
                ],
                [
                    'question' => 'Skala untuk mengukur kekuatan gempa adalah?',
                    'options' => ['A' => 'Skala Celsius', 'B' => 'Skala Richter', 'C' => 'Skala Kelvin', 'D' => 'Skala Fahrenheit'],
                    'correct_answer' => 'B',
                    'explanation' => 'Skala Richter digunakan untuk mengukur kekuatan gempa',
                ],
            ],
            'bahasa-inggris' => [
                [
                    'question' => 'What is the past tense of "go"?',
                    'options' => ['A' => 'goes', 'B' => 'went', 'C' => 'gone', 'D' => 'going'],
                    'correct_answer' => 'B',
                    'explanation' => 'Past tense dari "go" adalah "went"',
                ],
                [
                    'question' => 'Which is a pronoun?',
                    'options' => ['A' => 'run', 'B' => 'happy', 'C' => 'she', 'D' => 'quickly'],
                    'correct_answer' => 'C',
                    'explanation' => '"She" adalah pronoun (kata ganti)',
                ],
                [
                    'question' => 'Choose the correct sentence:',
                    'options' => ['A' => 'She don\'t like it', 'B' => 'She doesn\'t like it', 'C' => 'She doesn\'t likes it', 'D' => 'She don\'t likes it'],
                    'correct_answer' => 'B',
                    'explanation' => 'Kalimat yang benar adalah "She doesn\'t like it"',
                ],
                [
                    'question' => 'What is the plural of "child"?',
                    'options' => ['A' => 'childs', 'B' => 'childes', 'C' => 'children', 'D' => 'childrens'],
                    'correct_answer' => 'C',
                    'explanation' => 'Bentuk jamak dari "child" adalah "children"',
                ],
                [
                    'question' => '"Beautiful" is a/an:',
                    'options' => ['A' => 'noun', 'B' => 'verb', 'C' => 'adjective', 'D' => 'adverb'],
                    'correct_answer' => 'C',
                    'explanation' => '"Beautiful" adalah adjective (kata sifat)',
                ],
            ],
        ];

        return $allQuestions[$slug] ?? [];
    }
}