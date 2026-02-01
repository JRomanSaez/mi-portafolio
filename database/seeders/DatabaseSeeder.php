<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Juan',
            'lastname' => 'Román',
            'username' => 'juanroman',
            'email' => 'test@test',
            'password' => Hash::make('Testpass9?')
        ]);
        //$this->call([]);
    }
}
