<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'], // شرط لو الأدمن ده موجود خلاص
            [
                'name' => 'Default Admin',
                'password' => Hash::make('password123'), // غير الباسورد بعدين
                'role' => 'admin',
            ]
        );
    }
}
