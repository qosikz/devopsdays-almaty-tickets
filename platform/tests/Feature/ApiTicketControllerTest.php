<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiTicketControllerTest extends TestCase
{
    /**
     * @return void
     */
    public function test_create_comment_from_bot()
    {
        $getToken = $this->post('api/internal/get-token');

        $token = json_decode($getToken->getContent(), true)['token'];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->json('post', 'api/tickets/SD-5638/comment', [
                'comment' => 'test comment from feature test(bot)',
            ]);

        $response->assertStatus(200);
    }

    /**
     * @return void
     */
    public function test_create_comment_from_user()
    {
        $user = $this->json('post', 'api/register/user', [
            'firstname' => 'shahzod',
	        'lastname' => 'khusinov',
	        'position' => 'Software Engineer',
	        'email' => 'shahzod.khusinov@gmail.com',
	        'login' => 'shahzod',
            'password' => '12345',
            'organization_id' => 1
        ]);

        $user = json_decode($user->getContent(), true)['user'];

        $getToken = $this->json('post', 'api/login', [
            'login' => $user['login'],
            'password' => '12345'
        ]);

        $token = json_decode($getToken->getContent(), true)['token'];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->json('post', 'api/tickets/SD-5638/comment', [
                'comment' => 'test comment from feature test(user)',
            ]);

        $response->assertStatus(200);
    }

    /**
     * @return void
     */
    public function test_index()
    {
        $getToken = $this->json('post', 'api/login', [
            'login' => 'shahzod',
            'password' => '12345'
        ]);

        $token = json_decode($getToken->getContent(), true)['token'];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->json('get', 'api/tickets');

        $response->assertStatus(200);
    }

    /**
     * @return void
     */
    public function test_show()
    {
        $getToken = $this->json('post', 'api/login', [
            'login' => 'shahzod',
            'password' => '12345'
        ]);

        $token = json_decode($getToken->getContent(), true)['token'];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->json('get', 'api/tickets/SD-5638');

        $response->assertStatus(200);
    }
}
