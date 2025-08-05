@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex flex-col sm:flex-row justify-between items-start">
            <div>
                <a href="{{ route('admin.projects.index') }}" class="text-sm text-blue-600 hover:underline mb-2 inline-block">&larr; Kembali ke Semua Proyek</a>
                <h2 class="text-3xl font-bold text-gray-800">{{ $project->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">Dibuat pada: {{ $project->created_at->format('d F Y') }}</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <span class="px-3 py-1 text-sm font-bold rounded-full
                    @if($project->status == 'done') bg-green-200 text-green-800
                    @elseif($project->status == 'on progress') bg-blue-200 text-blue-800
                    @else bg-yellow-200 text-yellow-800 @endif">
                    Status: {{ ucfirst($project->status) }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold mb-6">Alur Kerja Proyek</h3>
            @if ($project->workflows->isEmpty())
                <p class="text-gray-500">Belum ada alur kerja yang ditambahkan.</p>
            @else
                <div class="relative border-l-2 border-gray-200 pl-6 space-y-8">
                    @foreach ($project->workflows as $workflow)
                    <div class="relative">
                        <div class="absolute -left-[35px] top-1 h-4 w-4 rounded-full flex items-center justify-center {{ $workflow->status == 'done' ? 'bg-green-500' : 'bg-yellow-500' }}">
                            @if($workflow->status == 'done')
                            <i class="fa-solid fa-check fa-xs text-white"></i>
                            @endif
                        </div>
                        <div class="flex justify-between items-center">
                            <h4 class="text-lg font-semibold">{{ $workflow->stage_name }}</h4>
                            <span class="text-xs text-gray-500">{{ $workflow->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p class="mt-1 text-gray-700">{{ $workflow->description }}</p>
                        @if($workflow->notes)
                        <p class="mt-2 text-sm text-red-700 bg-red-50 p-3 rounded-md border border-red-200">
                            <b class="font-semibold">Catatan Kendala:</b> {{ $workflow->notes }}
                        </p>
                        @endif
                        <form action="{{ route('admin.workflows.destroy', $workflow->id) }}" method="POST" class="text-right mt-2" onsubmit="return confirm('Hapus tahapan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus Tahapan</button>
                        </form>
                    </div>
                    @endforeach
                </div>
            @endif

             <div class="mt-8 border-t pt-6">
                <h3 class="text-xl font-semibold mb-4">Tambah Tahapan Baru</h3>
                <form action="{{ route('admin.workflows.store', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="stage_name" placeholder="Nama Tahapan (e.g., Produksi)" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <select name="status" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="pending">Pending</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                    <textarea name="description" placeholder="Deskripsi singkat kegiatan..." class="w-full mt-4 px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="3" required></textarea>
                    <textarea name="notes" placeholder="Catatan Kendala (jika ada)..." class="w-full mt-4 px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="2"></textarea>
                    <div class="text-right mt-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Tambah Tahapan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md h-fit">
            <h3 class="text-xl font-semibold mb-4">Pusat Dokumen</h3>
            <form action="{{ route('admin.documents.store', $project->id) }}" method="POST" enctype="multipart/form-data" class="mb-6 border-b pb-6">
                @csrf
                <label for="files" class="block text-sm font-medium text-gray-700 mb-2">Unggah Dokumen Baru</label>
                <input type="file" name="files[]" id="files" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <button type="submit" class="mt-4 w-full bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900 text-sm">Unggah</button>
            </form>

            <div class="space-y-3">
                @forelse($project->documents as $doc)
                    <div class="flex justify-between items-center p-2 rounded hover:bg-gray-50">
                        <div class="flex items-center overflow-hidden">
                            <i class="fa-solid fa-file-alt text-gray-500 mr-3"></i>
                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-blue-600 hover:underline truncate text-sm" title="{{ $doc->file_name }}">{{ $doc->file_name }}</a>
                        </div>
                        <form action="{{ route('admin.documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm ml-2"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Belum ada dokumen.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection