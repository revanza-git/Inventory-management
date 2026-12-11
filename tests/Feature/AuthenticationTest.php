<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_login_page_is_rendered(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('name="_token"', false);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (['/home', '/listUsers', '/report', '/flowInPendingHead', '/flowInPendingApprovalDate'] as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }

    public function test_login_requires_credentials(): void
    {
        $this->from('/login')
            ->post('/login', [])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email', 'password']);
    }
}
