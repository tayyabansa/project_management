@extends('layouts.dashboard')

@section('title', 'Register Entity')

@section('content')
<div class="mb-10">
    <a href="{{ route('admin.users.index') }}" class="text-[10px] font-mono text-teal-600 font-black uppercase tracking-[0.2em] flex items-center gap-2 hover:text-slate-900 transition-colors mb-4">
        <i class="fa-solid fa-arrow-left"></i>
        RETURN TO MAINFRAME
    </a>
    <h3 class="text-2xl font-black text-slate-950 uppercase tracking-tighter italic">INITIALIZE NEW<span class="text-teal-600"> ENTITY</span></h3>
</div>

<div class="max-w-2xl bg-white border border-slate-200 sharp-border p-1">
    <div class="p-8 md:p-12">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="space-y-3">
                <label for="name" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Entity Name (Handle)</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    class="input-technical @error('name') border-orange-500 @enderror" placeholder="EX: JOHN_DOE_01">
                @error('name')
                    <p class="text-[9px] text-orange-600 font-mono font-bold uppercase tracking-widest mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-3">
                <label for="email" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">System Identity (Email)</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="input-technical @error('email') border-orange-500 @enderror" placeholder="name@leavecode.com">
                @error('email')
                    <p class="text-[9px] text-orange-600 font-mono font-bold uppercase tracking-widest mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label for="role_id" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Authority Tier</label>
                    <select id="role_id" name="role_id" required 
                        class="input-technical appearance-none cursor-pointer @error('role_id') border-orange-500 @enderror">
                        <option value="" disabled selected>SELECT ROLE</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ strtoupper($role->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Uplink Status</label>
                    <div class="h-[52px] flex items-center px-6 bg-slate-50 border border-slate-100 text-[10px] font-mono text-teal-600 font-black tracking-widest uppercase italic">
                        <i class="fa-solid fa-circle-check mr-2 animate-pulse"></i> READY FOR SYNC
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-3">
                    <label for="password" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Access Key</label>
                    <input type="password" id="password" name="password" required
                        class="input-technical" placeholder="••••••••">
                </div>
                <div class="space-y-3">
                    <label for="password_confirmation" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Verify Key</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="input-technical" placeholder="••••••••">
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="btn-technical group">
                    <span>COMMIT NEW ENTITY</span>
                    <i class="fa-solid fa-arrow-right-long transition-transform group-hover:translate-x-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
