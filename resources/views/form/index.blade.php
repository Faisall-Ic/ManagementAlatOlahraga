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
                    <h3 class="text-lg font-bold text-white">Daftar Peminjam</h3>
                    <a href="{{ route('form.create') }}" 
                       class="bg-green-700 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow-md transition duration-200">
                        + Tambah Peminjam
                    </a>
                </div>

                <table class="w-full border border-gray-700 text-sm">
                    <thead>
                        <tr class="bg-gray-700 text-gray-200 text-center">
                            <th class="border border-gray-600 p-2">Nomor</th>
                            <th class="border border-gray-600 p-2">Nama Peminjam</th>
                            <th class="border border-gray-600 p-2">Nama Alat</th>
                            <th class="border border-gray-600 p-2">Jumlah Alat</th>
                            <th class="border border-gray-600 p-2">Tanggal Pinjam</th>
                            <th class="border border-gray-600 p-2">Tanggal Kembali</th>
                            <th class="border border-gray-600 p-2"></th>
                            <th class="border border-gray-600 p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($form as $f)
                            <tr class="text-center hover:bg-gray-700 transition">
                                <td class="border border-gray-600 p-2 font-semibold">{{ $f->id }}</td>
                                <td class="border border-gray-600 p-2 font-semibold">{{ $f->nama_pinjam}}</td>
                                <td class="border border-gray-600 p-2 font-semibold">{{ $f->nama_alat}}</td>
                                <td class="border border-gray-600 p-2 font-semibold">{{ $f->jumlah_alat }}</td>
                                <td class="border border-gray-600 p-2 font-semibold">{{ $f->tanggal_pinjam }}</td>
                                <td class="border border-gray-600 p-2 font-semibold">{{ $f->tanggal_kembali }}</td>
                                <td class="border border-gray-600 p-2 font-semibold">
                                    @if ($f['status_alat'] == 'pending')
                                        <span
                                            class="bg-yellow-100 text-yellow-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-yellow-900 dark:text-yellow-300">Pending</span>
                                    @elseif ($f['status_alat'] == 'approved')
                                        <span
                                            class="text-white text-xs font-medium mr-2 px-2.5 py-0.5 rounded bg-green-500">Approved</span>
                                    @endif
                                </td>
                                @if ($f['status_alat'] == 'pending')


                                <td class="border border-gray-600 p-2 font-semibold">
                                    <div class="flex justify-between space-x-2">
                                        <form action="{{ route('form.approve', $f->id) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit"
                                                class="flex-1 bg-green-500 text-white px-3 py-2 rounded-lg text-center hover:bg-yellow-600 transition">
                                                Approve
                                            </button>
                                        </form>


                                        <form action="{{ route('form.destroy', $f->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin mau hapus produk ini?')" class="flex-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-full bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700 transition">
                                                Decline
                                            </button>
                                        </form>

                                    </div>
                                </td>

                                @endif
                                {{-- <td class="border border-gray-600 p-2 font-semibold">
                                    @if ($f->status_alat==1)
                                        <div class="flex justify-center space-x-2">
                                            <form action="{{ route('form.approve', $f->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin mau acc?')">
                                                @csrf
                                                <button type="submit"
                                                        class="bg-green-600 hover:bg-green-800 text-white px-3 py-1 rounded-lg shadow-md transition duration-200">
                                                    Approve
                                                </button>
                                            </form>
                                            
                                            <form action="{{ route('form.destroy', $b->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin mau dihapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-700 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow-md transition duration-200">
                                                Delete
                                            </button>
                                        </div>
                                        @endif
                                    </td>
                                    </div>
                                </td> --}}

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
