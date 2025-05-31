<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'antonino',
            'email' => 'antoninobalinado@gmail.com',
            'password' => Hash::make('111'),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        // Create a personal access token for the user
        $token = $user->createToken('auth_token')->plainTextToken;

        $this->command->info('User created successfully!');
        $this->command->info('Token: ' . $token);
    }
}
