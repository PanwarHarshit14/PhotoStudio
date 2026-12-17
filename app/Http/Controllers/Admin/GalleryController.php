<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    /**
     * Display a listing of gallery artworks.
     */
    public function index(Request $request)
    {
        $query = Gallery::with('service');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', '%' . $search . '%')
                    ->orWhere('camera', 'LIKE', '%' . $search . '%')
                    ->orWhere('lens', 'LIKE', '%' . $search . '%')
                    ->orWhere('lighting', 'LIKE', '%' . $search . '%')
                    ->orWhereHas('service', function ($sq) use ($search) {
                        $sq->where('title', 'LIKE', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', (int) $request->input('service_id'));
        }

        if ($request->filled('aspect_ratio')) {
            $query->where('aspect_ratio', $request->input('aspect_ratio'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $galleries = $query->orderBy('sort_order')->orderByDesc('id')->paginate(12);
        $services = Service::orderBy('sort_order')->orderBy('id')->get();
        $aspectRatios = Gallery::ASPECT_RATIOS;

        return view('admin.screens.gallery.index', compact('galleries', 'services', 'aspectRatios'));
    }

    /**
     * Show the form for creating a new gallery artwork.
     */
    public function create(Request $request)
    {
        $services = Service::orderBy('sort_order')->orderBy('id')->get();
        $aspectRatios = Gallery::ASPECT_RATIOS;

        $gallery = new Gallery([
            'service_id' => $request->integer('service_id') ?: $services->first()?->id,
            'aspect_ratio' => '4:5',
            'sort_order' => (Gallery::max('sort_order') ?? 0) + 1,
            'is_active' => true,
        ]);

        return view('admin.screens.gallery.create', compact('gallery', 'services', 'aspectRatios'));
    }

    /**
     * Store a newly created gallery artwork in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateGallery($request, requireImage: true);
        $imagePath = $this->resolveUploadedImage($request);

        if (!$imagePath) {
            return back()
                ->withInput()
                ->withErrors(['image' => 'Please select a valid image to upload.']);
        }

        Gallery::create([
            'service_id' => (int) $validated['service_id'],
            'title' => trim($validated['title']),
            'aspect_ratio' => $validated['aspect_ratio'],
            'image' => $imagePath,
            'camera' => !empty($validated['camera']) ? trim($validated['camera']) : null,
            'lens' => !empty($validated['lens']) ? trim($validated['lens']) : null,
            'lighting' => !empty($validated['lighting']) ? trim($validated['lighting']) : null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Success! A new gallery artwork has been added.');
    }

    /**
     * Show the form for editing the specified gallery artwork.
     */
    public function edit(Gallery $gallery)
    {
        $services = Service::orderBy('sort_order')->orderBy('id')->get();
        $aspectRatios = Gallery::ASPECT_RATIOS;

        return view('admin.screens.gallery.edit', compact('gallery', 'services', 'aspectRatios'));
    }

    /**
     * Update the specified gallery artwork in storage.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $validated = $this->validateGallery($request, requireImage: false);

        $data = [
            'service_id' => (int) $validated['service_id'],
            'title' => trim($validated['title']),
            'aspect_ratio' => $validated['aspect_ratio'],
            'camera' => !empty($validated['camera']) ? trim($validated['camera']) : null,
            'lens' => !empty($validated['lens']) ? trim($validated['lens']) : null,
            'lighting' => !empty($validated['lighting']) ? trim($validated['lighting']) : null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];

        $newImage = $this->resolveUploadedImage($request, $gallery->getRawOriginal('image'));
        if ($newImage !== null) {
            $data['image'] = $newImage;
        }

        $gallery->update($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Success! Gallery artwork has been updated.');
    }

    /**
     * Remove the specified gallery artwork from storage.
     */
    public function destroy(Gallery $gallery)
    {
        deletePublicStorageImage($gallery->getRawOriginal('image'));
        $gallery->delete();

        return redirect()->back()->with('success', 'Success! A gallery artwork has been deleted.');
    }

    /**
     * Bulk delete selected gallery artworks.
     */
    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'delIds' => 'required|array|min:1',
            'delIds.*' => 'integer|exists:galleries,id',
        ], [
            'delIds.required' => 'Please select at least one artwork to delete.',
            'delIds.min' => 'Please select at least one artwork to delete.',
        ]);

        $items = Gallery::whereIn('id', $validated['delIds'])->get();
        foreach ($items as $item) {
            deletePublicStorageImage($item->getRawOriginal('image'));
            $item->delete();
        }

        return redirect()->back()->with('success', 'Success! Selected artwork(s) have been deleted.');
    }

    private function validateGallery(Request $request, bool $requireImage): array
    {
        $imageRule = $request->hasFile('image')
            ? [$requireImage ? 'required' : 'nullable', 'image', 'mimes:jpeg,png,jpg,webp,avif', 'max:10240']
            : [$requireImage ? 'required' : 'nullable', 'string', 'starts_with:data:image/'];

        return $request->validate([
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')],
            'title' => ['required', 'string', 'max:140'],
            'aspect_ratio' => ['required', 'string', Rule::in(Gallery::aspectRatioKeys())],
            'image' => $imageRule,
            'camera' => ['nullable', 'string', 'max:120'],
            'lens' => ['nullable', 'string', 'max:120'],
            'lighting' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'service_id.required' => 'Please choose a service category for this artwork.',
            'service_id.exists' => 'Selected service category does not exist.',
            'image.required' => 'Please upload an image for the gallery item.',
        ]);
    }

    private function resolveUploadedImage(Request $request, ?string $oldRaw = null): ?string
    {
        $dataUri = $request->input('image');
        if (!empty($dataUri) && is_string($dataUri) && str_starts_with($dataUri, 'data:image/')) {
            $saved = saveDataUriImage($dataUri, 'Gallery');
            if ($saved) {
                deletePublicStorageImage($oldRaw);

                return $saved;
            }
        }

        if ($request->hasFile('image')) {
            deletePublicStorageImage($oldRaw);

            return $request->file('image')->store('Gallery', 'public');
        }

        return null;
    }
}
