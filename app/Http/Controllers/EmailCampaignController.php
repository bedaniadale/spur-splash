<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Models\EmailCampaign;
use Illuminate\Http\Request;
use App\Jobs\SendCampaignEmail;
use App\Models\email_campaings;

class EmailCampaignController extends Controller
{
    /**
     * Display the subscriber dashboard with all data.
     */
    public function index()
    {
        // You would likely want to paginate these results as well
        $subscribers = Subscriber::latest()->paginate(10, ['*'], 'subscribers_page');
        $campaigns = email_campaings::latest()->paginate(5, ['*'], 'campaigns_page');

        return view('dashboard', compact('subscribers', 'campaigns'));
    }

    /**
     * Store a new email campaign and dispatch jobs to send it.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $subscribers = Subscriber::all();

        if ($subscribers->isEmpty()) {
            return back()->with('error', 'There are no subscribers to send an email to.');
        }

        // Create a record of the campaign
        $campaign = EmailCampaign::create([
            'subject' => $request->subject,
            'body' => $request->body,
            'recipients' => $subscribers->pluck('email')->all(),
        ]);

        // Dispatch a job to handle the sending in the background
        SendCampaignEmail::dispatch($campaign);

        return redirect()->route('dashboard')->with('success', 'Email campaign is being sent!');
    }
}
