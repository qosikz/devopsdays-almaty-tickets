<?php

namespace Tests\Feature;

use App\Models\Subnet;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class IPAdressControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function test_index()
    {
        $this->withViewErrors([])->get('ip-addresses')->assertViewIs('admin.content.ip-addresses.index');
    }

//    public function test_show()
//    {
//        $ipadressid = 1;
//
//        $this->withViewErrors([])->get('subnets/' . $ipadressid)->assertViewIs('admin.content.ip-addresses.show');
//    }
}
