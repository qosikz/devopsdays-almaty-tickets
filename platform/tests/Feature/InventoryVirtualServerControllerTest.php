<?php

namespace Tests\Feature;

use App\Models\InventoryVirtualServer;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;
use Mockery;

class InventoryVirtualServerControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function test_store()
    {
        $data = [
            'host' => 'proxmox',
            'hostname' => '1.1.1.1',
            'organization_id' => 2,
        ];

        $this->post('inventory-virtual-servers', $data)->assertRedirect('inventory?organization_id=2');
    }

    public function test_show()
    {
        $server = InventoryVirtualServer::create(
            [
                'hostname'             => 'test',
                'organization_id'      =>  2,
            ]
        );
        //$server = InventoryVirtualServer::latest()->first();

        $this->withViewErrors([])->get('inventory-virtual-servers/' . $server->id)->assertViewIs('admin.content.inventory_virtual_servers.show');
    }

    public function test_edit()
    {
        $server = InventoryVirtualServer::create(
            [
                'hostname'             => 'test',
                'organization_id'      =>  2,
            ]
        );
        $this->withViewErrors([])->get('inventory-virtual-servers/' . $server->id . '/edit')->assertViewIs('admin.content.inventory_virtual_servers.edit');
    }

    public function test_update()
    {
        $server = InventoryVirtualServer::create(
            [
                'hostname'             => 'test',
                'organization_id'      =>  2,
            ]
        );
        $data = [
          'group' => '123',
        ];

        $this->put('inventory-virtual-servers/' . $server->id, $data)->assertRedirect('inventory?organization_id=2');
    }

    public function test_destroy()
    {
        $server = InventoryVirtualServer::create(
            [
                'hostname'             => 'test',
                'organization_id'      =>  2,
            ]
        );
        $this->delete('inventory-virtual-servers/' . $server->id)->assertRedirect('inventory?organization_id=2');
    }
}

