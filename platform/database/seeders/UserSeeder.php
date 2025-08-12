<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //ADMIN
        DB::table('users')
            ->insert(
                [
                    [
                        'lastname' => 'ADMIN',
                        'firstname' => 'ADMIN',
                        'email' => 'admin@domain.com',
                        'login' => 'ADMIN',
                        'password' => Hash::make('12345'),
                        'is_engineer' => false,
                        'position' => 'Senior',
                        'status_id' => Status::where('name', 'ACTIVE')->first()->id,
                        'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                        'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                    ],

                    [
                        'lastname' => 'ENGINEER',
                        'firstname' => 'ENGINEER',
                        'email' => 'enginer@gmail.com',
                        'login' => 'engineer',
                        'password' => Hash::make('12345'),
                        'is_engineer' => true,
                        'position' => 'Engineer',
                        'status_id' => Status::where('name', 'ACTIVE')->first()->id,
                        'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                        'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                    ],

                    [
                        'lastname' => 'test01',
                        'firstname' => 'test01',
                        'email' => 'test01@gmail.com',
                        'login' => 'test01',
                        'password' => Hash::make('12345'),
                        'is_engineer' => true,
                        'position' => 'Engineer',
                        'status_id' => Status::where('name', 'ACTIVE')->first()->id,
                        'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                        'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                    ],
                ]
            );

        DB::table('user_technologies')
            ->insert([
                [
                    'user_id' => 1,
                    'name' => 'PHP',
                    'level' => 50,
                ],
                [
                    'user_id' => 1,
                    'name' => 'JS',
                    'level' => 40,
                ]
            ]);
    }
}
