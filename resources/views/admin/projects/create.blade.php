@extends('layouts.dashboard')

@section('title', 'Deploy Module')

@section('content')
<div class="mb-10">
    <a href="{{ route('admin.projects.index') }}" class="text-[10px] font-mono text-teal-600 font-black uppercase tracking-[0.2em] flex items-center gap-2 hover:text-slate-900 transition-colors mb-4">
        <i class="fa-solid fa-arrow-left"></i>
        RETURN TO MODULE LIST
    </a>
    <h3 class="text-2xl font-black text-slate-950 uppercase tracking-tighter italic">INITIALIZE PROJECT<span class="text-teal-600"> MODULE</span></h3>
</div>

<div class="max-w-4xl bg-white border border-slate-200 sharp-border p-1">
    <div class="p-8 md:p-12">
        <form action="{{ route('admin.projects.store') }}" method="POST" class="space-y-10">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-8">
                    <div class="space-y-3">
                        <label for="title" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Module Identifier (Title)</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                            class="input-technical @error('title') border-orange-500 @enderror" placeholder="EX: NEURAL_CORE_V1">
                        @error('title')
                            <p class="text-[9px] text-orange-600 font-mono font-bold uppercase tracking-widest mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="description" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Operational Specs (Description)</label>
                        <textarea id="description" name="description" rows="5"
                            class="input-technical @error('description') border-orange-500 @enderror" placeholder="Define module parameters...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="space-y-3">
                        <label for="client_id" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Client Link (Authority)</label>
                        <select id="client_id" name="client_id" required 
                            class="input-technical appearance-none cursor-pointer @error('client_id') border-orange-500 @enderror">
                            <option value="" disabled selected>SELECT CLIENT ENTITY</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ strtoupper($client->name) }} ({{ $client->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label for="status" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Deploy Status</label>
                            <select id="status" name="status" required 
                                class="input-technical appearance-none cursor-pointer">
                                <option value="pending">PENDING</option>
                                <option value="in_progress">IN_PROGRESS</option>
                                <option value="review">REVIEW</option>
                                <option value="completed">COMPLETED</option>
                            </select>
                        </div>
                        <div class="space-y-3">
                            <label for="due_date" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Sync Deadline</label>
                            <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}"
                                class="input-technical">
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-10">
                <div class="flex items-center justify-between mb-6">
                    <label class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Operator Assignment (Developers)</label>
                    <span class="text-[9px] font-mono text-teal-600 font-bold uppercase italic">Assign multiple nodes for collaboration</span>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($developers as $dev)
                        <label class="relative flex items-center p-4 border border-slate-100 bg-slate-50/50 cursor-pointer hover:border-teal-200 transition-all select-none">
                            <input type="checkbox" name="developer_ids[]" value="{{ $dev->id }}" class="hidden peer">
                            <div class="w-5 h-5 border-2 border-slate-200 mr-4 flex items-center justify-center peer-checked:bg-teal-500 peer-checked:border-teal-500 transition-all">
                                <i class="fa-solid fa-check text-[10px] text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-[11px] font-black text-slate-900 uppercase tracking-tighter">{{ $dev->name }}</p>
                                <p class="text-[9px] font-mono text-slate-400">{{ $dev->email }}</p>
                            </div>
                        </label>
                    @endforeach
                    @if($developers->isEmpty())
                        <p class="col-span-full text-[10px] font-mono text-orange-400 uppercase italic">No developer entities available for assignment</p>
                    @endif
                </div>
                @error('developer_ids')
                    <p class="text-[9px] text-orange-600 font-mono font-bold uppercase tracking-widest mt-4">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-6 flex justify-end">
                <button type="submit" class="btn-technical group px-12">
                    <span>COMMIT MODULE DEPLOYMENT</span>
                    <i class="fa-solid fa-rocket transition-transform group-hover:-translate-y-1 group-hover:translate-x-1"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
