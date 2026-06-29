@extends('layouts.dashboard')

@section('title', 'Matrix Messenger')

@section('content')
    <div class="flex flex-col lg:flex-row h-full lg:h-[calc(100vh-12rem)] gap-4 lg:gap-8" x-data="matrixChat({
        users: [
            @if ($project->client) { name: '{{ $project->client->name }}', role: 'Client' }, @endif
            @foreach ($project->developers as $u) { name: '{{ $u->name }}', role: 'Dev' }, @endforeach
        ]
    })"
        x-init="initChat()">
        <!-- Channel Sidebar -->
        <div class="w-full lg:w-80 flex flex-col gap-4 lg:gap-6 h-auto lg:h-full">
            <div class="sharp-card p-6 bg-slate-950 text-white overflow-hidden relative">
                <div class="login-visual-grid absolute inset-0 opacity-10"></div>
                <h3
                    class="text-[10px] font-mono text-teal-400 uppercase tracking-[0.4em] font-black italic mb-2 relative z-10">
                    Communications</h3>
                <h4 class="text-xl font-black uppercase tracking-tighter italic relative z-10">Active Nodes</h4>
                <i class="fa-solid fa-satellite absolute right-[-10px] bottom-[-10px] text-6xl text-white/5 -rotate-12"></i>
            </div>

            <div class="flex-1 sharp-card bg-white overflow-y-auto p-4 space-y-2">
                @forelse($projects as $proj)
                    <a href="{{ route('chat.index', $proj->id) }}"
                        class="flex items-center gap-4 p-4 transition-all {{ $project && $project->id === $proj->id ? 'bg-teal-50 border border-teal-200' : 'hover:bg-slate-50 border border-transparent' }}">
                        <div
                            class="w-10 h-10 {{ $project && $project->id === $proj->id ? 'bg-teal-500' : 'bg-slate-200' }} flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-folder-tree text-white text-xs"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p
                                class="text-xs font-black uppercase tracking-tighter truncate {{ $project && $project->id === $proj->id ? 'text-teal-900' : 'text-slate-900' }}">
                                {{ $proj->title }}
                            </p>
                            <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest truncate">Node_ID:
                                {{ $proj->id }}</p>
                        </div>

                        <!-- Unread Count Indicator -->
                        <template x-if="unreadCounts[{{ $proj->id }}] > 0">
                            <div
                                class="w-5 h-5 bg-red-500 rounded-full flex items-center justify-center animate-in zoom-in duration-300">
                                <span class="text-[9px] font-black text-white"
                                    x-text="unreadCounts[{{ $proj->id }}]"></span>
                            </div>
                        </template>
                    </a>
                @empty
                    <div class="py-10 text-center text-slate-300 italic text-[10px] font-mono uppercase">
                        No active modules
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Chat Area -->
        <div class="flex-1 flex flex-col sharp-card bg-white shadow-2xl overflow-hidden">
            @if ($project)
                <!-- Chat Search Bar (Hidden by Default) -->
                <div x-show="searchMode" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                    class="p-4 px-8 bg-slate-900 border-b border-teal-500/30 flex items-center gap-6 relative z-20 shadow-[0_4px_20px_-5px_rgba(20,184,166,0.1)]">
                    <i class="fa-solid fa-magnifying-glass text-teal-500 text-xs animate-pulse"></i>
                    <div class="flex-1 relative">
                        <input type="text" x-model="searchQuery" x-ref="searchInput" @keydown.escape="searchMode = false"
                            placeholder="SEARCH_STREAM_DATA_PACKETS..."
                            class="w-full bg-slate-950/50 border border-teal-500/20 text-teal-400 font-mono text-[10px] px-4 py-2 focus:ring-1 focus:ring-teal-500/50 focus:border-teal-500 outline-none placeholder:text-teal-900 uppercase tracking-widest transition-all">
                    </div>
                    <div class="flex items-center gap-4 shrink-0">
                        <div class="flex flex-col items-end">
                            <span
                                class="text-[7px] font-mono text-teal-500/50 uppercase leading-none mb-1">Status_Filter</span>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-mono text-teal-400 font-bold"
                                    x-text="filteredMessages.length"></span>
                                <span class="text-[8px] font-mono text-teal-500/80 uppercase">Matches_Found</span>
                            </div>
                        </div>
                        <button @click="searchMode = false"
                            class="w-8 h-8 flex items-center justify-center border border-teal-500/20 text-teal-500 hover:text-white hover:bg-red-500/20 hover:border-red-500/50 transition-all">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                </div>

                <!-- Chat Header -->
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-white relative z-10">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-slate-900 flex items-center justify-center">
                            <i class="fa-solid fa-microchip text-teal-400"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-slate-950 uppercase tracking-tighter italic">
                                {{ $project->title }}</h3>
                            <p class="text-[10px] font-mono text-teal-600 uppercase tracking-[0.2em] font-bold">Uplink
                                Status: Optimized</p>
                        </div>
                    </div>
                    <div class="flex -space-x-2">
                        @if ($project->client)
                            <div class="w-8 h-8 rounded-full border-2 border-white bg-slate-100 flex items-center justify-center overflow-hidden"
                                title="Client: {{ $project->client->name }}">
                                @if ($project->client->profile_image)
                                    <img src="{{ Storage::url($project->client->profile_image) }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <span
                                        class="text-[10px] font-black text-slate-400">{{ substr($project->client->name, 0, 1) }}</span>
                                @endif
                            </div>
                        @endif
                        @foreach ($project->developers as $u)
                            <div class="w-8 h-8 rounded-full border-2 border-white bg-slate-100 flex items-center justify-center overflow-hidden"
                                title="Developer: {{ $u->name }}">
                                @if ($u->profile_image)
                                    <img src="{{ Storage::url($u->profile_image) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-[10px] font-black text-slate-400">{{ substr($u->name, 0, 1) }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Messages Window -->
                <div class="flex-1 overflow-y-auto p-10 bg-slate-50/30 technical-grid space-y-4" id="chat-window">
                    <template x-for="msg in filteredMessages" :key="msg.id">
                        <div :class="msg.is_me ? 'flex-row-reverse text-right' : ''"
                            class="flex items-start gap-4 animate-in fade-in slide-in-from-bottom-2 duration-300 group">
                            <!-- Avatar -->
                            <div
                                class="w-10 h-10 border border-slate-200 bg-white flex items-center justify-center shrink-0 overflow-hidden shadow-sm">
                                <template x-if="msg.avatar">
                                    <img :src="msg.avatar" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!msg.avatar">
                                    <span class="text-xs font-black text-slate-400" x-text="msg.user.substring(0,1)"></span>
                                </template>
                            </div>

                            <!-- Content -->
                            <div :class="msg.is_me ? 'items-end' : ''" class="flex flex-col max-w-[70%] min-w-0">
                                <div class="flex items-center gap-3 mb-1 px-1">
                                    <span class="text-[9px] font-black text-slate-900 uppercase tracking-tighter"
                                        x-text="msg.user"></span>
                                    <span class="text-[8px] font-mono text-slate-400" x-text="msg.time"></span>
                                </div>

                                <!-- Bubble -->
                                <div :class="msg.is_me ? 'bg-slate-950 text-white border-slate-800 shadow-xl' :
                                    'bg-white text-slate-700 border-slate-100 shadow-sm'"
                                    class="p-3 px-4 border relative group/bubble outline-none overflow-hidden">

                                    <!-- Quoted Parent (If Reply) -->
                                    <template x-if="msg.parent_content">
                                        <div
                                            class="mb-2 p-2 px-3 border-l-2 border-teal-500 bg-teal-500/5 text-left transition-all hover:bg-teal-500/10 cursor-pointer group/quote">
                                            <p class="text-[8px] font-black uppercase tracking-widest text-teal-400 mb-0.5"
                                                x-text="msg.parent_user"></p>
                                            <p class="text-[10px] italic text-slate-400 truncate"
                                                x-text="msg.parent_content"></p>
                                        </div>
                                    </template>

                                    <!-- Text Content -->
                                    <div x-html="renderMessage(msg)"
                                        class="text-sm text-start leading-relaxed break-words whitespace-pre-wrap"
                                        x-show="msg.content">
                                    </div>

                                    <!-- Visual File Preview (Images) -->
                                    <template
                                        x-if="msg.file_url && ['jpg','png','jpeg','gif','webp'].includes(msg.file_type.toLowerCase())">
                                        <div class="mt-2 border border-white/10 overflow-hidden bg-slate-900 shadow-2xl group/img relative cursor-zoom-in"
                                            @click="selectedImage = msg.file_url">
                                            <div
                                                class="absolute inset-0 bg-teal-500/0 group-hover/img:bg-teal-500/10 transition-all flex items-center justify-center opacity-0 group-hover/img:opacity-100 z-10">
                                                <i class="fa-solid fa-expand text-white text-xl"></i>
                                            </div>
                                            <img :src="msg.file_url"
                                                class="max-h-60 w-auto object-contain mx-auto transition-transform group-hover/img:scale-105"
                                                @load="scrollToBottomIfSent(msg.id)">
                                            <div
                                                class="p-2 bg-slate-950/80 border-t border-white/5 flex items-center justify-between">
                                                <span class="text-[8px] font-mono text-slate-500 uppercase truncate"
                                                    x-text="msg.file_name || 'NODE_DATA.IMG'"></span>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- File Attachment (Other Primitives) -->
                                    <template
                                        x-if="msg.file_url && !['jpg','png','jpeg','gif','webp'].includes(msg.file_type.toLowerCase())">
                                        <div
                                            class="mt-2 p-3 bg-slate-50 border border-slate-200 flex items-center gap-4 hover:border-teal-400 transition-all group/file relative">
                                            <div
                                                class="w-10 h-10 bg-slate-900 flex items-center justify-center border border-slate-800">
                                                <i class="fa-solid fa-file-code text-teal-400"></i>
                                            </div>
                                            <div class="flex-1 min-w-0 text-left">
                                                <p class="text-[9px] font-black text-slate-900 uppercase tracking-tighter truncate"
                                                    x-text="msg.file_name || 'PRIMITIVE_DATA'"></p>
                                                <p class="text-[8px] font-mono text-slate-400 uppercase tracking-widest"
                                                    x-text="msg.file_type + '_FILE'"></p>
                                            </div>
                                            <a :href="msg.file_url" target="_blank"
                                                class="btn-technical p-2 text-[8px] h-8 w-8 flex items-center justify-center">
                                                <i class="fa-solid fa-download"></i>
                                            </a>
                                        </div>
                                    </template>

                                    <!-- Reaction Tray (Floating) -->
                                    <div :class="msg.is_me ? 'left-0 -translate-x-full pr-4' : 'right-0 translate-x-full pl-4'"
                                        class="absolute top-0 opacity-0 group-hover/bubble:opacity-100 transition-opacity flex gap-1 z-20">
                                        <template x-for="emoji in ['👍', '❤️', '🔥', '🚀']" :key="emoji">
                                            <button @click="toggleReaction(msg.id, emoji)"
                                                class="w-7 h-7 flex items-center justify-center bg-white border border-slate-100 hover:border-teal-400 transition-all text-xs shadow-sm hover:scale-110">
                                                <span x-text="emoji"></span>
                                            </button>
                                        </template>
                                    </div>
                                </div>

                                <div :class="msg.is_me ? 'justify-end' : ''" class="flex flex-wrap gap-1 mt-1.5 px-0.5">
                                    <template x-for="(data, type) in msg.reactions" :key="type">
                                        <button @click="toggleReaction(msg.id, type)"
                                            :title="data.names?.join(', ') || ''"
                                            :class="msg.my_reactions.includes(type) ?
                                                'bg-teal-50 border-teal-200 text-teal-600' :
                                                'bg-white border-slate-100 text-slate-400'"
                                            class="px-2 py-0.5 rounded-none border text-[9px] font-mono font-black flex items-center gap-1 transition-all hover:border-teal-400">
                                            <span x-text="type"></span>
                                            <span x-text="data.count || 0"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div id="anchor"></div>
                </div>

                <!-- Image Lightbox Modal -->
                <div x-show="selectedImage"
                    class="fixed inset-0 z-[100] flex items-center justify-center p-10 bg-slate-950/90 backdrop-blur-sm animate-in fade-in duration-300"
                    x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100" @keydown.escape.window="selectedImage = null">
                    <button @click="selectedImage = null"
                        class="absolute top-10 right-10 text-white hover:text-teal-400 text-4xl transition-colors">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <div
                        class="sharp-card p-2 bg-white max-w-5xl max-h-full overflow-hidden shadow-[0_0_50px_rgba(20,184,166,0.2)]">
                        <img :src="selectedImage" class="max-w-full max-h-[80vh] object-contain">
                        <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-between items-center">
                            <p class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black italic">
                                Visual Data Inspection Locked</p>
                            <a :href="selectedImage" download class="btn-technical px-6">SAVE_LOCAL <i
                                    class="fa-solid fa-download ml-2 text-[10px]"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Input Area -->
                <div class="p-4 px-6 border-t border-slate-100 bg-white relative">
                    <!-- Mentions Suggestions -->
                    <div x-show="showMentions" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute bottom-full left-6 mb-2 w-64 bg-slate-950 border border-teal-500/30 shadow-[0_-10px_25px_-5px_rgba(20,184,166,0.2)] z-50">
                        <div class="p-2 border-b border-teal-500/10 flex items-center justify-between">
                            <span
                                class="text-[8px] font-mono text-teal-400 uppercase tracking-widest font-black">Matrix_Directory</span>
                            <span class="text-[8px] font-mono text-teal-600 font-bold"
                                x-text="mentionResults.length + ' Nodes Found'"></span>
                        </div>
                        <div class="max-h-48 overflow-y-auto">
                            <template x-for="(user, index) in mentionResults" :key="user.name">
                                <button @click="selectMention(user)"
                                    :class="index === mentionIndex ? 'bg-teal-500/10 text-teal-400 border-l-2 border-teal-500' :
                                        'text-slate-400 border-l-2 border-transparent hover:bg-slate-900'"
                                    class="w-full text-left p-2 px-4 flex items-center gap-3 transition-all">
                                    <div class="w-6 h-6 bg-slate-800 flex items-center justify-center text-[9px] font-black"
                                        x-text="user.name.substring(0,1)"></div>
                                    <div>
                                        <p class="text-[10px] font-black uppercase tracking-tighter" x-text="user.name">
                                        </p>
                                        <p class="text-[8px] font-mono opacity-50" x-text="user.role"></p>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Reply Preview -->
                    <div x-show="replyingTo" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="mb-3 p-3 bg-slate-900 border-l-4 border-teal-500 flex items-center justify-between group/reply animate-in slide-in-from-bottom-2">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <i class="fa-solid fa-reply text-teal-500 text-xs"></i>
                            <div class="min-w-0">
                                <p class="text-[8px] font-black text-teal-400 uppercase tracking-widest"
                                    x-text="'Replying to: ' + (replyingTo ? replyingTo.user : '')"></p>
                                <p class="text-[10px] text-slate-400 truncate"
                                    x-text="replyingTo ? replyingTo.content : ''"></p>
                            </div>
                        </div>
                        <button @click="cancelReply()"
                            class="w-6 h-6 flex items-center justify-center text-slate-600 hover:text-red-500 transition-colors">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>

                    <div x-show="previewFile"
                        class="mb-3 p-3 bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-file-arrow-up text-teal-500"></i>
                            <span
                                class="text-[10px] font-mono text-slate-600 uppercase tracking-widest font-bold truncate max-w-xs"
                                x-text="previewFile?.name"></span>
                        </div>
                        <button @click="clearFile" class="text-slate-400 hover:text-red-500"><i
                                class="fa-solid fa-xmark"></i></button>
                    </div>

                    <form @submit.prevent="sendMessage" class="flex gap-4" enctype="multipart/form-data">
                        <div class="flex-1 flex gap-2">
                            <label
                                class="w-10 h-10 flex items-center justify-center text-slate-400 hover:text-teal-600 border border-slate-200 cursor-pointer transition-all hover:bg-teal-50">
                                <i class="fa-solid fa-paperclip text-xs"></i>
                                <input type="file" id="file_input" class="hidden" @change="handleFile">
                            </label>
                            <input type="text" id="chat-main-input" x-model="newMessage"
                                @keydown.enter.prevent="sendMessage" placeholder="Type module command..."
                                class="input-technical flex-1 !h-10 text-xs" autocomplete="off">
                        </div>
                        <button type="submit" class="btn-technical px-6 !h-10 text-[10px]"
                            :disabled="(!newMessage.trim() && !previewFile) || sending">
                            <i class="fa-solid fa-paper-plane mr-2" :class="sending ? 'fa-spin fa-spinner' : ''"></i>
                            EXEC
                        </button>
                    </form>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center text-slate-300 italic">
                    <i class="fa-solid fa-comment-slash text-6xl mb-6 opacity-20"></i>
                    <p class="text-xs font-mono uppercase tracking-[0.4em]">Initialize a module from the sidebar</p>
                </div>
            @endif
        </div>

        <!-- Custom Context Menu -->
        <div x-show="showContextMenu" @click.away="showContextMenu = false" :style="`left: ${menuX}px; top: ${menuY}px;`"
            x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="fixed w-48 bg-slate-950 border border-teal-500/30 shadow-2xl z-[100] p-1 font-mono">
            <button @click="setReply(); showContextMenu = false"
                class="w-full text-left p-2 px-3 text-[10px] text-teal-400 hover:bg-teal-500/10 flex items-center gap-3 transition-all">
                <i class="fa-solid fa-reply"></i>
                <span class="uppercase tracking-widest font-black">Reply_Node</span>
            </button>
            <button @click="showContextMenu = false"
                class="w-full text-left p-2 px-3 text-[10px] text-slate-500 hover:bg-slate-900 flex items-center gap-3 transition-all">
                <i class="fa-solid fa-copy"></i>
                <span class="uppercase tracking-widest">Copy_Data</span>
            </button>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pusher/8.3.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
    <script>
        // Global Echo Configuration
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

        function matrixChat(initialData = {}) {
            const data = {
                messages: [],
                newMessage: '',
                sending: false,
                projectId: '{{ $project ? $project->id : '' }}',
                previewFile: null,
                selectedImage: null,
                lastMsgId: 0,
                unreadCounts: {
                    @foreach ($projects as $p)
                        {{ $p->id }}: {{ $p->unread_count ?? 0 }},
                    @endforeach
                },

                // Search State
                searchQuery: '',
                searchMode: false,

                // Mentions State
                projectUsers: initialData.users || [],
                mentionResults: [],
                showMentions: false,
                mentionIndex: 0,

                // Reply State
                replyingTo: null,
                showContextMenu: false,
                menuX: 0,
                menuY: 0,
                contextMessage: null,

                async initChat() {
                    if (!this.projectId) return;

                    // Keyboard Shortcuts
                    window.addEventListener('keydown', (e) => {
                        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                            e.preventDefault();
                            this.searchMode = !this.searchMode;
                            if (this.searchMode) {
                                this.$nextTick(() => this.$refs.searchInput.focus());
                            }
                        }
                        if (this.showMentions) {
                            if (e.key === 'ArrowDown') {
                                e.preventDefault();
                                this.mentionIndex = (this.mentionIndex + 1) % this.mentionResults.length;
                            }
                            if (e.key === 'ArrowUp') {
                                e.preventDefault();
                                this.mentionIndex = (this.mentionIndex - 1 + this.mentionResults.length) %
                                    this.mentionResults.length;
                            }
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                this.selectMention(this.mentionResults[this.mentionIndex]);
                            }
                            if (e.key === 'Escape') {
                                e.preventDefault();
                                this.showMentions = false;
                            }
                        }
                    });

                    await this.fetchMessages();
                    this.scrollToBottom();

                    // Initialize Real-Time Uplink (Laravel Echo)
                    if (typeof Echo !== 'undefined') {
                        console.log('🔗 Attempting to connect Echo to Reverb channel: private-chat');
                        Pusher.logToConsole = true; // IMPORTANT DEBUGR

                        window.Echo.private('chat')
                            .listen('MessageSent', (e) => {
                                if (e.project_id == this.projectId && e.user.name !==
                                    '{{ auth()->user()->name }}') {
                                    this.injectMessage(e);
                                }
                            });

                        // Real-Time Unread Count Sync
                        window.addEventListener('chat-message-received', (e) => {
                            const payload = e.detail;
                            if (payload.project_id != this.projectId) {
                                this.unreadCounts[payload.project_id] = (this.unreadCounts[payload
                                    .project_id] || 0) + 1;
                            }
                        });

                        window.addEventListener('chat-messages-read', (e) => {
                            const payload = e.detail;
                            if (this.unreadCounts[payload.projectId] !== undefined) {
                                this.unreadCounts[payload.projectId] = 0;
                            }
                        });

                        window.Echo.private('chat')
                            .listen('ReactionToggled', (e) => {
                                console.log('📥 REACTION UPLINK RECEIVED: ', e);
                                let msg = this.messages.find(m => m.id === e.messageId);
                                if (msg) {
                                    if (e.status === 'added') {
                                        if (!msg.reactions[e.type]) msg.reactions[e.type] = {
                                            count: 0,
                                            names: []
                                        };
                                        msg.reactions[e.type].count++;
                                        if (!msg.reactions[e.type].names.includes(e.userName)) {
                                            msg.reactions[e.type].names.push(e.userName);
                                        }
                                    } else {
                                        if (msg.reactions[e.type]) {
                                            msg.reactions[e.type].count--;
                                            msg.reactions[e.type].names = msg.reactions[e.type].names.filter(
                                                n => n !== e.userName);
                                            if (msg.reactions[e.type].count <= 0) delete msg.reactions[e.type];
                                        }
                                    }
                                }
                            });
                    } else {
                        console.warn("Echo system not found. Falling back to legacy polling.");
                        setInterval(() => this.fetchMessages(), 5000);
                    }

                    // Watch for Search Close
                    this.$watch('searchMode', (val) => {
                        if (!val) {
                            this.searchQuery = '';
                        }
                    });

                    // Watch for Mentions
                    this.$watch('newMessage', (val) => {
                        const lastCharIdx = val.lastIndexOf('@');
                        if (lastCharIdx !== -1 && (lastCharIdx === 0 || val[lastCharIdx - 1] === ' ')) {
                            const query = val.substring(lastCharIdx + 1).toLowerCase();
                            this.mentionResults = this.projectUsers.filter(u => u.name.toLowerCase()
                                .includes(query));
                            if (this.mentionResults.length > 0) {
                                this.showMentions = true;
                            } else {
                                this.showMentions = false;
                            }
                        } else {
                            this.showMentions = false;
                        }
                    });
                },

                // Filtering Messages for Search
                get filteredMessages() {
                    if (!this.searchQuery.trim()) return this.messages;
                    return this.messages.filter(m =>
                        m.content.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                        m.user.toLowerCase().includes(this.searchQuery.toLowerCase())
                    );
                },

                renderMessage(msg) {
                    let html = msg.content;

                    // Highlight Search Results
                    if (this.searchQuery.trim()) {
                        const regex = new RegExp(`(${this.searchQuery})`, 'gi');
                        html = html.replace(regex,
                            '<mark class="bg-teal-500/40 text-white rounded-none border-b border-white">$1</mark>');
                    }

                    // Highlight Mentions
                    const mentionRegex = /@(\w+)/g;
                    html = html.replace(mentionRegex,
                        '<span class="text-teal-400 font-black cursor-pointer hover:underline">@$1</span>');

                    return html;
                },

                selectMention(user) {
                    const lastAtIdx = this.newMessage.lastIndexOf('@');
                    this.newMessage = this.newMessage.substring(0, lastAtIdx) + '@' + user.name + ' ';
                    this.showMentions = false;
                    this.mentionIndex = 0;
                    this.$nextTick(() => document.getElementById('chat-main-input').focus());
                },

                // Reply Logic
                openContextMenu(e, msg) {
                    this.showContextMenu = true;
                    this.menuX = e.clientX;
                    this.menuY = e.clientY;
                    this.contextMessage = msg;
                },
                setReply() {
                    this.replyingTo = this.contextMessage;
                    this.$nextTick(() => document.getElementById('chat-main-input').focus());
                },
                cancelReply() {
                    this.replyingTo = null;
                },

                async fetchMessages() {
                    if (this.sending) return;
                    try {
                        let response = await fetch(`/chat/sync/${this.projectId}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        let data = await response.json();

                        if (JSON.stringify(data.messages) !== JSON.stringify(this.messages)) {
                            let newLastMsgId = data.messages.length > 0 ? data.messages[data.messages.length - 1]
                                .id : 0;
                            let hasNewMsg = newLastMsgId > this.lastMsgId;

                            this.messages = data.messages;
                            this.lastMsgId = newLastMsgId;

                            if (hasNewMsg) {
                                this.$nextTick(() => this.scrollToBottom());
                            }
                        }
                    } catch (e) {
                        console.error("Uplink Failure");
                    }
                },
                handleFile(e) {
                    this.previewFile = e.target.files[0];
                },
                clearFile() {
                    this.previewFile = null;
                    const fileInput = document.getElementById('file_input');
                    if (fileInput) fileInput.value = '';
                },
                async sendMessage() {
                    if (!this.newMessage.trim() && !this.previewFile) return;
                    if (this.sending) return;

                    // 1. ATOMIC AND PERMANENT CLEAR
                    let content = this.newMessage;
                    let filePreview = this.previewFile;
                    let parentId = this.replyingTo ? this.replyingTo.id : null;

                    this.newMessage = '';
                    this.previewFile = null;
                    this.replyingTo = null;
                    this.sending = true;

                    // 3. Background Sync
                    let formData = new FormData();
                    formData.append('content', content);
                    if (filePreview) formData.append('file', filePreview);
                    if (parentId) formData.append('parent_id', parentId);

                    try {
                        let response = await fetch(`/chat/${this.projectId}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        let data = await response.json();
                        if (data.status === 'success') {
                            this.messages.push(data.message);
                            this.lastMsgId = data.message.id;
                            this.$nextTick(() => this.scrollToBottom());
                        } else {
                            throw new Error("Logic Error");
                        }
                    } catch (e) {
                        console.error("Transmission Error");
                        // ONLY restore if it was a total network failure and box is still empty
                        if (!this.newMessage) {
                            this.newMessage = content;
                            this.previewFile = filePreview;
                        }
                    } finally {
                        this.sending = false;
                        const fileInput = document.getElementById('file_input');
                        if (fileInput) fileInput.value = '';
                    }
                },
                async toggleReaction(messageId, type) {
                    try {
                        let msg = this.messages.find(m => m.id === messageId);
                        if (msg) {
                            if (msg.my_reactions.includes(type)) {
                                msg.my_reactions = msg.my_reactions.filter(r => r !== type);
                                if (msg.reactions[type]) msg.reactions[type].count--;
                            } else {
                                msg.my_reactions.push(type);
                                if (!msg.reactions[type]) msg.reactions[type] = {
                                    count: 0,
                                    names: []
                                };
                                msg.reactions[type].count++;
                            }
                        }

                        await fetch(`/chat/reaction/${messageId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                type: type
                            })
                        });
                    } catch (e) {
                        console.error("Reaction Sync Failure");
                    }
                },
                injectMessage(e) {
                    this.messages.push({
                        id: e.id,
                        user: e.user.name,
                        content: e.message,
                        file_url: e.file_url,
                        file_type: e.file_type,
                        file_name: e.file_name,
                        time: new Date(e.created_at).toLocaleTimeString([], {
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: false
                        }),
                        is_me: false,
                        avatar: e.user.profile_image,
                        reactions: {},
                        my_reactions: [],
                        parent_id: e.parent_id,
                        parent_user: e.parent_user,
                        parent_content: e.parent_content
                    });
                    this.lastMsgId = e.id;
                    this.$nextTick(() => this.scrollToBottom());
                },
                scrollToBottom() {
                    const chatWindow = document.getElementById('chat-window');
                    if (chatWindow) {
                        chatWindow.style.scrollBehavior = 'smooth';
                        chatWindow.scrollTop = chatWindow.scrollHeight;
                        setTimeout(() => {
                            chatWindow.scrollTop = chatWindow.scrollHeight;
                        }, 100);
                    }
                },
                scrollToBottomIfSent(msgId) {
                    if (msgId === this.lastMsgId) {
                        this.scrollToBottom();
                    }
                }
            };
            window.matrixChatData = data;
            return data;
        }
    </script>
@endsection
