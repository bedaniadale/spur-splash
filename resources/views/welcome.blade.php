<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPUR - Connect Through Sport</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Custom scrollbar for a polished look */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #334155; }

        /* More fluid and continuous blob animation */
        @keyframes blob {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            25% { transform: translate(40px, -60px) scale(1.15); }
            50% { transform: translate(-30px, 30px) scale(0.9); }
            75% { transform: translate(20px, -40px) scale(1.1); }
        }

        /* General fade-in-up animation for elements */
        @keyframes fade-in-up {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            opacity: 0; /* Start hidden */
            animation: fade-in-up 0.8s ease-out forwards;
        }

        /* Styling for the features section inside the modal */
        .feature-pane { display: none; }
        .feature-pane.active {
            display: block;
            animation: fade-in-up 0.6s ease-out forwards;
        }
        .feature-tab.active {
            background-color: #1e293b; /* slate-800 */
            border-color: #38bdf8; /* sky-400 */
        }

        /* Screenshot Showcase Styling */
        .screenshot-gallery {
            display: flex;
            justify-content: center;
            align-items: center;
            perspective: 1200px;
            height: 600px;
        }
        .screenshot-card {
            position: absolute;
            width: 280px;
            height: 560px;
            border-radius: 2.5rem;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            transition: transform 0.7s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.7s ease;
            background-color: #1e293b;
            border: 10px solid #0f172a;
        }
        .screenshot-card img {
            width: 100%;
            height: 100%;
        }

        /* Modal styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(8px);
            z-index: 100;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease-in-out;
        }
        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }
        .modal-content {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.95);
            transition: transform 0.3s ease-in-out;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-overlay.active .modal-content {
            transform: translate(-50%, -50%) scale(1);
        }

        /* Responsive adjustments for mobile */
        @media (max-width: 768px) {
            .screenshot-gallery {
                height: 450px; /* Smaller height on mobile */
            }
            .screenshot-card {
                width: 200px; /* Smaller cards on mobile */
                height: 400px;
                border-width: 8px;
                border-radius: 2rem;
            }
        }

    </style>
