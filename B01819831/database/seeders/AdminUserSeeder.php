<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        User::create([
            'name' => 'Admin User',
            'email' => '2586312776@qq.com', 
            'password' => Hash::make('Aaron8858'), 
            'role' => 'admin', 
        ]);
        
        User::create([
            'name' => 'Regular User',
            'email' => 'b1819831@studentmail.uws.ac.uk',
            'password' => Hash::make('Aaron8858'),
            'role' => 'user',
        ]);
    }
}
