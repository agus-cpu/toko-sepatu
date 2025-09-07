<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
	{
	    \App\Models\User::updateOrCreate(
	        ['email' => 'admin@brave.com'],
	        [
	            'name' => 'Admin Brave',
	            'password' => bcrypt('admin123'),
	            'role' => 'admin',
	        ]
	    );
	}

}

