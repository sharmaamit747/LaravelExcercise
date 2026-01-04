<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_can_be_submitted(): void
    {
        $response = $this
            ->withoutMiddleware() // 🚀 THIS IS REQUIRED
            ->post(route('contact.submit'), [
                'name' => 'Amit',
                'email' => 'amit@test.com',
                'message' => 'This is a test message'
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', [
            'email' => 'amit@test.com'
        ]);
    }
}
