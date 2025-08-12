<?php

namespace Tests\Feature;

use App\Models\InventoryServer;
use App\Helpers\Inventory\Vendors\Proxmox;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;
use Mockery;

class InventoryServerControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function test_client_index()
    {
        $this->get('inventory/client-index')->assertViewIs('admin.content.inventory_servers.client_index');
    }

    public function test_all_servers()
    {
        $this->get('inventory/all-servers')->assertViewIs('admin.content.inventory_servers.index_servers');
    }

    public function test_all_vms()
    {
        $this->get('inventory/all-vms')->assertViewIs('admin.content.inventory_servers.index_virtual_servers');
    }

    public function test_index()
    {
        $this->get('inventory?organization_id=2')->assertViewIs('admin.content.inventory_servers.index');
    }

    public function test_create()
    {
        $this->withViewErrors([])->get('inventory/create?organization_id=2')->assertViewIs('admin.content.inventory_servers.create');
    }

    public function test_show()
    {
        $server = InventoryServer::latest()->first();
        $this->withViewErrors([])->get('inventory/' . $server->id)->assertViewIs('admin.content.inventory_servers.show');
    }

    public function test_edit()
    {
        $server = InventoryServer::latest()->first();
        $this->withViewErrors([])->get('inventory/' . $server->id . '/edit')->assertStatus(200);
    }

    public function test_update()
    {
        $server = InventoryServer::latest()->first();
        $data = [
          'host' => '',
          'cpu'  => 4,
        ];

        $this->put('inventory/' . $server->id, $data)->assertRedirect('inventory?organization_id=1');
    }

    public function test_destroy()
    {
        $server = InventoryServer::latest()->first();
        $this->delete('inventory/' . $server->id)->assertRedirect('inventory?organization_id=1');
    }
}

