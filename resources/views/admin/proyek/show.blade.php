@extends('layouts.admin')

@section('title', 'Review Proyek')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.proyek.index') }}" 
           class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Proyek
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <!-- Header -->
        <div class="px-6 py-6 border-b">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">{{ $proyek->judul }}</h1>
                    <div class="mt-2">
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                            @if($proyek->status === 'draft') bg-gray-200 text-gray-700
                            @elseif($proyek->status === 'submitted') bg-yellow-200 text-yellow-700
                            @elseif($proyek->status === 'approved') bg-green-200 text-green-700
                            @else bg-red-200 text-red-700 @endif">
                            {{ ucfirst($proyek->status) }}
                        </span>
                        <span class="ml-2 text-sm text-gray-600">oleh: {{ $proyek->user->name }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <!-- Basic Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">Informasi Dasar</h3>
                    <div class="space-y-3">
                        <div class="bg-gray-50 rounded-lg p-3">
                            <span class="text-sm text-gray-500">Kategori:</span>
                            <p class="font-medium text-gray-800">{{ $proyek->kategori }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <span class="text-sm text-gray-500">Tanggal Mulai:</span>
                            <p class="font-medium text-gray-800">{{ $proyek->tanggal_mulai->format('d F Y') }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <span class="text-sm text-gray-500">Tanggal Selesai:</span>
                            <p class="font-medium text-gray-800">{{ $proyek->tanggal_selesai->format('d F Y') }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <span class="text-sm text-gray-500">Email Mahasiswa:</span>
                            <p class="font-medium text-gray-800">{{ $proyek->user->email }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <span class="text-sm text-gray-500">Dibuat:</span>
                            <p class="font-medium text-gray-800">{{ $proyek->created_at->format('d F Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- File Attachment - DIPERBAIKI -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">File Pendukung</h3>
                    @if($proyek->file_path)
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-5">
                            <!-- Download Button - DI ATAS -->
                            <div class="mb-4">
                                <a href="{{ asset('storage/' . $proyek->file_path) }}" 
                                   target="_blank"
                                   class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white px-6 py-3 rounded-xl font-semibold text-lg transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center space-x-3 group">
                                    <svg class="w-6 h-6 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    <span>Download File</span>
                                </a>
                            </div>
                            
                            <!-- File Information -->
                            <div class="bg-white border border-blue-200 rounded-lg p-4">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="bg-blue-100 text-blue-600 rounded-xl p-4">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-800 text-base mb-1 truncate">
                                            {{ basename($proyek->file_path) }}
                                        </p>
                                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                                </svg>
                                                {{ round(Storage::disk('public')->size($proyek->file_path) / 1024, 2) }} KB
                                            </span>
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                {{ $proyek->created_at->format('d/m/Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl p-8 text-center">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-sm text-gray-500">Tidak ada file yang diupload</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Deskripsi Proyek</h3>
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <p class="text-gray-800 whitespace-pre-line">{{ $proyek->deskripsi }}</p>
                </div>
            </div>

            <!-- Feedback (if any) -->
            @if($proyek->feedback)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">Feedback Sebelumnya</h3>
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                        <p class="text-gray-800">{{ $proyek->feedback }}</p>
                    </div>
                </div>
            @endif

            <!-- Action Buttons (only for submitted status) -->
            @if($proyek->status === 'submitted')
                <div class="border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Review & Action</h3>
                    
                    <form action="{{ route('admin.proyek.approve', $proyek) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Feedback (Opsional)
                            </label>
                            <textarea name="feedback" 
                                      rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                      placeholder="Berikan feedback untuk mahasiswa...">{{ old('feedback') }}</textarea>
                        </div>
                        <button type="submit" 
                                class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium"
                                onclick="return confirm('Approve proyek ini?')">
                            ✅ Approve Proyek
                        </button>
                    </form>

                    <form action="{{ route('admin.proyek.reject', $proyek) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Feedback (Wajib untuk Reject)
                            </label>
                            <textarea name="feedback" 
                                      rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-red-500 @error('feedback') border-red-500 @enderror"
                                      placeholder="Jelaskan alasan penolakan..." required>{{ old('feedback') }}</textarea>
                            @error('feedback')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" 
                                class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium"
                                onclick="return confirm('Reject proyek ini?')">
                            ❌ Reject Proyek
                        </button>
                    </form>
                </div>
            @elseif($proyek->status === 'rejected')
                <div class="border-t pt-6">
                    <form action="{{ route('admin.proyek.reset', $proyek) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium"
                                onclick="return confirm('Reset proyek ke draft? Mahasiswa bisa edit dan submit ulang.')">
                            🔙 Reset ke Draft
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection