<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Media;
use Illuminate\Support\Facades\Hash;

class FlipPlaySeeder extends Seeder
{
    public function run(): void
    {
        // Membuat atau memperbarui data pengguna Sopi
        $user = User::updateOrCreate(
            ['email' => 'sopi@flipplay.test'],
            [
                'name' => 'Sopi',
                'password' => Hash::make('password123'),
            ]
        );

        // Data Anime dan Manga FlipPlay
        $naruto = Media::updateOrCreate(
            ['title' => 'Naruto'],
            [
                'type' => 'Anime',
                'genre' => 'Action',
                'episodes' => 220,
                'chapters' => null,
            ]
        );

        Media::updateOrCreate(
            ['title' => 'One Piece'],
            [
                'type' => 'Anime',
                'genre' => 'Adventure',
                'episodes' => 1000,
                'chapters' => null,
            ]
        );

        Media::updateOrCreate(
            ['title' => 'Haikyuu!!'],
            [
                'type' => 'Anime',
                'genre' => 'Sports',
                'episodes' => 85,
                'chapters' => null,
            ]
        );

        $blueLock = Media::updateOrCreate(
            ['title' => 'Blue Lock'],
            [
                'type' => 'Manga',
                'genre' => 'Sports',
                'episodes' => null,
                'chapters' => 300,
            ]
        );

        // Memastikan Naruto dan Blue Lock masuk
        // ke koleksi pengguna Sopi tanpa duplikasi
        $user->media()->syncWithoutDetaching([
            $naruto->id,
            $blueLock->id,
        ]);
    }
}
