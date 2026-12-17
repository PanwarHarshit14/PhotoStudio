<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display the about section editor.
     */
    public function index()
    {
        $about = About::firstOrCreate([], About::defaultAttributes());

        return view('admin.screens.about.index', compact('about'));
    }

    /**
     * Show the form for editing the specified about resource.
     */
    public function edit(About $about)
    {
        return view('admin.screens.about.index', compact('about'));
    }

    /**
     * Update the about section in storage.
     */
    public function update(Request $request, About $about)
    {
        $imageRule = $request->hasFile('image')
            ? ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240']
            : ['nullable', 'string', 'starts_with:data:image/'];

        $validated = $request->validate([
            'eyebrow' => 'required|string|max:120',
            'heading' => 'required|string|max:180',
            'heading_highlight' => 'nullable|string|max:120',
            'description' => 'required|string|max:1500',
            'quote_text' => 'nullable|string|max:600',
            'quote_author' => 'nullable|string|max:120',
            'metrics' => 'nullable|array|max:4',
            'metrics.*.value' => 'required_with:metrics.*.label|nullable|string|max:20',
            'metrics.*.suffix' => 'nullable|string|max:10',
            'metrics.*.label' => 'required_with:metrics.*.value|nullable|string|max:60',
            'image' => $imageRule,
            'image_alt' => 'nullable|string|max:180',
            'image_caption' => 'nullable|string|max:120',
            'established_text' => 'nullable|string|max:60',
            'reset_image' => 'nullable|boolean',
        ]);

        $metrics = collect($validated['metrics'] ?? [])
            ->map(fn ($item) => [
                'value' => trim((string) ($item['value'] ?? '')),
                'suffix' => trim((string) ($item['suffix'] ?? '')),
                'label' => trim((string) ($item['label'] ?? '')),
            ])
            ->filter(fn ($item) => $item['value'] !== '' && $item['label'] !== '')
            ->values()
            ->all();

        $data = [
            'eyebrow' => trim($validated['eyebrow']),
            'heading' => trim($validated['heading']),
            'heading_highlight' => !empty($validated['heading_highlight']) ? trim($validated['heading_highlight']) : null,
            'description' => trim($validated['description']),
            'quote_text' => !empty($validated['quote_text']) ? trim($validated['quote_text']) : null,
            'quote_author' => !empty($validated['quote_author']) ? trim($validated['quote_author']) : null,
            'metrics' => $metrics,
            'image_alt' => !empty($validated['image_alt']) ? trim($validated['image_alt']) : null,
            'image_caption' => !empty($validated['image_caption']) ? trim($validated['image_caption']) : null,
            'established_text' => !empty($validated['established_text']) ? trim($validated['established_text']) : null,
        ];

        $oldRaw = $about->getRawOriginal('image');
        $dataUri = $request->input('image');

        if (!empty($dataUri) && is_string($dataUri) && str_starts_with($dataUri, 'data:image/')) {
            $saved = saveDataUriImage($dataUri, 'About');
            if ($saved) {
                deletePublicStorageImage($oldRaw);
                $data['image'] = $saved;
            }
        } elseif ($request->hasFile('image')) {
            deletePublicStorageImage($oldRaw);
            $data['image'] = $request->file('image')->store('About', 'public');
        } elseif ($request->boolean('reset_image')) {
            deletePublicStorageImage($oldRaw);
            $data['image'] = About::DEFAULT_IMAGE;
        }

        $about->update($data);

        return redirect()->route('admin.about.index')->with('success', 'About section updated successfully!');
    }
}
