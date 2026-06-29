@extends('layouts.dashboard')

@section('title', 'Raise Request')

@section('content')
<div class="mb-10">
    <a href="{{ route('client.tickets.index') }}" class="text-xs font-mono text-teal-600 uppercase tracking-widest font-black mb-4 flex items-center gap-2 hover:text-teal-700 transition">
        <i class="fa-solid fa-arrow-left"></i> Return to Nexus
    </a>
    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tighter mb-1">Initialize Support Request</h3>
    <p class="text-sm text-slate-500 font-medium">Transmit isolated bug reports or requests to the operational team.</p>
</div>

<div class="sharp-card bg-white border border-slate-200 p-8 max-w-4xl shadow-lg shadow-slate-200/50">
    <form action="{{ route('client.tickets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-[10px] font-mono text-slate-500 uppercase tracking-widest font-black mb-2">Target Module</label>
                <select name="project_id" class="w-full bg-slate-50 border border-slate-200 p-3 text-sm font-medium focus:border-teal-400 focus:bg-white outline-none transition-all" required>
                    <option value="">Select an active project...</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>{{ $project->title }}</option>
                    @endforeach
                </select>
                @error('project_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div>
                <label class="block text-[10px] font-mono text-slate-500 uppercase tracking-widest font-black mb-2">Priority Level</label>
                <select name="priority" class="w-full bg-slate-50 border border-slate-200 p-3 text-sm font-medium focus:border-teal-400 focus:bg-white outline-none transition-all" required>
                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low (Cosmetic/Question)</option>
                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium (Non-critical issue)</option>
                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High (Feature broken)</option>
                    <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>Critical (System down)</option>
                </select>
                @error('priority') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-mono text-slate-500 uppercase tracking-widest font-black mb-2">Subject / Title</label>
            <input type="text" name="subject" value="{{ old('subject') }}" class="w-full bg-slate-50 border border-slate-200 p-3 text-sm font-medium focus:border-teal-400 focus:bg-white outline-none transition-all placeholder:text-slate-400" placeholder="Brief summary of the issue..." required>
            @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-[10px] font-mono text-slate-500 uppercase tracking-widest font-black mb-2">Detailed Report</label>
            <textarea name="description" rows="6" class="w-full bg-slate-50 border border-slate-200 p-4 text-sm font-medium focus:border-teal-400 focus:bg-white outline-none transition-all placeholder:text-slate-400" placeholder="Provide URLs, steps to reproduce, or detailed instructions..." required>{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div x-data="fileUploader()" class="bg-slate-50 p-6 border border-slate-200 border-dashed relative transition-all duration-300" 
             :class="{'border-teal-400 bg-teal-50': isDragging}"
             @dragover.prevent="isDragging = true" 
             @dragleave.prevent="isDragging = false" 
             @drop.prevent="handleDrop($event)">
            
            <label class="block text-[10px] font-mono text-slate-500 uppercase tracking-widest font-black mb-4 flex items-center gap-2">
                <i class="fa-solid fa-paperclip"></i> Telemetry Logs / Screenshots
            </label>
            
            <input type="file" name="attachments[]" id="file_upload" multiple class="hidden" @change="handleFiles($event.target.files)">
            
            <div class="flex flex-col items-center justify-center py-6 text-center cursor-pointer group" @click="document.getElementById('file_upload').click()">
                <div class="w-12 h-12 bg-white flex items-center justify-center text-slate-400 mb-3 shadow-sm border border-slate-200 group-hover:text-teal-500 group-hover:border-teal-200 transition-colors">
                    <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                </div>
                <p class="text-sm font-bold text-slate-700 uppercase">Drag & Drop files here</p>
                <p class="text-[10px] text-slate-500 mt-1 font-mono uppercase tracking-widest">or click to browse local storage</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-200 border-dashed" x-show="files.length > 0" style="display: none;">
                <template x-for="(file, index) in files" :key="index">
                    <div class="relative group border border-slate-200 bg-white p-2 shadow-sm">
                        <button type="button" @click.stop="removeFile(index)" class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white flex items-center justify-center rounded-none text-[8px] font-bold hover:bg-red-600 z-10 opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                        
                        <!-- Image Preview -->
                        <template x-if="file.type.startsWith('image/')">
                            <div class="aspect-square bg-slate-100 overflow-hidden relative border border-slate-100">
                                <img :src="file.url" class="absolute inset-0 w-full h-full object-cover">
                            </div>
                        </template>
                        
                        <!-- File Icon Preview -->
                        <template x-if="!file.type.startsWith('image/')">
                            <div class="aspect-square bg-slate-900 flex flex-col items-center justify-center border border-slate-800">
                                <i class="fa-solid fa-file-code text-2xl text-teal-400 mb-2"></i>
                                <span class="text-[9px] font-mono text-slate-400 uppercase font-bold truncate w-full text-center px-2" x-text="file.extension"></span>
                            </div>
                        </template>
                        
                        <div class="mt-3 text-[9px] font-mono text-slate-600 truncate font-bold w-full" x-text="file.name"></div>
                        <div class="text-[8px] font-mono text-slate-400" x-text="formatSize(file.size)"></div>
                    </div>
                </template>
            </div>

            @error('attachments.*') <p class="text-red-500 text-[10px] uppercase font-bold mt-2"><i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $message }}</p> @enderror
        </div>

<script>
function fileUploader() {
    return {
        isDragging: false,
        files: [],
        
        handleDrop(e) {
            this.isDragging = false;
            if (e.dataTransfer.files.length > 0) {
                // Determine existing files inside DataTransfer or just overwrite 
                // We'll append for simplicity, but native input `files` property acts strictly.
                const dt = new DataTransfer();
                
                // Add old files
                this.files.forEach(f => dt.items.add(f.file));
                
                // Add new dropped files
                for(let i = 0; i < e.dataTransfer.files.length; i++) {
                    dt.items.add(e.dataTransfer.files[i]);
                }
                
                document.getElementById('file_upload').files = dt.files;
                this.syncFiles(dt.files);
            }
        },
        
        handleFiles(fileList) {
            this.syncFiles(fileList);
        },
        
        syncFiles(fileList) {
            this.files = [];
            for (let i = 0; i < fileList.length; i++) {
                let file = fileList[i];
                let fileObj = {
                    file: file,
                    name: file.name,
                    size: file.size,
                    type: file.type,
                    extension: file.name.split('.').pop(),
                    url: file.type.startsWith('image/') ? URL.createObjectURL(file) : null
                };
                this.files.push(fileObj);
            }
        },
        
        removeFile(index) {
            this.files.splice(index, 1);
            const dt = new DataTransfer();
            this.files.forEach(f => dt.items.add(f.file));
            document.getElementById('file_upload').files = dt.files;
        },
        
        formatSize(bytes) {
            if(bytes === 0) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        }
    }
}
</script>

        <div class="pt-4 border-t border-slate-100 flex justify-end">
            <button type="submit" class="btn-technical px-10 py-4 !bg-teal-500 !text-slate-950 font-black hover:!bg-teal-400 text-sm tracking-widest">
                TRANSMIT TICKET <i class="fa-solid fa-paper-plane ml-2"></i>
            </button>
        </div>
    </form>
</div>
@endsection
