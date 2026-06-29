@extends('layouts.auth')

@section('title', 'Log In')

@section('content')
    <div class="mb-10">
        <h3 class="text-3xl font-black text-slate-950 tracking-tighter mb-2 italic uppercase">ACCESS<span
                class="text-teal-600">CORE</span></h3>
        <p class="text-slate-400 text-[10px] font-mono uppercase tracking-[0.3em] font-bold">Please authenticate to continue
            uplink</p>
    </div>

    <form action="{{ route('login') }}" method="POST" class="space-y-6">
        @csrf

        <div class="space-y-3">
            <label for="email"
                class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">System Identity
                (Email)</label>
            <div class="relative">
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full input-technical @error('email') border-red-500 @enderror"
                    placeholder="name@leavecode.com">
                <div class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-700">
                    <i class="fa-sharp fa-solid fa-user-key"></i>
                </div>
            </div>
            @error('email')
                <p class="text-[10px] text-red-500 font-mono mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <label for="password"
                    class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Access Key
                    (Password)</label>
                <a href="#"
                    class="text-[9px] text-teal-600 hover:text-slate-950 transition-colors font-mono font-bold tracking-widest">LOST
                    KEY?</a>
            </div>
            <div class="relative">
                <input type="password" id="password" name="password" required
                    class="w-full input-technical @error('password') border-red-500 @enderror" placeholder="••••••••">
                <div class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-700">
                    <i class="fa-sharp fa-solid fa-lock"></i>
                </div>
            </div>
            @error('password')
                <p class="text-[10px] text-red-500 font-mono mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center">
            <input type="checkbox" id="remember" name="remember"
                class="w-3 h-3 bg-slate-800 border-slate-700 text-teal-400 focus:ring-0 rounded-none">
            <label for="remember"
                class="ml-2 text-[10px] text-slate-500 font-mono uppercase tracking-wider cursor-pointer select-none">Maintain
                Link (Remember Me)</label>
        </div>

        <button type="submit" class="w-full btn-technical group">
            <span>INITIALIZE AUTH</span>
            <i class="fa-sharp fa-solid fa-arrow-right-long transition-transform group-hover:translate-x-1"></i>
        </button>
    </form>

    <div class="mt-8 pt-8 border-t border-slate-800 text-center">
        <p class="text-xs text-slate-500">NO SYSTEM IDENTITY?
            <a href="{{ route('register') }}" class="text-teal-400 font-bold hover:text-white transition-colors">REQUEST
                ACCESS</a>
        </p>
    </div>
@endsection
