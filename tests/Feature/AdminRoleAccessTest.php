<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Notifications\PasswordChangedNotification;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_access_user_settings_or_site_settings(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertForbidden();
    }

    public function test_superadmin_can_access_user_settings_and_site_settings(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        Setting::create();

        $this->actingAs($superadmin)
            ->get(route('admin.users'))
            ->assertOk();

        $this->actingAs($superadmin)
            ->get(route('admin.settings.index'))
            ->assertOk();
    }

    public function test_superadmin_sees_all_users_and_their_roles(): void
    {
        $superadmin = User::factory()->superadmin()->create([
            'name' => 'Superadmin Desa',
        ]);
        User::factory()->create([
            'name' => 'Admin Desa',
            'role' => User::ROLE_ADMIN,
        ]);
        Setting::create();

        $this->actingAs($superadmin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('Superadmin Desa')
            ->assertSee('Superadmin')
            ->assertSee('Admin Desa')
            ->assertSee('Admin');
    }

    public function test_admin_can_access_their_profile_page(): void
    {
        $admin = User::factory()->create();
        Setting::create();

        $this->actingAs($admin)
            ->get(route('admin.account.profile'))
            ->assertOk()
            ->assertSee('Profil Akun');
    }

    public function test_profile_changes_send_email_notifications(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'old-admin@example.com',
        ]);

        $this->actingAs($user)
            ->put(route('admin.account.profile.update'), [
                'name' => 'Admin Baru',
                'email' => 'new-admin@example.com',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertRedirect(route('admin.account.profile'));

        Notification::assertSentTo($user, VerifyEmail::class);
        Notification::assertSentTo($user, PasswordChangedNotification::class);
    }

    public function test_superadmin_can_add_and_toggle_an_admin_user(): void
    {
        Notification::fake();

        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)
            ->post(route('admin.users.store'), [
                'name' => 'Admin Baru',
                'email' => 'admin-baru@example.com',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
                'role' => User::ROLE_ADMIN,
            ])
            ->assertRedirect(route('admin.users'));

        $admin = User::where('email', 'admin-baru@example.com')->firstOrFail();

        Notification::assertSentTo($admin, VerifyEmail::class);

        $this->actingAs($superadmin)
            ->patch(route('admin.users.status', $admin))
            ->assertRedirect(route('admin.users'));

        $this->assertFalse($admin->refresh()->isActive());
    }

    public function test_superadmin_cannot_be_deactivated(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $target = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)
            ->patch(route('admin.users.status', $target))
            ->assertForbidden();

        $this->assertTrue($target->refresh()->isActive());
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        $user = User::factory()->create([
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
