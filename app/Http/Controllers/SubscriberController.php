<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
   /**
     * Show the subscription form.
     */
    public function create()
    {
        return view('welcome');
    }

    /**
     * Store a newly created subscriber in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ]);

        Subscriber::create($request->only('email'));

        return back()->with('success', 'Thank you for subscribing! We will keep you updated.');
    }
}
