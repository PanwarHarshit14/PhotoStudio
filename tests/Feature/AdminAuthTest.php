<?php

namespace Tests\Feature;

use App\Mail\AdminOtpMail;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(array $overrides = []): Admin
    {
        return Admin::create(array_merge([
            'name' => 'PhotoStudio',
            'username' => 'Admin',
            'email' => 'panwargame14@gmail.com',
            'password' => Hash::make('123456'),
        ], $overrides));
    }

    public function test_guest_is_redirected_from_protected_admin_routes(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.profile'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_auth_pages_render_for_guests(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Sign In')
            ->assertDontSee('Curate Light')
            ->assertDontSee('North Daylight Loft');

        $this->get(route('admin.forgot-password'))
            ->assertOk()
            ->assertSee('Send Verification Code')
            ->assertDontSee('Curate Light');
    }

    public function test_admin_cannot_login_with_invalid_credentials(): void
    {
        $this->createAdmin();

        $this->post(route('admin.login.post'), [
            'username' => 'Admin',
            'password' => 'wrongpass',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('username');

        $this->assertGuest('admin');
    }

    public function test_admin_can_login_access_dashboard_and_logout(): void
    {
        $admin = $this->createAdmin();

        $this->post(route('admin.login.post'), [
            'username' => 'Admin',
            'password' => '123456',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');

        $dashboard = $this->get(route('admin.dashboard'));
        $dashboard->assertOk()
            ->assertSee('Studio Dashboard')
            ->assertSee('PhotoStudio')
            ->assertSee('Recent Enquiries')
            ->assertSee('id="admin-profile-dropdown-menu"', false)
            ->assertSee(route('admin.profile'), false)
            ->assertSee(route('admin.contact.index'), false)
            ->assertSee(route('admin.logout'), false)
            ->assertDontSee('Contact &amp; Settings', false)
            ->assertDontSee('Profile &amp; Security', false)
            ->assertDontSee('Public Site')
            ->assertDontSee('Live Website')
            ->assertDontSee('Sign Out')
            ->assertDontSee('Shoot Enquiries')
            ->assertDontSee('Studio Email')
            ->assertDontSee('Admin Accounts')
            ->assertDontSee('Mail Driver')
            ->assertDontSee('Active Modules');
        $this->assertStringContainsString('no-store', (string) $dashboard->headers->get('Cache-Control'));

        $this->get(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
    }

    public function test_admin_can_update_profile_and_email_change_requires_relogin(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin, 'admin');

        $this->get(route('admin.profile'))
            ->assertOk()
            ->assertSee('Administrator Profile');

        $this->post(route('admin.profile.post'), [
            'name' => 'Studio Lead',
            'username' => 'AdminLead',
            'email' => 'panwargame14@gmail.com',
        ])->assertRedirect(route('admin.profile'));

        $this->assertDatabaseHas('admins', [
            'id' => $admin->id,
            'name' => 'Studio Lead',
            'username' => 'AdminLead',
        ]);
        $this->assertAuthenticatedAs($admin->fresh(), 'admin');

        $this->post(route('admin.profile.post'), [
            'name' => 'Studio Lead',
            'username' => 'AdminLead',
            'email' => 'updated@lumenatelier.studio',
        ])->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
        $this->assertDatabaseHas('admins', [
            'id' => $admin->id,
            'email' => 'updated@lumenatelier.studio',
        ]);
    }

    public function test_admin_can_update_password_from_profile(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin, 'admin');

        $this->post(route('admin.profile.post'), [
            'current_password' => '123456',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect(route('admin.profile'));

        $this->assertTrue(Hash::check('newpass123', $admin->fresh()->password));
    }

    public function test_admin_forgot_password_otp_and_reset_flow(): void
    {
        Mail::fake();
        $admin = $this->createAdmin();

        $this->post(route('admin.forgot-password.post'), [
            'email' => $admin->email,
        ])->assertRedirect(route('admin.otp-verification'));

        Mail::assertSent(AdminOtpMail::class, function (AdminOtpMail $mail) use ($admin) {
            return $mail->hasTo($admin->email) && $mail->adminName === $admin->name;
        });

        $otp = Cache::get('reset_otp_' . $admin->email);
        $this->assertNotNull($otp);

        $this->get(route('admin.otp-verification'))
            ->assertOk()
            ->assertSee($admin->email);

        $this->post(route('admin.otp-verification.post'), [
            'otp' => (string) $otp,
        ])->assertRedirect(route('admin.reset-password'));

        $this->get(route('admin.reset-password'))
            ->assertOk()
            ->assertSee('Set a');

        $this->post(route('admin.reset-password.post'), [
            'password' => 'resetpass123',
            'password_confirmation' => 'resetpass123',
        ])->assertRedirect(route('admin.login'));

        $this->assertTrue(Hash::check('resetpass123', $admin->fresh()->password));
        $this->assertNull(Cache::get('reset_otp_' . $admin->email));
    }
}
