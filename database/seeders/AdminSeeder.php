<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = new Admin();
        $admin->name = "PhotoStudio";
        $admin->username = "Admin";
        $admin->password = Hash::make("123456");
        $admin->email = "panwargame14@gmail.com";
        $admin->save();
    }
}
