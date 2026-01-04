<?php

namespace App\Services;

use App\Repositories\ContactRepository;
use App\Events\ContactSubmitted;
use Illuminate\Support\Facades\Log;
use Throwable;

class ContactService
{
    public function __construct(
        protected ContactRepository $contactRepository
    ) {}

    public function submit(array $data)
    {
        try {
            $contact = $this->contactRepository->store($data);
            Log::info('Contact submitted', [
                'contact_id' => $contact->id,
                'email' => $contact->email,
            ]);
            // Fire event
            event(new ContactSubmitted($contact));

            return $contact;
        } catch (Throwable $e) {
            Log::error('Contact submission failed', [
                'error' => $e->getMessage(),
                'payload' => $data,
            ]);
            throw $e; // important for test & rollback
        }
    }
}
