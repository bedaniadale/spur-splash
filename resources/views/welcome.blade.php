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
        /* Define a more fluid blob animation */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }

        /* Initial state for entry animation */
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.8s ease-out forwards;
        }

        /* Styling for the phone slideshow transitions */
        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transform: scale(1.05);
            transition: opacity 0.8s ease-in-out, transform 0.8s ease-in-out;
            pointer-events: none;
        }
        .slide.active {
            opacity: 1;
            transform: scale(1);
            pointer-events: auto;
        }

        /* Styling for the features section transitions */
        .feature-pane {
            display: none; /* Hide panes by default */
        }
        .feature-pane.active {
            display: block; /* Show active pane */
            animation: fade-in-up 0.5s ease-out forwards;
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-900 text-white">
    <div class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden p-4 py-16">

        <div class="absolute top-0 -left-4 w-72 h-72 md:w-96 md:h-96 bg-cyan-500 rounded-full mix-blend-screen filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-20 -right-4 w-72 h-72 md:w-96 md:h-96 bg-blue-600 rounded-full mix-blend-screen filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 md:w-96 md:h-96 bg-purple-600 rounded-full mix-blend-screen filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>

        <div class="relative z-10 w-full max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-center mb-24 md:mb-32">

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

                <div class="flex justify-center items-center animate-fade-in-up" style="animation-delay: 200ms;">
                    <div class="relative mx-auto bg-gradient-to-br from-gray-900 to-gray-800 border-[14px] border-gray-800 rounded-[2.5rem] h-[600px] w-[300px] shadow-2xl shadow-blue-500/10">
                        <div class="w-[148px] h-[18px] bg-gray-800 top-0 rounded-b-[1rem] left-1/2 -translate-x-1/2 absolute"></div>
                        <div class="h-[46px] w-[3px] bg-gray-800 absolute -left-[17px] top-[124px] rounded-l-lg"></div>
                        <div class="h-[46px] w-[3px] bg-gray-800 absolute -left-[17px] top-[178px] rounded-l-lg"></div>
                        <div class="h-[64px] w-[3px] bg-gray-800 absolute -right-[17px] top-[142px] rounded-r-lg"></div>
                        <div class="rounded-[2rem] overflow-hidden w-full h-full bg-black relative shadow-inner-strong">
                            <div id="slideshow-container" class="relative w-full h-full">
                                <div class="slide active"><img src="{{asset('images/screenshot1.png')}}" class="w-full h-full object-cover" alt="App user profile screen"></div>
                                <div class="slide"><img src="{{asset('images/screenshot2.png')}}" class="w-full h-full object-cover" alt="App event discovery map screen"></div>
                                <div class="slide"><img src="{{asset('images/screenshot3.png')}}" class="w-full h-full object-cover" alt="App activity feed screen"></div>
                                <div class="slide"><img src="{{asset('images/screenshot4.png')}}" class="w-full h-full object-cover" alt="App chat and messaging screen"></div>
                                <div class="slide"><img src="{{asset('images/screenshot5.png')}}" class="w-full h-full object-cover" alt="App create event screen"></div>
                                <div class="slide"><img src="{{asset('images/screenshot6.png')}}" class="w-full h-full object-cover" alt="App notification and settings screen"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-slate-100 mb-4">How SPUR Works</h2>
                <p class="text-lg text-slate-400 max-w-2xl mx-auto mb-12 md:mb-16">An all-in-one platform to connect with athletes, organize games, and stay active.</p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
                    <div class="flex flex-row md:flex-col gap-4 justify-center md:justify-start" id="feature-tabs">
                        <button data-target="feature-1" class="feature-tab text-left w-full p-4 rounded-lg border-2 border-transparent transition-all">
                            <h3 class="font-bold text-xl">Find Your Match</h3>
                            <p class="text-slate-400 text-sm">Connect with players at your skill level.</p>
                        </button>
                        <button data-target="feature-2" class="feature-tab text-left w-full p-4 rounded-lg border-2 border-transparent transition-all">
                            <h3 class="font-bold text-xl">Discover Events</h3>
                            <p class="text-slate-400 text-sm">Find local games, matches, and classes.</p>
                        </button>
                        <button data-target="feature-3" class="feature-tab text-left w-full p-4 rounded-lg border-2 border-transparent transition-all">
                            <h3 class="font-bold text-xl">Build Your Squad</h3>
                            <p class="text-slate-400 text-sm">Create teams and chat with friends.</p>
                        </button>
                    </div>

                    <div class="md:col-span-2 bg-slate-800/50 p-8 rounded-xl min-h-[250px] text-left">
                        <div id="feature-1" class="feature-pane">
                            <h4 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-300 to-blue-400 mb-3">Skill-Based Matchmaking</h4>
                            <p class="text-slate-300">Our smart algorithm helps you find the perfect opponent or partner. Whether you're a beginner looking for a friendly game or a pro seeking a challenge, SPUR ensures fair and enjoyable competition by matching you with users of a similar skill level.</p>
                        </div>
                        <div id="feature-2" class="feature-pane">
                             <h4 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-300 to-blue-400 mb-3">Live Event Map</h4>
                            <p class="text-slate-300">Explore a map of your local area to find pickup games, group runs, yoga classes, and other sporting events happening right now. Filter by sport, time, and skill level to instantly jump into the action or plan your week ahead.</p>
                        </div>
                        <div id="feature-3" class="feature-pane">
                            <h4 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-300 to-blue-400 mb-3">Integrated Team & Chat</h4>
                            <p class="text-slate-300">Organize your sports life effortlessly. Create permanent squads for your regular team, or temporary groups for a single event. Use the integrated chat to coordinate schedules, discuss tactics, and build camaraderie with your fellow athletes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-4 right-4 text-sm text-slate-500 z-20">
            @auth
                <a href="{{ route('dashboard') }}" class="font-semibold text-slate-400 hover:text-white transition-colors duration-300 focus:outline focus:outline-2 focus:rounded-sm focus:outline-cyan-500">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="font-semibold text-slate-400 hover:text-white transition-colors duration-300 focus:outline focus:outline-2 focus:rounded-sm focus:outline-cyan-500">Admin Login</a>
            @endauth
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Phone Slideshow Logic
            const slides = document.querySelectorAll('.slide');
            if (slides.length > 0) {
                let currentSlide = 0;
                setInterval(() => {
                    slides[currentSlide].classList.remove('active');
                    currentSlide = (currentSlide + 1) % slides.length;
                    slides[currentSlide].classList.add('active');
                }, 3500);
            }

            // Features Section Logic
            const tabs = document.querySelectorAll('.feature-tab');
            const panes = document.querySelectorAll('.feature-pane');
            const activeTabClasses = ['bg-slate-800', 'border-slate-700'];
            const inactiveTabClasses = ['hover:bg-slate-800/50'];

            function activateTab(tab) {
                // Deactivate all tabs
                tabs.forEach(t => {
                    t.classList.remove(...activeTabClasses);
                    t.classList.add(...inactiveTabClasses);
                });
                // Deactivate all panes
                panes.forEach(pane => pane.classList.remove('active'));

                // Activate the clicked tab
                tab.classList.add(...activeTabClasses);
                tab.classList.remove(...inactiveTabClasses);

                // Activate the corresponding pane
                const targetPaneId = tab.getAttribute('data-target');
                const targetPane = document.getElementById(targetPaneId);
                if (targetPane) {
                    targetPane.classList.add('active');
                }
            }

            // Set initial state
            if (tabs.length > 0) {
                activateTab(tabs[0]);
            }

            // Add click listeners
            tabs.forEach(tab => {
                tab.addEventListener('click', () => activateTab(tab));
            });
        });
    </script>
</body>
</html>
