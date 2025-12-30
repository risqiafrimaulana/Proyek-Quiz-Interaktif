<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use Illuminate\Support\Str;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            [
                'name' => 'Matematika',
                'slug' => 'matematika',
                'description' => 'Pelajari konsep matematika dari dasar hingga mahir',
                'icon' => '🔢',
                'color' => '#3b82f6',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Ilmu Pengetahuan Alam',
                'slug' => 'ilmu-pengetahuan-alam',
                'description' => 'Jelajahi dunia sains dan fenomena alam',
                'icon' => '🔬',
                'color' => '#10b981',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Biologi',
                'slug' => 'biologi',
                'description' => 'Pelajari kehidupan dan organisme hidup',
                'icon' => '🧬',
                'color' => '#22c55e',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Komputer',
                'slug' => 'komputer',
                'description' => 'Kuasai teknologi dan pemrograman komputer',
                'icon' => '💻',
                'color' => '#8b5cf6',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Geologi',
                'slug' => 'geologi',
                'description' => 'Pelajari struktur dan komposisi bumi',
                'icon' => '🌍',
                'color' => '#f59e0b',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Bahasa Inggris',
                'slug' => 'bahasa-inggris',
                'description' => 'Tingkatkan kemampuan bahasa Inggris Anda',
                'icon' => '🗣️',
                'color' => '#ef4444',
                'order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }

        echo "✅ 6 Mata pelajaran berhasil dibuat!\n";
    }
}