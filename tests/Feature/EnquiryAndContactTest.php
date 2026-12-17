<?php

namespace Tests\Feature;

use App\Mail\EnquiryMail;
use App\Mail\ThanksMail;
use App\Models\Admin;
use App\Models\Contact;
use App\Models\Enquiry;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Spatie\Honeypot\EncryptedTime;
use Tests\TestCase;

class EnquiryAndContactTest extends TestCase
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

    private function createService(string $title = 'Product Shoot', bool $isActive = true): Service
    {
        return Service::create([
            'title' => $title,
            'subtitle' => 'Studio Service',
            'short_description' => 'Short summary for ' . $title,
            'details' => 'Detailed modal notes for ' . $title,
            'features' => ['Creative direction'],
            'sort_order' => 1,
            'is_active' => $isActive,
        ]);
    }

    public function test_home_page_renders_contact_form_with_honeypot_fields(): void
    {
        $service = $this->createService('Product Shoot');

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('action="' . route('contact.mail') . '"', false)
            ->assertSee('name="valid_from"', false)
            ->assertSee('name="service_id"', false)
            ->assertSee('data-service-id="' . $service->id . '"', false)
            ->assertSee('name="company_name"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="shoot_date"', false);
    }

    public function test_web_enquiry_form_validates_all_fields_via_json_and_http(): void
    {
        config(['honeypot.enabled' => false]);
        Mail::fake();

        $inactiveService = $this->createService('Archived Service', false);

        $invalidPayload = [
            'service_id' => $inactiveService->id,
            'name' => 'A',
            'email' => 'not-an-email',
            'phone' => 'abc',
            'shoot_date' => now()->subDay()->toDateString(),
            'messages' => 'Too short',
        ];

        $this->postJson(route('contact.mail'), $invalidPayload)
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'service_id',
                'name',
                'email',
                'phone',
                'shoot_date',
                'messages',
            ]);

        $this->from(route('home'))
            ->post(route('contact.mail'), $invalidPayload)
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors([
                'service_id',
                'name',
                'email',
                'phone',
                'shoot_date',
                'messages',
            ]);

        $this->assertDatabaseCount('enquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_web_enquiry_submits_saves_to_database_and_sends_emails(): void
    {
        config(['honeypot.enabled' => false]);
        Mail::fake();

        $service = $this->createService('Product Shoot');
        $contact = Contact::create([
            'name' => 'Lumen Atelier',
            'email' => 'bookings@lumenatelier.studio',
        ]);

        $shootDate = now()->addDays(5)->toDateString();

        $response = $this->postJson(route('contact.mail'), [
            'service_id' => $service->id,
            'name' => 'Elena Rostova',
            'email' => 'elena@maisonatelier.com',
            'phone' => '+1 (212) 555-0194',
            'company_name' => 'Maison Atelier',
            'shoot_date' => $shootDate,
            'messages' => 'Looking for 12 minimalist botanical skincare product stills.',
        ]);

        $response->assertOk()
            ->assertJsonPath('summary.name', 'Elena Rostova')
            ->assertJsonPath('summary.service_id', $service->id)
            ->assertJsonPath('summary.service_name', 'Product Shoot')
            ->assertJsonPath('summary.company_name', 'Maison Atelier')
            ->assertJsonPath('summary.shoot_date', $shootDate);

        $this->assertDatabaseHas('enquiries', [
            'name' => 'Elena Rostova',
            'email' => 'elena@maisonatelier.com',
            'phone' => '+1 (212) 555-0194',
            'service_id' => $service->id,
            'company_name' => 'Maison Atelier',
            'messages' => 'Looking for 12 minimalist botanical skincare product stills.',
        ]);

        $enquiry = Enquiry::with('service')->first();
        $this->assertSame($shootDate, $enquiry->shoot_date->toDateString());
        $this->assertTrue($enquiry->service->is($service));

        Mail::assertSent(EnquiryMail::class, function (EnquiryMail $mail) use ($contact, $shootDate) {
            return $mail->hasTo($contact->email)
                && $mail->name === 'Elena Rostova'
                && $mail->serviceType === 'Product Shoot'
                && $mail->companyName === 'Maison Atelier'
                && $mail->shootDate === $shootDate;
        });

        Mail::assertSent(ThanksMail::class, function (ThanksMail $mail) {
            return $mail->hasTo('elena@maisonatelier.com') && $mail->name === 'Elena Rostova';
        });
    }

    public function test_honeypot_blocks_spam_submissions(): void
    {
        Mail::fake();
        $service = $this->createService('Product Shoot');

        $response = $this->post(route('contact.mail'), [
            'my_name' => 'bot-filled-this',
            'valid_from' => EncryptedTime::create(now()->subSeconds(10))->__toString(),
            'service_id' => $service->id,
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'phone' => '+12125550100',
            'shoot_date' => now()->addDay()->toDateString(),
            'messages' => 'Spam message that should never reach the database.',
        ]);

        $response->assertOk();
        $this->assertDatabaseCount('enquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_admin_can_list_search_filter_delete_and_bulk_delete_enquiries(): void
    {
        $admin = $this->createAdmin();
        $s1 = $this->createService('Product Shoot');
        $s2 = $this->createService('Company Shoot');
        $s3 = $this->createService('Video Making');

        $e1 = Enquiry::create([
            'name' => 'Alice Morgan',
            'email' => 'alice@example.com',
            'phone' => '1112223333',
            'service_id' => $s1->id,
            'company_name' => 'Atelier Botanica',
            'shoot_date' => now()->addDays(3)->toDateString(),
            'messages' => 'Product shoot for ceramic collection.',
        ]);
        $e2 = Enquiry::create([
            'name' => 'Bob Vance',
            'email' => 'bob@example.com',
            'phone' => '4445556666',
            'service_id' => $s2->id,
            'company_name' => 'Vance Refrigeration',
            'shoot_date' => now()->addDays(6)->toDateString(),
            'messages' => 'Corporate headshots and office tour.',
        ]);
        $e3 = Enquiry::create([
            'name' => 'Clara Lee',
            'email' => 'clara@example.com',
            'phone' => '7778889999',
            'service_id' => $s3->id,
            'company_name' => null,
            'shoot_date' => now()->addDays(10)->toDateString(),
            'messages' => 'Commercial brand film shoot.',
        ]);

        $this->get(route('admin.enquiry.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($admin, 'admin');

        $this->get(route('admin.enquiry.index'))
            ->assertOk()
            ->assertSee('Alice Morgan')
            ->assertSee('Atelier Botanica')
            ->assertSee('Product Shoot')
            ->assertSee('Bob Vance')
            ->assertSee('Clara Lee');

        $this->get(route('admin.enquiry.index', ['search' => 'Botanica']))
            ->assertOk()
            ->assertSee('Alice Morgan')
            ->assertDontSee('Bob Vance');

        $this->get(route('admin.enquiry.index', ['search' => 'Video Making']))
            ->assertOk()
            ->assertSee('Clara Lee')
            ->assertDontSee('Alice Morgan');

        $this->get(route('admin.enquiry.index', ['service_id' => $s3->id]))
            ->assertOk()
            ->assertSee('Clara Lee')
            ->assertDontSee('Alice Morgan');

        $this->delete(route('admin.enquiry.destroy', $e1))
            ->assertRedirect();
        $this->assertDatabaseMissing('enquiries', ['id' => $e1->id]);

        $this->post(route('admin.enquiry.bulk-delete'), [])
            ->assertSessionHasErrors('delIds');

        $this->post(route('admin.enquiry.bulk-delete'), [
            'delIds' => [$e2->id, $e3->id],
        ])->assertRedirect();

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_admin_can_update_contact_settings_and_reflect_on_public_home(): void
    {
        $admin = $this->createAdmin();
        $contact = Contact::create(['name' => 'Lumen Atelier']);

        $this->get(route('admin.contact.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($admin, 'admin');

        $this->get(route('admin.contact.index'))
            ->assertOk()
            ->assertSee('Studio Identity & Contact', false);

        $this->put(route('admin.contact.update', $contact), [
            'name' => 'Lumen Studio',
            'email' => 'invalid-email',
            'social_links' => ['instagram' => 'not-a-url'],
        ])->assertSessionHasErrors(['email', 'social_links.instagram']);

        $this->put(route('admin.contact.update', $contact), [
            'name' => 'Lumen Atelier NYC',
            'email' => 'studio@lumenatelier.com',
            'phones' => ['+1 (212) 555-0188', ''],
            'address' => '100 Crosby Street, Penthouse',
            'location' => 'SoHo, New York • Worldwide',
            'social_links' => [
                'instagram' => 'https://instagram.com/lumenatelier',
                'vimeo' => '',
            ],
        ])->assertRedirect(route('admin.contact.index'));

        $contact->refresh();
        $this->assertSame('Lumen Atelier NYC', $contact->name);
        $this->assertSame('studio@lumenatelier.com', $contact->email);
        $this->assertSame(['+1 (212) 555-0188'], $contact->phones);
        $this->assertSame(['instagram' => 'https://instagram.com/lumenatelier'], $contact->social_links);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('studio@lumenatelier.com')
            ->assertSee('+1 (212) 555-0188')
            ->assertSee('100 Crosby Street, Penthouse')
            ->assertSee('https://instagram.com/lumenatelier');
    }

    public function test_admin_can_upload_replace_and_remove_contact_logo_and_favicon(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $contact = Contact::create(['name' => 'Lumen Atelier']);
        $this->actingAs($admin, 'admin');

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+X2Z0AAAAASUVORK5CYII=');
        $firstLogo = UploadedFile::fake()->createWithContent('logo-one.png', $tinyPng);
        $firstFavicon = UploadedFile::fake()->createWithContent('fav-one.png', $tinyPng);

        $this->put(route('admin.contact.update', $contact), [
            'name' => 'Lumen Atelier',
            'logo' => $firstLogo,
            'favicon' => $firstFavicon,
        ])->assertRedirect(route('admin.contact.index'));

        $contact->refresh();
        $firstLogoRaw = $contact->getRawOriginal('logo');
        $firstFavRaw = $contact->getRawOriginal('favicon');
        $this->assertStringStartsWith('storage/settings/', $firstLogoRaw);
        $this->assertStringStartsWith('storage/settings/', $firstFavRaw);

        Storage::disk('public')->assertExists(substr($firstLogoRaw, strlen('storage/')));
        Storage::disk('public')->assertExists(substr($firstFavRaw, strlen('storage/')));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($firstLogoRaw)
            ->assertSee($firstFavRaw);

        $secondLogo = UploadedFile::fake()->createWithContent('logo-two.png', $tinyPng);
        $this->put(route('admin.contact.update', $contact), [
            'name' => 'Lumen Atelier',
            'logo' => $secondLogo,
        ])->assertRedirect(route('admin.contact.index'));

        $contact->refresh();
        $secondLogoRaw = $contact->getRawOriginal('logo');
        $this->assertNotSame($firstLogoRaw, $secondLogoRaw);
        Storage::disk('public')->assertMissing(substr($firstLogoRaw, strlen('storage/')));
        Storage::disk('public')->assertExists(substr($secondLogoRaw, strlen('storage/')));

        $this->put(route('admin.contact.update', $contact), [
            'name' => 'Lumen Atelier',
            'remove_logo' => '1',
            'remove_favicon' => '1',
        ])->assertRedirect(route('admin.contact.index'));

        $contact->refresh();
        $this->assertNull($contact->getRawOriginal('logo'));
        $this->assertNull($contact->getRawOriginal('favicon'));
        Storage::disk('public')->assertMissing(substr($secondLogoRaw, strlen('storage/')));
        Storage::disk('public')->assertMissing(substr($firstFavRaw, strlen('storage/')));
    }
}
