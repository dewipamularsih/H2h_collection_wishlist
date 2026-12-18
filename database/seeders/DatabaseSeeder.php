<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Member;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            'Jiwoo' => '#f472b6',
            'Carmen' => '#a78bfa',
            'Yuha' => '#60a5fa',
            'Stella' => '#34d399',
            'Juun' => '#fbbf24',
            'A-na' => '#fb7185',
            'Ian' => '#2dd4bf',
            'Ye-on' => '#c084fc',
        ];

        foreach ($members as $name => $color) {
            Member::firstOrCreate(['name' => $name], ['color' => $color]);
        }

        // Cek ulang judul dan tanggal di sumber resmi sebelum dipakai serius, lalu ubah lewat menu Album.
        $albums = [
            ['The Chase', 'Single', '2025-02-24'],
            ['STYLE', 'Single', '2025-06-18'],
            ['FOCUS', 'Mini Album', '2025-10-20'],
            ['Lemon Tang', 'Mini Album', '2026-06-22'],
        ];

        foreach ($albums as [$title, $type, $date]) {
            Album::firstOrCreate(['title' => $title], ['type' => $type, 'release_date' => $date]);
        }
    }
}
