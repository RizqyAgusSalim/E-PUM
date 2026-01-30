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
                        <div>
                            <span class="text-sm text-gray-500">Kategori:</span>
                            <p class="font-medium text-gray-800">{{ $proyek->kategori }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Tanggal Mulai:</span>
                            <p class="font-medium text-gray-800">{{ $proyek->tanggal_mulai->format('d F Y') }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Tanggal Selesai:</span>
                            <p class="font-medium text-gray-800">{{ $proyek->tanggal_selesai->format('d F Y') }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Email Mahasiswa:</span>
                            <p class="font-medium text-gray-800">{{ $proyek->user->email }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Dibuat:</span>
                            <p class="font-medium text-gray-800">{{ $proyek->created_at->format('d F Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- File Attachment -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">File Pendukung</h3>
                    @if($proyek->file_path)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-8 h-8 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ basename($proyek->file_path) }}</p>
                                        <p class="text-xs text-gray-500">
                                            {{ round(Storage::disk('public')->size($proyek->file_path) / 1024, 2) }} KB
                                        </p>
                                    </div>
                                </div>
                                <a href="{{ asset('storage/' . $proyek->file_path) }}" 
                                   target="_blank"
                                   class="text-blue-600 hover:text-blue-800">
                                    Download
                                </a>
                            </div>
                        </div>
                    @else
                        <p class="text-gray-500">Tidak ada file yang diupload</p>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Deskripsi Proyek</h3>
                <div class="bg-gray-50 p-4 rounded-lg">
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