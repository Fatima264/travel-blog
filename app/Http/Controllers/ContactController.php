<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Requests\StoreContactRequest;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request)
    {
        // dd($request->all());

        $data = $request->validated();

        Contact::create($data);

        return back()->with('status-message', 'Thank you for contacting us!');
    }
}