</head>
<body class="font-sans antialiased bg-slate-900 text-white selection:bg-cyan-500/30">
    <div class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden p-4 py-16">

        <!-- Enhanced background blobs -->
        <div class="absolute top-0 -left-16 w-72 h-72 md:w-96 md:h-96 bg-cyan-500 rounded-full mix-blend-hard-light filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-20 -right-16 w-72 h-72 md:w-96 md:h-96 bg-blue-600 rounded-full mix-blend-hard-light filter blur-3xl opacity-20 animate-blob" style="animation-delay: 2s;"></div>
        <div class="absolute -bottom-16 left-20 w-72 h-72 md:w-96 md:h-96 bg-purple-600 rounded-full mix-blend-hard-light filter blur-3xl opacity-20 animate-blob" style="animation-delay: 4s;"></div>

        <div class="relative z-10 w-full max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-center">

                <div class="text-center md:text-left">
                    <div class="animate-fade-in-up" style="animation-delay: 100ms;">
                        <h1 class="text-6xl md:text-8xl font-bold bg-clip-text text-transparent bg-gradient-to-br from-cyan-300 via-blue-500 to-purple-500 mb-4 drop-shadow-lg">
                            SPUR
                        </h1>
                    </div>
                    <div class="animate-fade-in-up" style="animation-delay: 200ms;">
                        <h2 class="text-2xl md:text-3xl font-semibold text-slate-100 mb-4">Connect Through Sport.</h2>
                        <h3 class="text-xl md:text-2xl font-medium text-slate-300 mb-6">Train Together. Play Together.</h3>
                    </div>
                    <div class="animate-fade-in-up" style="animation-delay: 300ms;">
                        <p class="text-lg text-slate-400 mb-10">
                            Find your next game, running partner, or tennis match. SPUR is a location-based app that connects you with people who share your passion for sports and fitness. Match by skill, find local events, and build your squad.
                        </p>
                    </div>

                    <div class="animate-fade-in-up" style="animation-delay: 400ms;">
                        <form action="{{ route('subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto md:mx-0">
                            @csrf
                            <input type="email" name="email" placeholder="Enter your email to get notified" required
                                   class="flex-grow w-full px-5 py-3.5 rounded-lg bg-slate-800/70 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/50 transition-all duration-300 backdrop-blur-sm">
                            <button type="submit"
                                    class="bg-gradient-to-r from-cyan-400 to-blue-500 text-white font-bold px-8 py-3.5 rounded-lg hover:from-cyan-500 hover:to-blue-600 transition-all duration-300 transform hover:scale-105 shadow-lg shadow-cyan-500/20 hover:shadow-xl hover:shadow-cyan-400/40">
                                Notify Me
                            </button>
                        </form>
                    </div>

                    @if (session('success'))
                        <p class="mt-6 text-green-400 animate-fade-in-up" style="animation-delay: 500ms;">{{ session('success') }}</p>
                    @endif
                    @error('email')
                        <p class="mt-6 text-red-400 animate-fade-in-up" style="animation-delay: 500ms;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Screenshot Showcase -->
                <div id="screenshot-gallery" class="screenshot-gallery animate-fade-in-up" style="animation-delay: 200ms;">
                    <div class="screenshot-card"><img src="{{asset('images/screenshot1.png')}}" alt="App Screenshot 1"></div>
                    <div class="screenshot-card"><img src="{{asset('images/screenshot2.png')}}" alt="App Screenshot 2"></div>
                    <div class="screenshot-card"><img src="{{asset('images/screenshot3.png')}}" alt="App Screenshot 3"></div>
                    <div class="screenshot-card"><img src="{{asset('images/screenshot4.png')}}" alt="App Screenshot 4"></div>
                    <div class="screenshot-card"><img src="{{asset('images/screenshot5.png')}}" alt="App Screenshot 5"></div>
                    <div class="screenshot-card"><img src="{{asset('images/screenshot6.png')}}" alt="App Screenshot 6"></div>
                </div>
            </div>
        </div>

        <!-- "How it Works" Button -->
        <button id="open-details-btn" class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 px-6 py-3 bg-slate-800/50 border border-slate-700 rounded-full text-slate-300 font-semibold backdrop-blur-sm hover:bg-slate-700/70 hover:text-white transition-all transform hover:scale-105 animate-fade-in-up" style="animation-delay: 600ms;">
            How SPUR Works
        </button>

    </div>

    <!-- Details Modal -->
    <div id="details-modal" class="modal-overlay">
        <div class="modal-content w-full max-w-6xl bg-slate-900/80 backdrop-blur-xl border border-slate-700 rounded-2xl shadow-2xl p-8">
            <button id="close-details-btn" class="absolute top-6 right-6 z-50 text-slate-400 hover:text-white transition-transform hover:rotate-90">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-slate-100 mb-4">How SPUR Works</h2>
                <p class="text-lg text-slate-400 max-w-3xl mx-auto mb-12 md:mb-16">An all-in-one platform to connect with athletes, organize games, and stay active. We give you the tools to take your game to the next level.</p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
                    <div class="flex flex-row md:flex-col gap-4 justify-center md:justify-start" id="feature-tabs">
                        <button data-target="feature-1" class="feature-tab text-left w-full p-5 rounded-xl border-2 border-transparent transition-all">
                            <div class="flex items-center gap-4">
                                <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <div><h3 class="font-bold text-xl">Find Your Match</h3><p class="text-slate-400 text-sm">Connect with players at your skill level.</p></div>
                            </div>
                        </button>
                        <button data-target="feature-2" class="feature-tab text-left w-full p-5 rounded-xl border-2 border-transparent transition-all">
                             <div class="flex items-center gap-4">
                                <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <div><h3 class="font-bold text-xl">Discover Events</h3><p class="text-slate-400 text-sm">Find local games, matches, and classes.</p></div>
                            </div>
                        </button>
                        <button data-target="feature-3" class="feature-tab text-left w-full p-5 rounded-xl border-2 border-transparent transition-all">
                             <div class="flex items-center gap-4">
                                <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2V7a2 2 0 012-2h2m8-4H5a2 2 0 00-2 2v10a2 2 0 002 2h11l4 4V7a2 2 0 00-2-2z"></path></svg>
                                <div><h3 class="font-bold text-xl">Build Your Squad</h3><p class="text-slate-400 text-sm">Create teams and chat with friends.</p></div>
                            </div>
                        </button>
                    </div>

                    <div class="md:col-span-2 bg-slate-800/50 p-8 rounded-xl min-h-[250px] text-left mt-8 md:mt-0">
                        <div id="feature-1" class="feature-pane"><h4 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-300 to-blue-400 mb-3">Skill-Based Matchmaking</h4><p class="text-slate-300">Our smart algorithm helps you find the perfect opponent or partner. Whether you're a beginner looking for a friendly game or a pro seeking a challenge, SPUR ensures fair and enjoyable competition by matching you with users of a similar skill level.</p></div>
                        <div id="feature-2" class="feature-pane"><h4 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-300 to-blue-400 mb-3">Live Event Map</h4><p class="text-slate-300">Explore a map of your local area to find pickup games, group runs, yoga classes, and other sporting events happening right now. Filter by sport, time, and skill level to instantly jump into the action or plan your week ahead.</p></div>
                        <div id="feature-3" class="feature-pane"><h4 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-300 to-blue-400 mb-3">Integrated Team & Chat</h4><p class="text-slate-300">Organize your sports life effortlessly. Create permanent squads for your regular team, or temporary groups for a single event. Use the integrated chat to coordinate schedules, discuss tactics, and build camaraderie with your fellow athletes.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Screenshot Card Gallery ---
            const gallery = document.getElementById('screenshot-gallery');
            if(gallery) {
                const cards = gallery.querySelectorAll('.screenshot-card');
                let currentIndex = 0;

                function updateGallery() {
                    const isMobile = window.innerWidth < 768;
                    const spread = isMobile ? 100 : 120; // Horizontal distance for side cards

                    cards.forEach((card, index) => {
                        const offset = (index - currentIndex + cards.length) % cards.length;
                        const isCenter = offset === 0;

                        // This calculation determines if a card is to the left (-1), center (0), or right (1)
                        let displayIndex = offset;
                        if (offset > cards.length / 2) {
                            displayIndex = offset - cards.length;
                        }

                        // Hide cards that are far from the center
                        if (Math.abs(displayIndex) > 1) {
                            card.style.opacity = '0';
                            card.style.transform = `translateX(${displayIndex * spread}px) scale(0.5)`;
                        } else {
                            // Style for center, left, and right cards
                            card.style.transform = `
                                translateX(${displayIndex * spread}px)
                                scale(${isCenter ? 1 : 0.7})
                                translateZ(${isCenter ? '0px' : '-150px'})
                            `;
                            card.style.opacity = isCenter ? '1' : '0.2'; // Low opacity for side cards
                            card.style.zIndex = isCenter ? cards.length : cards.length - 1;
                        }
                    });
                }

                setInterval(() => {
                    currentIndex = (currentIndex + 1) % cards.length;
                    updateGallery();
                }, 3000);

                updateGallery();
                window.addEventListener('resize', updateGallery); // Update on resize for mobile
            }

            // --- Details Modal Logic ---
            const modal = document.getElementById('details-modal');
            const openBtn = document.getElementById('open-details-btn');
            const closeBtn = document.getElementById('close-details-btn');

            if(modal && openBtn && closeBtn) {
                openBtn.addEventListener('click', () => modal.classList.add('active'));
                closeBtn.addEventListener('click', () => modal.classList.remove('active'));
            }

            // --- Features Section Logic (inside modal) ---
            const tabs = document.querySelectorAll('.feature-tab');
            const panes = document.querySelectorAll('.feature-pane');

            function activateTab(tab) {
                tabs.forEach(t => t.classList.remove('active'));
                panes.forEach(pane => pane.classList.remove('active'));

                tab.classList.add('active');
                const targetPane = document.getElementById(tab.dataset.target);
                if (targetPane) {
                    targetPane.classList.add('active');
                }
            }

            if (tabs.length > 0) {
                activateTab(tabs[0]);
                tabs.forEach(tab => {
                    tab.addEventListener('click', () => activateTab(tab));
                });
            }
        });
    </script>
</body>
</html>
