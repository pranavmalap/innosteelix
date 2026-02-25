<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QueryForm;

class QueryFormController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|string|max:20',
            'company' => 'nullable|string|max:150',
            'subject' => 'nullable|string|max:200',
            'message' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // max 10MB
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('uploads/query_forms', 'public');
        }

        QueryForm::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'company' => $validated['company'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'] ?? null,
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Your query has been submitted successfully!');
    }
} 