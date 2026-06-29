@extends('layouts.dashboard')

@section('title', 'Identity Command Center')

@section('content')
    <div class="max-w-4xl">
        <div class="mb-10">
            <h3 class="text-[10px] font-mono text-teal-600 uppercase tracking-[0.4em] font-black mb-1 italic">Security
                Credentials</h3>
            <h4 class="text-3xl font-black text-slate-950 uppercase tracking-tighter italic">Identity Management</h4>
        </div>

        @if(session('success'))
            <div
                class="mb-8 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-700 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-3">
                <i class="fa-solid fa-shield-check text-lg"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Profile Info -->
            <div class="lg:col-span-2 space-y-8">
                <div class="sharp-card p-10 bg-white">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="flex items-center gap-8 mb-10 pb-10 border-b border-slate-100">
                            <div class="relative group">
                                <div
                                    class="w-24 h-24 bg-slate-900 border-2 border-slate-200 overflow-hidden flex items-center justify-center">
                                    @if($user->profile_image)
                                        <img src="{{ Storage::url($user->profile_image) }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-user-astronaut text-teal-400 text-3xl"></i>
                                    @endif
                                </div>
                                <label for="profile_image"
                                    class="absolute inset-0 bg-slate-950/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                    <i class="fa-solid fa-camera text-white text-xl"></i>
                                    <input type="file" id="profile_image" name="profile_image" class="hidden">
                                </label>
                            </div>
                            <div>
                                <h5 class="text-sm font-black text-slate-900 uppercase tracking-widest">Profile Identity
                                </h5>
                                <p class="text-[10px] font-mono text-slate-400 mt-1 uppercase">Upgrade your system avatar
                                    (MAX: 2MB)</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div>
                                <label class="label-technical mb-2 block">System Name</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                    class="input-technical" required>
                                @error('name') <p class="text-red-500 text-[10px] mt-1 font-mono uppercase">{{ $message }}
                                </p> @enderror
                            </div>
                            <div>
                                <label class="label-technical mb-2 block">Uplink Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                    class="input-technical" required>
                                @error('email') <p class="text-red-500 text-[10px] mt-1 font-mono uppercase">{{ $message }}
                                </p> @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn-technical w-full md:w-auto px-10">
                            <i class="fa-solid fa-id-card text-xs"></i>
                            SAVE IDENTITY
                        </button>
                    </form>
                </div>

                <!-- Password Update -->
                <div class="sharp-card p-10 bg-white border-l-4 border-l-teal-500">
                    <h3
                        class="text-sm font-black text-slate-900 uppercase tracking-widest mb-8 border-b border-slate-50 pb-4">
                        Security Layer Encryption
                    </h3>
                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-6 mb-8">
                            <div>
                                <label class="label-technical mb-2 block">Current Access Code</label>
                                <input type="password" name="current_password" class="input-technical" required>
                                @error('current_password') <p class="text-red-500 text-[10px] mt-1 font-mono uppercase">
                                    {{ $message }}
                                </p> @enderror
                            </div>
                            <div>
                                <label class="label-technical mb-2 block">New Access Code</label>
                                <input type="password" name="password" class="input-technical" required>
                                @error('password') <p class="text-red-500 text-[10px] mt-1 font-mono uppercase">
                                    {{ $message }}
                                </p> @enderror
                            </div>
                            <div>
                                <label class="label-technical mb-2 block">Confirm Access Code</label>
                                <input type="password" name="password_confirmation" class="input-technical" required>
                            </div>
                        </div>

                        <button type="submit" class="btn-technical w-full md:w-auto px-10">
                            <i class="fa-solid fa-key text-xs"></i>
                            RE-ENCRYPT SECURITY
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div class="space-y-8">
                <div class="sharp-card p-10 bg-slate-950 text-white relative overflow-hidden shadow-2xl">
                    <div class="login-visual-grid absolute inset-0 opacity-10"></div>
                    <div class="relative z-10">
                        <h3
                            class="text-[10px] text-white font-mono text-slate-500 uppercase tracking-[0.4em] font-black italic mb-6">
                            Security Protocol</h3>
                        <div class="space-y-6">
                            <div class="flex items-start gap-4">
                                <i class="fa-solid fa-shield-halved text-teal-400 mt-1"></i>
                                <div>
                                    <p class="text-xs font-black uppercase text-white mb-1">Encrypted Storage</p>
                                    <p
                                        class="text-[9px] text-slate-500 font-mono text-white tracking-wider italic leading-relaxed">
                                        All identity modifications are hashed using AES-256 standard before being committed
                                        to the mainframe nodes.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <i class="fa-solid fa-user-lock text-teal-400 mt-1"></i>
                                <div>
                                    <p class="text-xs font-black uppercase text-white mb-1">Session Integrity</p>
                                    <p
                                        class="text-[9px] text-slate-500 font-mono text-white tracking-wider italic leading-relaxed">
                                        Updating security credentials will require full session re-validation for security
                                        synchronization.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <i
                        class="fa-solid fa-microchip absolute right-[-20px] bottom-[-20px] text-8xl text-white/5 -rotate-12"></i>
                </div>

                <div class="sharp-card p-8 bg-slate-50 border border-slate-200">
                    <h3 class="text-[10px] font-mono text-slate-400 uppercase tracking-widest font-black mb-4">Metadata</h3>
                    <div class="space-y-3 font-mono text-[9px] text-slate-500">
                        <p class="flex justify-between"><span>NODE_CREATED:</span> <span
                                class="font-bold text-slate-900">{{ $user->created_at->format('Y.m.d') }}</span></p>
                        <p class="flex justify-between"><span>LAST_SYNC:</span> <span
                                class="font-bold text-slate-900">{{ $user->updated_at->diffForHumans() }}</span></p>
                        <p class="flex justify-between"><span>ROLE_TYPE:</span> <span
                                class="font-bold text-teal-600 italic">{{ strtoupper($user->role->name) }}</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .label-technical {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            font-weight: 700;
            color: #475569;
        }
    </style>
@endsection