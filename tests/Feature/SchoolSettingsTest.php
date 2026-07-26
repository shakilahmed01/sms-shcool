<?php

namespace Tests\Feature;

use App\Models\SchoolSetting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SchoolSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->admin = User::factory()->create()->assignRole('admin');
    }

    public function test_settings_page_is_displayed(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/settings')
            ->assertOk()
            ->assertSee('School Information');
    }

    public function test_admin_can_update_settings(): void
    {
        $response = $this->actingAs($this->admin)->put('/admin/settings', [
            'name' => 'Greenfield High School',
            'address' => '123 Main Road, Dhaka',
            'phone' => '+880123456789',
            'email' => 'info@greenfield.edu',
        ]);

        $response->assertRedirect('/admin/settings')->assertSessionHasNoErrors();

        $settings = SchoolSetting::current()->fresh();
        $this->assertSame('Greenfield High School', $settings->name);
        $this->assertSame('123 Main Road, Dhaka', $settings->address);
        $this->assertSame('+880123456789', $settings->phone);
        $this->assertSame('info@greenfield.edu', $settings->email);
    }

    public function test_admin_can_upload_logo(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)->put('/admin/settings', [
            'name' => 'Greenfield High School',
            'logo' => UploadedFile::fake()->image('logo.png'),
        ])->assertSessionHasNoErrors();

        $settings = SchoolSetting::current()->fresh();
        $this->assertNotNull($settings->logo);
        Storage::disk('public')->assertExists($settings->logo);

        $this->actingAs($this->admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee(Storage::url($settings->logo), false);
    }

    public function test_uploading_new_logo_deletes_old_one(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)->put('/admin/settings', [
            'name' => 'School',
            'logo' => UploadedFile::fake()->image('old.png'),
        ]);
        $oldLogo = SchoolSetting::current()->fresh()->logo;

        $this->actingAs($this->admin)->put('/admin/settings', [
            'name' => 'School',
            'logo' => UploadedFile::fake()->image('new.png'),
        ]);

        Storage::disk('public')->assertMissing($oldLogo);
        Storage::disk('public')->assertExists(SchoolSetting::current()->fresh()->logo);
    }

    public function test_name_is_required(): void
    {
        $this->actingAs($this->admin)
            ->from('/admin/settings')
            ->put('/admin/settings', ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_email_must_be_valid(): void
    {
        $this->actingAs($this->admin)
            ->put('/admin/settings', ['name' => 'School', 'email' => 'not-an-email'])
            ->assertSessionHasErrors('email');
    }
}
