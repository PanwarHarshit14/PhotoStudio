<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Gallery;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GallerySectionTest extends TestCase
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

    private function createService(string $title, bool $isActive = true, int $order = 1): Service
    {
        return Service::create([
            'title' => $title,
            'subtitle' => 'Studio Category',
            'short_description' => 'Short summary for ' . $title,
            'details' => 'Full details for ' . $title,
            'features' => ['Creative direction'],
            'sort_order' => $order,
            'is_active' => $isActive,
        ]);
    }

    private function webpDataUri(): string
    {
        return 'data:image/webp;base64,UklGRh4AAABXRUJQVlA4TBEAAAAvAAAAAAfQ//73v/+BiOh/AAA=';
    }

    public function test_admin_gallery_routes_require_authentication(): void
    {
        $this->get(route('admin.gallery.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.gallery.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.gallery.store'), [])->assertRedirect(route('admin.login'));
    }

    public function test_gallery_creation_validates_service_category_aspect_ratio_and_image(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin, 'admin');

        $this->from(route('admin.gallery.create'))
            ->post(route('admin.gallery.store'), [
                'service_id' => 99999,
                'title' => '',
                'aspect_ratio' => '21:9-invalid',
                'image' => '',
            ])
            ->assertRedirect(route('admin.gallery.create'))
            ->assertSessionHasErrors(['service_id', 'title', 'aspect_ratio', 'image']);

        $this->assertDatabaseCount('galleries', 0);
    }

    public function test_admin_can_crud_search_filter_upload_aspect_ratios_and_reflect_on_public_home(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $this->actingAs($admin, 'admin');

        $productService = $this->createService('Product Shoot', true, 1);
        $videoService = $this->createService('Video Making', true, 2);
        $hiddenService = $this->createService('Private Archive', false, 3);

        // Create page shows services & all supported aspect ratios
        $this->get(route('admin.gallery.create'))
            ->assertOk()
            ->assertSee('Product Shoot')
            ->assertSee('Video Making')
            ->assertSee('16:9 Cinema')
            ->assertSee('9:16 Story')
            ->assertSee('Original Ratio');

        // 1. Upload WebP artwork with 16:9 Cinema aspect ratio under Product Shoot
        $this->post(route('admin.gallery.store'), [
            'service_id' => $productService->id,
            'title' => 'Botanical Glass Study',
            'aspect_ratio' => '16:9',
            'image' => $this->webpDataUri(),
            'camera' => 'Phase One XF IQ4 150MP',
            'lens' => 'Schneider 120mm Macro',
            'lighting' => 'Daylight Bounce',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.gallery.index'));

        $artworkOne = Gallery::where('title', 'Botanical Glass Study')->firstOrFail();
        $firstRawPath = $artworkOne->getRawOriginal('image');
        $this->assertStringStartsWith('Gallery/', $firstRawPath);
        $this->assertStringEndsWith('.webp', $firstRawPath);
        $this->assertSame('16:9', $artworkOne->aspect_ratio);
        $this->assertTrue($artworkOne->service->is($productService));
        Storage::disk('public')->assertExists($firstRawPath);

        // 2. Upload multipart image file with 9:16 Story ratio under Video Making
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+X2Z0AAAAASUVORK5CYII=');
        $uploadedFile = UploadedFile::fake()->createWithContent('reel-still.png', $tinyPng);

        $this->post(route('admin.gallery.store'), [
            'service_id' => $videoService->id,
            'title' => 'Vertical Motion Reel',
            'aspect_ratio' => '9:16',
            'image' => $uploadedFile,
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.gallery.index'));

        $artworkTwo = Gallery::where('title', 'Vertical Motion Reel')->firstOrFail();
        $this->assertSame('9:16', $artworkTwo->aspect_ratio);
        Storage::disk('public')->assertExists($artworkTwo->getRawOriginal('image'));

        // 3. Inactive artwork + artwork on hidden service must not display publicly
        Gallery::create([
            'service_id' => $productService->id,
            'title' => 'Draft Hidden Artwork',
            'aspect_ratio' => '1:1',
            'image' => $firstRawPath,
            'sort_order' => 3,
            'is_active' => false,
        ]);

        Gallery::create([
            'service_id' => $hiddenService->id,
            'title' => 'Hidden Service Artwork',
            'aspect_ratio' => '4:3',
            'image' => $firstRawPath,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        // Admin index filtering by service_id, aspect_ratio & search
        $this->get(route('admin.gallery.index', ['service_id' => $videoService->id]))
            ->assertOk()
            ->assertSee('Vertical Motion Reel')
            ->assertDontSee('Botanical Glass Study');

        $this->get(route('admin.gallery.index', ['aspect_ratio' => '16:9']))
            ->assertOk()
            ->assertSee('Botanical Glass Study')
            ->assertDontSee('Vertical Motion Reel');

        $this->get(route('admin.gallery.index', ['search' => 'Phase One']))
            ->assertOk()
            ->assertSee('Botanical Glass Study')
            ->assertDontSee('Vertical Motion Reel');

        // Public home renders active gallery items with their service categories and aspect ratios
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-filter="' . $productService->id . '"', false)
            ->assertSee('data-filter="' . $videoService->id . '"', false)
            ->assertSee('data-service-id="' . $productService->id . '"', false)
            ->assertSee('data-aspect-ratio="16:9"', false)
            ->assertSee('aspect-[16/9]', false)
            ->assertSee('data-aspect-ratio="9:16"', false)
            ->assertSee('aspect-[9/16]', false)
            ->assertSee('Botanical Glass Study')
            ->assertSee('Vertical Motion Reel')
            ->assertDontSee('Draft Hidden Artwork')
            ->assertDontSee('Hidden Service Artwork');

        // Edit & replace image + aspect ratio deletes old file
        $this->put(route('admin.gallery.update', $artworkOne), [
            'service_id' => $productService->id,
            'title' => 'Botanical Glass Study Updated',
            'aspect_ratio' => 'original',
            'image' => $this->webpDataUri(),
            'camera' => 'Hasselblad X2D 100C',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.gallery.index'));

        $artworkOne->refresh();
        $secondRawPath = $artworkOne->getRawOriginal('image');
        $this->assertSame('original', $artworkOne->aspect_ratio);
        $this->assertNotSame($firstRawPath, $secondRawPath);
        Storage::disk('public')->assertMissing($firstRawPath);
        Storage::disk('public')->assertExists($secondRawPath);

        // Single delete removes image
        $this->delete(route('admin.gallery.destroy', $artworkOne))->assertRedirect();
        $this->assertDatabaseMissing('galleries', ['id' => $artworkOne->id]);
        Storage::disk('public')->assertMissing($secondRawPath);

        // Bulk delete remaining items
        $remainingIds = Gallery::pluck('id')->all();
        $this->post(route('admin.gallery.bulk-delete'), ['delIds' => $remainingIds])
            ->assertRedirect();

        $this->assertDatabaseCount('galleries', 0);
    }

    public function test_gallery_seeder_populates_curated_gallery_items_idempotently(): void
    {
        $this->seed(\Database\Seeders\GallerySeeder::class);
        $this->seed(\Database\Seeders\GallerySeeder::class);

        $this->assertDatabaseCount('services', 4);
        $this->assertDatabaseCount('galleries', 9);
    }
}
