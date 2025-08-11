<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminEmail = env('ADMIN_EMAIL');
        if (!User::where('email', $adminEmail)->exists()) {
            DB::table('users')->insert([
                'name' => env('ADMIN_USER'),
                'email' => $adminEmail,
                'password' => Hash::make(env('ADMIN_PASSWORD')),
            ]);
        }

        User::factory()->count(5)->create();
    }
}
