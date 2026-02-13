<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Ticket;
use App\Services\AI\TicketClassifierService;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ClassifyTicketJob implements ShouldQueue
{
     use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;     
    public int $backoff = 30; 

    /**
     * Create a new job instance.
     */
     public function __construct(
        public Ticket $ticket
    ) {}

    /**
     * Execute the job.
     */
    public function handle(TicketClassifierService $classifier): void
    {
        $result = $classifier->classify($this->ticket->message);

        if ($result) {
            $this->ticket->update([
                'ai_summary'  => $result['summary'],
                'ai_category' => $result['category'],
            ]);
        }
    }
}

