<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\AI\TicketClassifierService;
use Mockery;

class TicketApiTest extends TestCase
{
     use RefreshDatabase;
    /**
     * A basic feature test example.
     */
     public function test_create_ticket_successfully(): void
    {
      
        $mock = Mockery::mock(TicketClassifierService::class);
        $mock->shouldReceive('classify')
             ->once()
             ->andReturn([
                 'summary'  => 'User cannot login or reset password.',
                 'category' => 'Technical',
             ]);
        $this->app->instance(TicketClassifierService::class, $mock);

        $response = $this->postJson('/api/tickets', [
            'name'    => 'Reham Saeed',
            'email'   => 'reham@gmail.com',
            'message' => 'I cannot login to my account and reset my password fails.',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'data' => [
                         'id', 'name', 'email', 'message',
                         'ai_summary', 'ai_category', 'status',
                         'created_at', 'updated_at',
                     ],
                 ])
                 ->assertJsonFragment([
                     'name'        => 'Reham Saeed',
                     'ai_category' => 'Technical',
                     'status'      => 'open',
                 ]);

        $this->assertDatabaseHas('tickets', [
            'email'       => 'reham@gmail.com',
            'ai_category' => 'Technical',
        ]);
    }

    /** @test */
    public function test_validates_required_fields(): void
    {
        $response = $this->postJson('/api/tickets', []);

        $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'email', 'message']);
    }

    /** @test */
    public function test_saves_ticket_when_ai_fails(): void
    {
        $mock = Mockery::mock(TicketClassifierService::class);
        $mock->shouldReceive('classify')
             ->once()
             ->andReturn(null); 
        $this->app->instance(TicketClassifierService::class, $mock);

        $response = $this->postJson('/api/tickets', [
            'name'=> 'Test User',
            'email'=> 'test@gmail.com',
            'message' => 'My payment was charged please help.',
        ]);

        $response->assertStatus(201);

        
        $this->assertDatabaseHas('tickets', [
            'email'       => 'test@gmail.com',
            'ai_summary'  => null,
            'ai_category' => null,
            'status'      => 'open',
        ]);
    }
}
