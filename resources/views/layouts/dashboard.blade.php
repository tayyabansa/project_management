<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="height: 100%;">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NexTask PM - @yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=JetBrains+Mono:wght@400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        slate: {
                            950: '#0F172A',
                            900: '#1E293B',
                            800: '#334155',
                            700: '#475569',
                            200: '#E2E8F0',
                            100: '#F1F5F9',
                            50: '#F8FAFC'
                        },
                        teal: {
                            400: '#2DD4BF',
                            500: '#14B8A6',
                            600: '#0D9488'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #F8FAFC;
            color: #0F172A;
            height: 100%;
            margin: 0;
            overflow-x: hidden;
        }

        .technical-grid {
            background-size: 40px 40px;
            background-image:
                linear-gradient(to right, rgba(15, 23, 42, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, 0.03) 1px, transparent 1px);
        }

        .sharp-card {
            background: white;
            border: 1px solid #E2E8F0;
            position: relative;
            transition: 0.3s;
        }

        .sharp-card::after {
            content: '';
            position: absolute;
            top: -1px;
            right: -1px;
            width: 12px;
            height: 12px;
            border-top: 2px solid rgba(20, 184, 166, 0.3);
            border-right: 2px solid rgba(20, 184, 166, 0.3);
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 24px;
            font-size: 11px;
            font-family: 'JetBrains Mono', monospace;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #64748B;
            transition: 0.2s;
            border-right: 4px solid transparent;
            text-decoration: none;
        }

        .sidebar-link:hover {
            color: #0D9488;
            background: #F1F5F9;
        }

        .sidebar-link.active {
            color: #0D9488;
            background: white;
            border-right-color: #14B8A6;
            font-weight: bold;
        }

        .sidebar-link i {
            width: 20px;
            text-align: center;
            font-size: 14px;
        }

        .input-technical {
            background: white;
            border: 1px solid #E2E8F0;
            padding: 14px 20px;
            font-size: 13px;
            outline: none;
            transition: 0.2s;
            width: 100%;
            font-family: 'JetBrains Mono', monospace;
            border-radius: 0;
        }

        .input-technical:focus {
            border-color: #14B8A6;
            box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.08);
            background: #fafafa;
        }

        select.input-technical {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='激19l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1rem;
        }

        .btn-technical {
            background: #0F172A;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 14px 24px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: none;
            cursor: pointer;
            font-family: 'Outfit', sans-serif;
            font-size: 11px;
        }

        .btn-technical:hover {
            background: #14B8A6;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(20, 184, 166, 0.15);
        }

        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: #F8FAFC;
        }

        ::-webkit-scrollbar-thumb {
            background: #E2E8F0;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #14B8A6;
        }

        .login-visual-grid {
            background-image:
                radial-gradient(circle at 2px 2px, rgba(20, 184, 166, 0.15) 1px, transparent 0);
            background-size: 24px 24px;
        }
    </style>
</head>

