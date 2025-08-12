<?php

namespace Tests\Feature;

use App\Models\ServerLocation;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\Request;
use Tests\TestCase;

class ServerLocationControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function test_create()
    {
        $this->withViewErrors([])->get('server-locations/create')->assertViewIs('admin.content.server_locations.create');
    }

    public function test_store()
    {
        $data = [
            'name' => 'test_store',
        ];

        $this->post('server-locations', $data)->assertStatus(201);
    }

    public function test_edit()
    {
        $this->withViewErrors([])->get(('server-locations/1/edit'))->assertViewIs('admin.content.server_locations.edit');
    }
}
