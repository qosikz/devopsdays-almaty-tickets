<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use App\Models\UsersRole;
use Database\Factories\UserFactory;
use Faker\Factory;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LogControllerTest extends TestCase
{
    use WithFaker;
    use WithoutMiddleware;

    public function test_index()
    {
        $this->withViewErrors([])->get('logs')->assertViewIs('admin.content.logs.index');
    }

    public function test_show()
    {
        $model = 'App\Models\User';

        $id = 1;

        $this->withViewErrors([])->get('logs/'.$model.'/'.$id)->assertViewIs('admin.content.logs.show');
    }
}
