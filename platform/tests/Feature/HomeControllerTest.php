<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function test_index()
    {
        $this->get('admin')->assertViewIs('admin.content.main');
    }
}
