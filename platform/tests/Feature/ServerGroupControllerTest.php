<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class ServerGroupControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function test_create()
    {
        $this->withViewErrors([])->get('server-groups/create')->assertViewIs('admin.content.server_groups.create');
    }

    public function test_store()
    {
        $data = [
            'name' => 'test_store',
        ];

        $this->post('server-groups', $data)->assertStatus(201);
    }

    public function test_edit()
    {
        $this->withViewErrors([])->get(('server-groups/1/edit'))->assertViewIs('admin.content.server_groups.edit');
    }
}
