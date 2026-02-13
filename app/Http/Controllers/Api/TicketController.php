<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Services\AI\TicketClassifierService;
use App\Jobs\ClassifyTicketJob;

class TicketController extends Controller
{
    public function __construct(
        private TicketClassifierService $classifier
    ) {}

    public function store(StoreTicketRequest $request)
    {
       
        $ticket = Ticket::create([
            'name'   => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'status' => 'open',
        ]);

       
ClassifyTicketJob::dispatchSync($ticket);


        return (new TicketResource($ticket->fresh()))
        ->response()
        ->setStatusCode(201);
    }
}
