<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Support\Facades\Schema;

abstract class Controller
{
    public $contact;

    public function __construct()
    {
        $contact = Schema::hasTable('contacts') ? Contact::first() : null;
        $this->contact = $contact;
        view()->share(compact('contact'));
    }
}
