<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeamMember;

class TeamMemberSeeder extends Seeder
{
    public function run()
    {
        $members = [
            [
                'nim' => '11230559',
                'name' => 'M Ikhsan Makruf',
                'role' => 'Product Owner',
                'bio' => 'Kata Kata hari ini',
                'skills' => ['Laravel', 'Excel', 'Word'],
                'github' => 'https://github.com/ikhsanmakruf',
                'instagram' => 'https://instagram.com/ikhsanmakruf',
                'email' => 'makruf@gmail.com',
            ],
            [
                'nim' => '11230561',
                'name' => 'Rizki Nur Rahmat',
                'role' => 'Scrum Master',
                'bio' => 'Info Mie Ayam ',
                'skills' => ['Tailwind', 'Word', 'UI/UX'],
                'github' => 'https://github.com/rizkionly',
                'instagram' => 'https://instagram.com/mencarizki',
                'email' => 'rizki@gmail.com',
            ],
            [
                'nim' => '11230560',
                'name' => 'Risqi Afri Maulana',
                'role' => 'Software Developer',
                'bio' => 'Modal Bismillah & mbok Menowo',
                'skills' => ['Laravel', 'PHP', 'MySQL'],
                'github' => 'https://github.com/risqiafm',
                'instagram' => 'https://instagram.com/risqi.afm',
                'email' => 'risqi@gmail.com',
            ],
            [
                'nim' => '11230564',
                'name' => 'Novensius Wau Nagu',
                'role' => 'Support',
                'bio' => 'Nyeni Boosku',
                'skills' => ['Nothing', 'Nothing', 'Nothing'],
                'github' => 'https://github.com/novensiuswau',
                'instagram' => 'https://instagram.com/novensiuswau',
                'email' => 'novensius@gmail.com',
            ],
        ];

        foreach ($members as $memberData) {
            $member = TeamMember::where('nim', $memberData['nim'])->first();
            
            if ($member) {
                // Update data TANPA ubah photo
                $member->name = $memberData['name'];
                $member->role = $memberData['role'];
                $member->bio = $memberData['bio'];
                $member->skills = $memberData['skills'];
                $member->github = $memberData['github'];
                $member->instagram = $memberData['instagram'];
                $member->email = $memberData['email'];
                $member->save();
            } else {
                // Bikin baru kalau belum ada
                TeamMember::create(array_merge($memberData, ['photo' => null]));
            }
        }
    }
}