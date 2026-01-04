<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class HelthTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_app_is_running(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
