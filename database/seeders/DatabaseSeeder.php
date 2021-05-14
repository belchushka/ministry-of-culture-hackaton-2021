<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::create([
           "login"=>"admin",
           "name"=>"admin",
           "surname"=>"admin",
           "middlename"=>"admin",
           "type"=>2,
            "email"=>"admin@admin.com",
            "password"=>Hash::make(123456789)
        ]);
    }
}
