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
        // Akun Admin (Owner: Faya) 🎀
        User::create([
            'name'     => 'Falinda Desi Kamaliya',
            'email'    => 'faya@findit.com',
            'password' => Hash::make('123456'), // Ingat password ini ya!
            'role'     => 'admin',
        ]);
    }
}
