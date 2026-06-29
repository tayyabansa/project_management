@extends('layouts.dashboard')

@section('title', 'Reconfigure Module')

@section('content')
<div class="mb-10">
    <a href="{{ route('admin.projects.index') }}" class="text-[10px] font-mono text-teal-600 font-black uppercase tracking-[0.2em] flex items-center gap-2 hover:text-slate-900 transition-colors mb-4">
        <i class="fa-solid fa-arrow-left"></i>
        RETURN TO MODULE LIST
    </a>
    <h3 class="text-2xl font-black text-slate-950 uppercase tracking-tighter italic">RECONFIGURE MODULE:<span class="text-teal-600"> {{ strtoupper($project->title) }}</span></h3>
</div>

<div class="max-w-4xl bg-white border border-slate-200 sharp-border p-1">
    <div class="p-8 md:p-12">
        <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="space-y-10">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-8">
                    <div class="space-y-3">
                        <label for="title" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Module Identifier (Title)</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required
                            class="input-technical @error('title') border-orange-500 @enderror">
                        @error('title')
                            <p class="text-[9px] text-orange-600 font-mono font-bold uppercase tracking-widest mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="description" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Operational Specs (Description)</label>
                        <textarea id="description" name="description" rows="5"
                            class="input-technical @error('description') border-orange-500 @enderror">{{ old('description', $project->description) }}</textarea>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center mb-2">
                            <label for="progress" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Execution Progress</label>
                            <span class="text-[10px] font-mono text-teal-600 font-bold" id="progressVal">{{ $project->progress }}%</span>
                        </div>
                        <input type="range" id="progress" name="progress" min="0" max="100" value="{{ old('progress', $project->progress) }}" 
                            class="w-full h-2 bg-slate-100 appearance-none cursor-pointer accent-teal-500"
                            oninput="document.getElementById('progressVal').innerText = this.value + '%'">
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="space-y-3">
                        <label for="client_id" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Client Link (Authority)</label>
                        <select id="client_id" name="client_id" required 
                            class="input-technical appearance-none cursor-pointer @error('client_id') border-orange-500 @enderror">
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ (old('client_id') ?? $project->client_id) == $client->id ? 'selected' : '' }}>{{ strtoupper($client->name) }} ({{ $client->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label for="status" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Deploy Status</label>
                            <select id="status" name="status" required 
                                class="input-technical appearance-none cursor-pointer">
                                <option value="pending" {{ $project->status == 'pending' ? 'selected' : '' }}>PENDING</option>
                                <option value="in_progress" {{ $project->status == 'in_progress' ? 'selected' : '' }}>IN_PROGRESS</option>
                                <option value="review" {{ $project->status == 'review' ? 'selected' : '' }}>REVIEW</option>
                                <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>COMPLETED</option>
                            </select>
                        </div>
                        <div class="space-y-3">
                            <label for="due_date" class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Sync Deadline</label>
                            <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $project->due_date ? $project->due_date->format('Y-m-d') : '') }}"
                                class="input-technical">
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border border-slate-100 space-y-2">
                        <div class="text-[9px] font-mono text-slate-400 uppercase tracking-widest font-black">Lifecycle Metrics</div>
                        <div class="text-[10px] font-mono text-slate-600 uppercase flex justify-between">
                            <span>Initialized:</span>
                            <span>{{ $project->created_at->format('Y.m.d') }}</span>
                        </div>
                        <div class="text-[10px] font-mono text-slate-600 uppercase flex justify-between">
                            <span>Last Sync:</span>
                            <span>{{ $project->updated_at->format('Y.m.d') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-10">
                <div class="flex items-center justify-between mb-6">
                    <label class="text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] font-black block">Operator Assignment (Developers)</label>
                    <span class="text-[9px] font-mono text-teal-600 font-bold uppercase italic">Reconfigure node participants</span>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($developers as $dev)
                        <label class="relative flex items-center p-4 border @if($project->developers->contains($dev->id)) border-teal-200 bg-teal-50/20 @else border-slate-100 bg-slate-50/50 @endif cursor-pointer hover:border-teal-200 transition-all select-none">
                            <input type="checkbox" name="developer_ids[]" value="{{ $dev->id }}" class="hidden peer" {{ $project->developers->contains($dev->id) ? 'checked' : '' }}>
                            <div class="w-5 h-5 border-2 border-slate-200 mr-4 flex items-center justify-center peer-checked:bg-teal-500 peer-checked:border-teal-500 transition-all">
                                <i class="fa-solid fa-check text-[10px] text-white"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-[11px] font-black text-slate-900 uppercase tracking-tighter">{{ $dev->name }}</p>
                                <p class="text-[9px] font-mono text-slate-400">{{ $dev->email }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('developer_ids')
                    <p class="text-[9px] text-orange-600 font-mono font-bold uppercase tracking-widest mt-4">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-6 flex justify-end">
                <button type="submit" class="btn-technical group px-12">
                    <span>SYNCHRONIZE MODULE SPECS</span>
                    <i class="fa-solid fa-arrows-rotate transition-transform group-hover:rotate-180 duration-700"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
