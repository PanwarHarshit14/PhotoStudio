<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Service;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Enquiry::with('service');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('email', 'LIKE', '%' . $search . '%')
                    ->orWhere('phone', 'LIKE', '%' . $search . '%')
                    ->orWhere('company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('messages', 'LIKE', '%' . $search . '%')
                    ->orWhereHas('service', function ($sq) use ($search) {
                        $sq->where('title', 'LIKE', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->integer('service_id'));
        }

        $enquiries = $query->orderByDesc('id')->paginate(10);
        $services = Service::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.screens.enquiries', compact('enquiries', 'services'));
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->back()->with('success', 'Success! A record has been deleted.');
    }

    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'delIds' => 'required|array|min:1',
            'delIds.*' => 'integer|exists:enquiries,id',
        ], [
            'delIds.required' => 'Please select at least one enquiry to delete.',
            'delIds.min' => 'Please select at least one enquiry to delete.',
        ]);

        Enquiry::whereIn('id', $validated['delIds'])->delete();

        return redirect()->back()->with('success', 'Success! Selected record(s) have been deleted.');
    }
}
