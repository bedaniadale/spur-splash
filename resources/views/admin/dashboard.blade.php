{{--
    This is the optimized Blade file for your subscriber dashboard.
    It has been refactored into a tabbed layout for Subscribers, Email Sender, and Sent Emails.
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Subscriber Dashboard') }}
        </h2>
    </x-slot>

    {{-- Adding Font Awesome and custom styles to the head --}}
    @push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .tab-active {
            background-color: #4f46e5; /* indigo-600 */
            color: white;
        }
        .tab-inactive {
            background-color: #e5e7eb; /* gray-200 */
            color: #374151; /* gray-700 */
        }
        .tab-content {
            display: none;
        }
        .tab-content-active {
            display: block;
        }
        .modal { transition: opacity 0.25s ease; }
        .modal-content { transition: all 0.25s ease; }
    </style>
    @endpush

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl">
                <div class="flex">
                    <!-- Vertical Tabs Navigation -->
                    <div class="w-1/4 bg-gray-50 border-r border-gray-200 p-4">
                        <nav class="space-y-2">
                            <a href="#" id="tab-subscribers" class="tab-link flex items-center px-4 py-3 rounded-lg font-semibold tab-active">
                                <i class="fas fa-users mr-3"></i> Subscribers
                            </a>
                            <a href="#" id="tab-sender" class="tab-link flex items-center px-4 py-3 rounded-lg font-semibold tab-inactive">
                                <i class="fas fa-paper-plane mr-3"></i> Email Sender
                            </a>
                            <a href="#" id="tab-sent" class="tab-link flex items-center px-4 py-3 rounded-lg font-semibold tab-inactive">
                                <i class="fas fa-history mr-3"></i> Sent Emails
                            </a>
                        </nav>
                    </div>

                    <!-- Tab Content -->
                    <div class="w-3/4 p-6">
                        <!-- Subscribers Tab -->
                        <div id="content-subscribers" class="tab-content tab-content-active">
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

                        <!-- Email Sender Tab -->
                        <div id="content-sender" class="tab-content">
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Email Campaign Composer</h3>
                            <p class="text-gray-600 mb-6">Create and send a one-time email to all your subscribers. This action will be recorded.</p>
                            <form id="emailForm" action="{{ route('campaigns.store') }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label for="emailSubject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                                    <input type="text" id="emailSubject" name="subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Your email subject" required>
                                </div>
                                <div class="mb-6">
                                    <label for="emailBody" class="block text-sm font-medium text-gray-700 mb-1">Body</label>
                                    <textarea id="emailBody" name="body" rows="12" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Write your message here..." required></textarea>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit" class="px-8 py-3 font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <i class="fas fa-paper-plane mr-2"></i> Send to All Subscribers
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Sent Emails Tab -->
                        <div id="content-sent" class="tab-content">
                            <h3 class="text-2xl font-bold text-gray-800 mb-6">Sent Email Campaigns</h3>
                            <div class="space-y-4">
                                @forelse ($campaigns as $campaign)
                                    <div class="border border-gray-200 rounded-lg p-4">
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
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmModal" class="modal fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center p-4 opacity-0 pointer-events-none z-50">
        <div class="modal-content bg-white rounded-xl shadow-2xl w-full max-w-md transform scale-95">
            <div class="p-8 text-center">
                <div class="text-red-500 text-4xl mb-4"><i class="fas fa-exclamation-triangle"></i></div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Are you sure?</h4>
                <p class="text-gray-600 mb-6">This action cannot be undone. The subscriber will be permanently deleted.</p>
                <div class="flex justify-center space-x-4">
                    <button id="cancelDeleteBtn" class="px-8 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">Cancel</button>
                    <form id="deleteForm" action="" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-8 py-2 font-semibold text-white bg-red-600 rounded-lg hover:bg-red-700">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-5 right-5 bg-green-500 text-white py-3 px-6 rounded-lg shadow-lg opacity-0 transform translate-y-10 transition-all duration-300 z-50">
        <p id="toastMessage"></p>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // --- Tab Navigation ---
            const tabs = document.querySelectorAll('.tab-link');
            const contents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();

                    tabs.forEach(item => {
                        item.classList.remove('tab-active');
                        item.classList.add('tab-inactive');
                    });

                    this.classList.add('tab-active');
                    this.classList.remove('tab-inactive');

                    const targetId = this.id.replace('tab-', 'content-');
                    contents.forEach(content => {
                        content.classList.remove('tab-content-active');
                    });
                    document.getElementById(targetId).classList.add('tab-content-active');
                });
            });

            // --- Modal Handling ---
            const deleteConfirmModal = document.getElementById('deleteConfirmModal');
            function openModal(modal) {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modal.querySelector('.modal-content').classList.remove('scale-95');
            }
            function closeModal(modal) {
                modal.querySelector('.modal-content').classList.add('scale-95');
                modal.classList.add('opacity-0', 'pointer-events-none');
            }

            // --- Delete Confirmation ---
            const deleteForm = document.getElementById('deleteForm');
            window.showDeleteConfirm = function(id, url) {
                deleteForm.action = url;
                openModal(deleteConfirmModal);
            }
            document.getElementById('cancelDeleteBtn').addEventListener('click', () => closeModal(deleteConfirmModal));
            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !deleteConfirmModal.classList.contains('pointer-events-none')) {
                    closeModal(deleteConfirmModal);
                }
            });

            // --- Search Functionality ---
            const searchInput = document.getElementById('searchInput');
            const tableBody = document.getElementById('subscriberTableBody');
            const rows = tableBody.getElementsByTagName('tr');
            searchInput.addEventListener('keyup', function() {
                const filter = searchInput.value.toLowerCase();
                for (let i = 0; i < rows.length; i++) {
                    let emailCell = rows[i].getElementsByTagName('td')[1];
                    if (emailCell) {
                        rows[i].style.display = (emailCell.textContent || emailCell.innerText).toLowerCase().includes(filter) ? "" : "none";
                    }
                }
            });

            // --- Toast Notification ---
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            function showToast(message, bgColor = 'bg-green-500') {
                toastMessage.textContent = message;
                toast.className = toast.className.replace(/bg-\w+-\d+/, bgColor);
                toast.classList.remove('opacity-0', 'translate-y-10');
                setTimeout(() => { toast.classList.add('opacity-0', 'translate-y-10'); }, 4000);
            }
            @if(session('success'))
                showToast("{{ session('success') }}");
            @endif
            @if(session('error'))
                showToast("{{ session('error') }}", 'bg-red-500');
            @endif
        });
    </script>
    @endpush
</x-app-layout>
