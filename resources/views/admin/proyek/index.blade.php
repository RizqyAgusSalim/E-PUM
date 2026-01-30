@extends('layouts.admin')

@section('title', 'Review Proyek')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Review Proyek Mahasiswa</h1>
        
        <div class="flex space-x-2">
            <a href="{{ route('admin.proyek.index') }}" 
               class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 {{ !isset($status) ? 'bg-blue-600 text-white' : '' }}">
                Semua
            </a>
            <a href="{{ route('admin.proyek.filter', 'draft') }}" 
               class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 {{ isset($status) && $status == 'draft' ? 'bg-blue-600 text-white' : '' }}">
                Draft
            </a>
            <a href="{{ route('admin.proyek.filter', 'submitted') }}" 
               class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 {{ isset($status) && $status == 'submitted' ? 'bg-blue-600 text-white' : '' }}">
                Submitted
            </a>
            <a href="{{ route('admin.proyek.filter', 'approved') }}" 
               class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 {{ isset($status) && $status == 'approved' ? 'bg-blue-600 text-white' : '' }}">
                Approved
            </a>
            <a href="{{ route('admin.proyek.filter', 'rejected') }}" 
               class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 {{ isset($status) && $status == 'rejected' ? 'bg-blue-600 text-white' : '' }}">
                Rejected
            </a>
        </div>
    </div>

    @if($proyeks->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mahasiswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($proyeks as $proyek)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $proyek->judul }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ $proyek->tanggal_mulai->format('d/m/Y') }} - 
                                    {{ $proyek->tanggal_selesai->format('d/m/Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $proyek->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $proyek->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $proyek->kategori }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($proyek->status === 'draft') bg-gray-100 text-gray-800
                                    @elseif($proyek->status === 'submitted') bg-yellow-100 text-yellow-800
                                    @elseif($proyek->status === 'approved') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($proyek->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('admin.proyek.show', $proyek) }}" 
                                    class="text-blue-600 hover:text-blue-900">
                                    Review
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $proyeks->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
            </svg>
            <p class="text-gray-500 mb-4">Tidak ada proyek</p>
        </div>
    @endif
</div>
@endsection