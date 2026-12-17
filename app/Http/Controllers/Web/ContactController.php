<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\EnquiryMail;
use App\Mail\ThanksMail;
use App\Models\Admin;
use App\Models\Enquiry;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function sendmail(Request $request)
    {
        $validated = $request->validate([
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')->where('is_active', true)],
            'name' => 'required|string|min:2|max:120',
            'email' => 'required|email:rfc|max:255',
            'phone' => ['required', 'string', 'min:7', 'max:25', 'regex:/^[0-9+\-\s().]{7,25}$/'],
            'company_name' => 'nullable|string|max:120',
            'shoot_date' => 'required|date|after_or_equal:today',
            'messages' => 'required|string|min:10|max:2000',
        ], [
            'service_id.required' => 'Please select a studio service.',
            'service_id.exists' => 'Please select an active studio service.',
            'phone.regex' => 'Please enter a valid phone number (digits, spaces, +, -, or parentheses).',
            'shoot_date.after_or_equal' => 'Preferred shoot date cannot be in the past.',
            'messages.min' => 'Please share at least 10 characters in your project brief.',
        ]);

        $service = Service::findOrFail($validated['service_id']);

        $enquiry = Enquiry::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'service_id' => $service->id,
            'company_name' => !empty($validated['company_name']) ? trim($validated['company_name']) : null,
            'shoot_date' => $validated['shoot_date'],
            'messages' => trim($validated['messages']),
        ]);

        $studioEmail = $this->contact?->email
            ?: Admin::whereNotNull('email')->value('email')
            ?: config('mail.from.address');

        if ($studioEmail) {
            Mail::to($studioEmail)->send(new EnquiryMail(
                $enquiry->name,
                $enquiry->email,
                $enquiry->phone,
                $enquiry->messages,
                $service->title,
                $enquiry->company_name,
                $enquiry->shoot_date?->toDateString()
            ));
        }

        Mail::to($enquiry->email)->send(new ThanksMail($enquiry->name));

        $summary = [
            'name' => $enquiry->name,
            'email' => $enquiry->email,
            'service_id' => $service->id,
            'service_name' => $service->title,
            'company_name' => $enquiry->company_name,
            'shoot_date' => $enquiry->shoot_date?->toDateString(),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Your shoot inquiry has been received.',
                'summary' => $summary,
            ]);
        }

        return redirect(route('home') . '#contact')->with('enquiry_success', $summary);
    }
}
