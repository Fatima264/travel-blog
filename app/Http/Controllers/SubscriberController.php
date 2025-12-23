<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        // dd($request->all());

        // $data =
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ]);

        Subscriber::create([
            'email' => $request->input('email'),
        ]);

        // Subscriber::create($data);

        return back()->with('Footerstatus', 'Thank you for subscribing!');
        // return redirect()->back()->with('success', 'Thank you for subscribing!');
    }
}
