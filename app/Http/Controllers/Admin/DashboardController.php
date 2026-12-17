<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Contact;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $totalAdmins = Admin::count();
        $totalEnquiries = Enquiry::count();
        $recentEnquiries = Enquiry::with('service')->orderByDesc('id')->limit(5)->get();
        $contact = Contact::first();

        return view('admin.screens.dashboard', compact(
            'admin',
            'totalAdmins',
            'totalEnquiries',
            'recentEnquiries',
            'contact'
        ));
    }
}
