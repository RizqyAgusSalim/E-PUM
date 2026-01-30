@extends('layouts.admin')

@section('title', 'Daftar Mahasiswa')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Daftar Mahasiswa</h1>
        <div class="text-sm text-gray-600">
            Total: <span class="font-semibold">{{ $mahasiswas->total() }}</span> Mahasiswa
        </div>
    </div>

    @if($mahasiswas->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Proyek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Proyek Terakhir</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Proyek Terakhir</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($mahasiswas as $index => $mahasiswa)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $mahasiswas->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $mahasiswa->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $mahasiswa->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($mahasiswa->proyeks_count > 0) bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $mahasiswa->proyeks_count }} Proyek
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($mahasiswa->proyeks->count() > 0)
                                    @php
                                        $latestProyek = $mahasiswa->proyeks->first();
                                        $statusColors = [
                                            'draft' => 'bg-gray-100 text-gray-800',
                                            'submitted' => 'bg-yellow-100 text-yellow-800',
                                            'approved' => 'bg-green-100 text-green-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$latestProyek->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($latestProyek->status) }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-600">
                                        Belum Ada Proyek
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($mahasiswa->proyeks->count() > 0)
                                    <div class="text-sm text-gray-900">{{ $mahasiswa->proyeks->first()->judul }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $mahasiswa->proyeks->first()->created_at->diffForHumans() }}
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if($mahasiswa->proyeks->count() > 0)
                                    <a href="{{ route('admin.proyek.show', $mahasiswa->proyeks->first()) }}" 
                                       class="text-blue-600 hover:text-blue-900">
                                        Lihat Proyek
                                    </a>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $mahasiswas->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">Belum Ada Mahasiswa</h3>
            <p class="text-gray-500">Tidak ada mahasiswa yang terdaftar dalam sistem.</p>
        </div>
    @endif
</div>
@endsection