<?php

namespace Tests\Feature;

use App\Models\Organization;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class OrganizationControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function test_index()
    {
        $this->get('organizations')->assertViewIs('admin.content.organizations.index');
    }

    public function test_create()
    {
        $this->withViewErrors([])->get('organizations/create')->assertViewIs('admin.content.organizations.create');
    }

    public function test_store()
    {
        $data = [
            'organization_name' => 'test_store',
            'organization_bin' => '123456789012',
            'organization_account_number' => 'test_store',
            'organization_bank_name' => 'test_store',
            'organization_bank_bik' => 'test_store',
            'address_fact' => [
                'country_code' => '99',
                'country_name' => 'test',
                'region' => 'test',
                'city' => 'test',
                'street' => 'test',
                'house' => 'test',
                'office' => 'test',
            ],
            'address_ur' => [
                'country_code' => '99',
                'country_name' => 'test',
                'region' => 'test',
                'city' => 'test',
                'street' => 'test',
                'house' => 'test',
                'office' => 'test',
            ],
        ];

        $this->post('organizations', $data)->assertRedirect('organizations');
    }

    public function test_show()
    {
        $organization = Organization::latest()->first();
        $this->withViewErrors([])->get('organizations/' . $organization->id)->assertViewIs('admin.content.organizations.show');
    }

    public function test_edit()
    {
        $organization = Organization::latest()->first();
        $this->withViewErrors([])->get('organizations/' . $organization->id . '/edit')->assertViewIs('admin.content.organizations.edit');
    }

    public function test_update()
    {
        $organization = Organization::latest()->first();
        $data = [
            'organization_name' => 'test_update',
            'organization_bin' => '987654321098',
            'organization_account_number' => 'test_update',
            'organization_bank_name' => 'test_update',
            'organization_bank_bik' => 'test_update',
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

        $this->put('organizations/' . $organization->id, $data)->assertRedirect('organizations');
    }

    public function test_destroy()
    {
        $organization = Organization::latest()->first();
        $this->delete('organizations/' . $organization->id)->assertRedirect('organizations');
    }
}
