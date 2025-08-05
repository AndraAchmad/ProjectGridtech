<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gridtech</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .sidebar { background-color: #1F2937; }
        .sidebar a:hover, .sidebar a.active { background-color: #374151; }
        .status-dot { height: 8px; width: 8px; border-radius: 50%; display: inline-block; }
        .status-pending { background-color: #f59e0b; }
        .status-on-progress { background-color: #3b82f6; }
        .status-done { background-color: #22c55e; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <aside class="sidebar w-64 text-white flex-shrink-0">
            <div class="p-6 text-center border-b border-white/10">
                <h1 class="text-2xl font-bold tracking-wider">GRIDTECH</h1>
            </div>

            <nav class="p-4 space-y-2">
    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded text-sm font-semibold hover:bg-gray-700 @if(request()->routeIs('admin.dashboard')) bg-gray-900 @endif">
        <i class="fa-solid fa-tachometer-alt fa-fw w-6"></i> Dashboard
    </a>

    <a href="{{ route('admin.projects.index') }}" class="block px-4 py-2 rounded text-sm font-semibold hover:bg-gray-700 @if(request()->routeIs('admin.projects.*')) bg-gray-900 @endif">
        <i class="fa-solid fa-briefcase fa-fw w-6"></i> Manajemen Proyek
    </a>

    <h2 class="px-4 pt-4 pb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Project</h2>

    @if(isset($projects) && $projects->count() > 0)
        @foreach($projects as $project)
            <a href="{{ route('admin.projects.show', $project->id) }}" class="block px-4 py-2 rounded text-sm hover:bg-gray-700/50">
                <div class="flex justify-between items-center">
                    <span class="truncate" title="{{ $project->name }}">{{ $project->name }}</span>
                    <span class="status-dot flex-shrink-0 ml-2
                        @if($project->status == 'pending') status-pending @endif
                        @if($project->status == 'on progress') status-on-progress @endif
                        @if($project->status == 'done') status-done @endif
                    "></span>
                </div>
            </a>
        @endforeach
    @else
        <p class="px-4 text-gray-400 text-sm">Belum ada proyek.</p>
    @endif
</nav>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                <div class="text-xl font-semibold text-gray-700">
                   @yield('header-title', 'DASHBOARD')
                </div>
                <div class="flex items-center space-x-4">
                    <span class="font-semibold">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                         @csrf
                         <button type="submit" class="text-gray-500 hover:text-red-600">
                            <i class="fa-solid fa-right-from-bracket"></i>
                         </button>
                    </form>
                </div>
            </header>
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>