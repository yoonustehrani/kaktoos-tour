<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User();
        $user->email = 'yoonustehraniam@gmail.com';
        $user->name = 'Yoonus Tehrani';
        $user->password = bcrypt(env('USER_DEFAULT_PASSWORD', 'password'));
        $user->email_verified_at = now();
        $user->save();
    }
}
