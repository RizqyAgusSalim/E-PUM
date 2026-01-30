@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Gradient Background Container -->
    <div class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen py-8">
        
        <!-- Welcome Banner dengan Gradient -->
        <div class="bg-gradient-to-r from-purple-600 via-indigo-700 to-blue-800 rounded-2xl shadow-2xl p-8 mb-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-4xl font-extrabold mb-2 flex items-center">
                        <span class="mr-3">👋</span>
                        Selamat Datang, Admin!
                    </h2>
                    <p class="text-purple-100 text-lg">Review dan kelola proyek mahasiswa dengan mudah</p>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-center">
                        <div class="text-3xl font-bold">{{ \Carbon\Carbon::now()->format('d') }}</div>
                        <div class="text-sm uppercase tracking-wider">{{ \Carbon\Carbon::now()->format('M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards dengan Warna yang Berbeda -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <!-- Total Mahasiswa -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl shadow-xl p-6 text-white hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium mb-2">Total Mahasiswa</p>
                        <p class="text-4xl font-extrabold">{{ \App\Models\User::where('role', 'mahasiswa')->count() }}</p>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-white/30">
                    <a href="{{ route('admin.mahasiswa.index') }}" class="text-purple-100 text-xs hover:underline">
                        Lihat Semua →
                    </a>
                </div>
            </div>

            <!-- Total Proyek - Biru -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl shadow-xl p-6 text-white hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-2">Total Proyek</p>
                        <p class="text-4xl font-extrabold">{{ \App\Models\Proyek::count() }}</p>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-white/30">
                    <span class="text-blue-100 text-xs">Semua proyek terdaftar</span>
                </div>
            </div>

            <!-- Draft - Abu-abu -->
            <div class="bg-gradient-to-br from-gray-500 to-gray-600 rounded-2xl shadow-xl p-6 text-white hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-100 text-sm font-medium mb-2">Draft</p>
                        <p class="text-4xl font-extrabold">
                            {{ \App\Models\Proyek::where('status', 'draft')->count() }}
                        </p>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-white/30">
                    <span class="text-gray-100 text-xs">Belum disubmit</span>
                </div>
            </div>

            <!-- Submitted - Kuning -->
            <div class="bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl shadow-xl p-6 text-white hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm font-medium mb-2">Menunggu Review</p>
                        <p class="text-4xl font-extrabold">
                            {{ \App\Models\Proyek::where('status', 'submitted')->count() }}
                        </p>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-white/30">
                    <span class="text-yellow-100 text-xs">Perlu tindakan</span>
                </div>
            </div>

            <!-- Approved - Hijau -->
            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl shadow-xl p-6 text-white hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-2">Approved</p>
                        <p class="text-4xl font-extrabold">
                            {{ \App\Models\Proyek::where('status', 'approved')->count() }}
                        </p>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-white/30">
                    <span class="text-green-100 text-xs">Sudah disetujui</span>
                </div>
            </div>
        </div>

        <!-- Recent Submissions dengan Card Modern -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="px-8 py-6 bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
                <h3 class="text-2xl font-bold flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Proyek Menunggu Review
                </h3>
            </div>
            
            @php
                $submitted = \App\Models\Proyek::where('status', 'submitted')
                    ->with('user')
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp
            
            @if($submitted->count() > 0)
                <div class="divide-y divide-gray-100">
                    @foreach($submitted as $proyek)
                        <div class="p-6 hover:bg-gradient-to-r from-blue-50 to-indigo-50 transition-all duration-300 cursor-pointer">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <div class="bg-blue-100 text-blue-600 rounded-full p-2 mr-3">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                        </div>
                                        <h4 class="text-lg font-bold text-gray-800 hover:text-blue-600 transition-colors">
                                            {{ $proyek->judul }}
                                        </h4>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4 mt-4">
                                        <div class="bg-gray-50 rounded-lg p-3">
                                            <p class="text-xs text-gray-500 font-medium">Mahasiswa</p>
                                            <p class="text-sm font-semibold text-gray-700">{{ $proyek->user->name }}</p>
                                        </div>
                                        <div class="bg-gray-50 rounded-lg p-3">
                                            <p class="text-xs text-gray-500 font-medium">Kategori</p>
                                            <p class="text-sm font-semibold text-gray-700">{{ $proyek->kategori }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center mt-4 space-x-4 text-sm text-gray-600">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span>{{ $proyek->tanggal_mulai->format('d/m/Y') }} - {{ $proyek->tanggal_selesai->format('d/m/Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ml-6 flex items-center">
                                    <a href="{{ route('admin.proyek.show', $proyek) }}" 
                                       class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                        Review
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="px-8 py-6 bg-gray-50 border-t">
                    <div class="text-center">
                        <a href="{{ route('admin.proyek.index') }}" 
                           class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold hover:underline">
                            <span>Lihat Semua Proyek</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            @else
                <div class="p-16 text-center">
                    <div class="bg-gradient-to-br from-green-100 to-emerald-100 rounded-2xl p-8 inline-block">
                        <svg class="w-20 h-20 text-green-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mt-4">Tidak Ada Proyek Menunggu Review</h3>
                    <p class="text-gray-500 mt-2">Semua proyek sudah diproses atau belum ada yang disubmit</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection