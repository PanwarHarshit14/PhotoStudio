<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display the studio contact settings form.
     */
    public function index()
    {
        $contact = Contact::firstOrCreate([], [
            'name' => config('app.name', 'Lumen Atelier'),
        ]);

        return view('admin.screens.setting', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        return view('admin.screens.setting', compact('contact'));
    }

    /**
     * Update the studio contact settings in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'nullable|email:rfc|max:255',
            'phones' => 'nullable|array',
            'phones.*' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:1000',
            'social_links' => 'nullable|array',
            'social_links.instagram' => 'nullable|url|max:255',
            'social_links.vimeo' => 'nullable|url|max:255',
            'social_links.behance' => 'nullable|url|max:255',
            'social_links.linkedin' => 'nullable|url|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'logo_data' => 'nullable|string',
            'remove_logo' => 'nullable|boolean',
            'favicon' => 'nullable|mimes:jpeg,png,jpg,webp,svg,ico|max:2048',
            'favicon_data' => 'nullable|string',
            'remove_favicon' => 'nullable|boolean',
        ]);

        $phones = collect($validated['phones'] ?? [])
            ->map(fn ($p) => trim((string) $p))
            ->filter()
            ->values()
            ->all();

        $socialLinks = collect($validated['social_links'] ?? [])
            ->map(fn ($url) => trim((string) $url))
            ->filter()
            ->all();

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phones' => $phones,
            'address' => $validated['address'] ?? null,
            'location' => $validated['location'] ?? null,
            'social_links' => $socialLinks,
        ];

        $this->handleContactImageUpdate($request, $contact, $data, 'logo', 'remove_logo');
        $this->handleContactImageUpdate($request, $contact, $data, 'favicon', 'remove_favicon');

        $contact->update($data);

        return redirect()->route('admin.contact.index')->with('success', 'Settings updated successfully!');
    }

    private function handleContactImageUpdate(
        Request $request,
        Contact $contact,
        array &$data,
        string $field,
        string $removeField
    ): void {
        $oldRaw = $contact->getRawOriginal($field);

        if ($request->hasFile($field)) {
            deletePublicStorageImage($oldRaw);
            $path = $request->file($field)->store('settings', 'public');
            $data[$field] = 'storage/' . $path;

            return;
        }

        $dataUri = $request->input($field . '_data');
        if (!empty($dataUri) && str_starts_with($dataUri, 'data:image/')) {
            $saved = saveDataUriImage($dataUri, 'settings');
            if ($saved) {
                deletePublicStorageImage($oldRaw);
                $data[$field] = $saved;

                return;
            }
        }

        if ($request->boolean($removeField)) {
            deletePublicStorageImage($oldRaw);
            $data[$field] = null;
        }
    }
}
