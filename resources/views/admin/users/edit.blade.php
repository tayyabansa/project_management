@extends('layouts.dashboard')

@section('title', 'Modify Entity')

@section('content')
<div class="mb-10">
    <a href="{{ route('admin.users.index') }}" class="text-[10px] font-mono text-teal-600 font-black uppercase tracking-[0.2em] flex items-center gap-2 hover:text-slate-900 transition-colors mb-4">
        <i class="fa-solid fa-arrow-left"></i>
        RETURN TO MAINFRAME
    </a>
    <h3 class="text-2xl font-black text-slate-950 uppercase tracking-tighter italic">RECONFIGURE ENTITY:<span class="text-teal-600"> {{ strtoupper($user->name) }}</span></h3>
</div>

<div class="max-w-2xl bg-white border border-slate-200 sharp-border p-1">
    <div class="p-8 md:p-12">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="space-y-3">
                <label for="name" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Entity Name (Handle)</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    class="input-technical @error('name') border-orange-500 @enderror">
                @error('name')
                    <p class="text-[9px] text-orange-600 font-mono font-bold uppercase tracking-widest mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-3">
                <label for="email" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">System Identity (Email)</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="input-technical @error('email') border-orange-500 @enderror">
                @error('email')
                    <p class="text-[9px] text-orange-600 font-mono font-bold uppercase tracking-widest mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label for="role_id" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Authority Tier</label>
                    <select id="role_id" name="role_id" required 
                        class="input-technical appearance-none cursor-pointer @error('role_id') border-orange-500 @enderror">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ strtoupper($role->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Uplink Stable Since</label>
                    <div class="h-[52px] flex items-center px-6 bg-slate-50 border border-slate-100 text-[10px] font-mono text-slate-400 font-bold tracking-widest uppercase italic">
                        {{ $user->created_at->format('Y.m.d H:i') }}
                    </div>
                </div>
            </div>

            <div class="p-6 bg-orange-50/50 border border-orange-100 space-y-6">
                <div class="flex items-center gap-3 mb-2">
                    <i class="fa-solid fa-shield-keyhole text-orange-500"></i>
                    <h4 class="text-[10px] font-mono text-orange-700 font-black uppercase tracking-widest">Security Update (Optional)</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label for="password" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">New Access Key</label>
                        <input type="password" id="password" name="password"
                            class="input-technical" placeholder="LEAVE BLANK TO RETAIN">
                    </div>
                    <div class="space-y-3">
                        <label for="password_confirmation" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Verify New Key</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="input-technical" placeholder="LEAVE BLANK TO RETAIN">
                    </div>
                </div>
                @error('password')
                    <p class="text-[9px] text-orange-600 font-mono font-bold uppercase tracking-widest mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-6">
                <button type="submit" class="btn-technical group">
                    <span>SYNCHRONIZE CHANGES</span>
                    <i class="fa-solid fa-arrows-rotate transition-transform group-hover:rotate-180 duration-500"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
