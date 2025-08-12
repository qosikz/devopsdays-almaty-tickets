<?php

namespace Tests\Feature;

use App\Models\OrganizationZabbixLabel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class OrganizationZabbixLabelControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function test_index()
    {
        $this->get('organization-zabbix-labels')
            ->assertViewIs('admin.content.organization_zabbix_labels.index');
    }

    public function test_create()
    {
        $this->withViewErrors([])->get('organization-zabbix-labels/create')->assertViewIs('admin.content.organization_zabbix_labels.create');

    }

    public function test_store()
    {
        $data = [
          'label' => 'It is test for store'
        ];
        $this->post('organization-zabbix-labels',$data)->assertRedirect('organization-zabbix-labels');
    }

    public function test_show()
    {
        $label = OrganizationZabbixLabel::query()->latest()->first();
        $this->withViewErrors([])->get('organization-zabbix-labels/' . $label->id)->assertViewIs('admin.content.organization_zabbix_labels.show');
    }

    public function test_edit()
    {
        $label = OrganizationZabbixLabel::query()->latest()->first();
        $this->withViewErrors([])->get('organization-zabbix-labels/'.$label->id.'/edit')->assertViewIs('admin.content.organization_zabbix_labels.edit');
    }

    public function test_update()
    {
        $label = OrganizationZabbixLabel::query()->latest()->first();
        $data =
            [
                'label' => 'update for test labels'
            ];
        $this->put('organization-zabbix-labels/' . $label->id, $data)->assertRedirect('organization-zabbix-labels');

    }

    public function test_destroy()
    {

        $label = OrganizationZabbixLabel::query()->latest()->first();

        $this->delete(route('organization-zabbix-labels.destroy',$label->id))->assertStatus(302);

    }
}
