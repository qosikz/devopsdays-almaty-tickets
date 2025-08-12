<?php

namespace Tests\Feature;

use App\Models\Status;
use App\Models\User;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserProfileControllerTest extends TestCase
{
    use WithoutMiddleware;
    use WithFaker;

    public function test_index()
    {
        $user = new User([
            'lastname' => 'test',
            'firstname' => 'test',
            'email' => 'test@gmail.com',
            'login' => 'test',
            'password' => Hash::make('12345'),
            'position' => 'Senior',
            'status_id' => Status::where('name', 'ACTIVE')->first()->id,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        $this->be($user);

        $this->withViewErrors([])->get('profile')->assertStatus(200);
    }

    public function test_edit()
    {
        $user = new User([
            'lastname' => 'test',
            'firstname' => 'test',
            'email' => 'test@gmail.com',
            'login' => 'test',
            'password' => Hash::make('12345'),
            'position' => 'Senior',
            'status_id' => Status::where('name', 'ACTIVE')->first()->id,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        $this->be($user);

        $this->withViewErrors([])->get('edit/profile')->assertStatus(200);
    }
}
