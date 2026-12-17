<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    /**
     * Display the hero section editor.
     */
    public function index()
    {
        $hero = Hero::firstOrCreate([], Hero::defaultAttributes());

        return view('admin.screens.hero.index', compact('hero'));
    }

    /**
     * Show the form for editing the specified hero resource.
     */
    public function edit(Hero $hero)
    {
        return view('admin.screens.hero.index', compact('hero'));
    }

    /**
     * Update the hero section in storage.
     */
    public function update(Request $request, Hero $hero)
    {
        $primaryRule = $request->hasFile('primary_image')
            ? ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240']
            : ['nullable', 'string', 'starts_with:data:image/'];

        $secondaryRule = $request->hasFile('secondary_image')
            ? ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240']
            : ['nullable', 'string', 'starts_with:data:image/'];

        $validated = $request->validate([
            'eyebrow' => 'required|string|max:120',
            'heading' => 'required|string|max:180',
            'heading_highlight' => 'nullable|string|max:120',
            'description' => 'required|string|max:600',
            'primary_cta_text' => 'required|string|max:60',
            'primary_cta_link' => 'required|string|max:255',
            'secondary_cta_text' => 'required|string|max:60',
            'secondary_cta_link' => 'required|string|max:255',
            'highlights' => 'nullable|array|max:4',
            'highlights.*.label' => 'required_with:highlights.*.value|nullable|string|max:40',
            'highlights.*.value' => 'required_with:highlights.*.label|nullable|string|max:60',
            'primary_image' => $primaryRule,
            'primary_image_data' => ['nullable', 'string', 'starts_with:data:image/'],
            'primary_image_alt' => 'nullable|string|max:180',
            'reset_primary_image' => 'nullable|boolean',
            'badge_text' => 'nullable|string|max:80',
            'secondary_image' => $secondaryRule,
            'secondary_image_data' => ['nullable', 'string', 'starts_with:data:image/'],
            'secondary_image_alt' => 'nullable|string|max:180',
            'reset_secondary_image' => 'nullable|boolean',
            'secondary_label' => 'nullable|string|max:80',
            'secondary_caption' => 'nullable|string|max:80',
        ]);

        $highlights = collect($validated['highlights'] ?? [])
            ->map(fn ($item) => [
                'label' => trim((string) ($item['label'] ?? '')),
                'value' => trim((string) ($item['value'] ?? '')),
            ])
            ->filter(fn ($item) => $item['label'] !== '' && $item['value'] !== '')
            ->values()
            ->all();

        $data = [
            'eyebrow' => trim($validated['eyebrow']),
            'heading' => trim($validated['heading']),
            'heading_highlight' => !empty($validated['heading_highlight']) ? trim($validated['heading_highlight']) : null,
            'description' => trim($validated['description']),
            'primary_cta_text' => trim($validated['primary_cta_text']),
            'primary_cta_link' => trim($validated['primary_cta_link']),
            'secondary_cta_text' => trim($validated['secondary_cta_text']),
            'secondary_cta_link' => trim($validated['secondary_cta_link']),
            'highlights' => $highlights,
            'primary_image_alt' => !empty($validated['primary_image_alt']) ? trim($validated['primary_image_alt']) : null,
            'badge_text' => !empty($validated['badge_text']) ? trim($validated['badge_text']) : null,
            'secondary_image_alt' => !empty($validated['secondary_image_alt']) ? trim($validated['secondary_image_alt']) : null,
            'secondary_label' => !empty($validated['secondary_label']) ? trim($validated['secondary_label']) : null,
            'secondary_caption' => !empty($validated['secondary_caption']) ? trim($validated['secondary_caption']) : null,
        ];

        $this->handleHeroImageUpdate($request, $hero, $data, 'primary_image', 'reset_primary_image', Hero::DEFAULT_PRIMARY_IMAGE);
        $this->handleHeroImageUpdate($request, $hero, $data, 'secondary_image', 'reset_secondary_image', Hero::DEFAULT_SECONDARY_IMAGE);

        $hero->update($data);

        return redirect()->route('admin.hero.index')->with('success', 'Hero section updated successfully!');
    }

    private function handleHeroImageUpdate(
        Request $request,
        Hero $hero,
        array &$data,
        string $field,
        string $resetField,
        string $defaultUrl
    ): void {
        $oldRaw = $hero->getRawOriginal($field);

        $dataUri = $request->input($field);
        if (empty($dataUri) || !is_string($dataUri) || !str_starts_with($dataUri, 'data:image/')) {
            $dataUri = $request->input($field . '_data');
        }

        if (!empty($dataUri) && is_string($dataUri) && str_starts_with($dataUri, 'data:image/')) {
            $saved = saveDataUriImage($dataUri, 'Hero');
            if ($saved) {
                deletePublicStorageImage($oldRaw);
                $data[$field] = $saved;

                return;
            }
        }

        if ($request->hasFile($field)) {
            deletePublicStorageImage($oldRaw);
            $data[$field] = $request->file($field)->store('Hero', 'public');

            return;
        }

        if ($request->boolean($resetField)) {
            deletePublicStorageImage($oldRaw);
            $data[$field] = $defaultUrl;
        }
    }
}
