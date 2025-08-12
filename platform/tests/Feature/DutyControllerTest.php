<?php
namespace Tests\Feature;

use Carbon\Carbon;
use Tests\TestCase;

class DutyControllerTest extends TestCase
{
    /**
     * @return void
     */
    public function test_index()
    {
        $this->post('login', [
            'email' => 'admin@gmail.com',
            'password' => '12345',
        ]);

        $this->get(route('duties.index'))->assertViewIs('admin.content.duties.index');
    }

    /**
     * @return void
     */
    public function test_show()
    {
        $this->post('login', [
            'email' => 'admin@gmail.com',
            'password' => '12345',
        ]);

        $this->get(route('duties.team.calendar', ['team' => 1]))->assertViewIs('admin.content.duties.show');
    }

    /**
     * @return void
     */
    public function test_create_duty()
    {
        $this->post('login', [
            'email' => 'admin@gmail.com',
            'password' => '12345',
        ]);

        $data = [
            'user_id' => 1,
            'team_id' => 1,
            'type' => 'add',
            'start' => Carbon::today()->format('Y-m-d'),
            'end' => Carbon::today()->format('Y-m-d'),
        ];

        $this->post(route('duties.send.data', $data))->assertStatus(200);
    }

    public function test_get_duties()
    {
        $this->post('login', [
            'email' => 'admin@gmail.com',
            'password' => '12345',
        ]);

        $data = [
            'team_id' => 1,
            'start' => Carbon::today()->format('Y-m-d'),
            'end' => Carbon::today()->format('Y-m-d'),
        ];

        $this->get(route('duties.get', $data))->assertStatus(200);
    }

    /**
     * @return void
     */
    public function test_update_duty()
    {
        $this->post('login', [
            'email' => 'admin@gmail.com',
            'password' => '12345',
        ]);

        $data = [
            'id' => 1,
            'user_id' => 2,
            'team_id' => 1,
            'type' => 'update',
            'start' => Carbon::tomorrow()->format('Y-m-d'),
            'end' => Carbon::tomorrow()->format('Y-m-d'),
        ];

        $this->post(route('duties.send.data', $data))->assertStatus(200);
    }

    /**
     * @return void
     */
    public function test_update_delete()
    {
        $this->post('login', [
            'email' => 'admin@gmail.com',
            'password' => '12345',
        ]);

        $data = [
            'id' => 1,
            'type' => 'delete',
        ];

        $this->post(route('duties.send.data', $data))->assertStatus(200);
    }
}
