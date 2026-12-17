<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceSectionTest extends TestCase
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

    public function test_guest_is_redirected_from_admin_service_routes(): void
    {
        $this->get(route('admin.service.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.service.create'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_public_home_renders_default_services_without_prices_and_with_details_modal(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Product Shoot')
            ->assertSee('Company Shoot')
            ->assertSee('Video Making')
            ->assertSee('Full Campaign')
            ->assertSee('services-swiper')
            ->assertSee('swiper-wrapper')
            ->assertSee('swiper-slide')
            ->assertSee('services-swiper-next')
            ->assertSee('services-swiper-prev')
            ->assertSee('View Details')
            ->assertSee('id="service-detail-modal"', false)
            ->assertDontSee('$1,400')
            ->assertDontSee('$2,200')
            ->assertDontSee('$3,500');
    }

    public function test_admin_service_store_and_update_validate_inputs(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin, 'admin');

        $this->post(route('admin.service.store'), [
            'title' => '',
            'short_description' => '',
            'details' => '',
            'image' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors([
            'title',
            'short_description',
            'details',
            'image',
        ]);
    }

    public function test_admin_can_crud_services_with_webp_image_and_sync_with_public_page_and_enquiry(): void
    {
        Storage::fake('public');
        Mail::fake();
        config(['honeypot.enabled' => false]);

        $admin = $this->createAdmin();
        $this->actingAs($admin, 'admin');

        $webpDataUri = 'data:image/webp;base64,UklGRh4AAABXRUJQVlA4TBEAAAAvAAAAAAfQ//73v/+BiOh/AAA=';

        $this->get(route('admin.service.create'))
            ->assertOk()
            ->assertSee('data-name="image"', false);

        $this->post(route('admin.service.store'), [
            'title' => 'Editorial Lookbook',
            'subtitle' => 'Fashion & Campaign',
            'short_description' => 'Seasonal lookbook production in natural studio daylight.',
            'details' => "Full-day daylight loft production with styling rack, tethered capture, and editorial color grading.",
            'features' => ['Full-day loft studio access', 'Tethered art direction', ''],
            'image' => $webpDataUri,
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.service.index'));

        $service = Service::where('title', 'Editorial Lookbook')->firstOrFail();
        $firstImageRaw = $service->getRawOriginal('image');
        $this->assertStringStartsWith('Services/', $firstImageRaw);
        $this->assertStringEndsWith('.webp', $firstImageRaw);
        $this->assertCount(2, $service->features);
        Storage::disk('public')->assertExists($firstImageRaw);

        // Appears in Admin index + search
        $this->get(route('admin.service.index', ['search' => 'Lookbook']))
            ->assertOk()
            ->assertSee('Editorial Lookbook')
            ->assertSee('Fashion & Campaign');

        // Appears on public home in Services section, modal payload, and Booking pills
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Editorial Lookbook')
            ->assertSee('Full-day daylight loft production with styling rack, tethered capture, and editorial color grading.')
            ->assertSee('data-service="Editorial Lookbook"', false)
            ->assertSee('storage/' . $firstImageRaw);

        // Booking form accepts the dynamic service ID
        $this->postJson(route('contact.mail'), [
            'service_id' => $service->id,
            'name' => 'Elena Rostova',
            'email' => 'elena@maisonatelier.com',
            'phone' => '+12125550194',
            'shoot_date' => now()->addDays(4)->toDateString(),
            'messages' => 'Requesting an autumn editorial lookbook shoot.',
        ])->assertOk()
            ->assertJsonPath('summary.service_id', $service->id)
            ->assertJsonPath('summary.service_name', 'Editorial Lookbook');

        // Updating with new WebP deletes old file
        $this->put(route('admin.service.update', $service), [
            'title' => 'Editorial Lookbook',
            'subtitle' => 'Luxury Editorial',
            'short_description' => 'Updated short summary.',
            'details' => 'Updated detailed modal description for editorial lookbooks.',
            'features' => ['On-set digital tech'],
            'image' => $webpDataUri,
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.service.index'));

        $service->refresh();
        $secondImageRaw = $service->getRawOriginal('image');
        $this->assertNotSame($firstImageRaw, $secondImageRaw);
        Storage::disk('public')->assertMissing($firstImageRaw);
        Storage::disk('public')->assertExists($secondImageRaw);

        // Single delete removes image
        $this->delete(route('admin.service.destroy', $service))->assertRedirect();
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
        Storage::disk('public')->assertMissing($secondImageRaw);

        // Bulk delete
        $s1 = Service::create([
            'title' => 'Archive Service A',
            'short_description' => 'Summary A',
            'details' => 'Details A',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $s2 = Service::create([
            'title' => 'Archive Service B',
            'short_description' => 'Summary B',
            'details' => 'Details B',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->post(route('admin.service.bulk-delete'), [
            'delIds' => [$s1->id, $s2->id],
        ])->assertRedirect();

        $this->assertDatabaseCount('services', 0);
    }
}
