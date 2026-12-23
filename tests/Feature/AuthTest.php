<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_loads_without_captcha_and_with_geist_fonts(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Selamat Datang');
        $response->assertSee('Bidang Diklit');
        $response->assertSee(route('public.pelatihan.form'), false);
        $response->assertSee(route('public.magang_mandiri.form'), false);
        $response->assertSee(route('public.magang_mitra.form'), false);
        $response->assertSee(route('public.penelitian.form'), false);
        $response->assertSee('Username');
        $response->assertSee('Kata Sandi');
        $response->assertSee('Masuk ke Dashboard');
        $response->assertSee('Geist+Mono', false);
        $response->assertDontSee('Captcha');
    }

    public function test_user_can_login_with_username_and_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Achmad Fawaid',
            'username' => 'admin',
            'role' => 'PDE',
            'password' => 'rahasia123',
        ]);

        $response = $this->post(route('login.attempt'), [
            'username' => 'admin',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'password' => 'rahasia123',
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'username' => 'admin',
            'password' => 'salah',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create([
            'username' => 'admin',
        ]);

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
