<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\Hr;
use App\Models\Teacher;

class ProfileAvatarTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_upload_avatar()
    {
        Storage::fake('public');

        $hr = Hr::create([
            'name' => 'HR User',
            'email' => 'admin@school.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $file = UploadedFile::fake()->image('avatar.jpg');

        $response = $this->actingAs($hr, 'hr')->put(route('hr.profile.update'), [
            'name' => $hr->name,
            'email' => $hr->email,
            'avatar' => $file,
        ]);

        $response->assertRedirect(route('hr.dashboard'));
        $hr->refresh();

        $this->assertNotNull($hr->avatar);
        Storage::disk('public')->assertExists($hr->avatar);

        // Avatar route should serve the file
        $fileName = basename($hr->avatar);
        $this->get(route('avatar.show', ['file' => $fileName]))->assertStatus(200)->assertHeader('Content-Type');
    }

    public function test_accounting_hr_can_upload_avatar_via_profile_update()
    {
        Storage::fake('public');

        $hr = Hr::create([
            'name' => 'Accounting User',
            'email' => 'accounting@school.com',
            'password' => bcrypt('password'),
            'role' => 'accounting',
        ]);

        $file = UploadedFile::fake()->image('accounting.png');

        $response = $this->actingAs($hr, 'hr')->put(route('hr.profile.update'), [
            'name' => $hr->name,
            'email' => $hr->email,
            'avatar' => $file,
        ]);

        $response->assertRedirect(route('hr.dashboard'));
        $hr->refresh();

        $this->assertNotNull($hr->avatar);
        Storage::disk('public')->assertExists($hr->avatar);

        // Avatar route should serve the file
        $fileName = basename($hr->avatar);
        $this->get(route('avatar.show', ['file' => $fileName]))->assertStatus(200)->assertHeader('Content-Type');
    }

    public function test_teacher_can_upload_avatar()
    {
        Storage::fake('public');

        $teacher = Teacher::create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'password' => bcrypt('password'),
        ]);

        $file = UploadedFile::fake()->image('teacher.jpg');

        $response = $this->actingAs($teacher, 'teacher')->put(route('teacher.profile.update'), [
            'name' => $teacher->name,
            'email' => $teacher->email,
            'avatar' => $file,
        ]);

        $response->assertRedirect(route('teacher.dashboard'));
        $teacher->refresh();

        $this->assertNotNull($teacher->avatar);
        Storage::disk('public')->assertExists($teacher->avatar);

        // Also test the public avatar route returns the image
        $fileName = basename($teacher->avatar);
        $this->get(route('avatar.show', ['file' => $fileName]))->assertStatus(200)->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_hr_can_upload_branding_logo()
    {
        Storage::fake('public');

        $hr = Hr::create([
            'name' => 'HR User',
            'email' => 'admin@school.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $file = UploadedFile::fake()->image('logo.png');

        $response = $this->actingAs($hr, 'hr')->put(route('hr.dashboard.manage.update'), [
            'site_name' => 'ABC School',
            'site_subtitle' => 'Administrative Portal',
            'logo' => $file,
        ]);

        $response->assertRedirect(route('hr.dashboard'));

        $setting = \App\Models\SiteSetting::first();
        $this->assertNotNull($setting);
        $this->assertNotNull($setting->logo);
        Storage::disk('public')->assertExists($setting->logo);

        // The public avatar route should serve branding files too
        $fileName = basename($setting->logo);
        $this->get(route('avatar.show', ['file' => $fileName]))->assertStatus(200)->assertHeader('Content-Type');
    }
}