<body class="technical-grid flex h-screen overflow-hidden" x-data="{ mobileMenuOpen: false, ...globalChatTracker() }">


    <!-- Mobile Backdrop -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" @click="mobileMenuOpen = false"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden">
    </div>

    <!-- Sidebar -->
    <aside :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 w-72 border-r border-slate-200 flex flex-col bg-slate-50 z-50 transition-transform duration-300 ease-in-out lg:static lg:inset-auto">
        <div class="p-8 border-b border-slate-200 bg-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-slate-900 flex items-center justify-center">
                    <i class="fa-solid fa-bolt-lightning text-teal-400 text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-black tracking-tighter text-slate-950 leading-none">NEX<span
                            class="text-teal-500">TASK</span></h1>
                    <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest mt-1 italic">Project Command
                    </p>
                </div>
            </div>
            <button @click="mobileMenuOpen = false" class="lg:hidden text-slate-400 hover:text-slate-900">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <nav class="flex-1 py-8 overflow-y-auto flex flex-col">
            <div class="px-8 mb-4 text-[10px] font-mono text-slate-400 uppercase tracking-[0.3em] font-bold">System
                Nodes</div>

            <a href="{{ route(auth()->user()->role->slug . '.dashboard') }}"
                @click="if(window.innerWidth < 1024) mobileMenuOpen = false"
                class="sidebar-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-microchip"></i>
                <span>Mainframe</span>
            </a>

            @if (auth()->user()->role->slug === 'admin')
                <a href="{{ route('admin.users.index') }}" @click="if(window.innerWidth < 1024) mobileMenuOpen = false"
                    class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users-rectangle"></i>
                    <span>Entities</span>
                </a>
            @endif

            <a href="{{ route(auth()->user()->role->slug . '.projects.index') }}"
                @click="if(window.innerWidth < 1024) mobileMenuOpen = false"
                class="sidebar-link {{ request()->routeIs('*.projects.*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i>
                <span>Modules</span>
            </a>

            <div class="px-8 mt-10 mb-4 text-[10px] font-mono text-slate-400 uppercase tracking-[0.3em] font-bold">
                Uplink Beta</div>

            <a href="{{ route('chat.index') }}" @click="if(window.innerWidth < 1024) mobileMenuOpen = false"
                class="sidebar-link {{ request()->routeIs('chat.*') ? 'active' : '' }} relative">
                <i class="fa-solid fa-message"></i>
                <span>Chat Link</span>
                
                <!-- Unread Dot Indicator -->
                <template x-if="unreadTotal > 0">
                    <span class="absolute right-6 w-2 h-2 bg-red-500 rounded-full animate-pulse shadow-[0_0_8px_rgba(239,68,68,0.6)]"></span>
                </template>
            </a>

            <a href="{{ route(auth()->user()->role->slug . '.tickets.index') }}"
                @click="if(window.innerWidth < 1024) mobileMenuOpen = false"
                class="sidebar-link {{ request()->routeIs('*.tickets.*') ? 'active' : '' }}">
                <i class="fa-solid fa-headset"></i>
                <span>Support Desk</span>
            </a>

            @if (auth()->user()->role->slug === 'admin')
                <a href="{{ route('admin.analytics.index') }}"
                    @click="if(window.innerWidth < 1024) mobileMenuOpen = false"
                    class="sidebar-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Analytics</span>
                </a>
            @endif
        </nav>

        <div class="p-6 border-t border-slate-200 bg-white">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 bg-slate-100 flex items-center justify-center border border-slate-200 overflow-hidden">
                    @if (auth()->user()->profile_image)
                        <img src="{{ Storage::url(auth()->user()->profile_image) }}"
                            class="w-full h-full object-cover">
                    @else
                        <i class="fa-solid fa-id-badge text-slate-600"></i>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-black text-slate-900 truncate uppercase tracking-tighter">
                        {{ auth()->user()->name }}</p>
                    <p class="text-[9px] font-mono text-teal-600 uppercase tracking-widest font-bold">
                        {{ auth()->user()->role->name }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors"
                        style="background: none; border: none; cursor: pointer;">
                        <i class="fa-solid fa-power-off"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
        <header
            class="h-20 border-b border-slate-200 bg-white shadow-sm flex items-center justify-between px-6 lg:px-10 z-[30] relative">
            <div class="flex items-center gap-4 lg:gap-6">
                <!-- Mobile Toggle -->
                <button @click="mobileMenuOpen = true"
                    class="lg:hidden w-10 h-10 flex items-center justify-center border border-slate-200 text-slate-500 hover:bg-slate-50">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="hidden lg:flex items-center gap-2">
                    <span class="w-2 h-2 bg-teal-500 rounded-full"></span>
                    <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-bold">Uplink
                        Active</span>
                </div>
                <div class="h-6 w-[1px] bg-slate-200 hidden lg:block"></div>
                <h2 class="text-sm lg:text-xl font-bold tracking-tight text-slate-900 uppercase italic truncate">
                    @yield('title')</h2>
            </div>
            <div class="flex items-center gap-3 lg:gap-6" x-data="notificationTray()" x-init="fetchLogs();
            setInterval(() => fetchLogs(), 30000)">
                <!-- Notification Bell -->
                <div class="relative">
                    <button @click="open = !open"
                        :class="{ 'text-teal-600 border-teal-200 bg-teal-50': count > 0 && open }"
                        class="w-8 h-8 lg:w-10 lg:h-10 flex items-center justify-center text-slate-400 hover:text-teal-600 border border-slate-200 hover:border-teal-200 transition-all relative"
                        style="background:none;">
                        <i class="fa-solid fa-bell text-sm"></i>
                        <template x-if="count > 0">
                            <span
                                class="absolute top-0 right-0 w-2 h-2 bg-orange-500 rounded-full border-2 border-white"></span>
                        </template>
                    </button>

                    <!-- Notifications Dropdown -->
                    <div x-show="open" @click.away="open = false" x-transition
                        class="absolute right-[-60px] lg:right-0 mt-4 w-72 lg:w-80 sharp-card shadow-2xl p-0 z-[100] bg-white border border-slate-200">
                        <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                            <div class="flex flex-col">
                                <h5 class="text-[10px] font-mono font-black text-slate-900 uppercase tracking-widest">
                                    Telemetry Stream</h5>
                                <span class="text-[9px] font-mono text-teal-600 italic"
                                    x-text="count + ' Active Nodes'"></span>
                            </div>
                            <template x-if="count > 0">
                                <button @click="clearNotifications()"
                                    class="text-[9px] font-mono text-slate-400 hover:text-red-500 uppercase tracking-widest border border-slate-200 px-2 py-1 hover:border-red-500/30 transition-all flex items-center gap-1">
                                    <i class="fa-solid fa-broom text-[8px]"></i>
                                    Purge
                                </button>
                            </template>
                        </div>
                        <div class="max-h-80 overflow-y-auto">
                            <template x-for="log in activities" :key="log.id">
                                <div class="p-4 border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                                    <div class="flex items-start gap-3">
                                        <div :class="log.type === 'success' ? 'bg-teal-50 text-teal-600' :
                                            'bg-slate-100 text-slate-400'"
                                            class="w-8 h-8 flex items-center justify-center border border-slate-100 shrink-0">
                                            <i :class="log.type === 'success' ? 'fa-circle-check' : 'fa-bolt-lightning'"
                                                class="fa-solid text-[10px]"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-[11px] text-slate-950 font-bold uppercase tracking-tighter truncate"
                                                x-text="log.user"></p>
                                            <p class="text-[10px] text-slate-400 lowercase font-mono leading-tight mt-0.5"
                                                x-text="log.description"></p>
                                            <p class="text-[8px] font-mono text-slate-300 mt-1 uppercase tracking-widest"
                                                x-text="log.time"></p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Settings Icon -->
                <a href="{{ route('profile.edit') }}"
                    class="w-8 h-8 lg:w-10 lg:h-10 flex items-center justify-center text-slate-400 hover:text-slate-900 border border-slate-200 hover:bg-slate-50 transition-all {{ request()->routeIs('profile.edit') ? 'border-teal-400 text-teal-600 bg-teal-50' : '' }}"
                    style="background:none;">
                    <i class="fa-solid fa-gear text-sm"></i>
                </a>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6 lg:p-10">
            @yield('content')
        </div>
    </main>    <script src="https://cdnjs.cloudflare.com/ajax/libs/pusher/8.3.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
    <script>
        window.Pusher = Pusher;
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: '{{ config('broadcasting.connections.reverb.key') }}',
            wsHost: '{{ config('broadcasting.connections.reverb.options.host') }}' || window.location.hostname,
            wsPort: {{ config('broadcasting.connections.reverb.options.port', 8080) }},
            wssPort: {{ config('broadcasting.connections.reverb.options.port', 8080) }},
            forceTLS: ('{{ config('broadcasting.connections.reverb.options.scheme', 'http') }}' === 'https'),
            enabledTransports: ['ws', 'wss'],
        });

        function globalChatTracker() {
            return {
                unreadTotal: 0,
                async init() {
                    await this.fetchCounts();
                    
                    window.Echo.private('chat')
                        .listen('MessageSent', (e) => {
                            if (e.user.name !== '{{ auth()->user()->name }}') {
                                // Only increment if we are NOT currently looking at this project's chat
                                if (typeof matrixChatData === 'undefined' || matrixChatData.projectId != e.project_id) {
                                    this.unreadTotal++;
                                    // Trigger local update if in chat view
                                    window.dispatchEvent(new CustomEvent('chat-message-received', { detail: e }));
                                }
                            }
                        })
                        .listen('MessagesRead', (e) => {
                            if (e.userId == '{{ auth()->id() }}') {
                                this.fetchCounts();
                                window.dispatchEvent(new CustomEvent('chat-messages-read', { detail: e }));
                            }
                        });
                },
                async fetchCounts() {
                    try {
                        let response = await fetch('{{ route('chat.unread') }}');
                        let data = await response.json();
                        this.unreadTotal = data.total;
                    } catch (e) { console.error("Global Uplink Failure"); }
                }
            }
        }

        function notificationTray() {
            return {
                open: false,
                count: 0,
                activities: [],
                async fetchLogs() {
                    try {
                        let response = await fetch('{{ route('notifications.latest') }}');
                        let data = await response.json();
                        this.count = data.count;
                        this.activities = data.activities;
                    } catch (error) {
                        console.error("Telemetry Link Failure:", error);
                    }
                },
                async clearNotifications() {
                    try {
                        let response = await fetch('{{ route('notifications.clear') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });

                        if (response.ok) {
                            this.fetchLogs();
                        }
                    } catch (error) {
                        console.error("Purge Protocol Failed:", error);
                    }
                }
            }
        }
    </script>

</body>

</html>
