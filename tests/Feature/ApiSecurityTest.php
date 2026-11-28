<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function signedPayload(string $serverKey, array $overrides = []): array
    {
        $payload = array_merge([
            'order_id' => '1',
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'transaction_status' => 'settlement',
        ], $overrides);
        $payload['signature_key'] = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$serverKey);

        return $payload;
    }

    public function test_midtrans_callback_is_rejected_when_server_key_is_not_configured(): void
    {
        config(['services.midtrans.serverKey' => null]);

        // An attacker can compute this signature because the key part is empty.
        $this->postJson('/api/midtrans/callback', $this->signedPayload(''))
            ->assertForbidden();
    }

    public function test_midtrans_callback_rejects_a_bad_signature(): void
    {
        config(['services.midtrans.serverKey' => 'SB-test-key']);

        $this->postJson('/api/midtrans/callback', $this->signedPayload('wrong-key'))
            ->assertForbidden();
    }

    public function test_register_cannot_grant_admin_role(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Mallory',
            'title' => 'x',
            'email' => 'mallory@example.test',
            'password' => 'Str0ng-Passw0rd!',
            'roles' => 'ADMIN',
        ])->assertOk();

        $this->assertSame('USER', User::where('email', 'mallory@example.test')->value('roles'));
    }

    public function test_profile_update_cannot_grant_admin_role(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('t')->plainTextToken;

        $this->withToken($token)->postJson('/api/user', ['name' => 'New', 'roles' => 'ADMIN'])->assertOk();

        $this->assertSame('USER', $user->fresh()->roles);
    }

    public function test_api_tokens_issued_at_login_expire(): void
    {
        $user = User::factory()->create();
        $token = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()
            ->json('data.access_token');

        $this->withToken($token)->getJson('/api/user')->assertOk();

        $this->travel(8)->days();
        $this->app['auth']->forgetGuards();

        $this->withToken($token)->getJson('/api/user')->assertUnauthorized();
    }

    public function test_non_admin_cannot_reach_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard/product')
            ->assertForbidden();
    }
}
