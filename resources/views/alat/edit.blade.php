@extends('layouts.app')
@include('layouts.navigation')
@section('title', 'Edit Alat - Manajemen Alat Olahraga')

@section('content')
<div class="min-h-screen bg-white pt-24">
    <div class="fixed inset-0 opacity-30">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-black/5 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-gray-700/5 rounded-full blur-3xl animate-pulse" style="animation-delay: -4s;"></div>
    </div>

    <div class="container mx-auto px-6 py-12 max-w-4xl relative z-10">
        <div class="text-center mb-16 animate-fade-in">
            <h1 class="text-6xl font-black text-black mb-6">Edit Alat</h1>
            <p class="text-black text-xl max-w-3xl mx-auto">Lorem ipsum dolor sit amet consectetur adipisicing elit. Consectetur, aspernatur.</p>
        </div>

        <div class="relative animate-slide-up">
            <div class="absolute inset-0 bg-gradient-to-r from-black/5 to-gray-400/5 rounded-3xl blur-xl"></div>
            <div class="relative bg-black/5 backdrop-blur-sm border border-black/10 rounded-3xl p-8 lg:p-12">
                
                @if ($errors->any())
                    <div class="relative mb-8 animate-slide-up">
                        <div class="absolute inset-0 bg-gradient-to-r from-red-500/10 to-pink-500/10 rounded-2xl blur-lg"></div>
                        <div class="relative bg-red-500/10 backdrop-blur-sm border border-red-500/20 rounded-2xl p-6">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-red-600 font-bold text-lg">Validation Required</h3>
                            </div>
                            <div class="space-y-2">
                                @foreach ($errors->all() as $error)
                                    <div class="flex items-center space-x-2 text-red-500">
                                        <div class="w-1.5 h-1.5 bg-red-500 rounded-full"></div>
                                        <span class="text-sm">{{ $error }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('alat.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="grid  gap-6">
                        <div class="space-y-3">
                            <label class="flex items-center space-x-2 text-black font-bold text-lg">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Nama Alat</span>
                            </label>
                            <div class="relative">
                                <input type="text" name="nama_alat" value="{{ old('nama_alat', $item->nama_alat) }}" 
                                       placeholder="Isi Nama Alat..."
                                       class="w-full bg-black/5 backdrop-blur-sm border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black/50 focus:bg-black/10 focus:outline-none transition-all duration-300">
                            </div>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-center space-x-2 text-black font-bold text-lg">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                <span>Status</span>
                            </label>
                            <select name="status_alat" 
                                    class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">
                                <option value="">-- Pilih Status --</option>
                                <option value="Baik" {{ old('status_alat', $item->status_alat) == 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Rusak" {{ old('status_alat', $item->status_alat) == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-3">
                            <label class="flex items-center space-x-2 text-black font-bold text-lg">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Jumlah</span>
                            </label>
                            <div class="relative">
                                <input type="text" name="jumlah_alat" value="{{ old('jumlah_alat', $item->jumlah_alat) }}" 
                                       placeholder="Isi Jumlah Alat..."
                                       class="w-full bg-black/5 backdrop-blur-sm border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black/50 focus:bg-black/10 focus:outline-none transition-all duration-300">
                            </div>
                        </div>

                    <div class="space-y-4">
                        <label class="flex items-center space-x-2 text-black font-bold text-lg">
                            <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>Gambar Alat</span>
                        </label>
                        
                        @if($item->gambar_alat)
                            <div class="relative mb-6">
                                <div class="relative bg-black/5 backdrop-blur-sm border border-black/10 rounded-2xl p-6">
                                    <p class="text-black font-medium mb-4 flex items-center space-x-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                        <span>Current Product:</span>
                                    </p>
                                    <div class="relative inline-block">
                                        <img src="{{ asset('storage/' . $item->gambar_alat) }}" 
                                             alt="{{ $item->nama_alat }}"
                                             class="w-64 h-64 object-cover rounded-xl border border-black/20 hover:scale-105 transition-transform duration-300">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-xl opacity-0 hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                                            <div>
                                                <span class="text-black text-sm font-semibold block">{{ $item->nama_alat }}</span>
                                                <span class="text-gray-700 text-xs">Stock: {{ $item->jumlah_alat }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="relative">
                            <div class="bg-black/5 backdrop-blur-sm border-2 border-dashed border-black/20 rounded-2xl p-16 text-center hover:border-black/40 hover:bg-black/10 transition-all duration-300 group">
                                <div class="w-20 h-20 bg-gradient-to-br from-black/10 to-gray-600/10 rounded-full flex items-center justify-center mx-auto mb-8 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-10 h-10 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                </div>
                                <input type="file" name="gambar_alat" accept="image/*"
                                       class="w-full text-black file:mr-4 file:py-4 file:px-8 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-gradient-to-r file:from-gray-800 file:to-black file:text-white hover:file:from-gray-700 hover:file:to-gray-900 file:transition-all file:duration-300">
                                <p class="text-black mt-6 font-medium text-lg">Upload gambar alat yang baru</p>
                                <p class="text-gray-600 text-sm mt-3">JPG, PNG, GIF up to 10MB • Professional quality recommended</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-6 pt-8">
                        <button type="submit" class="group flex-1 relative overflow-hidden bg-gradient-to-r from-gray-800 to-black text-black px-8 py-5 rounded-2xl font-bold text-lg hover:from-gray-700 hover:to-gray-900 transition-all duration-500 transform hover:scale-105 hover:shadow-2xl hover:shadow-gray-400/25">
                            <span class="relative z-10 flex items-center justify-center space-x-3">
                                <svg class="w-6 h-6 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>UPDATE ALAT</span>
                            </span>
                        </button>
                        
                        <a href="{{ route('dashboard') }}" class="group flex-1 relative bg-black/5 backdrop-blur-sm border border-black/20 text-black px-8 py-5 rounded-2xl font-bold text-lg hover:bg-black/10 hover:border-black/30 transition-all duration-300 text-center">
                            <span class="flex items-center justify-center space-x-3">
                                <svg class="w-6 h-6 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                                </svg>
                                <span>CANCEL</span>
                            </span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
