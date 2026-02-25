<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactForm;

class ContactFormController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'service' => 'nullable|string|max:50',
            'message' => 'nullable|string',
        ]);

        ContactForm::create($validated);

        return back()->with('footer_form_success', 'Thank you for submitting the form! We will get back to you shortly.');
    }
} 