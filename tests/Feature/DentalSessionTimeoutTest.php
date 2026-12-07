<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class DentalSessionTimeoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_renews_the_session_and_24_idle_hours_expire_it(): void
    {
        $this->travelTo(now());
        config(['session.lifetime' => 1440]);
        Route::middleware(['web', 'auth'])->get('/session-check', fn () => response()->noContent());
        $this->actingAs(User::factory()->create());
        $this->withSession(['last_interactive_request' => now()->subHours(23)->getTimestamp()]);

        $this->get('/session-check')->assertNoContent()
            ->assertSessionHas('last_interactive_request', now()->getTimestamp());

        $this->travel(24)->hours();
        $this->get('/session-check')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_whatsapp_poll_does_not_renew_interactive_activity(): void
    {
        config(['session.lifetime' => 1440]);
        Route::middleware('web')->post('/session-poll/{name}', fn () => response()->noContent());
        $lastActivity = now()->subHour()->getTimestamp();
        $this->actingAs(User::factory()->create())
            ->withSession(['last_interactive_request' => $lastActivity])
            ->postJson('/session-poll/admins.whatsapp-connect', [
                'updates' => [['type' => 'callMethod', 'payload' => ['method' => '$refresh']]],
            ])->assertNoContent()->assertSessionHas('last_interactive_request', $lastActivity);
    }
}
