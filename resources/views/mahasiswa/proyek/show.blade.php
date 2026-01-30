@extends('layouts.mahasiswa')

@section('title', 'Detail Proyek')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('mahasiswa.proyek.index') }}" 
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
                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full mt-2
                        @if($proyek->status === 'draft') bg-gray-200 text-gray-700
                        @elseif($proyek->status === 'submitted') bg-yellow-200 text-yellow-700
                        @elseif($proyek->status === 'approved') bg-green-200 text-green-700
                        @else bg-red-200 text-red-700 @endif">
                        {{ ucfirst($proyek->status) }}
                    </span>
                </div>
                
                @if($proyek->status === 'draft')
                    <div class="space-x-2">
                        <a href="{{ route('mahasiswa.proyek.edit', $proyek) }}" 
                           class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-medium">
                            Edit
                        </a>
                        <form action="{{ route('mahasiswa.proyek.submit', $proyek) }}" 
                              method="POST" 
                              class="inline"
                              onsubmit="return confirm('Submit proyek ini untuk direview?')">
                            @csrf
                            <button type="submit" 
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                                Submit untuk Review
                            </button>
                        </form>
                    </div>
                @endif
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
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Deskripsi</h3>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-800 whitespace-pre-line">{{ $proyek->deskripsi }}</p>
                </div>
            </div>

            <!-- Feedback (if any) -->
            @if($proyek->feedback)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">Feedback dari Admin</h3>
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                        <p class="text-gray-800">{{ $proyek->feedback }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection