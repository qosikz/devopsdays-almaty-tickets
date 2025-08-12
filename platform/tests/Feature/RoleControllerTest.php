<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class RoleControllerTest extends TestCase
{
    use WithoutMiddleware;

    const ROLE_ID = 1;

    public function test_index()
    {
        $this->get('roles')->assertViewIs('admin.content.roles.index');
    }

    public function test_create()
    {
        $this->withViewErrors([])->get('roles/create')->assertViewIs('admin.content.roles.create');
    }

    public function test_store()
    {
        $data = [
            'role_name' => '999',
            'role_description' => 'Тестовая',
        ];

        $this->post('roles', $data)->assertRedirect('roles');
    }

    public function test_edit()
    {
        $this->withViewErrors([])->get('roles/' . self::ROLE_ID . '/edit')->assertViewIs('admin.content.roles.edit');
    }

    public function test_update()
    {
        $data = [
            'role_name' => '000',
            'role_description' => 'Администратор',
            'role_status' => 'ACTIVE',
        ];

        $this->put('roles/' . self::ROLE_ID, $data)->assertRedirect('roles');
    }
}
