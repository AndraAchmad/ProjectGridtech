@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <h1 class="text-2xl font-semibold mb-6">Lacak Kemajuan Proyek</h1>

                <form action="{{ route('tracking') }}" method="GET" class="mb-8 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <input type="text" name="search" placeholder="Cari proyek..." class="w-full px-4 py-2 border rounded-lg dark:bg-gray-800 dark:border-gray-600" value="{{ request('search') }}">
                        <select name="status" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-800 dark:border-gray-600">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="on progress" {{ request('status') == 'on progress' ? 'selected' : '' }}>On Progress</option>
                            <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
                        </select>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Filter</button>
                    </div>
                </form>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($projects as $project)
                        <a href="{{ route('tracking.show', $project->id) }}" class="block bg-gray-50 dark:bg-gray-700/50 rounded-lg p-6 transform hover:-translate-y-1 transition-transform duration-300 border dark:border-gray-700">
                            <div class="flex justify-between items-start mb-2">
                                <h2 class="text-xl font-bold truncate">{{ $project->name }}</h2>
                                <span class="px-2 py-1 text-xs font-bold rounded-full
                                    @if($project->status == 'done') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                    @elseif($project->status == 'on progress') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                                    @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300 @endif">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Dibuat pada: {{ $project->created_at->format('d M Y') }}</p>
                        </a>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <p class="text-gray-500 text-lg">Tidak ada proyek yang cocok dengan pencarian Anda.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $projects->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection