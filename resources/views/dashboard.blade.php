@extends('layouts.app')
@include('layouts.navigation')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="bg-green-700 text-gray-100">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    
    @section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-emerald-600 text-white p-3 rounded mb-4 text-center shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-gray-800 shadow-lg rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-white">Daftar Alat</h3>
                    <a href="{{ route('alat.create') }}" 
                       class="bg-green-700 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow-md transition duration-200">
                        + Tambah Alat
                    </a>
                </div>

                <table class="w-full border border-gray-700 text-sm">
                    <thead>
                        <tr class="bg-gray-700 text-gray-200 text-center">
                            <th class="border border-gray-600 p-2">Nomor</th>
                            <th class="border border-gray-600 p-2">Nama Alat</th>
                            <th class="border border-gray-600 p-2">Status</th>
                            <th class="border border-gray-600 p-2">Jumlah</th>
                            <th class="border border-gray-600 p-2">Gambar</th>
                            <th class="border border-gray-600 p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alat as $a)
                            <tr class="text-center hover:bg-gray-700 transition">
                                <td class="border border-gray-600 p-2 font-semibold">{{ $a->id }}</td>
                                <td class="border border-gray-600 p-2 font-semibold">{{ $a->nama_alat }}</td>
                                <td class="border border-gray-600 p-2 font-semibold">{{ $a->status_alat }}</td>
                                <td class="border border-gray-600 p-2 font-semibold">{{ $a->jumlah_alat }}</td>
                                <td class="border border-gray-600 p-2 font-semibold">
                                    @if($a->gambar_alat)
                                        <img src="{{ asset('storage/' .$a->gambar_alat) }}" alt="gambar" class="h-16 mx-auto rounded">
                                    @else
                                        <span class="text-gray-400 italic">Tidak ada gambar</span>
                                    @endif
                                </td>

                                <td class="border border-gray-600 p-2 font-semibold">
                                    <div class="flex justify-center space-x-2">
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('alat.edit', $a->id) }}"
                                        class="bg-green-700 hover:bg-gray-700 text-white px-3 py-1 rounded-lg shadow-md transition duration-200">
                                            Edit
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('alat.destroy', $a->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin mau dihapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-700 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow-md transition duration-200">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center p-4 text-gray-400 italic">Belum ada produk</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>
