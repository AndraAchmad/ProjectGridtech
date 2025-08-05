@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold">Manajemen Proyek</h2>
        <a href="{{ route('projects.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fa-solid fa-plus"></i> Tambah Proyek
        </a>
    </div>
<div class="mb-6">
    <form action="{{ route('projects.index') }}" method="GET">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="search" placeholder="Cari nama proyek..." class="w-full px-4 py-2 border rounded-lg" value="{{ $search ?? '' }}">
            <select name="status" class="w-full px-4 py-2 border rounded-lg">
                <option value="">Semua Status</option>
                <option value="pending" {{ ($status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="on progress" {{ ($status ?? '') == 'on progress' ? 'selected' : '' }}>On Progress</option>
                <option value="done" {{ ($status ?? '') == 'done' ? 'selected' : '' }}>Done</option>
            </select>
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900">
                <i class="fa-solid fa-search"></i> Cari
            </button>
        </div>
    </form>
</div>
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-3 px-4 text-left">Nama Proyek</th>
                    <th class="py-3 px-4 text-left">Status</th>
                    <th class="py-3 px-4 text-left">Tanggal Dibuat</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                <tr class="border-b">
                    <td class="py-3 px-4">{{ $project->name }}</td>
                    <td class="py-3 px-4">
                <td class="py-3 px-4">
    <a href="{{ route('projects.show', $project->id) }}" class="text-blue-600 hover:underline font-semibold">
        {{ $project->name }}
    </a>
</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            @if($project->status == 'done') bg-green-200 text-green-800
                            @elseif($project->status == 'on progress') bg-blue-200 text-blue-800
                            @else bg-yellow-200 text-yellow-800 @endif">
                            {{ ucfirst($project->status) }}
                        </span>
                    </td>
                    <td class="py-3 px-4">{{ $project->created_at->format('d M Y') }}</td>
                    <td class="py-3 px-4 text-center">
                        <a href="{{ route('projects.edit', $project->id) }}" class="text-yellow-500 hover:text-yellow-700 mr-4">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 px-4 text-center text-gray-500">Belum ada proyek.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $projects->links() }} </div>
</div>
@endsection