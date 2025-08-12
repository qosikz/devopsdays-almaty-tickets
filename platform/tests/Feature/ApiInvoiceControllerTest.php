<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiInvoiceControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_getInvoices()
    {
        $this->json('post', 'api/register/user', [
            'firstname' => 'jaloladdin',
            'lastname' => 'ruzmetov',
            'position' => 'Engineer',
            'email' => 'jaloladdin@gmail.com',
            'login' => 'jalol',
            'password' => 'jalol123'
        ]);


        $getToken = $this->json('post', 'api/login', [
            'login' => 'jalol',
            'password' => 'jalol123'
        ]);

        $token = json_decode($getToken->getContent(), true)['token'];
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->json('get', 'api/invoices');

        $response->assertStatus(200);
    }
}
