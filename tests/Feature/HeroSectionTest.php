<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Hero;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HeroSectionTest extends TestCase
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

    public function test_guest_is_redirected_from_admin_hero_routes(): void
    {
        $this->get(route('admin.hero.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_public_home_renders_default_hero_content_when_table_is_empty(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Visual Stories Crafted in')
            ->assertSee('Pure Light.')
            ->assertSee('150MP Medium')
            ->assertSee('Selected Works 2026');
    }

    public function test_admin_hero_update_validates_required_fields_and_image_types(): void
    {
        $admin = $this->createAdmin();
        $hero = Hero::create(Hero::defaultAttributes());

        $this->actingAs($admin, 'admin');

        $this->put(route('admin.hero.update', $hero), [
            'eyebrow' => '',
            'heading' => '',
            'description' => '',
            'primary_cta_text' => '',
            'primary_cta_link' => '',
            'secondary_cta_text' => '',
            'secondary_cta_link' => '',
            'primary_image' => UploadedFile::fake()->create('not-an-image.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors([
            'eyebrow',
            'heading',
            'description',
            'primary_cta_text',
            'primary_cta_link',
            'secondary_cta_text',
            'secondary_cta_link',
            'primary_image',
        ]);
    }

    public function test_admin_can_update_hero_content_and_webp_images_and_reflect_on_home(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $hero = Hero::create(Hero::defaultAttributes());

        $this->actingAs($admin, 'admin');

        $this->get(route('admin.hero.index'))
            ->assertOk()
            ->assertSee('Editorial Typography')
            ->assertSee('Primary Studio Photo')
            ->assertSee('data-name="primary_image"', false)
            ->assertSee('data-name="secondary_image"', false)
            ->assertSee('upload-image', false);

        $webpDataUri = 'data:image/webp;base64,UklGRh4AAABXRUJQVlA4TBEAAAAvAAAAAAfQ//73v/+BiOh/AAA=';

        $this->put(route('admin.hero.update', $hero), [
            'eyebrow' => 'Paris & New York Atelier',
            'heading' => 'Luminous Craft in',
            'heading_highlight' => 'Natural Daylight.',
            'description' => 'Editorial imagery and architectural film for contemporary luxury houses.',
            'primary_cta_text' => 'View Portfolio',
            'primary_cta_link' => '#collection',
            'secondary_cta_text' => 'Book Studio',
            'secondary_cta_link' => '#contact',
            'highlights' => [
                ['label' => 'Format', 'value' => 'Medium Format'],
                ['label' => 'Cinema', 'value' => '8K ProRes RAW'],
                ['label' => '', 'value' => ''],
            ],
            'primary_image' => $webpDataUri,
            'primary_image_alt' => 'Updated main studio photograph',
            'badge_text' => 'Autumn Monograph 2026',
            'secondary_image' => $webpDataUri,
            'secondary_image_alt' => 'Updated still life inset',
            'secondary_label' => 'Archive No. 21',
            'secondary_caption' => 'Atelier Nord',
        ])->assertRedirect(route('admin.hero.index'));

        $hero->refresh();
        $firstPrimaryRaw = $hero->getRawOriginal('primary_image');
        $firstSecondaryRaw = $hero->getRawOriginal('secondary_image');

        $this->assertSame('Paris & New York Atelier', $hero->eyebrow);
        $this->assertSame('Luminous Craft in', $hero->heading);
        $this->assertSame('Natural Daylight.', $hero->heading_highlight);
        $this->assertCount(2, $hero->highlights);
        $this->assertStringStartsWith('Hero/', $firstPrimaryRaw);
        $this->assertStringEndsWith('.webp', $firstPrimaryRaw);
        $this->assertStringStartsWith('Hero/', $firstSecondaryRaw);
        $this->assertStringEndsWith('.webp', $firstSecondaryRaw);

        Storage::disk('public')->assertExists($firstPrimaryRaw);
        Storage::disk('public')->assertExists($firstSecondaryRaw);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Paris & New York Atelier')
            ->assertSee('Luminous Craft in')
            ->assertSee('Natural Daylight.')
            ->assertSee('Medium Format')
            ->assertSee('Autumn Monograph 2026')
            ->assertSee('Archive No. 21')
            ->assertSee('Atelier Nord')
            ->assertSee('storage/' . $firstPrimaryRaw)
            ->assertSee('storage/' . $firstSecondaryRaw);

        // Replacing with new WebP removes old files from storage
        $this->put(route('admin.hero.update', $hero), [
            'eyebrow' => $hero->eyebrow,
            'heading' => $hero->heading,
            'heading_highlight' => $hero->heading_highlight,
            'description' => $hero->description,
            'primary_cta_text' => $hero->primary_cta_text,
            'primary_cta_link' => $hero->primary_cta_link,
            'secondary_cta_text' => $hero->secondary_cta_text,
            'secondary_cta_link' => $hero->secondary_cta_link,
            'primary_image' => $webpDataUri,
        ])->assertRedirect(route('admin.hero.index'));

        $hero->refresh();
        $secondPrimaryRaw = $hero->getRawOriginal('primary_image');
        $this->assertNotSame($firstPrimaryRaw, $secondPrimaryRaw);
        Storage::disk('public')->assertMissing($firstPrimaryRaw);
        Storage::disk('public')->assertExists($secondPrimaryRaw);

        // Resetting restores defaults and removes custom files
        $this->put(route('admin.hero.update', $hero), [
            'eyebrow' => $hero->eyebrow,
            'heading' => $hero->heading,
            'heading_highlight' => $hero->heading_highlight,
            'description' => $hero->description,
            'primary_cta_text' => $hero->primary_cta_text,
            'primary_cta_link' => $hero->primary_cta_link,
            'secondary_cta_text' => $hero->secondary_cta_text,
            'secondary_cta_link' => $hero->secondary_cta_link,
            'reset_primary_image' => '1',
            'reset_secondary_image' => '1',
        ])->assertRedirect(route('admin.hero.index'));

        $hero->refresh();
        $this->assertSame(Hero::DEFAULT_PRIMARY_IMAGE, $hero->getRawOriginal('primary_image'));
        $this->assertSame(Hero::DEFAULT_SECONDARY_IMAGE, $hero->getRawOriginal('secondary_image'));
        Storage::disk('public')->assertMissing($secondPrimaryRaw);
        Storage::disk('public')->assertMissing($firstSecondaryRaw);
    }
}
