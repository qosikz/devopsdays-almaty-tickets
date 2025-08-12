<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Subnet;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class SubnetControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function test_create()
    {
        $this->withViewErrors([])->get('subnets/create/2')->assertViewIs('admin.content.subnets.create');
    }

    public function test_store()
    {
        $data = [
            'organization_id' => 1,

            'address' => '1.1.1.1/24',
        ];

        $this->post(route('subnets.store', $data))->assertStatus(201);
    }

    public function test_show()
    {
        $organization = Organization::query()->find(1);

        $this->get(route('subnets.show', ['subnet' => $organization->id]))->assertStatus(200);
    }

//    public function test_edit()
//    {
//        dd($this->withViewErrors([])->get('subnets/' . 1 . '/edit')->status());
//        $organization = Organization::latest()->first();
//
//        $this->withViewErrors([])->get('subnets/' . 1 . '/edit')->assertViewIs('admin.content.subnets.edit');
//    }

    public function test_update()
    {
        $subnet = Subnet::latest()->first();

        $data = [
            'organization_id' => 1,

            'address' => '1.1.1.1/24',
        ];

        $this->put(route('subnets.update', ['subnet' => $subnet->id], $data))->assertStatus(302);
    }

    public function test_destroy()
    {
        $subnet = Subnet::latest()->first();

        $this->delete(route('subnets.destroy', ['subnet' => $subnet->id]))->assertStatus(302);
    }
}
