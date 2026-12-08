<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_fresh_install_supports_the_configured_database_drivers(): void
    {
        foreach (['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'] as $table) {
            $this->assertTrue(Schema::hasTable($table), $table);
        }

        $this->withoutVite()->get('/')->assertOk()->assertSee('/manifest.webmanifest')->assertSee('id="install-banner"', false);
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertViewIs('admin.auth.login');
    }

    public function test_regular_accounts_cannot_log_in_to_the_admin_panel(): void
    {
        $user = User::factory()->create()->refresh();
        $this->assertSame('customer', $user->role);
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_command_hashes_password_and_rejects_duplicate_email(): void
    {
        $email = 'admin@example.test';
        $password = 'example-only-password';
        foreach ([0, 1] as $exitCode) {
            $this->artisan('app:create-admin-user')
                ->expectsQuestion('Nama admin', 'Admin')
                ->expectsQuestion('Email', $email)
                ->expectsQuestion('Password (minimal 12 karakter)', $password)
                ->expectsQuestion('Ulangi password', $password)
                ->assertExitCode($exitCode);
        }

        $admin = User::sole();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check($password, $admin->password));
        $this->post(route('login.store'), compact('email', 'password'))->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->withoutVite()->get(route('admin.dashboard'))->assertOk()
            ->assertSee('/manifest.webmanifest')->assertSee('id="install-banner"', false);
    }
}
