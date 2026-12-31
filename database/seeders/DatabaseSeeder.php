<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pengguna (password default factory: "password")
        $rama = User::factory()->create(['name' => 'Rama', 'email' => 'rama@example.com']);
        $sinta = User::factory()->create(['name' => 'Sinta', 'email' => 'sinta@example.com']);
        User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);

        // Media: data yang sama dengan simulasi OOP di Modul 3.
        $aot = Media::create([
            'title' => 'Attack on Titan', 'type' => 'anime', 'genre' => 'Action',
            'total_parts' => 25, 'status' => 'completed',
            'description' => 'Umat manusia bertahan hidup di balik tembok raksasa.',
        ]);
        Media::create([
            'title' => 'Haikyuu!!', 'type' => 'anime', 'genre' => 'Sports',
            'total_parts' => 25, 'status' => 'completed',
            'description' => 'Perjalanan tim voli SMA Karasuno.',
        ]);
        $onePiece = Media::create([
            'title' => 'One Piece', 'type' => 'manga', 'genre' => 'Adventure',
            'total_parts' => 1100, 'status' => 'ongoing',
            'description' => 'Petualangan Luffy mencari harta karun One Piece.',
        ]);
        Media::factory()->count(7)->create();

        // Koleksi awal pengguna (sama seperti simulasi Modul 3).
        $rama->media()->attach([$aot->id, $onePiece->id]);
        $sinta->media()->attach($aot->id);
    }
}
