<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiInventoryServerControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_example()
    {
        $getToken = $this->post('api/internal/get-token');

        $token = json_decode($getToken->getContent(), true)['token'];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->json('get', 'api/internal/inventory-servers-by-org-label', [
                'label' => 'ab',
            ]);

        $response->assertStatus(200);
    }
}
