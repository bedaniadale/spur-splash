{{-- Main Dashboard - Refactored with Partials --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Subscriber Dashboard') }}
        </h2>
    </x-slot>

    {{-- Direct include (no @push) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .tab-link { transition: all 0.2s ease-in-out; border-left: 4px solid transparent; }
        .tab-active { background-color: #eef2ff; border-left-color: #4f46e5; color: #4f46e5; }
        .tab-link:not(.tab-active):hover { background-color: #f3f4f6; border-left-color: #d1d5db; }
        .tab-content { display: none !important; }
        .tab-content-active { display: block !important; }
        .modal { transition: opacity 0.25s ease; }
        .modal-content { transition: all 0.25s ease; }
    </style>

    <div class="py-12 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden">
                <div class="flex">
                    <!-- Vertical Tabs Navigation -->
                    <div class="w-1/4 bg-white border-r border-gray-200 p-4">
                        <nav class="space-y-1">
                            <a href="#subscribers" id="tab-subscribers" class="tab-link flex items-center px-4 py-3 font-semibold text-gray-600 tab-active" data-target="content-subscribers">
                                <i class="fas fa-users w-6 text-center mr-3"></i> Subscribers
                            </a>
                            <a href="#sender" id="tab-sender" class="tab-link flex items-center px-4 py-3 font-semibold text-gray-600" data-target="content-sender">
                                <i class="fas fa-paper-plane w-6 text-center mr-3"></i> Email Sender
                            </a>
                            <a href="#sent" id="tab-sent" class="tab-link flex items-center px-4 py-3 font-semibold text-gray-600" data-target="content-sent">
                                <i class="fas fa-history w-6 text-center mr-3"></i> Sent Emails
                            </a>
                        </nav>
                    </div>

                    <!-- Tab Content -->
                    <div class="w-3/4 p-8">
                        {{-- Include the partial file for each tab's content --}}
                        @include('admin.partials._subscribers-tab')
                        @include('admin.partials._sender-tab')
                        @include('admin.partials._sent-tab')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmModal" class="modal fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center p-4 opacity-0 pointer-events-none z-50" aria-hidden="true">
        <div class="modal-content bg-white rounded-xl shadow-2xl w-full max-w-md transform scale-95">
            <div class="p-8 text-center">
                <div class="text-red-500 text-4xl mb-4"><i class="fas fa-exclamation-triangle"></i></div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Are you sure?</h4>
                <p class="text-gray-600 mb-6">This action cannot be undone. The subscriber will be permanently deleted.</p>
                <div class="flex justify-center space-x-4">
                    <button id="cancelDeleteBtn" class="px-8 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300" type="button">Cancel</button>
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

    {{-- Inline script (no @push) --}}
    <script>
        (function () {
            // --- Tab Navigation ---
            const tabs = document.querySelectorAll('.tab-link');
            const contents = document.querySelectorAll('.tab-content');

            function activateTab(tabEl) {
                // Deactivate all
                tabs.forEach(t => t.classList.remove('tab-active'));
                contents.forEach(c => c.classList.remove('tab-content-active'));

                // Activate selected
                tabEl.classList.add('tab-active');
                const targetId = tabEl.dataset.target;
                const panel = document.getElementById(targetId);
                if (panel) panel.classList.add('tab-content-active');
            }

            // Click handlers
            tabs.forEach(tab => {
                tab.addEventListener('click', function (e) {
                    e.preventDefault();
                    activateTab(this);
                    // Update hash for deep-linking
                    const hash = this.getAttribute('href') || '';
                    if (hash) history.replaceState(null, '', hash);
                });
            });

            // Deep-linking on load via hash (#subscribers | #sender | #sent)
            const hash = window.location.hash.replace('#', '');
            const hashMap = {
                'subscribers': 'tab-subscribers',
                'sender': 'tab-sender',
                'sent': 'tab-sent'
            };
            if (hash && hashMap[hash]) {
                const tabToOpen = document.getElementById(hashMap[hash]);
                if (tabToOpen) activateTab(tabToOpen);
            }

            // --- Modal Handling ---
            const deleteConfirmModal = document.getElementById('deleteConfirmModal');
            const deleteForm = document.getElementById('deleteForm');

            function openModal(modal) {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modal.setAttribute('aria-hidden', 'false');
                modal.querySelector('.modal-content').classList.remove('scale-95');
            }
            function closeModal(modal) {
                modal.querySelector('.modal-content').classList.add('scale-95');
                modal.classList.add('opacity-0', 'pointer-events-none');
                modal.setAttribute('aria-hidden', 'true');
            }

            window.showDeleteConfirm = function (id, url) {
                deleteForm.action = url;
                openModal(deleteConfirmModal);
            };
            document.getElementById('cancelDeleteBtn').addEventListener('click', () => closeModal(deleteConfirmModal));
            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !deleteConfirmModal.classList.contains('pointer-events-none')) {
                    closeModal(deleteConfirmModal);
                }
            });

            // --- Search Functionality ---
            const searchInput = document.getElementById('searchInput');
            const tableBody = document.getElementById('subscriberTableBody');
            const rows = tableBody ? tableBody.getElementsByTagName('tr') : [];

            if (searchInput && rows) {
                searchInput.addEventListener('keyup', function () {
                    const filter = searchInput.value.toLowerCase();
                    for (let i = 0; i < rows.length; i++) {
                        let emailCell = rows[i].getElementsByTagName('td')[1];
                        if (emailCell) {
                            rows[i].style.display = (emailCell.textContent || emailCell.innerText).toLowerCase().includes(filter) ? "" : "none";
                        }
                    }
                });
            }

            // --- Toast Notification ---
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            function showToast(message, bgColor = 'bg-green-500') {
                if (!toast) return;
                toastMessage.textContent = message;

                // remove existing bg-* class if any
                toast.className = toast.className.replace(/bg-(?:red|green|blue|yellow)-\d{3}/g, '').trim();
                toast.classList.add(bgColor);
                toast.classList.remove('opacity-0', 'translate-y-10');
                setTimeout(() => { toast.classList.add('opacity-0', 'translate-y-10'); }, 4000);
            }

            @if(session('success'))
                showToast(@json(session('success')), 'bg-green-500');
            @endif
            @if(session('error'))
                showToast(@json(session('error')), 'bg-red-500');
            @endif
        })();
    </script>
</x-app-layout>
