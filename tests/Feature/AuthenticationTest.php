<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_visible_to_guests(): void
    {
        foreach (['/', '/about', '/riwayat', '/masuk', '/daftar'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_guest_is_redirected_to_login_and_returned_to_intended_page(): void
    {
        $this->get('/sesi/aturan')->assertRedirect(route('login'));

        $user = User::factory()->create();

        $this->post('/masuk', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('sesi.aturan'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_register_creates_account_and_logs_in(): void
    {
        $response = $this->post('/daftar', [
            'name' => 'Kristo',
            'nickname' => 'Kris',
            'email' => 'Kristo@Example.COM',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $user = User::where('email', 'kristo@example.com')->firstOrFail();
        $this->assertSame('Kristo', $user->name);
        $this->assertSame('Kris', $user->nickname);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertNotSame('rahasia123', $user->password);
    }

    public function test_register_rejects_duplicate_email_and_short_password(): void
    {
        User::factory()->create(['email' => 'sudah@ada.test']);

        $this->from('/daftar')->post('/daftar', [
            'name' => 'Pengguna Baru',
            'email' => 'sudah@ada.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/daftar')->assertSessionHasErrors('email');

        $this->from('/daftar')->post('/daftar', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@tebel.test',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertRedirect('/daftar')->assertSessionHasErrors('password');
    }

    public function test_login_with_correct_credentials(): void
    {
        $user = User::factory()->create();

        $this->post('/masuk', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_wrong_password_shows_generic_error(): void
    {
        $user = User::factory()->create();

        $this->from('/masuk')->post('/masuk', [
            'email' => $user->email,
            'password' => 'password-salah',
        ])->assertRedirect('/masuk')->assertSessionHasErrors('email');

        $this->assertGuest();

        // Pesan generik — tidak boleh bocorka apakah email terdaftar.
        $this->assertSame('Email atau password salah.', session('errors')->first('email'));
    }

    public function test_login_is_throttled_after_five_attempts(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->post('/masuk', [
                'email' => $user->email,
                'password' => 'salah-semua',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/masuk', [
            'email' => $user->email,
            'password' => 'salah-semua',
        ])->assertStatus(429);
    }

    public function test_logout_invalidates_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/keluar')
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_authenticated_user_cannot_open_login_and_register(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/masuk')->assertRedirect(route('home'));
        $this->actingAs($user)->get('/daftar')->assertRedirect(route('home'));
    }

    public function test_authenticated_user_sees_home_with_user_header(): void
    {
        // Memastikan cabang header user (avatar + dropdown) dirender tanpa error.
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertOk()
            ->assertSee('Keluar', false);
    }
}
