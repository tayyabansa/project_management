@extends('layouts.auth')

@section('title', 'Request Access')

@section('content')
<div class="mb-10">
    <h3 class="text-3xl font-black text-slate-950 tracking-tighter mb-2 italic uppercase">NEW<span class="text-teal-600">ENTITY</span></h3>
    <p class="text-slate-400 text-[10px] font-mono uppercase tracking-[0.3em] font-bold">Initialize your system identity</p>
</div>

<form action="{{ route('register') }}" method="POST" class="space-y-5">
    @csrf
    
    <div class="space-y-3">
        <label for="name" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Entity Name (Full Name)</label>
        <div class="relative">
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                class="w-full input-technical @error('name') border-red-500 @enderror" placeholder="John Doe">
            <div class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-700">
                <i class="fa-sharp fa-solid fa-id-card"></i>
            </div>
        </div>
        @error('name')
            <p class="text-[10px] text-red-500 font-mono mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-3">
        <label for="email" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">System Identity (Email)</label>
        <div class="relative">
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                class="w-full input-technical @error('email') border-red-500 @enderror" placeholder="name@leavecode.com">
            <div class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-700">
                <i class="fa-sharp fa-solid fa-envelope"></i>
            </div>
        </div>
        @error('email')
            <p class="text-[10px] text-red-500 font-mono mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-3">
        <label for="password" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Access Key (Password)</label>
        <div class="relative">
            <input type="password" id="password" name="password" required
                class="w-full input-technical @error('password') border-red-500 @enderror" placeholder="••••••••">
            <div class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-700">
                <i class="fa-sharp fa-solid fa-shield-keyhole"></i>
            </div>
        </div>
    </div>

    <div class="space-y-3">
        <label for="password_confirmation" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Verify Access Key</label>
        <div class="relative">
            <input type="password" id="password_confirmation" name="password_confirmation" required
                class="w-full input-technical" placeholder="••••••••">
            <div class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-700">
                <i class="fa-sharp fa-solid fa-shield-check"></i>
            </div>
        </div>
        @error('password')
            <p class="text-[10px] text-red-500 font-mono mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-2">
        <button type="submit" class="w-full btn-technical group">
            <span>REGISTER ENTITY</span>
            <i class="fa-sharp fa-solid fa-dna transition-transform group-hover:rotate-180 duration-700"></i>
        </button>
    </div>
</form>

<div class="mt-8 pt-8 border-t border-slate-800 text-center">
    <p class="text-xs text-slate-500">ALREADY REGISTERED? 
        <a href="{{ route('login') }}" class="text-teal-400 font-bold hover:text-white transition-colors">INITIALIZE AUTH</a>
    </p>
</div>
@endsection
