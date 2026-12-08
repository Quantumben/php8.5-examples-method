<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request,ContactService $contactService)
    {
        $request->validate([
            'name' => ['required', 'string'],
            'email' => ['required', 'string'],
        ]);

        $request->merge([
            'name' => $contactService->normalizeName(
                $request->input('name')
            ),
            'email' => $contactService->normalizeEmail(
                $request->input('email')
            ),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:contacts,email'
            ],
        ]);

        $contact = Contact::create($data);

        return response()->json($contact, 201);
    }
}