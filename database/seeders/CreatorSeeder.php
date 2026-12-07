<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        $creator = User::updateOrCreate(
            ['email' => 'creator@flipplay.test'],
            [
                'name' => 'FlipPlay Creator',
                'password' => Hash::make('creator123'),
            ]
        );

        $creator->role = 'creator';
        $creator->save();
    }
}
