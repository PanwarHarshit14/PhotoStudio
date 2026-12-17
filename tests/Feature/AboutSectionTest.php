<?php

namespace Tests\Feature;

use App\Models\About;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AboutSectionTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'PhotoStudio',
            'username' => 'Admin',
            'email' => 'admin@lumenatelier.studio',
            'password' => Hash::make('123456'),
        ]);
    }

    public function test_guest_is_redirected_from_admin_about_routes(): void
    {
        $this->get(route('admin.about.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_public_home_renders_default_about_content_when_table_is_empty(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Quiet Precision Meets')
            ->assertSee('Timeless Editorial Craft.')
            ->assertSee('Clara Vance, Creative Director')
            ->assertSee('340');
    }

    public function test_admin_about_update_validates_required_fields_and_image_types(): void
    {
        $admin = $this->createAdmin();
        $about = About::create(About::defaultAttributes());

        $this->actingAs($admin, 'admin');

        $this->put(route('admin.about.update', $about), [
            'eyebrow' => '',
            'heading' => '',
            'description' => '',
            'image' => UploadedFile::fake()->create('not-an-image.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors([
            'eyebrow',
            'heading',
            'description',
            'image',
        ]);
    }

    public function test_admin_can_update_about_content_and_webp_image_and_reflect_on_home(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $about = About::create(About::defaultAttributes());

        $this->actingAs($admin, 'admin');

        $this->get(route('admin.about.index'))
            ->assertOk()
            ->assertSee('About Us Content')
            ->assertSee('data-name="image"', false)
            ->assertSee('upload-image', false);

        $webpDataUri = 'data:image/webp;base64,UklGRh4AAABXRUJQVlA4TBEAAAAvAAAAAAfQ//73v/+BiOh/AAA=';

        $this->put(route('admin.about.update', $about), [
            'eyebrow' => '01 / Studio Heritage',
            'heading' => 'Sculpted Daylight &',
            'heading_highlight' => 'Architectural Calm.',
            'description' => 'Our daylight loft combines medium-format digital backs with measured art direction.',
            'quote_text' => 'Every shadow defines the silhouette of enduring craft.',
            'quote_author' => '— Julian Mercer, Founder',
            'metrics' => [
                ['value' => '420', 'suffix' => '+', 'label' => 'Editorial Shoots'],
                ['value' => '95', 'suffix' => '%', 'label' => 'Returning Houses'],
                ['value' => '', 'suffix' => '', 'label' => ''],
            ],
            'image' => $webpDataUri,
            'image_alt' => 'Updated daylight studio portrait',
            'image_caption' => 'South Skylight Loft — Stage B',
            'established_text' => 'Est. 2016',
        ])->assertRedirect(route('admin.about.index'));

        $about->refresh();
        $firstImageRaw = $about->getRawOriginal('image');

        $this->assertSame('01 / Studio Heritage', $about->eyebrow);
        $this->assertSame('Sculpted Daylight &', $about->heading);
        $this->assertSame('Architectural Calm.', $about->heading_highlight);
        $this->assertCount(2, $about->metrics);
        $this->assertStringStartsWith('About/', $firstImageRaw);
        $this->assertStringEndsWith('.webp', $firstImageRaw);

        Storage::disk('public')->assertExists($firstImageRaw);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('01 / Studio Heritage')
            ->assertSee('Sculpted Daylight &')
            ->assertSee('Architectural Calm.')
            ->assertSee('Julian Mercer, Founder')
            ->assertSee('420')
            ->assertSee('Editorial Shoots')
            ->assertSee('South Skylight Loft — Stage B')
            ->assertSee('storage/' . $firstImageRaw);

        // Replacing deletes old WebP file
        $this->put(route('admin.about.update', $about), [
            'eyebrow' => $about->eyebrow,
            'heading' => $about->heading,
            'heading_highlight' => $about->heading_highlight,
            'description' => $about->description,
            'image' => $webpDataUri,
        ])->assertRedirect(route('admin.about.index'));

        $about->refresh();
        $secondImageRaw = $about->getRawOriginal('image');
        $this->assertNotSame($firstImageRaw, $secondImageRaw);
        Storage::disk('public')->assertMissing($firstImageRaw);
        Storage::disk('public')->assertExists($secondImageRaw);

        // Resetting restores default image and deletes custom file
        $this->put(route('admin.about.update', $about), [
            'eyebrow' => $about->eyebrow,
            'heading' => $about->heading,
            'heading_highlight' => $about->heading_highlight,
            'description' => $about->description,
            'reset_image' => '1',
        ])->assertRedirect(route('admin.about.index'));

        $about->refresh();
        $this->assertSame(About::DEFAULT_IMAGE, $about->getRawOriginal('image'));
        Storage::disk('public')->assertMissing($secondImageRaw);
    }
}
