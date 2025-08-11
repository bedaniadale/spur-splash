
<!-- Subscribers Tab -->
<div id="content-subscribers" class="tab-content tab-content-active" role="tabpanel" aria-labelledby="tab-subscribers">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800 mb-4 sm:mb-0">Registered Subscribers</h3>
        <div class="relative">
            <input type="text" id="searchInput" placeholder="Search subscribers..." class="pl-10 pr-4 py-2 border rounded-lg w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <div class="absolute top-0 left-0 inline-flex items-center p-2 mt-1 ml-2 text-gray-400"><i class="fas fa-search"></i></div>
        </div>
    </div>
    <div class="overflow-x-auto border border-gray-200 rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Subscribed At</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="subscriberTableBody">
                @forelse ($subscribers as $subscriber)
                    <tr class="hover:bg-gray-50" data-subscriber-id="{{ $subscriber->id }}">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $subscriber->id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $subscriber->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $subscriber->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-center text-sm font-medium">
                            <button class="text-red-600 hover:text-red-900" onclick="showDeleteConfirm('{{ $subscriber->id }}', '{{ route('subscribers.destroy', $subscriber->id) }}')"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-gray-500">No subscribers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $subscribers->links() }}</div>
</div>
