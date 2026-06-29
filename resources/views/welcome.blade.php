<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexTask PM | Mission Control</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --slate-900: #0f172a;
            --slate-800: #1e293b;
            --teal-500: #14b8a6;
            --teal-400: #2dd4bf;
        }

        body {
            background-color: var(--slate-900);
            font-family: 'Outfit', sans-serif;
            color: white;
            overflow-x: hidden;
        }

        .mono { font-family: 'JetBrains Mono', monospace; }

        .technical-grid {
            background-image: 
                linear-gradient(rgba(20, 184, 166, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(20, 184, 166, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
        }

        .glow-teal {
            box-shadow: 0 0 20px rgba(20, 184, 166, 0.3);
        }

        .hero-gradient {
            background: radial-gradient(circle at 50% 50%, rgba(20, 184, 166, 0.1) 0%, transparent 70%);
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .animate-float { animation: float 4s ease-in-out infinite; }

        .btn-glow:hover {
            box-shadow: 0 0 15px var(--teal-500);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="technical-grid min-h-screen">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 glass-card border-b border-white/5 py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-teal-500 rounded flex items-center justify-center font-bold text-slate-900">N</div>
                <span class="text-xl font-bold tracking-tighter mono">NEXTASK<span class="text-teal-500">_PM</span></span>
            </div>
            <div class="hidden md:flex space-x-8 text-sm font-medium uppercase tracking-widest text-slate-400">
                <a href="#features" class="hover:text-teal-400 transition">Protocols</a>
                <a href="#about" class="hover:text-teal-400 transition">Mainframe</a>
                <a href="{{ route('login') }}" class="hover:text-white transition">Admin_Auth</a>
            </div>
            <div class="flex items-center space-x-4">
                @if (Route::has('login'))
                    @auth
                        @php
                            $dashboardRoute = auth()->user()->role->slug . '.dashboard';
                        @endphp
                        <a href="{{ route($dashboardRoute) }}" class="px-6 py-2 bg-teal-500 text-slate-900 font-bold rounded hover:bg-teal-400 transition btn-glow">DASHBOARD</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold hover:text-teal-400 transition">LOGIN</a>
                        <a href="{{ route('register') }}" class="px-6 py-2 border border-teal-500 text-teal-500 font-bold rounded hover:bg-teal-500/10 transition">RECRUIT</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 hero-gradient">
        <div class="container mx-auto px-6 text-center">
            <div class="inline-block px-4 py-1.5 mb-6 glass-card rounded-full border border-teal-500/30">
                <span class="text-xs font-bold text-teal-500 uppercase tracking-widest mono">Uplink Stable // System Version 1.2.0</span>
            </div>
            <h1 class="text-5xl md:text-7xl font-bold mb-8 leading-tight tracking-tight">
                MISSION CONTROL FOR THE <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-emerald-500 underline decoration-teal-500/30">FUTURE ENGINEER</span>
            </h1>
            <p class="text-slate-400 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed font-light">
                Secure your workspace, synchronize your team, and dominate your milestones with the NextTask high-fidelity project management ecosystem.
            </p>
            <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-6">
                <a href="{{ route('register') }}" class="w-full md:w-auto px-10 py-4 bg-teal-500 text-slate-900 text-lg font-bold rounded-lg btn-glow transition">INITIALIZE WORKSPACE</a>
                <button class="w-full md:w-auto px-10 py-4 glass-card text-lg font-semibold rounded-lg hover:border-teal-500/50 transition">VIEW DOCUMENTATION</button>
            </div>
        </div>
        
        <!-- UI Mockup Preview -->
        <div class="mt-20 container mx-auto px-6 animate-float">
            <div class="glass-card rounded-2xl p-4 shadow-2xl border border-white/10 max-w-5xl mx-auto overflow-hidden">
                <div class="flex items-center space-x-2 mb-4 px-2">
                    <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500/50"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500/50"></div>
                    <div class="ml-4 h-4 w-64 bg-slate-800 rounded"></div>
                </div>
                <div class="grid grid-cols-12 gap-4 h-96">
                    <div class="col-span-3 bg-slate-800/50 rounded-lg p-4">
                        <div class="space-y-3">
                            <div class="h-3 w-3/4 bg-white/5 rounded"></div>
                            <div class="h-3 w-1/2 bg-white/5 rounded"></div>
                            <div class="h-8 w-full bg-teal-500/10 border border-teal-500/20 rounded"></div>
                        </div>
                    </div>
                    <div class="col-span-9 bg-slate-900/50 rounded-lg p-6 flex items-center justify-center border border-white/5">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-teal-500/10 rounded-full flex items-center justify-center mb-4 mx-auto border border-teal-500/20">
                                <svg class="w-8 h-8 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <span class="text-sm font-bold text-teal-500 mono tracking-tighter">DATA STREAM ACTIVE</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="py-24 bg-slate-950/50 border-t border-white/5">
        <div class="container mx-auto px-6">
            <div class="flex flex-col items-center text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold mb-4">ENGINEERING PROTOCOLS</h2>
                <div class="w-20 h-1 bg-teal-500 rounded"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass-card p-8 rounded-2xl group hover:border-teal-500/50 transition">
                    <div class="w-14 h-14 bg-teal-500/10 rounded-xl flex items-center justify-center mb-6 border border-teal-500/20 group-hover:bg-teal-500 transition">
                        <svg class="w-8 h-8 text-teal-500 group-hover:text-slate-900 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 mono italic">MATRIX_MESSENGER</h3>
                    <p class="text-slate-400 font-light">Real-time team synchronization with @mentions and file uplink capabilities.</p>
                </div>

                <!-- Feature 2 -->
                <div class="glass-card p-8 rounded-2xl group hover:border-teal-500/50 transition">
                    <div class="w-14 h-14 bg-teal-500/10 rounded-xl flex items-center justify-center mb-6 border border-teal-500/20 group-hover:bg-teal-500 transition">
                        <svg class="w-8 h-8 text-teal-500 group-hover:text-slate-900 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 mono italic">MAINFRAME_ANALYTICS</h3>
                    <p class="text-slate-400 font-light">High-fidelity data telemetry to track project health and team velocity in real-time.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass-card p-8 rounded-2xl group hover:border-teal-500/50 transition">
                    <div class="w-14 h-14 bg-teal-500/10 rounded-xl flex items-center justify-center mb-6 border border-teal-500/20 group-hover:bg-teal-500 transition">
                        <svg class="w-8 h-8 text-teal-500 group-hover:text-slate-900 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 mono italic">KANBAN_CONTROL</h3>
                    <p class="text-slate-400 font-light">Interactive drag-and-drop task management optimized for engineering workflows.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-white/5 text-center">
        <div class="container mx-auto px-6">
            <p class="text-sm text-slate-500 mono mb-4 uppercase tracking-widest">System_Active // Secured By High Fidelity Encryption</p>
            <div class="flex justify-center space-x-6 text-slate-400 mb-8">
                <a href="#" class="hover:text-teal-500 transition">GITHUB</a>
                <a href="#" class="hover:text-teal-500 transition">DOCUMENTATION</a>
                <a href="#" class="hover:text-teal-500 transition">MAIN_DASHBOARD</a>
            </div>
            <p class="text-xs text-slate-600">&copy; {{ date('Y') }} NEX_TASK PM. ALL PROTOCOLS RESERVED.</p>
        </div>
    </footer>
</body>
</html>
