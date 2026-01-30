@extends('layouts.admin')

@section('title', 'Tolak Proyek')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.proyek.show', $proyek) }}" 
           class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Detail Proyek
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-6 border-b">
            <h1 class="text-3xl font-bold text-gray-800">Tolak Proyek</h1>
            <p class="text-gray-600 mt-2">Berikan alasan penolakan kepada mahasiswa</p>
        </div>

        <div class="p-6">
            <!-- Proyek Info -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $proyek->judul }}</h3>
                <p class="text-gray-600">{{ $proyek->kategori }}</p>
                <p class="text-sm text-gray-500 mt-1">oleh: {{ $proyek->user->name }}</p>
            </div>

            <!-- Reject Form -->
            <form action="{{ route('admin.proyek.reject', $proyek) }}" method="POST">
                @csrf
                @method('POST')

                <div class="mb-6">
                    <label for="feedback" class="block text-sm font-medium text-gray-700 mb-2">
                        Alasan Penolakan <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="feedback" 
                        name="feedback" 
                        rows="8" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('feedback') border-red-500 @enderror" 
                        placeholder="Jelaskan secara detail mengapa proyek ini ditolak. Berikan saran perbaikan kepada mahasiswa...">{{ old('feedback') }}</textarea>
                    
                    @error('feedback')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    
                    <p class="mt-2 text-xs text-gray-500">
                        Feedback ini akan dikirim ke mahasiswa untuk membantu mereka memperbaiki proyek.
                    </p>
                </div>

                <div class="flex justify-between items-center">
                    <a href="{{ route('admin.proyek.show', $proyek) }}" 
                       class="px-6 py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-medium transition-all">
                        Batal
                    </a>
                    
                    <button type="submit" 
                            class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition-all shadow-lg hover:shadow-xl"
                            onclick="return confirm('Yakin ingin menolak proyek ini? Mahasiswa akan menerima feedback Anda.')">
                        ❌ Tolak Proyek Ini
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection