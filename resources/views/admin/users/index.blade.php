@extends('layouts.dashboard')

@section('title', 'System Entities')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h3 class="text-[10px] font-mono text-teal-600 uppercase tracking-[0.4em] font-black mb-1 italic uppercase">Entity Management</h3>
            <h4 class="text-3xl font-black text-slate-950 uppercase tracking-tighter italic">Authorized Personnel</h4>
        </div>
        <div class="flex flex-col md:flex-row items-stretch gap-4">
            <form action="{{ route('admin.users.index') }}" method="GET" class="flex items-stretch shadow-sm">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="SEARCH ENTITY ID/NAME..." class="px-5 py-2.5 bg-white border border-slate-200 text-[10px] font-mono tracking-widest focus:outline-none focus:border-teal-500 md:w-64 border-r-0 placeholder:text-slate-300">
                <button type="submit" class="bg-slate-950 text-white px-5 hover:bg-teal-600 transition-colors border border-slate-950">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </button>
            </form>
            <a href="{{ route('admin.users.create') }}" class="btn-technical whitespace-nowrap !py-3">
                <i class="fa-solid fa-user-plus text-xs"></i>
                REGISTER NEW ENTITY
            </a>
        </div>
    </div>

@if(session('success'))
    <div class="mb-6 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-700 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-3">
        <i class="fa-solid fa-shield-check text-lg"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-6 p-4 bg-orange-50 border-l-4 border-orange-500 text-orange-700 text-xs font-mono font-bold uppercase tracking-widest flex items-center gap-3">
        <i class="fa-solid fa-triangle-exclamation text-lg"></i>
        {{ session('error') }}
    </div>
@endif

<div class="sharp-card p-0 overflow-hidden shadow-xl border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50">
                    <th class="px-8 py-5 text-[10px] font-mono text-slate-400 uppercase tracking-[0.2em] font-black border-b border-slate-100">Identity</th>
                    <th class="px-8 py-5 text-[10px] font-mono text-slate-400 uppercase tracking-[0.2em] font-black border-b border-slate-100">Role Authority</th>
                    <th class="px-8 py-5 text-[10px] font-mono text-slate-400 uppercase tracking-[0.2em] font-black border-b border-slate-100">Auth Date</th>
                    <th class="px-8 py-5 text-[10px] font-mono text-slate-400 uppercase tracking-[0.2em] font-black border-b border-slate-100 text-right">Commands</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-slate-900 flex items-center justify-center text-teal-400 font-black text-sm border-2 border-slate-800">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm text-slate-950 font-bold uppercase tracking-tighter">{{ $user->name }}</p>
                                <p class="text-[10px] font-mono text-slate-400 lowercase tracking-normal">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        @php
                            $roleClass = match($user->role->slug) {
                                'admin' => 'bg-slate-900 text-teal-400 border-slate-800',
                                'developer' => 'bg-teal-50 text-teal-700 border-teal-100',
                                'client' => 'bg-orange-50 text-orange-700 border-orange-100',
                                default => 'bg-slate-100 text-slate-600 border-slate-200'
                            };
                        @endphp
                        <span class="px-3 py-1 text-[9px] font-mono font-black tracking-widest uppercase border {{ $roleClass }}">
                            {{ $user->role->name }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <p class="text-[10px] font-mono text-slate-500 uppercase tracking-widest">{{ $user->created_at->format('Y.m.d') }}</p>
                        <p class="text-[8px] font-mono text-slate-300 mt-1 uppercase">{{ $user->created_at->diffForHumans() }}</p>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.users.edit', $user) }}" class="w-8 h-8 flex items-center justify-center border border-slate-200 text-slate-400 hover:text-teal-600 hover:border-teal-200 transition-all">
                                <i class="fa-solid fa-pen-nib text-xs"></i>
                            </a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('WARNING: CRITICAL ENTITY PURGE. CONFIRM SELECTION?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center border border-slate-200 text-slate-400 hover:text-orange-600 hover:border-orange-200 transition-all" style="background: none;">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="p-6 bg-slate-50 border-t border-slate-100 mt-10">
        {{ $users->links() }}
    </div>
</div>
@endsection
