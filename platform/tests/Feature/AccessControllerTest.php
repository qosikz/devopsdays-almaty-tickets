<?php

namespace Tests\Feature;

use App\Models\AccessConfig;
use App\Models\Form;
use App\Models\Role;
use App\Models\Status;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class AccessControllerTest extends TestCase
{
    use WithoutMiddleware;

    private ?Role $tmpRole = null;
    private ?Form $tmpForm = null;

    public function test_index()
    {
        $this->get('accesses')->assertViewIs('admin.content.accesses.index');
    }

    public function test_create()
    {
        $this->withViewErrors([])->get('accesses/create')->assertViewIs('admin.content.accesses.create');
    }

    public function test_store_success()
    {
        $accessConfigs = AccessConfig::all();

        $role = Role::query()->whereNotIn('id', $accessConfigs->pluck('role_id'))->first();
        $form = Form::query()->whereNotIn('id', $accessConfigs->pluck('form_id'))->first();

        if (!$role) {
            $role = Role::create(
                [
                    'name' => 'for_test',
                    'description' => 'Testing',
                    'status_id' => Status::where('name', 'ACTIVE')
                        ->first()->id,
                ]
            );
            $this->tmpRole = $role;
        }

        if (!$form) {
            $form = Form::create(
                [
                    'name'        => 'TESTING',
                    'description' => 'Для тестирования временная',
                ],
            );
            $this->tmpForm = $form;
        }

        $data = [
            'role' => $role->description,
            'form' => $form->description,
        ];

        $this->post('accesses', $data)->assertRedirect('accesses');
    }

    public function test_store_error()
    {
        $accessConfig = AccessConfig::with(['forms', 'roles'])->latest()->first();

        $data = [
            'role' => $accessConfig->roles->description,
            'form' => $accessConfig->forms->description,
        ];

        $this->post('accesses', $data)->assertRedirect();
    }

    public function test_destroy()
    {
        $testModel = AccessConfig::latest()->first();
        $this->delete('accesses/' . $testModel->id)->assertRedirect('accesses');

        if ($this->tmpRole) {
            $this->tmpRole->delete();
        }

        if ($this->tmpForm) {
            $this->tmpForm->delete();
        }
    }
}
