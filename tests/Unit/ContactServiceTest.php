<?php

namespace Tests\Unit;

use App\Models\Contact;
use App\Services\ContactService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_contact_successfully(): void
    {
        $service = app(ContactService::class);

        $contact = $service->submit([
            'name' => 'Amit',
            'email' => 'amit@test.com',
            'message' => 'Testing service layer'
        ]);

        $this->assertInstanceOf(Contact::class, $contact);
        $this->assertEquals('amit@test.com', $contact->email);

        $this->assertDatabaseHas('contacts', [
            'email' => 'amit@test.com'
        ]);
    }
}
