<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiOrganizationControllerTest extends TestCase
{
    /**
     * @return void
     */
    public function test_get_organization_teams_by_user()
    {
        User::query()->where('login', '=', 'engineer')
            ->update([
                'organization_id' => 2
            ]);

        $getToken = $this->json('post', 'api/login', [
            'login' => 'engineer',
            'password' => '12345'
        ]);

        $token = json_decode($getToken->getContent(), true)['token'];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->json('get', 'api/authors');

        $response->assertStatus(200);
    }

    /**
     * @return void
     */
    public function test_get_organization_UsersByUser()
    {
        $getToken = $this->json('post', 'api/login', [
            'login' => 'engineer',
            'password' => '12345'
        ]);

        $token = json_decode($getToken->getContent(), true)['token'];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->json('get', 'api/assignees');

        $response->assertStatus(200);
    }
}
