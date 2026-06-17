@extends('layouts.admin')

@section('header_title', 'Edit Banner Slider')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header Actions -->
    <div class="flex items-center justify-between border-b border-slate-800 pb-5">
        <div>
            <h2 class="text-xl font-bold text-white">Modify Slider Banner</h2>
            <p class="text-sm text-slate-400">Update title, subtitle, order or replace the slider graphic asset.</p>
        </div>
        <a href="{{ route('banners.index') }}" 
           class="inline-flex items-center gap-2 rounded-xl bg-slate-800 hover:bg-slate-700 px-4 py-2.5 text-sm font-semibold text-slate-300 hover:text-white transition-colors border border-slate-700">
            &larr; Back to Directory
        </a>
    </div>

    <!-- Form -->
    <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-xl text-left">
        <form action="{{ route('banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Banner Title</label>
                    <input type="text" 
                           name="title" 
                           id="title" 
                           placeholder="e.g. Experience the Magic of Carnivals" 
                           value="{{ old('title', $banner->title) }}"
                           class="w-full bg-[#050816] border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                    @error('title')
                        <p class="mt-1 text-xs text-rose-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sort Order -->
                <div>
                    <label for="sort_order" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Sort Order</label>
                    <input type="number" 
                           name="sort_order" 
                           id="sort_order" 
                           value="{{ old('sort_order', $banner->sort_order) }}"
                           class="w-full bg-[#050816] border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                    @error('sort_order')
                        <p class="mt-1 text-xs text-rose-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Subtitle -->
            <div>
                <label for="subtitle" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Banner Subtitle / Description</label>
                <textarea name="subtitle" 
                          id="subtitle" 
                          rows="4" 
                          placeholder="Provide a detailed description to overlay on the slider banner..."
                          class="w-full bg-[#050816] border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">{{ old('subtitle', $banner->subtitle) }}</textarea>
                @error('subtitle')
                    <p class="mt-1 text-xs text-rose-500 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-6">
                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Replace Banner Image (Optional)</label>
                    <input type="file" 
                           name="image" 
                           id="image" 
                           class="w-full bg-[#050816] border border-slate-800 rounded-xl px-4 py-2 text-sm text-slate-300 focus:outline-none focus:border-indigo-500 transition-colors file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600/10 file:text-indigo-400 hover:file:bg-indigo-600/20">
                    <p class="mt-2 text-xs text-slate-500">Leave blank to keep the current banner graphic.</p>
                    @error('image')
                        <p class="mt-1 text-xs text-rose-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Banner Status</label>
                    <select name="status" 
                            id="status" 
                            class="w-full bg-[#050816] border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors">
                        <option value="1" {{ old('status', $banner->status) == '1' ? 'selected' : '' }}>Active / Visible</option>
                        <option value="0" {{ old('status', $banner->status) == '0' ? 'selected' : '' }}>Disabled / Hidden</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-rose-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Current Image Preview -->
            @if($banner->image)
                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Current Image Preview</span>
                    <div class="h-32 w-64 overflow-hidden rounded-xl border border-slate-800 bg-slate-950">
                        <img src="{{ asset($banner->image) }}" class="h-full w-full object-cover">
                    </div>
                </div>
            @endif

            <!-- Submit -->
            <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                <a href="{{ route('banners.index') }}" class="rounded-xl px-6 py-3 text-sm font-semibold text-slate-400 hover:text-white transition-colors bg-slate-800/30 border border-slate-800">Cancel</a>
                <button type="submit" class="rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-500/20 transition-all">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
