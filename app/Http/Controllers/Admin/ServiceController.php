<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of services.
     */
    public function index(Request $request)
    {
        $query = Service::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', '%' . $search . '%')
                    ->orWhere('subtitle', 'LIKE', '%' . $search . '%')
                    ->orWhere('short_description', 'LIKE', '%' . $search . '%')
                    ->orWhere('details', 'LIKE', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $services = $query->orderBy('sort_order')->orderBy('id')->paginate(10);

        return view('admin.screens.service.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        $service = new Service([
            'sort_order' => (Service::max('sort_order') ?? 0) + 1,
            'is_active' => true,
            'features' => [''],
        ]);

        return view('admin.screens.service.create', compact('service'));
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateService($request);

        $imagePath = $this->resolveUploadedImage($request) ?? Service::DEFAULT_IMAGE;

        Service::create([
            'title' => trim($validated['title']),
            'subtitle' => !empty($validated['subtitle']) ? trim($validated['subtitle']) : null,
            'short_description' => trim($validated['short_description']),
            'details' => trim($validated['details']),
            'features' => $this->normalizeFeatures($validated['features'] ?? []),
            'image' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.service.index')->with('success', 'Success! A new service has been added.');
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        return view('admin.screens.service.edit', compact('service'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $this->validateService($request, $service);

        $data = [
            'title' => trim($validated['title']),
            'subtitle' => !empty($validated['subtitle']) ? trim($validated['subtitle']) : null,
            'short_description' => trim($validated['short_description']),
            'details' => trim($validated['details']),
            'features' => $this->normalizeFeatures($validated['features'] ?? []),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];

        $newImage = $this->resolveUploadedImage($request, $service->getRawOriginal('image'));
        if ($newImage !== null) {
            $data['image'] = $newImage;
        } elseif ($request->boolean('reset_image')) {
            deletePublicStorageImage($service->getRawOriginal('image'));
            $data['image'] = Service::DEFAULT_IMAGE;
        }

        $service->update($data);

        return redirect()->route('admin.service.index')->with('success', 'Success! Service has been updated.');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service)
    {
        deletePublicStorageImage($service->getRawOriginal('image'));
        $service->delete();

        return redirect()->back()->with('success', 'Success! A service has been deleted.');
    }

    /**
     * Bulk delete selected services.
     */
    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'delIds' => 'required|array|min:1',
            'delIds.*' => 'integer|exists:services,id',
        ], [
            'delIds.required' => 'Please select at least one service to delete.',
            'delIds.min' => 'Please select at least one service to delete.',
        ]);

        $services = Service::whereIn('id', $validated['delIds'])->get();
        foreach ($services as $service) {
            deletePublicStorageImage($service->getRawOriginal('image'));
            $service->delete();
        }

        return redirect()->back()->with('success', 'Success! Selected service(s) have been deleted.');
    }

    private function validateService(Request $request, ?Service $service = null): array
    {
        $uniqueTitleRule = 'unique:services,title' . ($service ? ',' . $service->id : '');

        $imageRule = $request->hasFile('image')
            ? ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240']
            : ['nullable', 'string', 'starts_with:data:image/'];

        return $request->validate([
            'title' => ['required', 'string', 'max:120', $uniqueTitleRule],
            'subtitle' => 'nullable|string|max:100',
            'short_description' => 'required|string|max:500',
            'details' => 'required|string|max:4000',
            'features' => 'nullable|array|max:8',
            'features.*' => 'nullable|string|max:160',
            'image' => $imageRule,
            'reset_image' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
        ]);
    }

    private function normalizeFeatures(array $features): array
    {
        return collect($features)
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->values()
            ->all();
    }

    private function resolveUploadedImage(Request $request, ?string $oldRaw = null): ?string
    {
        $dataUri = $request->input('image');
        if (!empty($dataUri) && is_string($dataUri) && str_starts_with($dataUri, 'data:image/')) {
            $saved = saveDataUriImage($dataUri, 'Services');
            if ($saved) {
                deletePublicStorageImage($oldRaw);

                return $saved;
            }
        }

        if ($request->hasFile('image')) {
            deletePublicStorageImage($oldRaw);

            return $request->file('image')->store('Services', 'public');
        }

        return null;
    }
}
