@extends('layouts.mahasiswa')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <h2 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
        <p class="text-blue-100">Kelola proyek mandiri kamu di sini</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Proyek -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-gray-500 text-sm">Total Proyek</p>
                    <p class="text-3xl font-bold text-gray-800">{{ auth()->user()->proyeks()->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Submitted Proyek -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-gray-500 text-sm">Proyek Submitted</p>
                    <p class="text-3xl font-bold text-gray-800">
                        {{ auth()->user()->proyeks()->where('status', 'submitted')->count() }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Approved Proyek -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-gray-500 text-sm">Proyek Approved</p>
                    <p class="text-3xl font-bold text-gray-800">
                        {{ auth()->user()->proyeks()->where('status', 'approved')->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Proyek -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-xl font-bold text-gray-800">Proyek Terbaru</h3>
        </div>
        
        @if(auth()->user()->proyeks()->count() > 0)
            <div class="divide-y">
                @foreach(auth()->user()->proyeks()->latest()->take(5)->get() as $proyek)
                    <div class="p-6 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="text-lg font-semibold text-gray-800">{{ $proyek->judul }}</h4>
                                <p class="text-gray-600 text-sm mt-1">{{ $proyek->kategori }}</p>
                                <p class="text-gray-500 text-sm mt-1">
                                    {{ $proyek->tanggal_mulai->format('d/m/Y') }} - 
                                    {{ $proyek->tanggal_selesai->format('d/m/Y') }}
                                </p>
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full mt-2
                                    @if($proyek->status === 'draft') bg-gray-200 text-gray-700
                                    @elseif($proyek->status === 'submitted') bg-yellow-200 text-yellow-700
                                    @elseif($proyek->status === 'approved') bg-green-200 text-green-700
                                    @else bg-red-200 text-red-700 @endif">
                                    {{ ucfirst($proyek->status) }}
                                </span>
                            </div>
                            <a href="{{ route('mahasiswa.proyek.show', $proyek) }}" 
                               class="text-blue-600 hover:text-blue-800 font-medium">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="px-6 py-4 border-t text-center">
                <a href="{{ route('mahasiswa.proyek.index') }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium">
                    Lihat Semua Proyek
                </a>
            </div>
        @else
            <div class="p-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-gray-500 mb-4">Belum ada proyek</p>
                <a href="{{ route('mahasiswa.proyek.create') }}" 
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium">
                    Buat Proyek Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection