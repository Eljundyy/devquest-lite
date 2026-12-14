<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find the admin by email, or start a new (unsaved) user if not found.
        $admin = User::firstOrNew(['email' => 'admin@devquest.test']);
        
        $admin->name = 'Admin';
        $admin->password = 'admin12345'; // hashed automatically (see User casts)
        $admin->role = 'admin';          // set directly, because it's not fillable
        $admin->save();
    }
}
