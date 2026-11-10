<?php

namespace Tests\Feature;

use App\Enums\AdminRole;
use App\Filament\Resources\Admins\Pages\EditAdmin;
use App\Filament\Resources\Admins\Pages\ListAdmins;
use App\Filament\Resources\Teachers\Pages\ListTeachers;
use App\Models\Admin;
use App\Models\Teacher;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class RolesAndTwoFactorTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(AdminRole $role = AdminRole::SuperAdmin, bool $withTwoFactor = true, array $attributes = []): Admin
    {
        $admin = Admin::query()->create(array_merge([
            'name' => 'Ada Admin',
            'email' => fake()->unique()->safeEmail(),
            'password' => 'ChangeMe!2026',
            'role' => $role,
            'is_active' => true,
        ], $attributes));

        if ($withTwoFactor) {
            $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());
        }

        return $admin;
    }

    private function actAsAdminInPanel(Admin $admin): void
    {
        $this->actingAs($admin, 'admin');
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    // --- Roles ------------------------------------------------------------

    public function test_new_admins_are_staff_by_default(): void
    {
        $admin = Admin::query()->create([
            'name' => 'Sam Staff',
            'email' => 'sam@school.test',
            'password' => 'ChangeMe!2026',
        ]);

        $this->assertSame(AdminRole::Staff, $admin->refresh()->role);
    }

    public function test_staff_can_use_the_panel_but_not_manage_admins(): void
    {
        $this->makeAdmin(); // a super admin must exist
        $staff = $this->makeAdmin(AdminRole::Staff);

        $this->actingAs($staff, 'admin')->get('/admin')->assertOk();
        $this->actingAs($staff, 'admin')->get('/admin/teachers')->assertOk();
        $this->actingAs($staff, 'admin')->get('/admin/admins')->assertForbidden();
    }

    public function test_super_admin_can_manage_admins(): void
    {
        $superAdmin = $this->makeAdmin();

        $this->actingAs($superAdmin, 'admin')->get('/admin/admins')->assertOk();
    }

    public function test_the_last_active_super_admin_cannot_be_demoted(): void
    {
        $superAdmin = $this->makeAdmin();
        $this->makeAdmin(AdminRole::Staff); // staff do not count

        $this->expectException(ValidationException::class);

        $superAdmin->update(['role' => AdminRole::Staff]);
    }

    public function test_staff_do_not_count_towards_the_last_active_super_admin(): void
    {
        $superAdmin = $this->makeAdmin();
        $this->makeAdmin(AdminRole::Staff);

        $this->expectException(ValidationException::class);

        $superAdmin->update(['is_active' => false]);
    }

    public function test_a_super_admin_can_be_demoted_while_another_super_admin_exists(): void
    {
        $this->makeAdmin();
        $other = $this->makeAdmin();

        $other->update(['role' => AdminRole::Staff]);

        $this->assertSame(AdminRole::Staff, $other->refresh()->role);
    }

    public function test_an_admin_cannot_change_their_own_role(): void
    {
        $superAdmin = $this->makeAdmin();
        $other = $this->makeAdmin(AdminRole::Staff);

        $this->actAsAdminInPanel($superAdmin);

        Livewire::test(EditAdmin::class, ['record' => $superAdmin->getRouteKey()])
            ->assertFormFieldDisabled('role');

        Livewire::test(EditAdmin::class, ['record' => $other->getRouteKey()])
            ->assertFormFieldEnabled('role');
    }

    // --- Two-factor login -------------------------------------------------

    public function test_an_admin_without_two_factor_is_sent_to_set_it_up(): void
    {
        $admin = $this->makeAdmin(withTwoFactor: false);

        $this->actingAs($admin, 'admin')
            ->get('/admin')
            ->assertRedirect(Filament::getPanel('admin')->getSetUpRequiredMultiFactorAuthenticationUrl());

        $this->actingAs($admin, 'admin')
            ->get('/admin/multi-factor-authentication/set-up')
            ->assertOk();
    }

    public function test_two_factor_requirement_can_be_switched_off_for_local_development(): void
    {
        // Filament reads the setting when it registers its routes at boot,
        // so set the env variable and boot a fresh application.
        $this->setAdminMfaEnv('false');

        try {
            $this->refreshApplication();
            $this->artisan('migrate');

            $admin = $this->makeAdmin(withTwoFactor: false);

            $this->actingAs($admin, 'admin')->get('/admin')->assertOk();
        } finally {
            $this->setAdminMfaEnv(null);
        }
    }

    private function setAdminMfaEnv(?string $value): void
    {
        if ($value === null) {
            putenv('ADMIN_MFA_REQUIRED');
            unset($_ENV['ADMIN_MFA_REQUIRED'], $_SERVER['ADMIN_MFA_REQUIRED']);

            return;
        }

        putenv("ADMIN_MFA_REQUIRED={$value}");
        $_ENV['ADMIN_MFA_REQUIRED'] = $_SERVER['ADMIN_MFA_REQUIRED'] = $value;
    }

    public function test_two_factor_is_optional_for_teachers(): void
    {
        $teacher = Teacher::factory()->create(['is_active' => true]);

        $this->actingAs($teacher, 'teacher')->get('/teacher')->assertOk();
    }

    public function test_two_factor_secrets_are_encrypted_and_never_serialized(): void
    {
        $admin = $this->makeAdmin();
        $admin->saveAppAuthenticationRecoveryCodes(['code-one', 'code-two']);

        $raw = DB::table('admins')->where('id', $admin->id)->first();

        $this->assertNotSame($admin->getAppAuthenticationSecret(), $raw->app_authentication_secret);
        $this->assertStringNotContainsString('code-one', $raw->app_authentication_recovery_codes);
        $this->assertArrayNotHasKey('app_authentication_secret', $admin->toArray());
        $this->assertArrayNotHasKey('app_authentication_recovery_codes', $admin->toArray());
    }

    public function test_super_admin_can_reset_another_admins_two_factor(): void
    {
        $superAdmin = $this->makeAdmin();
        $other = $this->makeAdmin(AdminRole::Staff);

        $this->actAsAdminInPanel($superAdmin);

        Livewire::test(ListAdmins::class)
            ->assertTableActionHidden('resetTwoFactor', $superAdmin) // not on yourself
            ->callTableAction('resetTwoFactor', $other);

        $this->assertFalse($other->refresh()->hasTwoFactorEnabled());
        $this->assertTrue($superAdmin->refresh()->hasTwoFactorEnabled());
    }

    public function test_only_super_admins_can_reset_a_teachers_two_factor(): void
    {
        $superAdmin = $this->makeAdmin();
        $staff = $this->makeAdmin(AdminRole::Staff);
        $teacher = Teacher::factory()->create();
        $teacher->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

        $this->actAsAdminInPanel($staff);
        Livewire::test(ListTeachers::class)->assertTableActionHidden('resetTwoFactor', $teacher);

        $this->actAsAdminInPanel($superAdmin);
        Livewire::test(ListTeachers::class)->callTableAction('resetTwoFactor', $teacher);

        $this->assertFalse($teacher->refresh()->hasTwoFactorEnabled());
    }
}
