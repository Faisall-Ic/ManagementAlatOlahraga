@extends('layouts.app')
@include('layouts.navigation')
@section('title', 'Pinjam Alat - Manajemen Alat Olahraga')

@section('content')
<div class="min-h-screen bg-white pt-24">
    <div class="fixed inset-0 opacity-30">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-black/5 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-black/5 rounded-full blur-3xl animate-pulse" style="animation-delay: -4s;"></div>
    </div>

    <div class="container mx-auto px-6 py-12 max-w-4xl relative z-10">
        <div class="text-center mb-16 animate-fade-in">
            <h1 class="text-6xl font-black text-black mb-6">Pinjam Alat</h1>
            <p class="text-black text-xl max-w-3xl mx-auto">Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero, ipsa.</p>
        </div>

        <div class="relative animate-slide-up">
            <div class="absolute inset-0 bg-gradient-to-r from-black/5 to-gray-500/5 rounded-3xl blur-xl"></div>
            <div class="relative bg-black/5 backdrop-blur-sm border border-black/10 rounded-3xl p-8 lg:p-12">
                
                @if ($errors->any())
                    <div class="relative mb-8 animate-slide-up">
                        <div class="absolute inset-0 bg-gradient-to-r from-red-500/10 to-pink-500/10 rounded-2xl blur-lg"></div>
                        <div class="relative bg-red-500/10 backdrop-blur-sm border border-red-500/20 rounded-2xl p-6">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-red-600 font-bold text-lg">Validation Required</h3>
                            </div>
                            <div class="space-y-2">
                                @foreach ($errors->all() as $error)
                                    <div class="flex items-center space-x-2 text-red-500">
                                        <div class="w-1.5 h-1.5 bg-red-600 rounded-full"></div>
                                        <span class="text-sm">{{ $error }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('form.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label class="flex items-center space-x-2 text-black font-bold text-lg">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Nama Peminjam</span>
                            </label>
                            <input type="text" name="nama_pinjam" value="{{ old('nama_pinjam') }}" 
                                   placeholder="Isi Nama Anda..."
                                   class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label class="flex items-center space-x-2 text-black font-bold text-lg">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Nama Alat</span>
                            </label>
                            <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" 
                                   placeholder="Isi Nama Alat..."
                                   class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">
                        </div>
                    </div>



                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label class="flex items-center space-x-2 text-black font-bold text-lg">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span>Jumlah Alat</span>
                            </label>
                             <input type="text" name="jumlah_alat" value="{{ old('jumlah_alat') }}" 
                                   placeholder="Isi Jumlah Alat..."
                                   class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">
                        </div>
                    </div>
                    
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label class="flex items-center space-x-2 text-black font-bold text-lg">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span>Tanggal Pinjam</span>
                            </label>
                             <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}" 
                                   class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">
                        </div>
                    </div>
                    
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label class="flex items-center space-x-2 text-black font-bold text-lg">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <span>Tanggal Kembalikan</span>
                            </label>
                             <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" 
                                   class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">
                        </div>
                    </div>


                    <div class="flex sm:flex-row gap-6 pt-8">
                        <button type="submit" class="group flex-1 relative overflow-hidden bg-gradient-to-r from-black to-gray-700 px-8 py-5 rounded-2xl font-bold text-lg hover:from-gray-900 hover:to-black transition-all duration-500 transform hover:scale-105 hover:shadow-2xl hover:shadow-black/25">
                            <span class="relative z-10 flex items-center justify-center space-x-3">
                                <svg class="w-6 h-6 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                <span>PINJAM ALAT</span>
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-gray-700/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </button>
                        
                        <a href="{{ route('welcome') }}" class="group flex-1 relative bg-black/5 border border-black/20 text-black px-8 py-5 rounded-2xl font-bold text-lg hover:bg-black/10 hover:border-black/30 transition-all duration-300 text-center">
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
