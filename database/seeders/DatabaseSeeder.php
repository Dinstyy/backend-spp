<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
public function run(): void
{
    $user = User::create([
        'name' => 'Initial Admin',
        'email' => 'admin@spp.com',
        'password' => bcrypt('AdminsTB25!'),
        'role' => 'admin',
    ]);
    Admin::create(['user_id' => $user->id, 'status' => 'active']);
    }
}
