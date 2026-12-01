<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendContactNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public function __construct(public Contact $contact) {}

    public function handle(): void
    {
        throw new \Exception('Simulasi gagal');
    }

    public function failed(\Throwable $e): void
    {
        Log::error('Job gagal: '.$e->getMessage(), [
            'contact_id' => $this->contact->id,
        ]);
    }
}

