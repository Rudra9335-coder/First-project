<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      Student::create([
        'role_id'=>1,
        'name'=>'Admin',
        'email'=>'admin@gmail.com',
        'password'=>bcrypt('admin@123'),

      ]);
    }
}
