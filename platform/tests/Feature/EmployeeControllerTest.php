<?php

namespace Tests\Feature;

use App\Models\Status;
use App\Models\User;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class EmployeeControllerTest extends TestCase
{
    private int $id = 1;

    use WithoutMiddleware;

    private function createTestUser(): void
    {
        $this->id = User::create(
            [
                'lastname' => 'test',
                'firstname' => 'test',
                'email' => 'test@gmail.com',
                'login' => 'test',
                'password' => 'test',
                'status_id' => Status::where('name', 'ACTIVE')->first()->id,
            ]
        )->getAttribute('id');
    }

    private function dropTestUser(): void
    {
        /** @var User $testUser */
        $testUser = User::where('id', $this->id)->first();

        if ($testUser && $this->id !== 1) {
            $testUser->delete();
        }
    }

    public function test_index()
    {
        $this->get('employees')->assertViewIs('admin.content.employees.index');
    }

    public function test_show()
    {
        $this->withViewErrors([])->get('employees/' . $this->id)->assertViewIs('admin.content.employees.show');
    }

    public function test_update()
    {
        $this->createTestUser();
        $data = [
            'lastname' => 'test_update',
            'firstname' => 'test_update',
            'middlename' => 'test_update',
            'iin' => '123456789012',
            'phone' => '87771112233',
            'email' => 'test@mail.ru',
            'login' => 'test',
            'address_fact' => [
                'country_code' => '00',
                'country_name' => 'test',
                'region' => 'test',
                'city' => 'test',
                'street' => 'test',
                'house' => 'test',
                'office' => 'test',
            ],
            'address_ur' => [
                'country_code' => '00',
                'country_name' => 'test',
                'region' => 'test',
                'city' => 'test',
                'street' => 'test',
                'house' => 'test',
                'office' => 'test',
            ],
        ];

        $this->put('employees/' . $this->id, $data)->assertRedirect('employees');
        $this->dropTestUser();
    }

    public function test_destroy()
    {
        $this->createTestUser();
        $this->delete('employees/' . $this->id)->assertRedirect();
        $this->dropTestUser();
    }

    public function test_edit()
    {
        $this->withViewErrors([])->get('employees/' . $this->id . '/edit')->assertViewIs('admin.content.employees.edit');
    }
}
