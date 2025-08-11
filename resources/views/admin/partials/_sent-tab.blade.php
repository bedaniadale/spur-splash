<!-- Sent Emails Tab -->
<div id="content-sent" class="tab-content" role="tabpanel" aria-labelledby="tab-sent">
    <h3 class="text-2xl font-bold text-gray-800 mb-6">Sent Email Campaigns</h3>
    <div class="space-y-4">
        @forelse ($campaigns as $campaign)
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                <p class="font-bold text-lg text-gray-800">{{ $campaign->subject }}</p>
                <p class="text-sm text-gray-500 mb-2">Sent on {{ $campaign->created_at->format('M d, Y \a\t h:i A') }}</p>
                <p class="text-gray-600 whitespace-pre-wrap">{{ Str::limit($campaign->body, 200) }}</p>
                <p class="text-sm text-gray-500 mt-3">Sent to {{ count($campaign->recipients) }} subscribers.</p>
            </div>
        @empty
            <p class="text-center text-gray-500 py-8">No email campaigns have been sent yet.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $campaigns->links() }}</div>
</div>
