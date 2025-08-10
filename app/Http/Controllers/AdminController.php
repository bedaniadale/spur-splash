<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class AdminController extends Controller
{
   /**
     * Display the admin dashboard with a list of subscribers.
     */
    public function dashboard()
    {
        $subscribers = Subscriber::latest()->paginate(15);
        return view('admin.dashboard', compact('subscribers'));
    }
}
