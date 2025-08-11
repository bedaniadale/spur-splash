<?php

namespace App\Http\Controllers;

use App\Models\email_campaings;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class AdminController extends Controller
{
   /**
     * Display the admin dashboard with a list of subscribers.
     */
    public function dashboard()
    {
        $subscribers = Subscriber::latest()->paginate(10, ['*'], 'subscribers_page');

        // 2. Fetch the campaigns with pagination
        $campaigns = email_campaings::latest()->paginate(5, ['*'], 'campaigns_page');

        // 3. Pass both variables to the view
        return view('admin.dashboard', compact('subscribers', 'campaigns'));
    }
}
