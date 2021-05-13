<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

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
           "login"=>"test_actor",
           "name"=>"dima",
           "surname"=>"dudos",
           "middlename"=>"dudosovich",
           "type"=>1,
           "info"=>"odisjoidjfoisjdfoijdsoifjsodij",
            "email"=>"dudos_dudosovich@mail.com",
            "password"=>"09127809749184"
        ]);
    }
}
