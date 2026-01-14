<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hr;

class HrSeeder extends Seeder
{
    public function run(): void
    {
        Hr::create([
            'name' => 'Main HR',
            'email' => 'admin@school.com',
            'password' => 'admin123', // will auto-hash from model
            'role' => 'admin',
        ]);

        Hr::create([
            'name' => 'Vice HR',
            'email' => 'accounting@school.com',
            'password' => 'admin123', // will auto-hash from model
            'role' => 'accounting',
        ]);
    }
}
