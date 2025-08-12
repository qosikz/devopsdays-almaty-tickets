<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users_roles')->insert(
            [
                [
                    'user_id' => User::where('login', 'ADMIN')->first()->id,
                    'role_id' => Role::where('name', '000')->first()->id,
                ]
            ]
        )
        ;
    }
}
