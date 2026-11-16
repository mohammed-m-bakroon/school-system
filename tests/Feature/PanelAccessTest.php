<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Teacher;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanelAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_matching_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/teacher')->assertRedirect('/teacher/login');
    }

    public function test_an_admin_can_open_only_the_admin_panel(): void
    {
        $admin = Admin::query()->create([
            'name' => 'Ada Admin',
            'email' => 'ada@school.test',
            'password' => 'ChangeMe!2026',
            'is_active' => true,
        ]);
        // Admins must have two-factor login set up before they can use the panel.
        $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

        $this->actingAs($admin, 'admin')->get('/admin')->assertOk();
        $this->actingAs($admin, 'admin')->get('/teacher')->assertRedirect('/teacher/login');
    }

    public function test_a_teacher_can_open_only_the_teacher_panel(): void
    {
        $teacher = Teacher::factory()->create([
            'email' => 'nora@school.test',
            'is_active' => true,
        ]);

        $course = $teacher->courses()->firstOrFail();
        $this->actingAs($teacher, 'teacher')->get('/teacher')->assertRedirect("/teacher/{$course->id}");
        $this->actingAs($teacher, 'teacher')->get("/teacher/{$course->id}")->assertOk();
        $this->actingAs($teacher, 'teacher')->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs($teacher, 'admin')->get('/admin')->assertForbidden();
    }

    public function test_an_inactive_teacher_cannot_open_the_teacher_panel(): void
    {
        $teacher = Teacher::factory()->create(['is_active' => false]);

        $this->actingAs($teacher, 'teacher')->get('/teacher')->assertForbidden();
    }
}
